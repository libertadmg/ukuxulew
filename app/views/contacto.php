<?php
ux_header(
    'Contacto — Ukux Ulew',
    'Contacto, WhatsApp directo, ubicación en Roma Norte CDMX y preguntas frecuentes de Ukux Ulew.',
    'contacto'
);
?>

<section class="section section-main">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Conversemos</span>
      <h1 class="display-title">Estamos aquí para <em>escuchar tu proceso</em></h1>
      <p class="lead">Escríbenos para consultas presenciales en Ciudad de México, sesiones en línea, plazas de retiros o soporte sobre tus pedidos en nuestra tienda botánica.</p>
    </div>

    <div class="contact-grid">
      <div class="card contact-form-card">
        <?php if (function_exists('ux_mw_scope_enabled') && ux_mw_scope_enabled('form_contacto', '/contacto')):
          ux_mw_render_phone_capture_form([
              'heading'      => 'Déjanos tu teléfono celular',
              'intro'        => 'Compártenos tu número celular y uno de nuestros representantes se pondrá en contacto contigo para resolver tus dudas sobre consultas, retiros o pedidos.',
              'button_label' => 'Solicitar llamada o WhatsApp',
              'intent_type'  => 'contacto',
              'scope'        => 'form_contacto',
              'item_name'    => 'Contacto general Ukux Ulew',
              'source_path'  => '/contacto',
              'action_label' => 'Formulario /contacto',
              'show_context' => false,
          ]);
        else: ?>
        <h2 class="form-heading">Envíanos un mensaje</h2>
        <p class="plan-intro">Te respondemos personalmente en menos de 24 horas hábiles.</p>

        <form id="contact-form" class="form-grid">
          <div class="form-field">
            <label for="c-nombre">Nombre completo</label>
            <input id="c-nombre" name="nombre" type="text" placeholder="Ej. Sofía Del Valle" required>
          </div>
          <div class="form-field">
            <label for="c-email">Correo electrónico</label>
            <input id="c-email" name="email" type="email" placeholder="tu@correo.com" required>
          </div>
          <div class="form-field">
            <label for="c-motivo">Motivo de consulta</label>
            <select id="c-motivo" name="motivo">
              <option value="Nutrición Holística / Planes 1 a 1">Nutrición Holística / Planes 1 a 1</option>
              <option value="Ayurveda / Yoga / Hábitos">Ayurveda / Yoga / Hábitos</option>
              <option value="Retiros Presenciales">Retiros Presenciales</option>
              <option value="Pedidos de Tienda Botánica">Pedidos de Tienda Botánica</option>
              <option value="Prensa y Colaboraciones">Prensa y Colaboraciones</option>
            </select>
          </div>
          <div class="form-field">
            <label for="c-mensaje">Mensaje</label>
            <textarea id="c-mensaje" name="mensaje" rows="5" placeholder="Cuéntanos en qué podemos acompañarte..." required></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-full">Enviar Mensaje</button>
        </form>
        <?php endif; ?>
      </div>

      <div class="contact-info-stack">
        <div class="card contact-info-card">
          <div class="contact-row">
            <svg class="icon" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2" /><path d="M3 7l9 6 9-6" /></svg>
            <div><strong>Correo Electrónico</strong><span><?= UX_BRAND['email'] ?></span></div>
          </div>
          <div class="contact-row">
            <svg class="icon" viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 8.5 8.5 0 0 1-3.8-.9L3 20.5l1.5-4.9A8.4 8.4 0 1 1 21 11.5z" /></svg>
            <div>
              <strong>WhatsApp Directo</strong>
              <span><a href="<?= UX_BRAND['whatsapp'] ?>" target="_blank" rel="noopener" class="text-link-primary"><?= UX_BRAND['phone'] ?> — Abrir chat</a></span>
            </div>
          </div>
          <div class="contact-row">
            <svg class="icon" viewBox="0 0 24 24"><path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10z" /><circle cx="12" cy="11" r="2" /></svg>
            <div><strong>Ubicación</strong><span><?= UX_BRAND['address'] ?></span></div>
          </div>
          <div class="contact-row">
            <svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
            <div><strong>Horario</strong><span><?= UX_BRAND['hours'] ?></span></div>
          </div>
        </div>

        <div class="hero-img-frame landscape">
          <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/contacto-recepcion.jpg')) ?>" alt="Recepción de la Casa-Estudio Ukux Ulew en Roma Norte, CDMX">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Preguntas Frecuentes + Información Legal -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header section-header-center">
      <span class="eyebrow eyebrow-center">Preguntas Frecuentes</span>
      <h2 class="section-title">Dudas sobre <em>reservas, envíos y citas</em></h2>
    </div>

    <div class="faq-list">
      <div class="faq-item open" id="envios">
        <button type="button" class="faq-trigger">
          <span>¿Cómo funcionan los envíos de la tienda en México?</span>
          <svg class="icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" /></svg>
        </button>
        <div class="faq-panel">Enviamos a toda la República Mexicana en 2 a 4 días hábiles con embalaje libre de plástico. El costo estándar es de $145 MXN y es cortesía en pedidos desde $1,500 MXN.</div>
      </div>
      <div class="faq-item" id="terminos">
        <button type="button" class="faq-trigger">
          <span>¿Cuál es la política de cambios o reprogramación de citas?</span>
          <svg class="icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" /></svg>
        </button>
        <div class="faq-panel">Puedes cambiar la fecha u hora de cualquier consulta individual o clase de yoga sin cargo avisándonos por WhatsApp o correo con al menos 24 horas de anticipación.</div>
      </div>
      <div class="faq-item" id="privacidad">
        <button type="button" class="faq-trigger">
          <span>¿Cómo protegen mis datos clínicos y personales?</span>
          <svg class="icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" /></svg>
        </button>
        <div class="faq-panel">Toda la información compartida en formularios y expedientes nutricionales es estrictamente confidencial y se trata conforme a la Ley Federal de Protección de Datos Personales en México.</div>
      </div>
    </div>
  </div>
</section>

<?php ux_footer('contacto'); ?>
