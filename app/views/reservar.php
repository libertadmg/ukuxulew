<?php
ux_header(
    'Agendar Sesión & Checkout — Ukux Ulew',
    'Agenda tu sesión de Bienestar Integral, Ayurveda, Yoga, Retiros o finaliza tu pedido de la Tienda Botánica Ukux Ulew en MXN.',
    'reservar'
);
$preselected = trim($_GET['servicio'] ?? '');
$legacyAliases = [
    'Consulta Nutricional Inicial' => 'Sesión Inicial de Bienestar Integral',
    'Consulta de Seguimiento Nutricional' => 'Sesión de Seguimiento en Bienestar',
    'Consulta Constitucional Ayurvédica' => 'Sesión Constitucional Ayurvédica',
];
if (isset($legacyAliases[$preselected])) {
    $preselected = $legacyAliases[$preselected];
}
$modo = $_GET['modo'] ?? 'sesion';
$serviceOptions = [
    'Sesión Inicial de Bienestar Integral' => 'Sesión Inicial de Bienestar Integral (90 min · $1,950 MXN)',
    'Programa Raíz — 12 Semanas' => 'Programa Raíz — 12 Semanas ($7,800 MXN)',
    'Sesión de Seguimiento en Bienestar' => 'Sesión de Seguimiento en Bienestar ($1,650 MXN)',
    'Detox Ayurvédico Kitchari 14 Días' => 'Detox Ayurvédico Kitchari — 14 Días ($2,950 MXN)',
    'Reinicio Digestivo 6 Semanas' => 'Reinicio Digestivo & Microbiota — 6 Semanas ($4,800 MXN)',
    'Nutrición y Equilibrio Hormonal' => 'Nutrición & Equilibrio Hormonal — 8 Semanas ($5,600 MXN)',
    'Sesión Constitucional Ayurvédica' => 'Sesión Constitucional Ayurvédica ($2,100 MXN)',
    'Masaje Abhyanga y Shirodhara' => 'Masaje Abhyanga & Shirodhara ($1,850 MXN)',
    'Protocolo Estacional Ritucharya' => 'Protocolo Estacional Ritucharya ($3,400 MXN)',
    'Clase de Prueba de Yoga' => 'Clase de Prueba de Yoga ($380 MXN)',
    'Membresía Ukux Ilimitada' => 'Membresía Ukux Ilimitada ($1,850 MXN/mes)',
    'Bono 8 Clases de Yoga' => 'Bono 8 Clases de Yoga ($2,600 MXN)',
    'Auditoría de Rutina y Sueño' => 'Auditoría de Rutina & Sueño ($1,750 MXN)',
    'Programa 21 Días Dinacharya' => 'Programa 21 Días Dinacharya ($2,650 MXN)',
    'Mentoring de Salud Integral' => 'Mentoring de Salud Integral ($4,900 MXN)',
    'Silencio & Tierra — Valle de Bravo' => 'Retiro Silencio & Tierra — Valle de Bravo (Desde $19,400 MXN)',
    'Agua & Raíz — Sierra Norte, Oaxaca' => 'Retiro Agua & Raíz — Oaxaca (Desde $20,900 MXN)',
    'Solsticio de Calma — Tepoztlán' => 'Retiro Solsticio de Calma — Tepoztlán (Desde $18,600 MXN)',
    'Ocaso & Mar — Pie de la Cuesta, Acapulco' => 'Retiro Ocaso & Mar — Pie de la Cuesta, Acapulco (Desde $18,900 MXN)',
    'Bosque & Niebla — Ruta de la Montaña, Hidalgo' => 'Retiro Bosque & Niebla — Ruta de la Montaña, Hidalgo (Desde $18,200 MXN)',
    'Río & Selva — Tlapacoyan, Veracruz' => 'Retiro Río & Selva — Tlapacoyan, Veracruz (Desde $19,500 MXN)',
    'Solo Pedido de Tienda Botánica' => 'Finalizar únicamente pedido del carrito de tienda',
];
if ($modo === 'pedido' && $preselected === '') {
    $preselected = 'Solo Pedido de Tienda Botánica';
}
?>

