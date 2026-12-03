<?php
/**
 * Ukux Ulew — Middleware Central de Captura de Intenciones y Registro de Leads
 *
 * Intercepta acciones con intención comercial/de contacto sin eliminar las vistas ni
 * formularios existentes. Solicita únicamente el teléfono celular, registra cada
 * evento/lead en app/storage/ y redirige a /confirmacion.
 */

require_once __DIR__ . '/notifiers.php';

function ux_mw_config(): array {
    static $cfg = null;
    if ($cfg === null) {
        $cfg = require __DIR__ . '/intent_config.php';
    }
    return $cfg;
}

function ux_mw_normalize_path(string $raw): string {
    $path = parse_url($raw, PHP_URL_PATH) ?: '/';
    if (function_exists('ux_strip_base_path')) {
        $path = ux_strip_base_path($path);
    }
    $path = '/' . trim($path, '/');
    if ($path === '/index.php') {
        $path = '/';
    }
    if (str_ends_with($path, '/index.php')) {
        $path = substr($path, 0, -10) ?: '/';
    }
    return $path;
}

function ux_mw_normalize_source_path(string $raw): string {
    $raw = trim($raw);
    if ($raw === '' || !str_starts_with($raw, '/')) {
        return '/';
    }
    $path = parse_url($raw, PHP_URL_PATH) ?: '/';
    $query = parse_url($raw, PHP_URL_QUERY);
    if (function_exists('ux_strip_base_path')) {
        $path = ux_strip_base_path($path);
    }
    $path = '/' . trim($path, '/');
    if ($path === '/index.php') {
        $path = '/';
    } elseif (str_ends_with($path, '/index.php')) {
        $path = substr($path, 0, -10) ?: '/';
    }
    return $path . ($query !== null && $query !== '' ? '?' . $query : '');
}

function ux_mw_current_path(): string {
    if (function_exists('ux_request_path')) {
        return ux_request_path();
    }
    return ux_mw_normalize_path($_SERVER['REQUEST_URI'] ?? '/');
}

function ux_mw_route_enabled(?string $path = null): bool {
    $cfg = ux_mw_config();
    if (empty($cfg['enabled'])) {
        return false;
    }
    $path = $path !== null ? ux_mw_normalize_path($path) : ux_mw_current_path();
    $routes = $cfg['routes'] ?? [];

    if (array_key_exists($path, $routes)) {
        return (bool) $routes[$path];
    }

    // Wildcard matching (ej. /tienda/*, /retiros/*)
    foreach ($routes as $pattern => $enabled) {
        if (str_ends_with($pattern, '/*')) {
            $prefix = substr($pattern, 0, -1); // mantiene la diagonal final
            if (str_starts_with($path, $prefix)) {
                return (bool) $enabled;
            }
        }
    }

    return false;
}

function ux_mw_scope_enabled(string $scope, ?string $path = null): bool {
    if (!ux_mw_route_enabled($path)) {
        return false;
    }
    $cfg = ux_mw_config();
    return !empty($cfg['scopes'][$scope]);
}

function ux_mw_is_enabled_globally(): bool {
    $cfg = ux_mw_config();
    return !empty($cfg['enabled']);
}

function ux_mw_client_config(?string $currentPath = null): array {
    $cfg = ux_mw_config();
    $path = $currentPath !== null ? ux_mw_normalize_path($currentPath) : ux_mw_current_path();
    $routeOn = ux_mw_route_enabled($path);

    $activeScopes = [];
    foreach (($cfg['scopes'] ?? []) as $k => $v) {
        $activeScopes[$k] = $routeOn && (bool) $v;
    }

    $apiEndpoint     = $cfg['api_endpoint'] ?? '/api/intencion';
    $confirmationUrl = $cfg['confirmation_url'] ?? '/confirmacion';

    return [
        'enabled'          => $routeOn,
        'basePath'         => function_exists('ux_base_path') ? ux_base_path() : '',
        'route'            => $path,
        'apiEndpoint'      => function_exists('ux_url') ? ux_url($apiEndpoint) : $apiEndpoint,
        'confirmationUrl'  => function_exists('ux_url') ? ux_url($confirmationUrl) : $confirmationUrl,
        'logPassiveEvents' => $routeOn && !empty($cfg['log_passive_events']),
        'scopes'           => $activeScopes,
    ];
}

