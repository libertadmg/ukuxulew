<?php
$letters = [];
foreach ($UX_GLOSSARY as $entry) {
    $l = strtoupper((string) ($entry['letter'] ?? ''));
    if ($l !== '' && !in_array($l, $letters, true)) {
        $letters[] = $l;
    }
}
sort($letters);

$activeLetter = isset($_GET['letra']) ? strtoupper(trim((string) $_GET['letra'])) : '';
if ($activeLetter !== '' && !in_array($activeLetter, $letters, true)) {
    $activeLetter = '';
}

$filteredGlossary = array_filter($UX_GLOSSARY, static function (array $entry) use ($activeLetter): bool {
    return $activeLetter === '' || strtoupper((string) ($entry['letter'] ?? '')) === $activeLetter;
});

ux_header(
    'Glosario y Prontuario Rápido — Ukux Ulew',
    'Diccionario A–Z de conceptos clave de salud integral, nutrición consciente, cronobiología y Ayurveda en lenguaje claro.',
    'glosario'
);
?>

<section class="hero section-main">
  <div class="container">
    <?php ux_breadcrumbs([
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Glosario A–Z'],
    ]); ?>
    <span class="eyebrow">Prontuario Rápido &bull; Índice A–Z</span>
    <h1 class="display-title">Glosario de <em>Saberes y Conceptos</em></h1>
    <p class="lead">
      Definiciones claras y directas de los términos fundamentales que atraviesan nuestras guías de salud circadiana, fuego digestivo y Ayurveda cotidiano, con enlaces para profundizar en cada tema.
    </p>

    <nav class="filter-pills" aria-label="Filtrar términos por letra">
      <a href="<?= htmlspecialchars(ux_url('/glosario')) ?>" class="filter-pill<?= $activeLetter === '' ? ' active' : '' ?>" data-letter="all">
        Todos (<?= count($UX_GLOSSARY) ?>)
      </a>
      <?php foreach ($letters as $letter): ?>
      <a href="<?= htmlspecialchars(ux_url('/glosario?letra=' . $letter)) ?>" class="filter-pill<?= $activeLetter === $letter ? ' active' : '' ?>" data-letter="<?= htmlspecialchars($letter) ?>">
        <?= htmlspecialchars($letter) ?>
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
          id="glosario-search"
          class="ux-search-input"
          placeholder="Buscar término o concepto (ej. Agni, Dosha, Melatonina)..."
          aria-label="Buscar en el glosario"
          autocomplete="off"
        >
      </div>
      <div class="ux-filter-count" id="glosario-count" aria-live="polite">
        Mostrando <?= count($filteredGlossary) ?> de <?= count($UX_GLOSSARY) ?> conceptos
      </div>
    </div>

    <div class="grid-3" id="glosario-grid" data-total="<?= count($UX_GLOSSARY) ?>">
      <?php foreach ($UX_GLOSSARY as $entry):
        $entryLetter = strtoupper((string) ($entry['letter'] ?? ''));
        $matchesInitial = ($activeLetter === '' || $entryLetter === $activeLetter);
      ?>
      <article class="card ux-glossary-card" data-letter="<?= htmlspecialchars($entryLetter) ?>" data-term="<?= htmlspecialchars(strtolower($entry['term'] . ' ' . $entry['definition'])) ?>"<?= $matchesInitial ? '' : ' hidden' ?>>
        <span class="ux-glossary-letter" aria-hidden="true"><?= htmlspecialchars($entryLetter) ?></span>
        <h2 class="ux-glossary-term"><?= htmlspecialchars($entry['term']) ?></h2>
        <p class="ux-glossary-def"><?= htmlspecialchars($entry['definition']) ?></p>
        <a href="<?= htmlspecialchars(ux_url($entry['guide_route'])) ?>" class="ux-glossary-ref">
          Profundizar: <?= htmlspecialchars($entry['guide_label']) ?> &rarr;
        </a>
      </article>
      <?php endforeach; ?>
    </div>

    <div id="glosario-empty" class="ux-empty-state" hidden>
      <p>No encontramos conceptos que coincidan con tu filtro en el glosario.</p>
      <button type="button" class="btn btn-outline btn-sm" id="glosario-reset">Ver todos los conceptos</button>
    </div>
  </div>
</section>

<?php
ux_related_guides(['ayurveda', 'fuego-digestivo-y-microbiota', 'habitos-cotidianos'], 'section-main');
ux_footer('glosario');
