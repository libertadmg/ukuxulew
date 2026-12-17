<?php
$activeCategory = isset($_GET['cat']) ? strtolower(trim((string) $_GET['cat'])) : '';
if ($activeCategory !== '' && !isset($UX_BOTANICAL_CATEGORIES[$activeCategory])) {
    $activeCategory = '';
}

$filteredBotanicals = array_filter($UX_BOTANICALS, static function (array $item) use ($activeCategory): bool {
    return $activeCategory === '' || $item['category'] === $activeCategory;
});

ux_header(
    'Boticario Informativo — Ukux Ulew',
    'Enciclopedia botánica 100 % informativa sobre plantas, especias, adaptógenos, aceites y alimentos medicina de uso cotidiano.',
    'boticario'
);
?>

<section class="hero section-main">
  <div class="container">
    <?php ux_breadcrumbs([
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Boticario Informativo'],
    ]); ?>
    <span class="eyebrow">Enciclopedia Botánica &bull; Consulta Libre</span>
    <h1 class="display-title">Boticario <em>Informativo</em></h1>
    <p class="lead">
      Fichas de consulta sobre semillas, raíces, especias, aceites vegetales y alimentos tradicionales. Un compendio educativo sobre su afinidad ayurvédica, cómo integrarlos en casa y sus precauciones de uso — sin ventas ni fines comerciales.
    </p>

    <nav class="filter-pills" aria-label="Filtrar fichas por categoría">
      <a href="<?= htmlspecialchars(ux_url('/boticario')) ?>" class="filter-pill<?= $activeCategory === '' ? ' active' : '' ?>" data-category="all">
        Todas (<?= count($UX_BOTANICALS) ?>)
      </a>
      <?php foreach ($UX_BOTANICAL_CATEGORIES as $catSlug => $catLabel): ?>
      <a href="<?= htmlspecialchars(ux_url('/boticario?cat=' . $catSlug)) ?>" class="filter-pill<?= $activeCategory === $catSlug ? ' active' : '' ?>" data-category="<?= htmlspecialchars($catSlug) ?>">
        <?= htmlspecialchars($catLabel) ?>
      </a>
      <?php endforeach; ?>
    </nav>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="ux-filter-toolbar">
      <div class="ux-search-input-wrap">
        <svg class="icon ux-search-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="M21 21l-4.35-4.35" /></svg>
        <input
          type="search"
          id="boticario-search"
          class="ux-search-input"
          placeholder="Buscar planta, especia, nombre científico o uso..."
          aria-label="Buscar en el boticario"
          autocomplete="off"
        >
      </div>
      <div class="ux-filter-count" id="boticario-count" aria-live="polite">
        Mostrando <?= count($filteredBotanicals) ?> de <?= count($UX_BOTANICALS) ?> fichas
      </div>
    </div>

    <div class="grid-3" id="boticario-grid" data-total="<?= count($UX_BOTANICALS) ?>">
      <?php foreach ($UX_BOTANICALS as $item):
        $matchesInitial = ($activeCategory === '' || $item['category'] === $activeCategory);
      ?>
      <article class="card card-interactive ux-botanical-card" data-category="<?= htmlspecialchars($item['category']) ?>" data-search="<?= htmlspecialchars(strtolower($item['name'] . ' ' . $item['latin_name'] . ' ' . $item['short_desc'] . ' ' . $item['category_label'])) ?>"<?= $matchesInitial ? '' : ' hidden' ?>>
        <a href="<?= htmlspecialchars(ux_url('/boticario/' . $item['slug'])) ?>" class="ux-guide-media">
          <span class="badge"><?= htmlspecialchars($item['category_label']) ?></span>
          <img src="<?= htmlspecialchars(ux_asset_url($item['image'])) ?>" alt="<?= htmlspecialchars($item['name']) ?>" loading="lazy">
        </a>
        <div class="ux-guide-body">
          <div class="ux-botanical-meta"><?= htmlspecialchars($item['latin_name']) ?></div>
          <h2 class="ux-guide-title">
            <a href="<?= htmlspecialchars(ux_url('/boticario/' . $item['slug'])) ?>"><?= htmlspecialchars($item['name']) ?></a>
          </h2>
          <p class="ux-guide-summary"><?= htmlspecialchars($item['short_desc']) ?></p>
          <div class="ux-guide-footer">
            <a href="<?= htmlspecialchars(ux_url('/boticario/' . $item['slug'])) ?>" class="ux-guide-link">Ver ficha completa &rarr;</a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <div id="boticario-empty" class="ux-empty-state" hidden>
      <p>No encontramos fichas botánicas que coincidan con tu búsqueda actual.</p>
      <button type="button" class="btn btn-outline btn-sm" id="boticario-reset">Mostrar todas las fichas</button>
    </div>

    <div class="mt-lg">
      <?php ux_health_disclaimer('short'); ?>
    </div>
  </div>
</section>

<?php
ux_related_guides(['especias-y-cocina-viva', 'fuego-digestivo-y-microbiota', 'miel-y-medicina-viva'], 'section-main');
ux_footer('boticario');
