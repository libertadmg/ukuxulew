<?php
/**
 * Ukux Ulew — Servicio de Notificaciones por Correo Electrónico en Tiempo Real
 *
 * Soporta tres proveedores sin dependencias externas:
 *  - 'smtp'   : Gmail (con contraseña de aplicación), Zoho, Hostinger, cPanel, Outlook (puerto 465 SSL o 587 STARTTLS)
 *  - 'resend' : API HTTP de Resend (https://api.resend.com/emails)
 *  - 'brevo'  : API HTTP de Brevo  (https://api.brevo.com/v3/smtp/email)
 *
 * Seguridad:
 * - Las credenciales reales se guardan en app/middleware/secrets.local.php (excluido de Git)
 *   o en variables de entorno.
 * - Usa fastcgi_finish_request() bajo PHP-FPM para enviar sin retrasar al visitante.
 */

function ux_mw_load_secrets(): array {
    static $secrets = null;
    if ($secrets !== null) {
        return $secrets;
    }
    $file = __DIR__ . '/secrets.local.php';
    if (is_file($file)) {
        $loaded = require $file;
        if (is_array($loaded)) {
            $secrets = $loaded;
            return $secrets;
        }
    }
    $secrets = [];
    return $secrets;
}

function ux_mw_log_notification(string $channel, bool $ok, string $detail): void {
    $dir = ux_mw_ensure_storage();
    $file = $dir . '/notificaciones.log';
    $line = sprintf(
        "[%s] [%s] [%s] %s\n",
        gmdate('c'),
        strtoupper($channel),
        $ok ? 'OK' : 'ERROR',
        preg_replace('/[\r\n]+/', ' ', $detail)
    );
    @file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
    @chmod($file, 0666);
}

function ux_mw_email_settings(): array {
    $cfg = ux_mw_config();
    $em = $cfg['notifications']['email'] ?? [];
    $sec = ux_mw_load_secrets();

    $toRaw = getenv('UX_NOTIFY_EMAIL_TO') ?: ($sec['email_to'] ?? ($em['to'] ?? ''));
    $recipients = array_values(array_filter(array_map('trim', explode(',', (string) $toRaw))));

    return [
        'enabled'                  => !empty($em['enabled']),
        'driver'                   => strtolower(trim((string) (getenv('UX_NOTIFY_EMAIL_DRIVER') ?: ($sec['email_driver'] ?? ($em['driver'] ?? 'smtp'))))),
        'from_email'               => trim((string) (getenv('UX_NOTIFY_EMAIL_FROM') ?: ($sec['email_from'] ?? ($em['from_email'] ?? '')))),
        'from_name'                => trim((string) ($sec['email_from_name'] ?? ($em['from_name'] ?? 'Ukux Ulew · Alertas'))),
        'to'                       => $recipients,
        // SMTP
        'smtp_host'                => trim((string) (getenv('UX_SMTP_HOST') ?: ($sec['smtp_host'] ?? ($em['smtp_host'] ?? '')))),
        'smtp_port'                => (int) (getenv('UX_SMTP_PORT') ?: ($sec['smtp_port'] ?? ($em['smtp_port'] ?? 587))),
        'smtp_encryption'          => strtolower(trim((string) (getenv('UX_SMTP_ENCRYPTION') ?: ($sec['smtp_encryption'] ?? ($em['smtp_encryption'] ?? 'tls'))))),
        'smtp_user'                => trim((string) (getenv('UX_SMTP_USER') ?: ($sec['smtp_user'] ?? ($em['smtp_user'] ?? '')))),
        'smtp_pass'                => (string) (getenv('UX_SMTP_PASS') ?: ($sec['smtp_pass'] ?? ($em['smtp_pass'] ?? ''))),
        // API (Resend / Brevo)
        'api_key'                  => trim((string) (getenv('UX_EMAIL_API_KEY') ?: ($sec['email_api_key'] ?? ($em['api_key'] ?? '')))),
        // Qué eventos notificar
        'notify_on_leads'          => !isset($em['notify_on_leads']) || (bool) $em['notify_on_leads'],
        'notify_on_footer'         => !isset($em['notify_on_footer']) || (bool) $em['notify_on_footer'],
        'notify_on_passive_events' => !empty($em['notify_on_passive_events']),
        'timeout_seconds'          => (int) ($em['timeout_seconds'] ?? 10),
    ];
}

