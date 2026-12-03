<?php
/**
 * Script CLI para probar el envío real de notificaciones por correo electrónico.
 * Uso: php /var/www/framedev/app/middleware/test_email.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Solo ejecutable desde CLI.');
}

require_once __DIR__ . '/intent_middleware.php';

$s = ux_mw_email_settings();
echo "Estado Email: " . ($s['enabled'] ? 'ACTIVO' : 'INACTIVO') . "\n";
echo "Driver: " . $s['driver'] . "\n";
echo "From: " . ($s['from_email'] !== '' ? $s['from_email'] : $s['smtp_user']) . "\n";
echo "To: " . (!empty($s['to']) ? implode(', ', $s['to']) : '(vacío)') . "\n";
if ($s['driver'] === 'smtp') {
    echo "SMTP: {$s['smtp_host']}:{$s['smtp_port']} ({$s['smtp_encryption']})\n";
}

$res = ux_mw_send_email_notification('lead', [
    'folio'         => 'UX-TEST-' . date('His'),
    'timestamp_utc' => gmdate('c'),
    'contacto_tipo' => 'telefono',
    'telefono_norm' => '5584628220',
    'item_name'     => 'Prueba de notificación por correo en tiempo real · Ukux Ulew',
    'item_qty'      => 1,
    'item_price'    => '$480 MXN',
    'action_label'  => 'Prueba CLI',
    'source_path'   => '/tienda',
], $s);

echo "Resultado: " . json_encode($res, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n";
exit($res['ok'] ? 0 : 1);
