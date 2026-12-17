<?php
ux_header(
    'Salud Integral: Equilibrio Cotidiano — Ukux Ulew',
    'Panorama del bienestar cuerpo-mente en el prontuario de Ukux Ulew: ritmos circadianos, descanso reparador, sistema nervioso y hábitos sostenibles.',
    'salud'
);
?>

<!-- 1. Hero del Pilar Salud Integral -->
<section class="hero section-main">
  <div class="container">
    <?php ux_breadcrumbs([['label' => 'Inicio', 'url' => '/'], ['label' => 'Salud Integral']]); ?>
    <div class="hero-grid">
      <div>
        <span class="eyebrow">Pilar 01 &bull; Salud Integral</span>
        <h1 class="display-title">Equilibrio cotidiano desde la <em>escucha corporal</em></h1>
        <p class="lead">
          La salud diaria no se construye con exigencias extremas, sino observando los ritmos biológicos que sostienen tu energía: la luz que recibes, la calidad de tu descanso, la respuesta de tu sistema nervioso ante el estrés y la constancia amable de tus hábitos.
        </p>
        <div class="hero-actions">
          <a href="#guias-salud" class="btn btn-primary">Explorar Guías de Salud</a>
          <a href="<?= htmlspecialchars(ux_url('/bienestar')) ?>" class="btn btn-outline">Movimiento y Calma</a>
        </div>
      </div>

      <div class="hero-media">
        <div class="hero-img-frame landscape">
          <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/habitos-hero.jpg')) ?>" alt="Diario de lino, taza de té herbal tibio y vela de cera de abeja en un espacio sereno">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 2. Las 3 Guías del Pilar Salud -->
<section id="guias-salud" class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Guías de Consulta</span>
      <h2 class="section-title">Tres ejes para tu <em>cuidado diario</em></h2>
      <p class="lead">Cada guía integra nociones de fisiología contemporánea y saberes tradicionales con pasos concretos aplicables en casa.</p>
    </div>

    <div class="grid-3">
      <article class="card card-interactive pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M12 3v3M5.6 5.6l2.1 2.1M18.4 5.6l-2.1 2.1M3 16h18" /><path d="M7 16a5 5 0 0 1 10 0" /></svg>
        </div>
        <span class="tag-soft">8 min de lectura</span>
        <h3>Ritmo Circadiano y Descanso</h3>
        <p>Cómo sincronizar tu reloj biológico con la luz matutina, preparar la transición nocturna y cuidar la arquitectura del sueño.</p>
        <a href="<?= htmlspecialchars(ux_url('/salud/ritmo-circadiano-y-descanso')) ?>" class="link-arrow">Leer guía completa <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>

      <article class="card card-interactive pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M12 21s-7-4.5-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 11c0 5.5-7 10-7 10z" /></svg>
        </div>
        <span class="tag-soft">7 min de lectura</span>
        <h3>Sistema Nervioso y Calma</h3>
        <p>Señales tempranas de sobrecarga, el papel del tono vagal y pausas somáticas breves para salir del estado de alerta constante.</p>
        <a href="<?= htmlspecialchars(ux_url('/salud/sistema-nervioso-y-estres')) ?>" class="link-arrow">Leer guía completa <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>

      <article class="card card-interactive pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
        </div>
        <span class="tag-soft">8 min de lectura</span>
        <h3>Hábitos Sostenibles (Dinacharya)</h3>
        <p>Rutinas realistas de mañana, mediodía y noche basadas en el ritmo ayurvédico, adaptadas a jornadas laborales modernas.</p>
        <a href="<?= htmlspecialchars(ux_url('/salud/habitos-cotidianos')) ?>" class="link-arrow">Leer guía completa <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>
    </div>
  </div>
</section>

<!-- 3. Principios transversales de prevención -->
<section class="section section-main">
  <div class="container">
    <div class="ux-reading-container">
      <span class="eyebrow">Criterio Preventivo</span>
      <h2 class="section-title">Observar antes de <em>corregir</em></h2>
      <div class="ux-reading-prose">
        <p>
          Tanto la medicina preventiva moderna como el Ayurveda coinciden en un punto esencial: el cuerpo envía señales sutiles mucho antes de que aparezca un malestar persistente. Cambios en la calidad del sueño, digestión pesada, irritabilidad vespertina o fatiga al despertar son datos valiosos para ajustar el ritmo diario.
        </p>
        <aside class="ux-callout ux-callout--practice">
          <h3 class="ux-callout-title">Tres preguntas semanales de escucha corporal</h3>
          <ul>
            <li><strong>Descanso:</strong> ¿Despierto con sensación de recuperación o necesito estimulantes inmediatos para arrancar?</li>
            <li><strong>Digestión:</strong> ¿Siento ligereza y claridad después de comer o pesadez y somnolencia?</li>
            <li><strong>Tensión:</strong> ¿En qué momento del día noto mandíbula apretada, hombros elevados o respiración corta?</li>
          </ul>
        </aside>
        <?php ux_health_disclaimer('short'); ?>
      </div>
    </div>
  </div>
</section>

<?php ux_related_guides(['nutricion', 'bienestar', 'ayurveda'], 'section-alt'); ?>

<?php ux_footer('salud'); ?>