function ux_mw_cdmx_time(string $utcIso = ''): string {
    try {
        $dt = $utcIso !== '' ? new DateTimeImmutable($utcIso) : new DateTimeImmutable('now', new DateTimeZone('UTC'));
        return $dt->setTimezone(new DateTimeZone('America/Mexico_City'))->format('d/m/Y H:i:s') . ' (CDMX)';
    } catch (Throwable $e) {
        return date('Y-m-d H:i:s');
    }
}

function ux_mw_build_email_payload(string $kind, array $record): array {
    $folio   = (string) ($record['folio'] ?? '');
    $item    = (string) ($record['item_name'] ?? 'Solicitud Ukux Ulew');
    $src     = (string) ($record['source_path'] ?? '/');
    $qty     = (int) ($record['item_qty'] ?? 1);
    $price   = (string) ($record['item_price'] ?? '');
    $cart    = (string) ($record['cart_summary'] ?? '');
    $action  = (string) ($record['action_label'] ?? '');
    $fecha   = ux_mw_cdmx_time((string) ($record['timestamp_utc'] ?? ''));

    $tipo    = (string) ($record['contacto_tipo'] ?? $record['tipo_contacto'] ?? 'telefono');
    $valor   = (string) ($record['telefono_norm'] ?? $record['valor'] ?? $record['telefono_raw'] ?? '');
    $label   = $tipo === 'email' ? 'Correo electrónico' : 'Teléfono celular';

    $detail = $item;
    if ($qty > 1) {
        $detail .= " (x{$qty})";
    }
    if ($price !== '') {
        $detail .= " · {$price}";
    }

    if ($kind === 'passive') {
        $subject = "[Ukux Ulew] Clic con intención: {$item}";
        $title   = 'Actividad con intención detectada';
    } elseif ($kind === 'footer') {
        $subject = "[Ukux Ulew] Nuevo registro en pie de página ({$valor})";
        $title   = 'Nuevo registro en pie de página';
    } else {
        $subject = "[Ukux Ulew] Nuevo cliente interesado: {$item}" . ($folio !== '' ? " ({$folio})" : '');
        $title   = 'Nuevo cliente interesado';
    }

    $ctaUrl = '';
    $ctaLabel = '';
    $replyTo = null;
    if ($tipo === 'telefono' && $valor !== '') {
        $waDigits = strlen($valor) === 10 ? ('52' . $valor) : $valor;
        $preText = rawurlencode("Hola, te escribimos de Ukux Ulew en seguimiento a tu interés en: {$item}");
        $ctaUrl = "https://wa.me/{$waDigits}?text={$preText}";
        $ctaLabel = "Responder por WhatsApp ({$valor})";
    } elseif ($tipo === 'email' && $valor !== '') {
        $ctaUrl = "mailto:{$valor}?subject=" . rawurlencode("Ukux Ulew — Seguimiento a tu registro");
        $ctaLabel = "Responder por correo ({$valor})";
        $replyTo = $valor;
    }

    // Versión texto plano
    $textLines = [
        "UKUX ULEW — {$title}",
        str_repeat('=', 44),
    ];
    if ($folio !== '') {
        $textLines[] = "Folio: {$folio}";
    }
    if ($valor !== '') {
        $textLines[] = "{$label}: {$valor}";
    }
    $textLines[] = "Interés: {$detail}";
    if ($action !== '') {
        $textLines[] = "Acción: {$action}";
    }
    $textLines[] = "Página origen: {$src}";
    if ($cart !== '') {
        $textLines[] = "Carrito: {$cart}";
    }
    $textLines[] = "Fecha: {$fecha}";
    if ($ctaUrl !== '') {
        $textLines[] = "";
        $textLines[] = "{$ctaLabel}: {$ctaUrl}";
    }
    $textBody = implode("\n", $textLines);

    // Versión HTML con identidad visual Ukux Ulew
    $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
    $rowsHtml = '';
    $rows = [];
    if ($folio !== '') {
        $rows[] = ['Folio', $folio];
    }
    if ($valor !== '') {
        $rows[] = [$label, $valor];
    }
    $rows[] = ['Interés', $detail];
    if ($action !== '') {
        $rows[] = ['Botón / Acción', $action];
    }
    $rows[] = ['Página origen', $src];
    if ($cart !== '') {
        $rows[] = ['Carrito', $cart];
    }
    $rows[] = ['Fecha y hora', $fecha];

    foreach ($rows as [$k, $v]) {
        $rowsHtml .= '<tr>'
            . '<td style="padding:10px 0;border-bottom:1px solid #DCD4C8;color:#5C635E;font-size:13px;width:38%;">' . $esc($k) . '</td>'
            . '<td style="padding:10px 0;border-bottom:1px solid #DCD4C8;color:#262A28;font-size:14px;font-weight:600;text-align:right;">' . $esc($v) . '</td>'
            . '</tr>';
    }

    $ctaHtml = '';
    if ($ctaUrl !== '') {
        $ctaHtml = '<div style="margin-top:24px;text-align:center;">'
            . '<a href="' . $esc($ctaUrl) . '" style="display:inline-block;padding:13px 26px;background-color:#3B5249;color:#F7F4EF;text-decoration:none;border-radius:9999px;font-size:14px;font-weight:600;">'
            . $esc($ctaLabel)
            . '</a></div>';
    }

    $htmlBody = '<!DOCTYPE html><html lang="es"><body style="margin:0;padding:24px;background-color:#F7F4EF;font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,sans-serif;color:#262A28;">'
        . '<div style="max-width:560px;margin:0 auto;background-color:#FCFBF8;border:1px solid #DCD4C8;border-radius:14px;overflow:hidden;">'
        . '<div style="background-color:#3B5249;padding:24px 28px;color:#F7F4EF;">'
        . '<div style="font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#D4A359;font-weight:600;">UKUX ULEW · NOTIFICACIÓN EN TIEMPO REAL</div>'
        . '<h1 style="margin:8px 0 0;font-size:22px;font-weight:500;font-family:Georgia,serif;color:#F7F4EF;">' . $esc($title) . '</h1>'
        . '</div>'
        . '<div style="padding:24px 28px;">'
        . '<table role="presentation" style="width:100%;border-collapse:collapse;">' . $rowsHtml . '</table>'
        . $ctaHtml
        . '</div>'
        . '<div style="padding:14px 28px;background-color:#EDE7DD;border-top:1px solid #DCD4C8;font-size:12px;color:#5C635E;text-align:center;">'
        . 'Guardado automáticamente en app/storage/ · Ukux Ulew'
        . '</div>'
        . '</div></body></html>';

    return [
        'subject'  => $subject,
        'text'     => $textBody,
        'html'     => $htmlBody,
        'reply_to' => $replyTo,
    ];
}