function ux_mw_ensure_storage(): string {
    $cfg = ux_mw_config();
    $dir = $cfg['storage_dir'] ?? (dirname(__DIR__) . '/storage');
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    return $dir;
}

function ux_mw_append_jsonl(string $filename, array $record): bool {
    $dir = ux_mw_ensure_storage();
    $file = $dir . '/' . $filename;
    $line = json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
    $fp = @fopen($file, 'ab');
    if (!$fp) {
        return false;
    }
    $ok = false;
    if (flock($fp, LOCK_EX)) {
        $ok = fwrite($fp, $line) !== false;
        fflush($fp);
        flock($fp, LOCK_UN);
    }
    fclose($fp);
    @chmod($file, 0664);
    return $ok;
}

function ux_mw_append_csv(string $filename, array $headers, array $row): bool {
    $dir = ux_mw_ensure_storage();
    $file = $dir . '/' . $filename;
    $isNew = !is_file($file) || filesize($file) === 0;
    $fp = @fopen($file, 'ab');
    if (!$fp) {
        return false;
    }
    $ok = false;
    if (flock($fp, LOCK_EX)) {
        if ($isNew) {
            // UTF-8 BOM para apertura limpia en Excel con acentos en español
            fwrite($fp, "\xEF\xBB\xBF");
            fputcsv($fp, $headers);
        }
        $ok = fputcsv($fp, $row) !== false;
        fflush($fp);
        flock($fp, LOCK_UN);
    }
    fclose($fp);
    @chmod($file, 0664);
    return $ok;
}

function ux_mw_append_json_array(string $filename, array $record): bool {
    $dir = ux_mw_ensure_storage();
    $file = $dir . '/' . $filename;
    $fp = @fopen($file, 'c+b');
    if (!$fp) {
        return false;
    }
    $ok = false;
    if (flock($fp, LOCK_EX)) {
        $raw = stream_get_contents($fp);
        $list = json_decode($raw ?: '[]', true);
        if (!is_array($list)) {
            $list = [];
        }
        $list[] = $record;
        $encoded = json_encode($list, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
        rewind($fp);
        ftruncate($fp, 0);
        $ok = fwrite($fp, $encoded) !== false;
        fflush($fp);
        flock($fp, LOCK_UN);
    }
    fclose($fp);
    @chmod($file, 0664);
    return $ok;
}

function ux_mw_normalize_phone(string $raw): array {
    $trimmed = trim($raw);
    $digits = preg_replace('/\D+/', '', $trimmed) ?? '';
    // Validación mínima: 10 dígitos (estándar celular México / internacional hasta 15)
    $valid = strlen($digits) >= 10 && strlen($digits) <= 15;
    $masked = $digits;
    if (strlen($digits) >= 4) {
        $masked = str_repeat('•', max(0, strlen($digits) - 4)) . substr($digits, -4);
    }
    return [
        'raw'    => $trimmed,
        'digits' => $digits,
        'masked' => $masked,
        'valid'  => $valid,
    ];
}

function ux_mw_normalize_contact(string $raw): array {
    $trimmed = trim($raw);
    if (str_contains($trimmed, '@')) {
        $email = strtolower($trimmed);
        $valid = filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
        $masked = $email;
        if ($valid) {
            [$user, $domain] = explode('@', $email, 2);
            $prefix = substr($user, 0, min(2, strlen($user)));
            $masked = $prefix . '•••@' . $domain;
        }
        return [
            'type'       => 'email',
            'raw'        => $trimmed,
            'normalized' => $email,
            'masked'     => $masked,
            'valid'      => $valid,
        ];
    }

    $phone = ux_mw_normalize_phone($trimmed);
    return [
        'type'       => 'telefono',
        'raw'        => $phone['raw'],
        'normalized' => $phone['digits'],
        'masked'     => $phone['masked'],
        'valid'      => $phone['valid'],
    ];
}

function ux_mw_generate_folio(): string {
    try {
        $rand = strtoupper(bin2hex(random_bytes(2)));
    } catch (Throwable $e) {
        $rand = strtoupper(substr(md5((string) microtime(true)), 0, 4));
    }
    return 'UX-' . date('Ymd') . '-' . $rand;
}

function ux_mw_find_lead_by_folio(string $folio): ?array {
    if (!preg_match('/^UX-\d{8}-[A-F0-9]{4}$/', $folio)) {
        return null;
    }
    $file = ux_mw_ensure_storage() . '/intenciones_leads.jsonl';
    if (!is_file($file)) {
        return null;
    }
    $lines = @file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (!$lines) {
        return null;
    }
    for ($i = count($lines) - 1; $i >= 0; $i--) {
        $item = json_decode($lines[$i], true);
        if (is_array($item) && ($item['folio'] ?? '') === $folio) {
            return $item;
        }
    }
    return null;
}

function ux_mw_read_payload(): array {
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($contentType, 'application/json') !== false) {
        $raw = file_get_contents('php://input');
        $decoded = json_decode($raw ?: '{}', true);
        return is_array($decoded) ? $decoded : [];
    }
    return $_POST;
}

