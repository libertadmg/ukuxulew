<?php
ux_header(
    'Planes de Alimentación y Consultas 1 a 1 — Ukux Ulew',
    'Consultas 1 a 1 de Nutrición Holística y planes personalizados en pesos mexicanos (MXN) en Ukux Ulew.',
    'nutricion-planes'
);
?>

<section class="section section-main section-pb-sm">
  <div class="container">
    <nav class="breadcrumb" aria-label="Ruta de navegación">
      <a href="<?= htmlspecialchars(ux_url('/')) ?>">Inicio</a> <span>/</span> <a href="<?= htmlspecialchars(ux_url('/nutricion')) ?>">Nutrición</a> <span>/</span> <span>Planes 1 a 1</span>
    </nav>

    <div class="subnav-bar">
      <a href="<?= htmlspecialchars(ux_url('/nutricion')) ?>" class="filter-pill">Resumen Nutrición</a>
      <a href="<?= htmlspecialchars(ux_url('/nutricion/planes')) ?>" class="filter-pill active">Planes 1 a 1</a>
      <a href="<?= htmlspecialchars(ux_url('/nutricion/programas')) ?>" class="filter-pill">Programas Detox &amp; Ayurveda</a>
    </div>

    <div class="section-header section-header-tight">
      <span class="eyebrow">Acompañamiento Individual</span>
      <h1 class="display-title">Planes de Alimentación y <em>Consultas 1 a 1</em></h1>
      <p class="lead">Todas nuestras consultas están disponibles de manera presencial en Roma Norte, CDMX y en línea para cualquier ciudad. Precios en pesos mexicanos (MXN).</p>
    </div>

    <div class="grid-3">
      <article class="card plan-card">
        <span class="plan-duration">Sesión Única &bull; 90 min</span>
        <h3>Consulta Nutricional Inicial</h3>
        <p class="plan-intro">Diagnóstico integral, lectura de analíticas y entrega de tu primer mapa alimentario personalizado.</p>
        <div class="plan-price"><?= ux_mxn(1950) ?> <span>/ evaluación completa</span></div>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Historia clínica integrativa y lectura constitucional</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Guía de alimentación bio-individual y combinaciones</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Recomendación de infusiones, especias y rutinas digestivas</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Dossier editorial digital entregado en 48 h</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Consulta+Nutricional+Inicial')) ?>" class="btn btn-outline btn-full">Reservar Consulta</a>
      </article>

      <article class="card plan-card featured">
        <span class="plan-tag">Más elegido</span>
        <span class="plan-duration">Acompañamiento &bull; 12 Semanas</span>
        <h3>Programa Raíz — 12 Semanas</h3>
        <p class="plan-intro">Transformación sostenida con seguimiento quincenal, recetario de estación y soporte continuo.</p>
        <div class="plan-price"><?= ux_mxn(7800) ?> <span>/ pago único o 3 MSI</span></div>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Sesión inicial de 90 min + 5 sesiones quincenales de seguimiento</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Menús flexibles y recetario con 45 platillos medicinales</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Acompañamiento por WhatsApp entre sesiones</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Protocolo de sueño, hábitos y 10% en Tienda Botánica</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Programa+Ra%C3%ADz+%E2%80%94+12+Semanas')) ?>" class="btn btn-primary btn-full">Reservar Programa Raíz</a>
      </article>

      <article class="card plan-card">
        <span class="plan-duration">Continuidad &bull; 60 min</span>
        <h3>Consulta de Seguimiento</h3>
        <p class="plan-intro">Para pacientes que ya realizaron su evaluación inicial y desean ajustar su alimentación por estación.</p>
        <div class="plan-price"><?= ux_mxn(1650) ?> <span>/ sesión</span></div>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Revisión de evolución digestiva, energía y analíticas</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Actualización de menú de acuerdo a la temporada</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Ajuste de suplementación botánica y adaptógenos</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Consulta+de+Seguimiento+Nutricional')) ?>" class="btn btn-outline btn-full">Agendar Seguimiento</a>
      </article>
    </div>
  </div>
</section>

<!-- FAQ Nutrición -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header section-header-center">
      <span class="eyebrow eyebrow-center">Preguntas Frecuentes</span>
      <h2 class="section-title">Sobre nuestras <em>consultas 1 a 1</em></h2>
    </div>

    <div class="faq-list">
      <div class="faq-item open">
        <button type="button" class="faq-trigger">
          <span>¿Cómo son las consultas en línea vs. presenciales en CDMX?</span>
          <svg class="icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" /></svg>
        </button>
        <div class="faq-panel">Ambas modalidades tienen la misma duración y profundidad clínica. Antes de tu sesión recibirás un cuestionario integrativo y en 48 horas posteriores recibirás tu dossier completo en PDF.</div>
      </div>
      <div class="faq-item">
        <button type="button" class="faq-trigger">
          <span>¿Trabajan con dietas restrictivas o conteo de calorías?</span>
          <svg class="icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" /></svg>
        </button>
        <div class="faq-panel">No. Nos enfocamos en densidad nutricional, salud digestiva, calidad de ingredientes y ritmos de comida para que puedas disfrutar tus alimentos sin culpa.</div>
      </div>
      <div class="faq-item">
        <button type="button" class="faq-trigger">
          <span>¿Puedo facturar o pagar a meses sin intereses?</span>
          <svg class="icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" /></svg>
        </button>
        <div class="faq-panel">Sí, emitimos factura fiscal en México y el Programa Raíz de 12 Semanas cuenta con opción a 3 meses sin intereses con tarjetas participantes.</div>
      </div>
    </div>
  </div>
</section>

<!-- Cross-linking obligatorio -->
<?php ux_related_block(['guia-editorial-nutricion-estacional', 'infusion-digestiva-agni'], 'silencio-y-tierra-valle-de-bravo', 'section-main'); ?>

<?php ux_footer('nutricion-planes'); ?>