function ux_mw_smtp_read($fp): string {
    $out = '';
    while (($line = fgets($fp, 1024)) !== false) {
        $out .= $line;
        if (strlen($line) < 4 || $line[3] === ' ') {
            break;
        }
    }
    return $out;
}

function ux_mw_smtp_cmd($fp, string $cmd, array $expectedCodes): array {
    fwrite($fp, $cmd . "\r\n");
    $resp = ux_mw_smtp_read($fp);
    $code = (int) substr($resp, 0, 3);
    return [in_array($code, $expectedCodes, true), $code, trim($resp)];
}

function ux_mw_resolve_ipv4_list(string $host): array {
    if (filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
        return [$host];
    }
    $ips = [];
    $records = @dns_get_record($host, DNS_A);
    if (is_array($records)) {
        foreach ($records as $r) {
            if (!empty($r['ip'])) {
                $ips[] = $r['ip'];
            }
        }
    }
    if (empty($ips)) {
        $resolved = @gethostbyname($host);
        if ($resolved !== '' && $resolved !== $host) {
            $ips[] = $resolved;
        }
    }
    return !empty($ips) ? array_values(array_unique($ips)) : [$host];
}

function ux_mw_send_via_smtp_attempt(array $s, array $mail, string $connectIp, int $port, string $encryption): array {
    $timeout = max(3, (int) $s['timeout_seconds']);
    $scheme = ($encryption === 'ssl' || $port === 465) ? 'ssl://' : 'tcp://';
    $target = $scheme . $connectIp . ':' . $port;

    $ctx = stream_context_create([
        'ssl' => [
            'verify_peer'      => true,
            'verify_peer_name' => true,
            'peer_name'        => $s['smtp_host'],
        ],
    ]);

    $errno = 0;
    $errstr = '';
    $fp = @stream_socket_client($target, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $ctx);
    if (!$fp) {
        $msg = "No conectó a {$target} ({$s['smtp_host']}): {$errstr} ({$errno})";
        return ['ok' => false, 'retryable' => true, 'error' => $msg];
    }

    stream_set_timeout($fp, $timeout);
    $greeting = ux_mw_smtp_read($fp);
    if ((int) substr($greeting, 0, 3) !== 220) {
        fclose($fp);
        return ['ok' => false, 'retryable' => true, 'error' => "Saludo inesperado: " . trim($greeting)];
    }

    $ehloHost = $_SERVER['SERVER_NAME'] ?? ($_SERVER['HTTP_HOST'] ?? 'localhost');
    [$ok, , $resp] = ux_mw_smtp_cmd($fp, "EHLO {$ehloHost}", [250]);
    if (!$ok) {
        fclose($fp);
        return ['ok' => false, 'retryable' => true, 'error' => "EHLO falló: {$resp}"];
    }

    if ($scheme === 'tcp://' && $encryption === 'tls') {
        [$ok, , $resp] = ux_mw_smtp_cmd($fp, 'STARTTLS', [220]);
        if (!$ok) {
            fclose($fp);
            return ['ok' => false, 'retryable' => true, 'error' => "STARTTLS falló: {$resp}"];
        }
        $crypto = @stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT);
        if (!$crypto) {
            fclose($fp);
            return ['ok' => false, 'retryable' => true, 'error' => 'No se pudo iniciar cifrado TLS.'];
        }
        [$ok, , $resp] = ux_mw_smtp_cmd($fp, "EHLO {$ehloHost}", [250]);
        if (!$ok) {
            fclose($fp);
            return ['ok' => false, 'retryable' => true, 'error' => "EHLO post-TLS falló: {$resp}"];
        }
    }

    [$ok, , $resp] = ux_mw_smtp_cmd($fp, 'AUTH LOGIN', [334]);
    if (!$ok) {
        fclose($fp);
        return ['ok' => false, 'retryable' => false, 'error' => "AUTH LOGIN falló: {$resp}"];
    }
    [$ok, , $resp] = ux_mw_smtp_cmd($fp, base64_encode($s['smtp_user']), [334]);
    if (!$ok) {
        fclose($fp);
        return ['ok' => false, 'retryable' => false, 'error' => "Usuario SMTP rechazado: {$resp}"];
    }
    [$ok, , $resp] = ux_mw_smtp_cmd($fp, base64_encode($s['smtp_pass']), [235]);
    if (!$ok) {
        fclose($fp);
        return ['ok' => false, 'retryable' => false, 'error' => "Contraseña SMTP rechazada: {$resp}"];
    }

    $fromEmail = $s['from_email'] !== '' ? $s['from_email'] : $s['smtp_user'];
    [$ok, , $resp] = ux_mw_smtp_cmd($fp, "MAIL FROM:<{$fromEmail}>", [250]);
    if (!$ok) {
        fclose($fp);
        return ['ok' => false, 'retryable' => false, 'error' => "MAIL FROM falló: {$resp}"];
    }

    foreach ($s['to'] as $rcpt) {
        [$ok, , $resp] = ux_mw_smtp_cmd($fp, "RCPT TO:<{$rcpt}>", [250, 251]);
        if (!$ok) {
            fclose($fp);
            return ['ok' => false, 'retryable' => false, 'error' => "RCPT TO ({$rcpt}) falló: {$resp}"];
        }
    }

    [$ok, , $resp] = ux_mw_smtp_cmd($fp, 'DATA', [354]);
    if (!$ok) {
        fclose($fp);
        return ['ok' => false, 'retryable' => true, 'error' => "DATA falló: {$resp}"];
    }

    $boundary = 'ux_' . bin2hex(random_bytes(8));
    $encSubject = '=?UTF-8?B?' . base64_encode($mail['subject']) . '?=';
    $encFromName = '=?UTF-8?B?' . base64_encode($s['from_name']) . '?=';

    $headers = [
        "Date: " . date('r'),
        "From: {$encFromName} <{$fromEmail}>",
        "To: " . implode(', ', $s['to']),
        "Subject: {$encSubject}",
        "MIME-Version: 1.0",
        "Content-Type: multipart/alternative; boundary=\"{$boundary}\"",
    ];
    if (!empty($mail['reply_to'])) {
        $headers[] = "Reply-To: " . $mail['reply_to'];
    }

    $rawMsg = implode("\r\n", $headers) . "\r\n\r\n"
        . "--{$boundary}\r\n"
        . "Content-Type: text/plain; charset=UTF-8\r\n"
        . "Content-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode($mail['text'])) . "\r\n"
        . "--{$boundary}\r\n"
        . "Content-Type: text/html; charset=UTF-8\r\n"
        . "Content-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode($mail['html'])) . "\r\n"
        . "--{$boundary}--\r\n";

    // Dot-stuffing según RFC 5321
    $rawMsg = preg_replace('/^\./m', '..', $rawMsg);
    fwrite($fp, $rawMsg . "\r\n.\r\n");
    $dataResp = trim(ux_mw_smtp_read($fp));
    $dataCode = (int) substr($dataResp, 0, 3);
    ux_mw_smtp_cmd($fp, 'QUIT', [221]);
    fclose($fp);

    $sent = ($dataCode === 250);
    return ['ok' => $sent, 'retryable' => !$sent, 'response' => $dataResp, 'error' => $sent ? null : $dataResp];
}