function ux_mw_expects_json(): bool {
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    $xrw = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
    return stripos($accept, 'application/json') !== false
        || stripos($contentType, 'application/json') !== false
        || strcasecmp($xrw, 'XMLHttpRequest') === 0;
}

function ux_mw_clean_str($val, int $maxLen = 240): string {
    $s = trim((string) ($val ?? ''));
    $s = preg_replace('/[\r\n\t]+/', ' ', $s) ?? '';
    if (function_exists('mb_substr')) {
        return mb_substr($s, 0, $maxLen);
    }
    return substr($s, 0, $maxLen);
}

/**
 * Procesa solicitudes del middleware en el enrutador central:
 * - POST /api/intencion  (registro de evento pasivo o envío de teléfono celular)
 * - GET  /confirmacion   (pantalla de confirmación: "Uno de nuestros representantes...")
 *
 * Retorna true si el middleware ya atendió la petición y el router debe detenerse.
 */
function ux_mw_handle_request(string $path): bool {
    $cfg = ux_mw_config();
    $apiPath = ux_mw_normalize_path($cfg['api_endpoint'] ?? '/api/intencion');
    $confirmPath = ux_mw_normalize_path($cfg['confirmation_url'] ?? '/confirmacion');

    // 1. Pantalla de confirmación (permanece accesible incluso durante transición)
    if ($path === $confirmPath) {
        $folio = ux_mw_clean_str($_GET['folio'] ?? '', 32);
        $lead = $folio !== '' ? ux_mw_find_lead_by_folio($folio) : null;
        require dirname(__DIR__) . '/views/confirmacion.php';
        return true;
    }

    // 2. Endpoint de registro de intenciones y captura de celular
    if ($path === $apiPath) {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        if ($method !== 'POST') {
            http_response_code(405);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => false, 'error' => 'Método no permitido. Utiliza POST.'], JSON_UNESCAPED_UNICODE);
            return true;
        }

        $payload = ux_mw_read_payload();
        $stage = ux_mw_clean_str($payload['stage'] ?? 'submit_phone', 40);
        $now = gmdate('c');
        $ip = ux_mw_clean_str($_SERVER['REMOTE_ADDR'] ?? '', 64);
        $ua = ux_mw_clean_str($_SERVER['HTTP_USER_AGENT'] ?? '', 240);
        $referer = ux_mw_clean_str($_SERVER['HTTP_REFERER'] ?? '', 240);

        $intentType  = ux_mw_clean_str($payload['intent_type'] ?? 'general', 60);
        $itemName    = ux_mw_clean_str($payload['item_name'] ?? 'Solicitud general Ukux Ulew', 160);
        $itemId      = ux_mw_clean_str($payload['item_id'] ?? '', 120);
        $itemPrice   = ux_mw_clean_str($payload['item_price'] ?? '', 40);
        $itemQty     = (int) ($payload['item_qty'] ?? 1);
        if ($itemQty < 1) {
            $itemQty = 1;
        }
        $sourcePath  = ux_mw_normalize_source_path(ux_mw_clean_str($payload['source_path'] ?? '/', 180));
        $targetUrl   = ux_mw_clean_str($payload['target_url'] ?? '', 220);
        $actionLabel = ux_mw_clean_str($payload['action_label'] ?? '', 120);
        $scope       = ux_mw_clean_str($payload['scope'] ?? '', 60);
        $theme       = ux_mw_clean_str($payload['theme'] ?? 'organico', 30);
        $cartSummary = ux_mw_clean_str($payload['cart_summary'] ?? '', 300);

        // 2a. Registro pasivo de intención (clic en botón/CTA antes de ingresar celular)
        if ($stage === 'intent_opened') {
            $eventRecord = [
                'timestamp_utc' => $now,
                'stage'         => 'intent_opened',
                'scope'         => $scope,
                'intent_type'   => $intentType,
                'item_id'       => $itemId,
                'item_name'     => $itemName,
                'item_price'    => $itemPrice,
                'item_qty'      => $itemQty,
                'action_label'  => $actionLabel,
                'source_path'   => $sourcePath,
                'target_url'    => $targetUrl,
                'theme'         => $theme,
                'ip'            => $ip,
                'user_agent'    => $ua,
            ];
            ux_mw_append_jsonl('intenciones_eventos.jsonl', $eventRecord);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => true, 'recorded' => true], JSON_UNESCAPED_UNICODE);
            ux_mw_dispatch_notifications('passive', $eventRecord);
            return true;
        }

        // 2b. Captura del formulario del pie de página: acepta celular (10 dígitos) O correo electrónico
        $isFooterRegister = ($scope === 'form_newsletter' || $intentType === 'newsletter' || $stage === 'submit_footer_contact');
        if ($isFooterRegister) {
            $rawContact = (string) ($payload['contacto'] ?? $payload['telefono'] ?? $payload['email'] ?? '');
            $contactInfo = ux_mw_normalize_contact($rawContact);
            if (!$contactInfo['valid']) {
                if (ux_mw_expects_json()) {
                    http_response_code(422);
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'ok'    => false,
                        'error' => 'Por favor ingresa un número celular válido (10 dígitos) o un correo electrónico.',
                    ], JSON_UNESCAPED_UNICODE);
                    return true;
                }
                $back = function_exists('ux_url') ? ux_url($sourcePath) : $sourcePath;
                $sep = str_contains($back, '?') ? '&' : '?';
                header('Location: ' . $back . $sep . 'mw_error=contacto');
                return true;
            }

            $folio = ux_mw_generate_folio();
            $footerRecord = [
                'folio'             => $folio,
                'timestamp_utc'     => $now,
                'tipo_contacto'     => $contactInfo['type'],
                'valor'             => $contactInfo['normalized'],
                'valor_original'    => $contactInfo['raw'],
                'valor_enmascarado' => $contactInfo['masked'],
                'source_path'       => $sourcePath,
                'theme'             => $theme,
                'ip'                => $ip,
                'user_agent'        => $ua,
            ];

            $savedFooterJson = ux_mw_append_json_array('registros_footer.json', $footerRecord);

            $leadRecord = [
                'folio'         => $folio,
                'timestamp_utc' => $now,
                'stage'         => 'submit_footer_contact',
                'contacto_tipo' => $contactInfo['type'],
                'telefono_raw'  => $contactInfo['raw'],
                'telefono_norm' => $contactInfo['normalized'],
                'telefono_mask' => $contactInfo['masked'],
                'scope'         => $scope !== '' ? $scope : 'form_newsletter',
                'intent_type'   => 'newsletter',
                'item_id'       => '',
                'item_name'     => $itemName,
                'item_price'    => '',
                'item_qty'      => 1,
                'action_label'  => $actionLabel !== '' ? $actionLabel : 'Footer · Registrarme',
                'source_path'   => $sourcePath,
                'target_url'    => $targetUrl,
                'cart_summary'  => $cartSummary,
                'theme'         => $theme,
                'referer'       => $referer,
                'ip'            => $ip,
                'user_agent'    => $ua,
            ];

            ux_mw_append_jsonl('intenciones_leads.jsonl', $leadRecord);
            ux_mw_append_jsonl('intenciones_eventos.jsonl', $leadRecord);
            ux_mw_append_csv(
                'intenciones_leads.csv',
                ['folio', 'timestamp_utc', 'telefono', 'intent_type', 'scope', 'item_name', 'item_price', 'item_qty', 'source_path', 'action_label', 'cart_summary', 'theme'],
                [
                    $folio,
                    $now,
                    $contactInfo['normalized'],
                    'newsletter',
                    $leadRecord['scope'],
                    $itemName,
                    '',
                    '1',
                    $sourcePath,
                    $leadRecord['action_label'],
                    $cartSummary,
                    $theme,
                ]
            );

            $redirectUrl = (function_exists('ux_url') ? ux_url($confirmPath) : $confirmPath) . '?folio=' . urlencode($folio);
            if (ux_mw_expects_json()) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'ok'            => true,
                    'saved'         => $savedFooterJson,
                    'tipo_contacto' => $contactInfo['type'],
                    'folio'         => $folio,
                    'redirect'      => $redirectUrl,
                ], JSON_UNESCAPED_UNICODE);
                ux_mw_dispatch_notifications('footer', $leadRecord);
                return true;
            }

            header('Location: ' . $redirectUrl);
            ux_mw_dispatch_notifications('footer', $leadRecord);
            return true;
        }

        // 2c. Captura principal: teléfono celular del usuario
        $phoneInfo = ux_mw_normalize_phone((string) ($payload['telefono'] ?? $payload['phone'] ?? ''));
        if (!$phoneInfo['valid']) {
            if (ux_mw_expects_json()) {
                http_response_code(422);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'ok'    => false,
                    'error' => 'Por favor ingresa un número de teléfono celular válido de al menos 10 dígitos.',
                ], JSON_UNESCAPED_UNICODE);
                return true;
            }
            $back = function_exists('ux_url') ? ux_url($sourcePath) : $sourcePath;
            $sep = str_contains($back, '?') ? '&' : '?';
            header('Location: ' . $back . $sep . 'mw_error=telefono');
            return true;
        }

        $folio = ux_mw_generate_folio();
        $leadRecord = [
            'folio'         => $folio,
            'timestamp_utc' => $now,
            'stage'         => 'submit_phone',
            'telefono_raw'  => $phoneInfo['raw'],
            'telefono_norm' => $phoneInfo['digits'],
            'telefono_mask' => $phoneInfo['masked'],
            'scope'         => $scope,
            'intent_type'   => $intentType,
            'item_id'       => $itemId,
            'item_name'     => $itemName,
            'item_price'    => $itemPrice,
            'item_qty'      => $itemQty,
            'action_label'  => $actionLabel,
            'source_path'   => $sourcePath,
            'target_url'    => $targetUrl,
            'cart_summary'  => $cartSummary,
            'theme'         => $theme,
            'referer'       => $referer,
            'ip'            => $ip,
            'user_agent'    => $ua,
        ];

        $savedJson = ux_mw_append_jsonl('intenciones_leads.jsonl', $leadRecord);
        ux_mw_append_jsonl('intenciones_eventos.jsonl', $leadRecord);
        ux_mw_append_csv(
            'intenciones_leads.csv',
            ['folio', 'timestamp_utc', 'telefono', 'intent_type', 'scope', 'item_name', 'item_price', 'item_qty', 'source_path', 'action_label', 'cart_summary', 'theme'],
            [
                $folio,
                $now,
                $phoneInfo['digits'],
                $intentType,
                $scope,
                $itemName,
                $itemPrice,
                (string) $itemQty,
                $sourcePath,
                $actionLabel,
                $cartSummary,
                $theme,
            ]
        );

        $redirectUrl = (function_exists('ux_url') ? ux_url($confirmPath) : $confirmPath) . '?folio=' . urlencode($folio);

        if (ux_mw_expects_json()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'ok'       => true,
                'saved'    => $savedJson,
                'folio'    => $folio,
                'redirect' => $redirectUrl,
            ], JSON_UNESCAPED_UNICODE);
            ux_mw_dispatch_notifications('lead', $leadRecord);
            return true;
        }

        header('Location: ' . $redirectUrl);
        ux_mw_dispatch_notifications('lead', $leadRecord);
        return true;
    }

    return false;
}

