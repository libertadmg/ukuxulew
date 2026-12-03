<?php
ux_header(
    'Hábitos y Rutinas — Coaching Dinacharya | Ukux Ulew',
    'Coaching de hábitos, arquitectura Dinacharya, ritmos circadianos y descanso profundo en pesos mexicanos (MXN) en Ukux Ulew.',
    'servicios-habitos'
);
?>

<section class="hero section-main">
  <div class="container">
    <nav class="breadcrumb" aria-label="Ruta de navegación">
      <a href="<?= htmlspecialchars(ux_url('/')) ?>">Inicio</a> <span>/</span> <a href="<?= htmlspecialchars(ux_url('/servicios')) ?>">Servicios</a> <span>/</span> <span>Hábitos y Rutinas</span>
    </nav>

    <div class="hero-grid">
      <div>
        <span class="eyebrow">Dinacharya &amp; Ritmos Circadianos</span>
        <h1 class="display-title">Hábitos y rutinas que <em>sostienen tu calma cotidiana</em></h1>
        <p class="lead">
          Diseñamos rutinas matutinas, pausas digestivas y rituales de sueño realistas que regulan tu sistema nervioso y encajan con tu vida diaria.
        </p>
        <div class="hero-actions">
          <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Auditor%C3%ADa+de+Rutina+y+Sue%C3%B1o')) ?>" class="btn btn-primary">Diseñar Mi Rutina</a>
          <a href="#ciclo" class="btn btn-outline">Ver Ciclo Dinacharya</a>
        </div>
      </div>

      <div class="hero-media">
        <div class="hero-img-frame landscape">
          <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/habitos-hero.jpg')) ?>" alt="Ritual matinal con diario de lino, taza de té tibio y vela de cera de abeja">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Ciclo Dinacharya -->
<section id="ciclo" class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">01 / Ritmo Circadiano</span>
      <h2 class="section-title">El Ciclo del Día &mdash; <em>Dinacharya</em></h2>
    </div>

    <div class="grid-3">
      <article class="card pillar-card">
        <div class="icon-circle" aria-hidden="true"><svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M12 3v3M5.6 5.6l2.1 2.1M18.4 5.6l-2.1 2.1M3 16h18" /><path d="M7 16a5 5 0 0 1 10 0" /></svg></div>
        <h3>Mañana (06:30–10:00)</h3>
        <p><strong class="text-accent-strong">Despertar el Agni.</strong> Raspado lingual de cobre, agua tibia con jengibre, luz solar natural y 5 minutos de respiración antes del teléfono.</p>
        <a href="<?= htmlspecialchars(ux_url('/tienda/kit-ritual-dinacharya')) ?>" class="link-arrow">Ver Kit Dinacharya <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>
      <article class="card pillar-card">
        <div class="icon-circle" aria-hidden="true"><svg class="icon icon-lg" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4" /><path d="M12 2v2M12 20v2M2 12h2M20 12h2" /></svg></div>
        <h3>Mediodía (12:30–15:00)</h3>
        <p><strong class="text-accent-strong">Nutrición Plena.</strong> Comida principal caliente sin pantallas, masticación consciente y caminata suave de 10 minutos tras comer.</p>
        <a href="<?= htmlspecialchars(ux_url('/nutricion')) ?>" class="link-arrow">Explorar Nutrición <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>
      <article class="card pillar-card">
        <div class="icon-circle" aria-hidden="true"><svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z" /></svg></div>
        <h3>Noche (20:30–22:30)</h3>
        <p><strong class="text-accent-strong">Descanso Profundo.</strong> Cena ligera temprana, apagado digital 60 min antes de dormir, infusión relajante y automasaje tibio de pies.</p>
        <a href="<?= htmlspecialchars(ux_url('/servicios/ayurveda')) ?>" class="link-arrow">Descubrir Ayurveda <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>
    </div>
  </div>
</section>

<!-- Programas de Coaching MXN -->
<section class="section section-main">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">02 / Coaching &amp; Talleres</span>
      <h2 class="section-title">Programas de <em>Hábitos y Rutinas</em></h2>
    </div>

    <div class="grid-3">
      <article class="card plan-card">
        <span class="plan-duration">1 Sesión &bull; 75 min</span>
        <h3>Auditoría de Rutina &amp; Sueño</h3>
        <p class="plan-intro">Evaluación de horarios, calidad de sueño y diseño de micro-ajustes sostenibles.</p>
        <div class="plan-price"><?= ux_mxn(1750) ?> <span>/ sesión</span></div>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Mapa de energía y ritmos circadianos</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Plan de higiene del sueño para 30 días</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Auditor%C3%ADa+de+Rutina+y+Sue%C3%B1o')) ?>" class="btn btn-outline btn-full">Agendar Auditoría</a>
      </article>

      <article class="card plan-card featured">
        <span class="plan-tag">Más elegido</span>
        <span class="plan-duration">3 Semanas &bull; Guiado</span>
        <h3>Programa 21 Días Dinacharya</h3>
        <p class="plan-intro">Acompañamiento progresivo para consolidar mañanas y noches serenas sin rigidez.</p>
        <div class="plan-price"><?= ux_mxn(2650) ?> <span>/ programa</span></div>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Audios guiados de 5 min y bitácora descargable</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>2 sesiones en vivo de resolución de dudas</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Programa+21+D%C3%ADas+Dinacharya')) ?>" class="btn btn-primary btn-full">Inscribirme</a>
      </article>

      <article class="card plan-card">
        <span class="plan-duration">8 Semanas &bull; 1 a 1</span>
        <h3>Mentoring de Salud Integral</h3>
        <p class="plan-intro">Acompañamiento individual para transformar descanso, foco y gestión del estrés.</p>
        <div class="plan-price"><?= ux_mxn(4900) ?> <span>/ proceso</span></div>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>4 sesiones quincenales 1 a 1</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Seguimiento cercano entre sesiones por WhatsApp</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Mentoring+de+Salud+Integral')) ?>" class="btn btn-outline btn-full">Solicitar Mentoring</a>
      </article>
    </div>
  </div>
</section>

<!-- Guía Gratuita -->
<section class="section section-alt">
  <div class="container">
    <article class="card retreat-card retreat-card-flush">
      <div class="retreat-content">
        <span class="eyebrow">Recurso Gratuito</span>
        <h2 class="section-title">Guía de <em>7 Micro-Rituales Matutinos</em></h2>
        <p class="text-secondary mb-md">Cómo empezar el día sin prisa en menos de 15 minutos con gestos sencillos de hidratación tibia, respiración y presencia.</p>
        <div><a href="#guia" class="btn btn-accent" data-download-guide>Descargar Guía Gratuita</a></div>
      </div>
      <div class="retreat-media">
        <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/habitos-guia.jpg')) ?>" alt="Libreta artesanal abierta junto a una taza de té herbal">
      </div>
    </article>
  </div>
</section>

<!-- Cross-linking obligatorio -->
<?php ux_related_block(['kit-ritual-dinacharya', 'guia-editorial-nutricion-estacional'], 'silencio-y-tierra-valle-de-bravo', 'section-main'); ?>

<?php ux_footer('servicios-habitos'); ?>