function ux_mw_send_via_smtp(array $s, array $mail): array {
    if ($s['smtp_host'] === '' || $s['smtp_user'] === '' || $s['smtp_pass'] === '' || empty($s['to'])) {
        ux_mw_log_notification('smtp', false, 'Faltan credenciales SMTP (host, user, pass o destinatario to).');
        return ['ok' => false, 'error' => 'missing_smtp_credentials'];
    }

    $ips = ux_mw_resolve_ipv4_list($s['smtp_host']);
    $primaryPort = (int) $s['smtp_port'];
    $primaryEnc  = (string) $s['smtp_encryption'];

    // Intento 1: puerto configurado por IPv4; Intento 2 (fallback): 465 SSL o 587 TLS
    $attempts = [
        [$ips[0], $primaryPort, $primaryEnc],
    ];
    if ($primaryPort === 587) {
        $attempts[] = [$ips[count($ips) > 1 ? 1 : 0], 465, 'ssl'];
    } elseif ($primaryPort === 465) {
        $attempts[] = [$ips[count($ips) > 1 ? 1 : 0], 587, 'tls'];
    }

    $last = ['ok' => false, 'error' => 'unknown'];
    foreach ($attempts as $idx => [$ip, $port, $enc]) {
        $last = ux_mw_send_via_smtp_attempt($s, $mail, $ip, $port, $enc);
        if (!empty($last['ok'])) {
            ux_mw_log_notification('smtp', true, "via={$ip}:{$port}/{$enc} to=" . implode(',', $s['to']) . " resp=" . ($last['response'] ?? ''));
            return $last;
        }
        ux_mw_log_notification('smtp', false, "intento#" . ($idx + 1) . " ({$ip}:{$port}/{$enc}) " . ($last['error'] ?? 'error'));
        if (empty($last['retryable'])) {
            break;
        }
    }

    return $last;
}

