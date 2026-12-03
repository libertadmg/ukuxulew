<?php
/** @var array $retreat */
ux_header(
    $retreat['name'] . ' — Retiros Ukux Ulew',
    $retreat['short_desc'],
    'retiros'
);
?>

<section class="hero section-main" style="padding-bottom: 64px;">
  <div class="container">
    <nav class="breadcrumb" aria-label="Ruta de navegación">
      <a href="/">Inicio</a> <span>/</span> <a href="/retiros">Retiros</a> <span>/</span> <span><?= htmlspecialchars($retreat['name']) ?></span>
    </nav>

    <div class="hero-grid">
      <div>
        <span class="eyebrow"><?= htmlspecialchars($retreat['dates']) ?> &bull; <?= htmlspecialchars($retreat['duration']) ?></span>
        <h1 class="display-title"><?= htmlspecialchars($retreat['name']) ?></h1>
        <p class="lead"><?= htmlspecialchars($retreat['long_desc']) ?></p>

        <div class="hero-meta" style="margin-top: 28px;">
          <div class="hero-meta-item">
            <strong><?= ux_mxn($retreat['price_double']) ?></strong>
            <span>Habitación doble compartida</span>
          </div>
          <div class="hero-meta-item">
            <strong><?= ux_mxn($retreat['price']) ?></strong>
            <span>Habitación individual privada</span>
          </div>
          <div class="hero-meta-item">
            <strong><?= htmlspecialchars($retreat['location']) ?></strong>
            <span><?= htmlspecialchars($retreat['spots']) ?></span>
          </div>
        </div>

        <div class="hero-actions">
          <a href="/reservar?servicio=<?= urlencode($retreat['name']) ?>" class="btn btn-primary">Reservar mi plaza</a>
          <a href="<?= UX_BRAND['whatsapp'] ?>?text=<?= urlencode('Hola Ukux Ulew, quiero el dossier del retiro ' . $retreat['name']) ?>" target="_blank" rel="noopener" class="btn btn-outline">Pedir dossier por WhatsApp</a>
        </div>
      </div>

      <div class="hero-media">
        <div class="hero-img-frame landscape">
          <img src="<?= $retreat['hero_image'] ?>" alt="<?= htmlspecialchars($retreat['name']) ?>">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Qué incluye + Reserva directa -->
<section class="section section-alt">
  <div class="container grid-2" style="align-items: start;">
    <div>
      <span class="eyebrow">Experiencia Todo Incluido</span>
      <h2 class="section-title">Qué incluye tu <em>estancia</em></h2>
      <ul class="plan-features" style="border-top:none; padding-top:12px;">
        <?php foreach ($retreat['includes'] as $inc): ?>
        <li>
          <svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg>
          <span style="font-size:0.98rem; color:var(--text-main);"><?= htmlspecialchars($inc) ?></span>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="card plan-card featured">
      <span class="plan-tag"><?= htmlspecialchars($retreat['badge']) ?></span>
      <span class="plan-duration">Aparta con el 30%</span>
      <h3>Reserva tu lugar en <?= htmlspecialchars($retreat['name']) ?></h3>
      <p class="text-secondary" style="font-size:0.92rem; margin-bottom:16px;">Puedes liquidar el resto hasta 21 días antes del inicio. Incluye opción de facturación en México y plan de pagos sin intereses.</p>
      <div class="plan-price"><?= ux_mxn($retreat['price_double']) ?> <span>/ doble &bull; <?= ux_mxn($retreat['price']) ?> individual</span></div>
      <a href="/reservar?servicio=<?= urlencode($retreat['name']) ?>" class="btn btn-primary btn-full">Ir a Reserva &amp; Checkout</a>
    </div>
  </div>
</section>

<!-- Itinerario tipo -->
<section class="section section-main">
  <div class="container">
    <div class="section-header" style="margin: 0 auto 44px; text-align:center;">
      <span class="eyebrow" style="justify-content:center;">Itinerario Tipo</span>
      <h2 class="section-title">Un día en <em><?= htmlspecialchars($retreat['name']) ?></em></h2>
    </div>
    <div class="timeline-list">
      <div class="card timeline-item"><div class="timeline-time">07:30</div><div><h4>Dinacharya, infusión tibia y Pranayama</h4><p>Despertar en silencio suave con respiración guiada y bebida especiada.</p></div></div>
      <div class="card timeline-item"><div class="timeline-time">09:00</div><div><h4>Desayuno medicinal de estación</h4><p>Avena especiada, fruta compotada y tés botánicos Ukux Ulew.</p></div></div>
      <div class="card timeline-item"><div class="timeline-time">11:00</div><div><h4>Taller de Nutrición Holística y Cocina Viva</h4><p>Principios prácticos para llevar la cocina medicinal a tu semana.</p></div></div>
      <div class="card timeline-item"><div class="timeline-time">14:00</div><div><h4>Comida ayurvédica y paseo contemplativo</h4><p>Almuerzo orgánico seguido de tiempo libre en naturaleza.</p></div></div>
      <div class="card timeline-item"><div class="timeline-time">18:00</div><div><h4>Yin Yoga restaurativo al atardecer</h4><p>Práctica pausada con luz cálida para soltar tensión profunda.</p></div></div>
      <div class="card timeline-item"><div class="timeline-time">21:00</div><div><h4>Cena ligera y descanso circadiano</h4><p>Crema tibia de temporada, infusión nocturna y silencio.</p></div></div>
    </div>
  </div>
</section>

<?php ux_footer('retiros'); ?>
