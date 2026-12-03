<?php
ux_header(
    'Retiros Presenciales — Ukux Ulew',
    'Catálogo de retiros presenciales de bienestar, nutrición ayurvédica y silencio en Valle de Bravo, Oaxaca y Tepoztlán con Ukux Ulew.',
    'retiros'
);
global $UX_RETREATS;
?>

<section class="hero section-main">
  <div class="container hero-grid">
    <div>
      <span class="eyebrow">Inmersiones en Naturaleza</span>
      <h1 class="display-title">Retiros de silencio, tierra y <em>cocina medicinal</em></h1>
      <p class="lead">
        Estancias de cuatro días en santuarios mexicanos rodeados de bosque, sierra y calma para restaurar tu descanso y volver a casa con herramientas concretas.
      </p>
      <div class="hero-actions">
        <a href="#catalogo-retiros" class="btn btn-primary">Ver Próximas Fechas</a>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Silencio+%26+Tierra+%E2%80%94+Valle+de+Bravo')) ?>" class="btn btn-outline">Apartar Plaza</a>
      </div>
    </div>

    <div class="hero-media">
      <div class="hero-img-frame landscape">
        <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/retiros-hero.jpg')) ?>" alt="Santuario arquitectónico rodeado de naturaleza al amanecer">
      </div>
      <div class="floating-note">
        <div class="note-label">Grupos Íntimos</div>
        <p>Máximo 12 asistentes para cuidar cada comida, cada práctica y tu descanso.</p>
      </div>
    </div>
  </div>
</section>

<!-- Catálogo de Retiros -->
<section id="catalogo-retiros" class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Calendario 2026–2027</span>
      <h2 class="section-title">Próximos <em>Retiros Presenciales</em></h2>
      <p class="lead">Haz clic en cualquier edición para explorar el itinerario completo, opciones de habitación y reservar tu plaza en MXN.</p>
    </div>

    <div class="grid-3">
      <?php foreach ($UX_RETREATS as $r): ?>
      <article class="card card-interactive product-card">
        <a href="<?= htmlspecialchars(ux_url('/retiros/' . $r['slug'])) ?>" class="product-media">
          <span class="badge <?= $r['badge_accent'] ? 'badge-accent' : '' ?>"><?= htmlspecialchars($r['badge']) ?></span>
          <img src="<?= htmlspecialchars(ux_asset_url($r['image'])) ?>" alt="<?= htmlspecialchars($r['name']) ?>">
        </a>
        <div class="product-body">
          <div class="product-cat"><?= htmlspecialchars($r['dates']) ?></div>
          <h2 class="product-title"><a href="<?= htmlspecialchars(ux_url('/retiros/' . $r['slug'])) ?>"><?= htmlspecialchars($r['name']) ?></a></h2>
          <p class="product-desc"><?= htmlspecialchars($r['short_desc']) ?></p>
          <div class="product-footer">
            <span class="product-price"><small>Desde</small> <?= ux_mxn($r['price_double']) ?></span>
            <a href="<?= htmlspecialchars(ux_url('/retiros/' . $r['slug'])) ?>" class="btn btn-primary btn-sm">Ver retiro</a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Qué incluye -->
<section class="section section-main">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Cuidado Integral</span>
      <h2 class="section-title">Qué incluye <em>cada inmersión</em></h2>
    </div>
    <div class="grid-4">
      <article class="card trust-item">
        <div class="icon-circle"><svg class="icon" viewBox="0 0 24 24"><path d="M3 11l9-7 9 7" /><path d="M5 10v10h14V10" /></svg></div>
        <h4>Alojamiento Boutique</h4>
        <p>3 noches en habitaciones luminosas con arquitectura orgánica y textiles de lino.</p>
      </article>
      <article class="card trust-item">
        <div class="icon-circle"><svg class="icon" viewBox="0 0 24 24"><path d="M4 12h16" /><path d="M6 12a6 6 0 0 0 12 0" /></svg></div>
        <h4>Cocina Ayurvédica</h4>
        <p>Pensión completa orgánica, infusiones continuas y recetario impreso del retiro.</p>
      </article>
      <article class="card trust-item">
        <div class="icon-circle"><svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="5" r="2" /><path d="M4 17c2-3 5-4 8-4s6 1 8 4" /><path d="M12 13v6" /></svg></div>
        <h4>Yoga &amp; Silencio</h4>
        <p>Prácticas diarias de Hatha, Yin restaurativo, Pranayama y mañanas contemplativas.</p>
      </article>
      <article class="card trust-item">
        <div class="icon-circle"><svg class="icon" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" /><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" /></svg></div>
        <h4>Talleres &amp; Kit</h4>
        <p>Sesiones de nutrición estacional, Dinacharya y kit botánico Ukux Ulew.</p>
      </article>
    </div>
  </div>
</section>

<?php ux_footer('retiros'); ?>
