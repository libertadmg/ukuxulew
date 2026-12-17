<?php
if (!isset($botanical) || !is_array($botanical)) {
    http_response_code(404);
    require __DIR__ . '/boticario.php';
    return;
}

ux_header(
    $botanical['name'] . ' — Boticario Ukux Ulew',
    $botanical['short_desc'],
    'boticario'
);
?>

<section class="hero section-main">
  <div class="container">
    <?php ux_breadcrumbs([
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Boticario Informativo', 'url' => '/boticario'],
        ['label' => $botanical['name']],
    ]); ?>

    <div class="hero-grid">
      <div>
        <span class="eyebrow"><?= htmlspecialchars($botanical['category_label']) ?> &bull; Ficha Botánica</span>
        <h1 class="display-title"><?= htmlspecialchars($botanical['name']) ?></h1>
        <p class="ux-botanical-meta mb-sm">Nombre científico / tradicional: <?= htmlspecialchars($botanical['latin_name']) ?></p>
        <p class="lead"><?= htmlspecialchars($botanical['short_desc']) ?></p>
        <div class="hero-actions">
          <a href="#preparacion" class="btn btn-primary">Cómo integrarlo en casa</a>
          <a href="<?= htmlspecialchars(ux_url('/boticario')) ?>" class="btn btn-outline">&larr; Volver al Boticario</a>
        </div>
      </div>

      <div class="hero-media">
        <div class="hero-img-frame">
          <img src="<?= htmlspecialchars(ux_asset_url($botanical['image'])) ?>" alt="<?= htmlspecialchars($botanical['name']) ?>">
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container ux-reading-layout">
    <aside class="ux-toc" aria-label="Índice de esta ficha">
      <div class="ux-toc-title">Índice de esta ficha</div>
      <ul class="ux-toc-list">
        <li><a href="#que-es" class="ux-toc-link">Qué es</a></li>
        <li><a href="#afinidad" class="ux-toc-link">Afinidad tradicional</a></li>
        <li><a href="#preparacion" class="ux-toc-link">Cómo integrarlo en casa</a></li>
        <li><a href="#precauciones" class="ux-toc-link">Cuándo tener precaución</a></li>
      </ul>
    </aside>

    <article class="ux-reading-container ux-reading-prose">
      <h2 id="que-es">Qué es</h2>
      <p><?= htmlspecialchars($botanical['what_is']) ?></p>

      <h2 id="afinidad">Afinidad tradicional (Doshas y sistemas)</h2>
      <p><?= htmlspecialchars($botanical['traditional_affinity']) ?></p>

      <aside id="preparacion" class="ux-callout ux-callout--practice">
        <h3 class="ux-callout-title">Cómo integrarlo en casa</h3>
        <p><?= htmlspecialchars($botanical['home_preparation']) ?></p>
      </aside>

      <aside id="precauciones" class="ux-callout ux-callout--caution">
        <h3 class="ux-callout-title">Cuándo tener precaución</h3>
        <p><?= htmlspecialchars($botanical['precautions']) ?></p>
      </aside>

      <?php ux_health_disclaimer('full'); ?>
    </article>
  </div>
</section>

<?php
$relatedSlugs = $botanical['related_guides'] ?? ['especias-y-cocina-viva', 'fuego-digestivo-y-microbiota'];
ux_related_guides($relatedSlugs, 'section-main');
ux_footer('boticario');
