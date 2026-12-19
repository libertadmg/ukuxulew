<?php
ux_header(
    'Sabiduría Ayurvédica Aplicada a la Vida Diaria — Ukux Ulew',
    'Introducción clara al Ayurveda como herramienta de autoconocimiento cotidiano: Prakriti, Vikriti, los tres Doshas y el cuidado con elementos vivos.',
    'ayurveda'
);
?>

<!-- 1. Hero del Pilar Sabiduría Ayurvédica -->
<section class="hero section-main">
  <div class="container">
    <?php ux_breadcrumbs([['label' => 'Inicio', 'url' => '/'], ['label' => 'Ayurveda']]); ?>
    <div class="hero-grid">
      <div>
        <span class="eyebrow">Pilar 03 &bull; Sabiduría Ayurvédica</span>
        <h1 class="display-title">Ayurveda: el arte cotidiano del <em>equilibrio elemental</em></h1>
        <p class="lead">
          El Ayurveda (<em>Ayur</em>: vida; <em>Veda</em>: conocimiento) es un sistema tradicional originario de la India que entiende la salud como un diálogo dinámico entre tu organismo, tus emociones, la estación del año y la forma en que digieres el mundo.
        </p>
        <div class="hero-actions">
          <a href="<?= htmlspecialchars(ux_url('/ayurveda/doshas')) ?>" class="btn btn-primary">Explorar los Tres Doshas</a>
          <a href="<?= htmlspecialchars(ux_url('/ayurveda/miel-y-medicina-viva')) ?>" class="btn btn-outline">La Miel y Elementos Vivos</a>
        </div>
      </div>

      <div class="hero-media">
        <div class="hero-img-frame landscape">
          <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/ayurveda-hero.jpg')) ?>" alt="Especias ayurvédicas, mortero de piedra, aceites en vidrio ámbar y flores secas">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 2. Conceptos fundamentales: Prakriti y Vikriti -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Fundamentos</span>
      <h2 class="section-title">Tu naturaleza base y tu <em>momento actual</em></h2>
      <p class="lead">Lejos de encasillar a las personas en etiquetas fijas, el Ayurveda distingue dos lecturas complementarias:</p>
    </div>

    <div class="grid-2">
      <article class="card pillar-card">
        <span class="tag-soft">Prakruti &bull; Constitución Base</span>
        <h3>Tu punto de equilibrio propio</h3>
        <p>Es la combinación particular de cualidades (movimiento, transformación y estructura) con la que naciste y en la que tu cuerpo funciona con mayor naturalidad y vitalidad.</p>
      </article>

      <article class="card pillar-card">
        <span class="tag-soft">Vikruti &bull; Estado Actual</span>
        <h3>Lo que hoy pide atención</h3>
        <p>Es el desequilibrio temporal provocado por el clima, el estrés, la falta de descanso o la alimentación. En el prontuario nos enfocamos en leer el <em>Vikriti</em> para hacer ajustes simples y amables.</p>
      </article>
    </div>
  </div>
</section>

<!-- 3. Guías del Pilar Ayurveda -->
<section class="section section-main">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Guías de Consulta</span>
      <h2 class="section-title">Profundiza en la <em>práctica ayurvédica</em></h2>
    </div>

    <div class="grid-2">
      <article class="card card-interactive pillar-card">
        <span class="tag-soft">10 min de lectura</span>
        <h3>Guía de los Tres Doshas: Vata, Pitta y Kapha</h3>
        <p>Cualidades elementales, señales de equilibrio y desequilibrio, tabla comparativa y orientaciones prácticas de alimentación y descanso.</p>
        <a href="<?= htmlspecialchars(ux_url('/ayurveda/doshas')) ?>" class="link-arrow">Leer guía de los Doshas <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>

      <article class="card card-interactive pillar-card">
        <span class="tag-soft">7 min de lectura</span>
        <h3>La Miel y los Elementos Vivos</h3>
        <p>Usos tradicionales de la miel cruda sin refinar, el concepto de <em>Anupana</em> (vehículo), el <em>ghee</em> y los aceites vegetales puros en el cuidado diario.</p>
        <a href="<?= htmlspecialchars(ux_url('/ayurveda/miel-y-medicina-viva')) ?>" class="link-arrow">Leer guía de elementos vivos <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>
    </div>

    <div class="ux-reading-container mt-md">
      <?php ux_health_disclaimer('short'); ?>
    </div>
  </div>
</section>

<?php ux_related_guides(['habitos-cotidianos', 'fuego-digestivo-y-microbiota', 'alimentacion-estacional'], 'section-alt'); ?>

<?php ux_footer('ayurveda'); ?>
