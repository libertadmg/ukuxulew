<?php
/**
 * Ukux Ulew — Configuración del Middleware de Captura de Intenciones (Hito de Lanzamiento Temprano)
 *
 * REVERSIBILIDAD:
 * - Para desactivar TODO el middleware de inmediato: cambiar 'enabled' => false.
 * - Para migrar página por página: cambiar la ruta deseada en 'routes' a false.
 * - Para migrar acción por acción: cambiar el scope deseado en 'scopes' a false.
 *
 * Consultar documentación completa en: /HITO-LANZAMIENTO-MIDDLEWARE.md
 */

return [
    // Interruptor maestro global del hito
    'enabled' => false,

    // Rutas internas del middleware
    'confirmation_url' => '/confirmacion',
    'api_endpoint' => '/api/intencion',

    // Registra también cada clic/intención del usuario aunque no complete el envío del teléfono
    'log_passive_events' => true,

    // Almacenamiento en servidor (fuera de /public para privacidad de datos)
    'storage_dir' => dirname(__DIR__) . '/storage',

    // Notificaciones por correo en tiempo real (las credenciales secretas van en app/middleware/secrets.local.php)
    'notifications' => [
        'email' => [
            'enabled'                  => true,                    // Activo: envía alertas en tiempo real a ukux@ulew.mx
            'driver'                   => 'smtp',                  // 'smtp' (Gmail / corporativo), 'resend' o 'brevo'
            'from_email'               => '',                      // Correo remitente (en secrets.local.php)
            'from_name'                => 'Ukux Ulew · Alertas',
            'to'                       => '',                      // Correo(s) donde recibirás las alertas (separados por coma)
            'smtp_host'                => 'smtp.gmail.com',        // Ej. smtp.gmail.com, smtp.zoho.com, smtp.hostinger.com
            'smtp_port'                => 587,                     // 587 (tls) o 465 (ssl)
            'smtp_encryption'          => 'tls',                   // 'tls' o 'ssl'
            'smtp_user'                => '',                      // En secrets.local.php
            'smtp_pass'                => '',                      // En secrets.local.php (Contraseña de aplicación)
            'api_key'                  => '',                      // Solo si usas driver 'resend' o 'brevo'
            'notify_on_leads'          => true,                    // Alertar cada vez que alguien deja celular en modal/contacto/reservar
            'notify_on_footer'         => true,                    // Alertar cada registro en app/storage/registros_footer.json
            'notify_on_passive_events' => false,                   // Cambiar a true si también deseas alerta por cada clic previo
            'timeout_seconds'          => 10,
        ],
    ],

    // Control granular por tipo de interacción / formulario
    'scopes' => [
        'form_reservar'         => true, // /reservar — Formulario unificado de agenda y checkout
        'form_contacto'         => true, // /contacto — Formulario de contacto general
        'form_newsletter'       => true, // Footer global — Suscripción en todas las páginas
        'action_add_cart'       => true, // Botones [data-add-cart] — Tienda, Home, Producto y Cross-linking
        'action_reservar_links' => true, // Enlaces a /reservar — Navbar, Hero, Planes, Programas, Servicios, Retiros, Carrito
        'action_download_guide' => true, // [data-download-guide] — Guía gratuita en /servicios/habitos-rutinas
        'action_whatsapp_cta'   => true, // Enlaces wa.me — Solicitud de dossier, reservas o contacto directo
    ],

    // Control granular por página / ruta (true = middleware activo, false = flujo original restaurado)
    'routes' => [
        '/'                          => true,
        '/nutricion'                 => true,
        '/nutricion/planes'          => true,
        '/nutricion/programas'       => true,
        '/servicios'                 => true,
        '/servicios/ayurveda'        => true,
        '/servicios/yoga'            => true,
        '/servicios/habitos-rutinas' => true,
        '/retiros'                   => true,
        '/retiros/*'                 => true,
        '/tienda'                    => true,
        '/tienda/*'                  => true,
        '/filosofia'                 => true,
        '/quienes-somos'             => true,
        '/contacto'                  => true,
        '/reservar'                  => true,
    ],
];
