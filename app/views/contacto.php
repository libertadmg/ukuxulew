<?php
ux_header(
    'Contacto y Comunidad — Ukux Ulew',
    'Canales editoriales de Ukux Ulew para dudas generales, sugerencias de temas para el prontuario y aviso de privacidad.',
    'contacto'
);
?>

<section class="section section-main">
  <div class="container">
    <?php ux_breadcrumbs([
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Contacto y Comunidad'],
    ]); ?>

    <div class="section-header">
      <span class="eyebrow">Comunidad Editorial</span>
      <h1 class="display-title">Conversemos sobre el <em>Prontuario</em></h1>
      <p class="lead">
        ¿Tienes una duda general sobre alguna guía, quieres sugerir una nueva ficha botánica o compartir un aporte editorial? Este espacio es un canal informativo abierto para la comunidad lectora.
      </p>
    </div>

    <div class="contact-grid">
      <div class="card contact-form-card">
        <h2 class="form-heading">Envíanos un mensaje editorial</h2>
        <p class="plan-intro">Leemos cada mensaje con atención. Este formulario es únicamente para consultas informativas y sugerencias de contenido.</p>

        <form id="contact-form" class="form-grid">
          <div class="form-field">
            <label for="c-nombre">Nombre</label>
            <input id="c-nombre" name="nombre" type="text" placeholder="Ej. Sofía Del Valle" required>
          </div>
          <div class="form-field">
            <label for="c-email">Correo electrónico</label>
            <input id="c-email" name="email" type="email" placeholder="tu@correo.com" required>
          </div>
          <div class="form-field">
            <label for="c-motivo">Asunto</label>
            <select id="c-motivo" name="motivo">
              <option value="Sugerencia de tema para el prontuario">Sugerencia de tema para el prontuario</option>
              <option value="Duda sobre una guía o ficha botánica">Duda sobre una guía o ficha botánica</option>
              <option value="Corrección o aporte editorial">Corrección o aporte editorial</option>
              <option value="Comunidad y colaboraciones">Comunidad y colaboraciones</option>
            </select>
          </div>
          <div class="form-field">
            <label for="c-mensaje">Mensaje</label>
            <textarea id="c-mensaje" name="mensaje" rows="5" placeholder="Cuéntanos qué tema te gustaría explorar o qué duda tienes..." required></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-full">Enviar Mensaje</button>
        </form>
      </div>

      <div class="contact-info-stack">
        <div class="card contact-info-card">
          <div class="contact-row">
            <svg class="icon" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2" /><path d="M3 7l9 6 9-6" /></svg>
            <div>
              <strong>Correo Editorial</strong>
              <span><a href="mailto:<?= htmlspecialchars(UX_BRAND['email']) ?>" class="text-link-primary"><?= htmlspecialchars(UX_BRAND['email']) ?></a></span>
            </div>
          </div>
          <div class="contact-row">
            <svg class="icon" viewBox="0 0 24 24"><path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10z" /><circle cx="12" cy="11" r="2" /></svg>
            <div><strong>Referencia</strong><span><?= htmlspecialchars(UX_BRAND['address']) ?></span></div>
          </div>
          <div class="contact-row">
            <svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
            <div><strong>Lectura de mensajes</strong><span><?= htmlspecialchars(UX_BRAND['hours']) ?></span></div>
          </div>
        </div>

        <div class="hero-img-frame landscape">
          <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/contacto-recepcion.jpg')) ?>" alt="Mesa de lectura y archivo editorial de Ukux Ulew">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Aviso de Privacidad y Uso Informativo del Sitio -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header section-header-center">
      <span class="eyebrow eyebrow-center">Transparencia y Privacidad</span>
      <h2 class="section-title">Uso informativo y <em>aviso de privacidad</em></h2>
    </div>

    <div class="faq-list">
      <div class="faq-item open" id="uso-informativo">
        <button type="button" class="faq-trigger">
          <span>¿Cuál es el alcance educativo e informativo de Ukux Ulew?</span>
          <svg class="icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" /></svg>
        </button>
        <div class="faq-panel"><?= htmlspecialchars(UX_EDITORIAL_DISCLAIMER['full']) ?></div>
      </div>
      <div class="faq-item" id="privacidad">
        <button type="button" class="faq-trigger">
          <span>Aviso de Privacidad y manejo de datos en el sitio</span>
          <svg class="icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" /></svg>
        </button>
        <div class="faq-panel">Ukux Ulew no recopila expedientes médicos ni procesa pagos en este sitio. Los datos de contacto que compartas voluntariamente por correo o mediante el formulario editorial se utilizan exclusivamente para responder a tu mensaje o valorar tu sugerencia de contenido, conforme a la Ley Federal de Protección de Datos Personales en Posesión de los Particulares en México.</div>
      </div>
      <div class="faq-item" id="sugerencias">
        <button type="button" class="faq-trigger">
          <span>¿Cómo puedo proponer una planta o tema nuevo para el prontuario?</span>
          <svg class="icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" /></svg>
        </button>
        <div class="faq-panel">Puedes escribirnos seleccionando «Sugerencia de tema para el prontuario» o enviando un correo a <?= htmlspecialchars(UX_BRAND['email']) ?>. Nuestro equipo editorial prioriza temas de interés cotidiano, prácticas seguras en casa y conceptos clave del glosario.</div>
      </div>
    </div>
  </div>
</section>

<?php
ux_related_guides(['filosofia', 'salud', 'ayurveda'], 'section-main');
ux_footer('contacto');