function ux_mw_send_via_resend(array $s, array $mail): array {
    if ($s['api_key'] === '' || $s['from_email'] === '' || empty($s['to'])) {
        ux_mw_log_notification('resend', false, 'Faltan credenciales Resend (api_key, from_email o to).');
        return ['ok' => false, 'error' => 'missing_resend_credentials'];
    }
    $payload = [
        'from'    => "{$s['from_name']} <{$s['from_email']}>",
        'to'      => $s['to'],
        'subject' => $mail['subject'],
        'html'    => $mail['html'],
        'text'    => $mail['text'],
    ];
    if (!empty($mail['reply_to'])) {
        $payload['reply_to'] = $mail['reply_to'];
    }

    $ch = curl_init('https://api.resend.com/emails');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => max(3, (int) $s['timeout_seconds']),
        CURLOPT_TIMEOUT        => max(3, (int) $s['timeout_seconds']),
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . $s['api_key'],
            'Content-Type: application/json',
        ],
    ]);
    $body = curl_exec($ch);
    $err  = curl_error($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $ok = ($err === '' && $code >= 200 && $code < 300);
    ux_mw_log_notification('resend', $ok, "HTTP {$code} " . ($err !== '' ? "curl={$err} " : '') . substr((string) $body, 0, 180));
    return ['ok' => $ok, 'http_code' => $code, 'response' => (string) $body, 'error' => $ok ? null : ($err ?: (string) $body)];
}