/**
 * Componente reutilizable de formulario simplificado (solo teléfono celular)
 * para las vistas de formulario (/reservar, /contacto) cuando el middleware está activo.
 */
function ux_mw_render_phone_capture_form(array $opts): void {
    $cfg = ux_mw_config();
    $rawEndpoint  = $cfg['api_endpoint'] ?? '/api/intencion';
    $endpoint     = function_exists('ux_url') ? ux_url($rawEndpoint) : $rawEndpoint;
    $heading      = $opts['heading'] ?? 'Déjanos tu teléfono celular';
    $intro        = $opts['intro'] ?? 'Estamos afinando nuestra experiencia en línea. Compártenos tu número celular y uno de nuestros representantes se pondrá en contacto contigo a la brevedad.';
    $buttonLabel  = $opts['button_label'] ?? 'Solicitar contacto inmediato';
    $intentType   = $opts['intent_type'] ?? 'consulta';
    $scope        = $opts['scope'] ?? 'form_reservar';
    $itemName     = $opts['item_name'] ?? 'Solicitud Ukux Ulew';
    $sourcePath   = $opts['source_path'] ?? ux_mw_current_path();
    $actionLabel  = $opts['action_label'] ?? $buttonLabel;
    $showContext  = !empty($opts['show_context']) && $itemName !== '';
    $hasError     = ($_GET['mw_error'] ?? '') === 'telefono';
    ?>
    <div class="mw-inline-capture" data-mw-inline-form>
      <span class="mw-stage-badge">Atención Personalizada · Lanzamiento</span>
      <h2 class="form-heading"><?= htmlspecialchars($heading) ?></h2>
      <p class="plan-intro"><?= htmlspecialchars($intro) ?></p>

      <?php if ($showContext): ?>
      <div class="mw-context-pill">
        <span class="mw-context-label">Interés registrado:</span>
        <strong><?= htmlspecialchars($itemName) ?></strong>
      </div>
      <?php endif; ?>

      <?php if ($hasError): ?>
      <div class="mw-error-msg" role="alert">Por favor ingresa un número de teléfono celular válido de al menos 10 dígitos.</div>
      <?php endif; ?>

      <form action="<?= htmlspecialchars($endpoint) ?>" method="POST" class="form-grid mw-phone-form" data-mw-phone-form>
        <input type="hidden" name="stage" value="submit_phone">
        <input type="hidden" name="scope" value="<?= htmlspecialchars($scope) ?>">
        <input type="hidden" name="intent_type" value="<?= htmlspecialchars($intentType) ?>">
        <input type="hidden" name="item_name" value="<?= htmlspecialchars($itemName) ?>">
        <input type="hidden" name="source_path" value="<?= htmlspecialchars($sourcePath) ?>">
        <input type="hidden" name="action_label" value="<?= htmlspecialchars($actionLabel) ?>">
        <input type="hidden" name="cart_summary" value="" data-mw-cart-summary>

        <div class="form-field">
          <label for="mw-inline-tel-<?= htmlspecialchars($scope) ?>">Teléfono celular (WhatsApp o llamada)</label>
          <input
            id="mw-inline-tel-<?= htmlspecialchars($scope) ?>"
            name="telefono"
            type="tel"
            inputmode="tel"
            autocomplete="tel"
            placeholder="Ej. 55 4162 8900"
            required
            pattern="[0-9+\-\s\(\)]{10,20}"
          >
          <small class="mw-field-hint">Solo te pedimos tu celular (10 dígitos). Sin formularios largos.</small>
        </div>

        <div class="mw-error-msg" data-mw-form-error hidden role="alert"></div>

        <button type="submit" class="btn btn-primary btn-full"><?= htmlspecialchars($buttonLabel) ?></button>
      </form>
    </div>
    <?php
}