<section class="section section-main">
  <div class="container">
    <nav class="breadcrumb" aria-label="Ruta de navegación">
      <a href="<?= htmlspecialchars(ux_url('/')) ?>">Inicio</a> <span>/</span> <span>Reservar &amp; Checkout</span>
    </nav>

    <div class="section-header section-header-tight">
      <span class="eyebrow">Agenda &amp; Checkout Unificado &bull; MXN</span>
      <h1 class="display-title">Agenda tu sesión o <em>finaliza tu pedido</em></h1>
      <p class="lead">Un solo espacio sereno para reservar sesiones, programas, retiros y confirmar los productos de tu carrito botánico en pesos mexicanos (MXN).</p>
    </div>

    <div class="contact-grid">
      <!-- Formulario Unificado -->
      <div class="card contact-form-card">
        <?php if (function_exists('ux_mw_scope_enabled') && ux_mw_scope_enabled('form_reservar', '/reservar')):
          $mwItemLabel = $preselected !== '' ? ($serviceOptions[$preselected] ?? $preselected) : 'Sesión, Retiro o Pedido Ukux Ulew';
          ux_mw_render_phone_capture_form([
              'heading'      => 'Déjanos tu teléfono celular para agendar o pedir',
              'intro'        => 'Por el momento estamos atendiendo todas las reservas y pedidos de forma directa y personalizada. Solo compártenos tu celular y uno de nuestros representantes se pondrá en contacto contigo.',
              'button_label' => 'Solicitar contacto de un representante',
              'intent_type'  => $modo === 'pedido' ? 'pedido_tienda' : 'reserva',
              'scope'        => 'form_reservar',
              'item_name'    => $mwItemLabel,
              'source_path'  => ux_mw_normalize_source_path($_SERVER['REQUEST_URI'] ?? '/reservar'),
              'action_label' => 'Formulario /reservar',
              'show_context' => true,
          ]);
        else: ?>
        <h2 class="form-heading">Datos de tu reserva o pedido</h2>
        <p class="plan-intro">Recibirás confirmación inmediata por correo y WhatsApp con opciones de pago (tarjeta, transferencia SPEI o 3 MSI).</p>

        <div id="reserve-feedback" class="card reserve-feedback"></div>

        <form id="unified-reserve-form" class="form-grid">
          <div class="form-row-2">
            <div class="form-field">
              <label for="r-nombre">Nombre completo</label>
              <input id="r-nombre" name="nombre" type="text" placeholder="Ej. Elena Vargas" required>
            </div>
            <div class="form-field">
              <label for="r-tel">Teléfono / WhatsApp</label>
              <input id="r-tel" name="telefono" type="tel" placeholder="+52 55 0000 0000" required>
            </div>
          </div>

          <div class="form-field">
            <label for="r-email">Correo electrónico</label>
            <input id="r-email" name="email" type="email" placeholder="tu@correo.com" required>
          </div>

          <div class="form-field">
            <label for="r-tipo">Servicio, retiro o pedido</label>
            <select id="r-tipo" name="tipo">
              <?php foreach ($serviceOptions as $val => $label): ?>
              <option value="<?= htmlspecialchars($val) ?>" <?= $preselected === $val ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-row-2">
            <div class="form-field">
              <label for="r-modalidad">Modalidad</label>
              <select id="r-modalidad" name="modalidad">
                <option value="Online (videollamada)">Online (videollamada)</option>
                <option value="Presencial — Roma Norte, CDMX">Presencial — Roma Norte, CDMX</option>
                <option value="Envío a domicilio en México">Envío a domicilio en México</option>
              </select>
            </div>
            <div class="form-field">
              <label for="r-fecha">Fecha preferida</label>
              <input id="r-fecha" name="fecha" type="date">
            </div>
          </div>

          <div class="form-field">
            <label for="r-notas">Comentarios, dirección de envío o motivo de tu encuentro</label>
            <textarea id="r-notas" name="notas" placeholder="Comparte tu horario ideal, dirección si llevas productos o lo que deseas trabajar..."></textarea>
          </div>

          <button type="submit" class="btn btn-primary btn-full">Confirmar Solicitud en MXN</button>
        </form>
        <?php endif; ?>
      </div>

      <!-- Resumen del Carrito en Vivo -->
      <div class="contact-info-stack">
        <div class="card info-box-lg">
          <span class="eyebrow">Resumen de Tienda</span>
          <h3 class="mb-sm">Tu Carrito Botánico</h3>
          <div data-cart-list class="cart-items cart-items-compact"></div>
          <div class="cart-summary cart-summary-flush">
            <div class="summary-row"><span class="text-secondary">Subtotal</span><strong data-cart-subtotal>$0 MXN</strong></div>
            <div class="summary-row"><span class="text-secondary">Envío (cortesía desde $1,500 MXN)</span><span data-cart-shipping>Cortesía</span></div>
            <div class="summary-row summary-total"><span>Total productos</span><span data-cart-total>$0 MXN</span></div>
          </div>
          <a href="<?= htmlspecialchars(ux_url('/tienda')) ?>" class="link-arrow mt-xs">Seguir explorando la tienda <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
        </div>

        <div class="card contact-info-card">
          <div class="contact-row">
            <svg class="icon" viewBox="0 0 24 24"><path d="M12 3l8 4v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z" /></svg>
            <div><strong>Pagos seguros en México</strong><span>Aceptamos tarjeta de crédito/débito, SPEI, 3 MSI y facturación CFDI.</span></div>
          </div>
          <div class="contact-row">
            <svg class="icon" viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 8.5 8.5 0 0 1-3.8-.9L3 20.5l1.5-4.9A8.4 8.4 0 1 1 21 11.5z" /></svg>
            <div><strong>¿Prefieres reservar por WhatsApp?</strong><span><a href="<?= UX_BRAND['whatsapp'] ?>" target="_blank" rel="noopener" class="text-link-primary">Escríbenos al <?= UX_BRAND['phone'] ?></a></span></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php ux_footer('reservar'); ?>
