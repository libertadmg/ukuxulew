<?php
ux_header(
    'Servicios Holísticos — Ukux Ulew',
    'Hub general de servicios de Ukux Ulew: Nutrición Holística, Ayurveda, Yoga Consciente y Coaching de Hábitos y Rutinas.',
    'servicios'
);
?>

<section class="section section-main section-pb-sm">
  <div class="container">
    <nav class="breadcrumb" aria-label="Ruta de navegación">
      <a href="<?= htmlspecialchars(ux_url('/')) ?>">Inicio</a> <span>/</span> <span>Servicios</span>
    </nav>

    <div class="section-header">
      <span class="eyebrow">Salud Integral &bull; Ukux Ulew</span>
      <h1 class="display-title">Acompañamiento integral para <em>cuerpo, mente y rutina</em></h1>
      <p class="lead">Explora nuestras cuatro áreas clínicas y contemplativas. Cada servicio se adapta a tu momento vital, disponible presencialmente en CDMX y online.</p>
    </div>

    <div class="grid-2 grid-align-stretch">
      <article class="card card-interactive product-card">
        <a href="<?= htmlspecialchars(ux_url('/nutricion')) ?>" class="product-media">
          <span class="badge badge-accent">Pilar Principal</span>
          <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/hero-nutricion.jpg')) ?>" alt="Nutrición Holística Ukux Ulew">
        </a>
        <div class="product-body">
          <div class="product-cat">Alimentación &amp; Microbiota</div>
          <h2 class="product-title"><a href="<?= htmlspecialchars(ux_url('/nutricion')) ?>">Nutrición Holística</a></h2>
          <p class="product-desc">Consultas 1 a 1 bio-individuales, Programa Raíz de 12 semanas y protocolos de reinicio digestivo y detox ayurvédico.</p>
          <div class="product-footer">
            <span class="product-price">Desde <?= ux_mxn(1950) ?></span>
            <a href="<?= htmlspecialchars(ux_url('/nutricion')) ?>" class="btn btn-primary btn-sm">Explorar Nutrición</a>
          </div>
        </div>
      </article>

      <article class="card card-interactive product-card">
        <a href="<?= htmlspecialchars(ux_url('/servicios/ayurveda')) ?>" class="product-media">
          <span class="badge">Medicina Ancestral</span>
          <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/ayurveda-hero.jpg')) ?>" alt="Ayurveda Ukux Ulew">
        </a>
        <div class="product-body">
          <div class="product-cat">Doshas &amp; Terapias</div>
          <h2 class="product-title"><a href="<?= htmlspecialchars(ux_url('/servicios/ayurveda')) ?>">Ayurveda</a></h2>
          <p class="product-desc">Lectura constitucional (Vata, Pitta, Kapha), masaje Abhyanga &amp; Shirodhara y protocolos estacionales Ritucharya.</p>
          <div class="product-footer">
            <span class="product-price">Desde <?= ux_mxn(1850) ?></span>
            <a href="<?= htmlspecialchars(ux_url('/servicios/ayurveda')) ?>" class="btn btn-primary btn-sm">Ver Ayurveda</a>
          </div>
        </div>
      </article>

      <article class="card card-interactive product-card">
        <a href="<?= htmlspecialchars(ux_url('/servicios/yoga')) ?>" class="product-media">
          <span class="badge">Presencial &amp; Online</span>
          <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/yoga-hero.jpg')) ?>" alt="Yoga Consciente Ukux Ulew">
        </a>
        <div class="product-body">
          <div class="product-cat">Movimiento &amp; Pranayama</div>
          <h2 class="product-title"><a href="<?= htmlspecialchars(ux_url('/servicios/yoga')) ?>">Yoga Consciente</a></h2>
          <p class="product-desc">Clases en grupos reducidos de Hatha Orgánico, Yin restaurativo, respiración guiada y yoga terapéutico 1 a 1.</p>
          <div class="product-footer">
            <span class="product-price">Desde <?= ux_mxn(380) ?></span>
            <a href="<?= htmlspecialchars(ux_url('/servicios/yoga')) ?>" class="btn btn-primary btn-sm">Ver Yoga</a>
          </div>
        </div>
      </article>

      <article class="card card-interactive product-card">
        <a href="<?= htmlspecialchars(ux_url('/servicios/habitos-rutinas')) ?>" class="product-media">
          <span class="badge">Dinacharya</span>
          <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/habitos-hero.jpg')) ?>" alt="Hábitos y Rutinas Ukux Ulew">
        </a>
        <div class="product-body">
          <div class="product-cat">Coaching &amp; Sueño</div>
          <h2 class="product-title"><a href="<?= htmlspecialchars(ux_url('/servicios/habitos-rutinas')) ?>">Hábitos y Rutinas</a></h2>
          <p class="product-desc">Auditoría de ritmos circadianos, programa de 21 días Dinacharya realista y mentoring de salud integral.</p>
          <div class="product-footer">
            <span class="product-price">Desde <?= ux_mxn(1750) ?></span>
            <a href="<?= htmlspecialchars(ux_url('/servicios/habitos-rutinas')) ?>" class="btn btn-primary btn-sm">Ver Hábitos</a>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- Cross-linking obligatorio -->
<?php ux_related_block(['kit-ritual-dinacharya', 'elixir-adaptogeno-ashwagandha'], 'silencio-y-tierra-valle-de-bravo', 'section-alt'); ?>

<?php ux_footer('servicios'); ?>