function ux_mw_send_via_brevo(array $s, array $mail): array {
    if ($s['api_key'] === '' || $s['from_email'] === '' || empty($s['to'])) {
        ux_mw_log_notification('brevo', false, 'Faltan credenciales Brevo (api_key, from_email o to).');
        return ['ok' => false, 'error' => 'missing_brevo_credentials'];
    }
    $payload = [
        'sender'      => ['name' => $s['from_name'], 'email' => $s['from_email']],
        'to'          => array_map(static fn(string $e): array => ['email' => $e], $s['to']),
        'subject'     => $mail['subject'],
        'htmlContent' => $mail['html'],
        'textContent' => $mail['text'],
    ];
    if (!empty($mail['reply_to'])) {
        $payload['replyTo'] = ['email' => $mail['reply_to']];
    }

    $ch = curl_init('https://api.brevo.com/v3/smtp/email');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => max(3, (int) $s['timeout_seconds']),
        CURLOPT_TIMEOUT        => max(3, (int) $s['timeout_seconds']),
        CURLOPT_HTTPHEADER     => [
            'api-key: ' . $s['api_key'],
            'Content-Type: application/json',
            'Accept: application/json',
        ],
    ]);
    $body = curl_exec($ch);
    $err  = curl_error($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $ok = ($err === '' && $code >= 200 && $code < 300);
    ux_mw_log_notification('brevo', $ok, "HTTP {$code} " . ($err !== '' ? "curl={$err} " : '') . substr((string) $body, 0, 180));
    return ['ok' => $ok, 'http_code' => $code, 'response' => (string) $body, 'error' => $ok ? null : ($err ?: (string) $body)];
}

function ux_mw_send_email_notification(string $kind, array $record, ?array $overrideSettings = null): array {
    $s = $overrideSettings ?? ux_mw_email_settings();
    if (!$s['enabled'] && $overrideSettings === null) {
        return ['ok' => false, 'skipped' => true, 'reason' => 'disabled'];
    }
    if (empty($s['to'])) {
        ux_mw_log_notification('email', false, 'No hay correo destinatario configurado (to).');
        return ['ok' => false, 'skipped' => true, 'reason' => 'missing_recipient'];
    }

    $mail = ux_mw_build_email_payload($kind, $record);

    return match ($s['driver']) {
        'resend' => ux_mw_send_via_resend($s, $mail),
        'brevo'  => ux_mw_send_via_brevo($s, $mail),
        default  => ux_mw_send_via_smtp($s, $mail),
    };
}

/**
 * Despacha notificaciones en tiempo real tras haber enviado la respuesta al navegador.
 * $kind: 'lead' | 'footer' | 'passive'
 */
function ux_mw_dispatch_notifications(string $kind, array $record): void {
    $s = ux_mw_email_settings();
    if (!$s['enabled'] || empty($s['to'])) {
        return;
    }

    $shouldSend = match ($kind) {
        'lead'    => !empty($s['notify_on_leads']),
        'footer'  => !empty($s['notify_on_footer']),
        'passive' => !empty($s['notify_on_passive_events']),
        default   => false,
    };

    if (!$shouldSend) {
        return;
    }

    // Evita que PHP-FPM / LSPHP aborte el envío si el navegador cambia de página inmediatamente
    @ignore_user_abort(true);

    // Libera inmediatamente al visitante bajo LiteSpeed (LSPHP) o PHP-FPM (0 ms de espera percibida)
    if (function_exists('litespeed_finish_request')) {
        @litespeed_finish_request();
    } elseif (function_exists('fastcgi_finish_request')) {
        @fastcgi_finish_request();
    }

    ux_mw_send_email_notification($kind, $record, $s);
}
