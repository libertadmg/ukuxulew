<?php
/**
 * Ukux Ulew — Layout Global del Prontuario Informativo
 * Logo SVG currentColor, Selector de Temas, Navbar Informativo,
 * Componentes Editoriales (Breadcrumbs, Guías Relacionadas, Aviso de Salud) y Footer.
 */

require_once __DIR__ . '/components/whatsapp-button.php';

function ux_logo_svg(): string {
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }
    $path = dirname(__DIR__) . '/public/assets/images/ukux-logo.svg';
    if (!is_file($path)) {
        return '<span>' . htmlspecialchars(UX_BRAND['name']) . '</span>';
    }
    $svg = file_get_contents($path);
    $svg = preg_replace('/<\?xml[^>]*\?>\s*/i', '', $svg);
    $svg = preg_replace('/<!DOCTYPE[^>]*>\s*/i', '', $svg);
    $svg = preg_replace('/<!--.*?-->\s*/s', '', $svg);
    $svg = str_replace('fill="#000000"', 'fill="currentColor"', $svg);
    $svg = preg_replace(
        '/<svg\b([^>]*)>/i',
        '<svg$1 class="ukux-logo-svg" role="img" aria-label="' . htmlspecialchars(UX_BRAND['name']) . '">',
        $svg,
        1
    );
    $cached = trim($svg);
    return $cached;
}

function ux_theme_switcher_markup(string $extraClass = ''): string {
    return '
      <div class="theme-switcher ' . htmlspecialchars($extraClass) . '" role="group" aria-label="Cambiar diseño visual">
        <button type="button" class="theme-btn active" data-set-theme="organico" title="Diseño Claro (Orgánico)">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4" /><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" /></svg>
          <span>Claro</span>
        </button>
        <button type="button" class="theme-btn" data-set-theme="nocturno" title="Diseño Oscuro (Santuario Nocturno)">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z" /></svg>
          <span>Oscuro</span>
        </button>
        <button type="button" class="theme-btn" data-set-theme="editorial" title="Diseño Editorial (Revista Tierra y Cal)">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" /><path d="M9 4v16M9 10h12" /></svg>
          <span>Editorial</span>
        </button>
      </div>';
}

function ux_stars(int $count = 5): string {
    $out = '<div class="stars" aria-label="' . $count . ' de 5 estrellas">';
    for ($i = 0; $i < $count; $i++) {
        $out .= '<svg viewBox="0 0 24 24" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" /></svg>';
    }
    return $out . '</div>';
}

function ux_nav_is_active(string $itemUrl, string $currentPath, string $activeSection): bool {
    if ($itemUrl === '/' && $currentPath === '/') {
        return true;
    }
    if ($itemUrl !== '/' && ($currentPath === $itemUrl || str_starts_with($currentPath, $itemUrl . '/'))) {
        return true;
    }
    $slug = trim($itemUrl, '/');
    return $slug !== '' && ($activeSection === $slug || str_starts_with($activeSection, $slug . '-'));
}

function ux_header(string $title, string $description, string $activeSection = ''): void {
    global $UX_NAV;
    $currentPath = function_exists('ux_request_path') ? ux_request_path() : '/';
    $allowedThemes = ['organico', 'nocturno', 'editorial'];
    $requestedTheme = isset($_GET['tema']) && in_array($_GET['tema'], $allowedThemes, true)
        ? $_GET['tema']
        : 'organico';
    ?>
<!DOCTYPE html>
<html lang="es-MX" data-theme="<?= htmlspecialchars($requestedTheme) ?>" data-base-path="<?= htmlspecialchars(ux_base_path()) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title) ?></title>
  <meta name="description" content="<?= htmlspecialchars($description) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= htmlspecialchars(ux_asset_url('/assets/css/styles.css')) ?>">
  <link id="ux-theme-stylesheet" rel="stylesheet" href="<?= htmlspecialchars(ux_asset_url('/assets/css/themes/' . $requestedTheme . '.css')) ?>">
  <script>
    (function () {
      var valid = ['organico', 'nocturno', 'editorial'];
      var params = new URLSearchParams(window.location.search);
      var q = params.get('tema');
      var saved = null;
      try { saved = localStorage.getItem('ukux_ulew_theme'); } catch (e) {}
      var active = (q && valid.indexOf(q) !== -1) ? q : ((saved && valid.indexOf(saved) !== -1) ? saved : '<?= htmlspecialchars($requestedTheme) ?>');
      if (q && valid.indexOf(q) !== -1) {
        try { localStorage.setItem('ukux_ulew_theme', q); } catch (e) {}
      }
      document.documentElement.setAttribute('data-theme', active);
      var basePath = document.documentElement.getAttribute('data-base-path') || '';
      var link = document.getElementById('ux-theme-stylesheet');
      if (link) link.href = basePath + '/assets/css/themes/' + active + '.css';
    })();
  </script>
</head>
<body>

  <!-- Navbar Global Sticky del Prontuario -->
  <header class="site-header">
    <div class="container header-inner">
      <a href="<?= htmlspecialchars(ux_url('/')) ?>" class="brand-logo" aria-label="<?= htmlspecialchars(UX_BRAND['name']) ?> — Inicio">
        <?= ux_logo_svg() ?>
      </a>

      <nav class="main-nav" aria-label="Navegación principal del prontuario">
        <?php foreach ($UX_NAV ?? [] as $item):
          $hasChildren = !empty($item['children']);
          $isActive = ux_nav_is_active($item['url'], $currentPath, $activeSection);
        ?>
          <?php if ($hasChildren): ?>
          <div class="nav-dropdown">
            <a href="<?= htmlspecialchars(ux_url($item['url'])) ?>" class="nav-link <?= $isActive ? 'active' : '' ?>">
              <span><?= htmlspecialchars($item['label']) ?></span>
              <svg class="icon icon-chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6" /></svg>
            </a>
            <div class="nav-dropdown-menu" role="menu">
              <?php foreach ($item['children'] as $child):
                $childActive = ($currentPath === $child['url']);
              ?>
              <a href="<?= htmlspecialchars(ux_url($child['url'])) ?>" class="dropdown-item <?= $childActive ? 'active' : '' ?>" role="menuitem">
                <?= htmlspecialchars($child['label']) ?>
              </a>
              <?php endforeach; ?>
            </div>
          </div>
          <?php else: ?>
          <a href="<?= htmlspecialchars(ux_url($item['url'])) ?>" class="nav-link <?= $isActive ? 'active' : '' ?>"><?= htmlspecialchars($item['label']) ?></a>
          <?php endif; ?>
        <?php endforeach; ?>
      </nav>

      <div class="header-actions">
        <button type="button" class="header-icon-btn" data-open-search aria-label="Buscar en el prontuario" title="Buscar en el prontuario (Ctrl+K)">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="M21 21l-4.35-4.35" /></svg>
        </button>
        <?= ux_theme_switcher_markup('theme-switcher-desktop') ?>
        <button type="button" class="menu-toggle" data-open-menu aria-label="Abrir menú" aria-expanded="false" aria-controls="mobile-nav-drawer">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M4 7h16M4 12h16M4 17h16" />
          </svg>
        </button>
      </div>
    </div>
  </header>
  <main>
<?php
}

/**
 * Migas de pan jerárquicas para orientación en guías y fichas.
 * Ejemplo: [['label' => 'Inicio', 'url' => '/'], ['label' => 'Salud', 'url' => '/salud'], ['label' => 'Ritmo Circadiano']]
 */
function ux_breadcrumbs(array $items): void {
    if (empty($items)) {
        return;
    }
    $lastIndex = count($items) - 1;
    ?>
    <nav class="ux-breadcrumbs" aria-label="Ruta de navegación">
      <ol class="ux-breadcrumbs-list">
        <?php foreach ($items as $idx => $item):
          $isLast = ($idx === $lastIndex);
          $label = $item['label'] ?? '';
          $url = $item['url'] ?? null;
        ?>
        <li class="ux-breadcrumbs-item">
          <?php if (!$isLast && !empty($url)): ?>
            <a href="<?= htmlspecialchars(ux_url($url)) ?>" class="ux-breadcrumbs-link"><?= htmlspecialchars($label) ?></a>
            <span class="ux-breadcrumbs-sep" aria-hidden="true">/</span>
          <?php else: ?>
            <span class="ux-breadcrumbs-current" aria-current="page"><?= htmlspecialchars($label) ?></span>
          <?php endif; ?>
        </li>
        <?php endforeach; ?>
      </ol>
    </nav>
    <?php
}

/**
 * Bloque de lectura transversal: "Guías Relacionadas"
 */
function ux_related_guides(array $guideSlugs, string $bgClass = 'section-alt'): void {
    global $UX_GUIDES;
    $guides = [];
    foreach ($guideSlugs as $slug) {
        if (isset($UX_GUIDES[$slug])) {
            $guides[] = $UX_GUIDES[$slug];
        }
    }
    if (empty($guides)) {
        return;
    }
    ?>
    <section class="section <?= htmlspecialchars($bgClass) ?>">
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="eyebrow">Lectura Transversal</span>
            <h2 class="section-title">Guías <em>Relacionadas</em></h2>
            <p class="lead">Continúa explorando el prontuario con lecturas complementarias sobre ritmos, alimentación y saberes cotidianos.</p>
          </div>
          <div class="btn-group">
            <a href="<?= htmlspecialchars(ux_url('/boticario')) ?>" class="btn btn-outline btn-sm">Ir al Boticario</a>
            <a href="<?= htmlspecialchars(ux_url('/glosario')) ?>" class="btn btn-primary btn-sm">Ir al Glosario</a>
          </div>
        </div>

        <div class="grid-3">
          <?php foreach (array_slice($guides, 0, 3) as $g): ?>
          <article class="card card-interactive ux-guide-card">
            <a href="<?= htmlspecialchars(ux_url($g['route'])) ?>" class="ux-guide-media">
              <span class="badge"><?= htmlspecialchars($g['reading_time']) ?></span>
              <img src="<?= htmlspecialchars(ux_asset_url($g['image'])) ?>" alt="<?= htmlspecialchars($g['short_title']) ?>" loading="lazy">
            </a>
            <div class="ux-guide-body">
              <div class="ux-guide-cat"><?= htmlspecialchars($g['category_label']) ?></div>
              <h3 class="ux-guide-title"><a href="<?= htmlspecialchars(ux_url($g['route'])) ?>"><?= htmlspecialchars($g['short_title']) ?></a></h3>
              <p class="ux-guide-summary"><?= htmlspecialchars($g['summary']) ?></p>
              <div class="ux-guide-footer">
                <a href="<?= htmlspecialchars(ux_url($g['route'])) ?>" class="ux-guide-link">Leer guía &rarr;</a>
              </div>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

/**
 * Shim temporal de compatibilidad mientras las vistas legadas se actualizan en la Fase 3.
 * @deprecated Usar ux_related_guides() en todas las vistas nuevas.
 */
function ux_related_block(array $productSlugs, string $retreatSlug = '', string $bgClass = 'section-alt'): void {
    ux_related_guides(['fuego-digestivo-y-microbiota', 'alimentacion-estacional', 'especias-y-cocina-viva'], $bgClass);
}

/**
 * Aviso de carácter informativo y educativo para fichas botánicas y guías de salud/nutrición.
 */
function ux_health_disclaimer(string $variant = 'full'): void {
    $text = $variant === 'short'
        ? UX_EDITORIAL_DISCLAIMER['short']
        : UX_EDITORIAL_DISCLAIMER['full'];
    ?>
    <aside class="ux-disclaimer-box" role="note" aria-label="<?= htmlspecialchars(UX_EDITORIAL_DISCLAIMER['title']) ?>">
      <div class="ux-disclaimer-icon" aria-hidden="true">
        <svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 8v4M12 16h.01" /></svg>
      </div>
      <div class="ux-disclaimer-content">
        <strong class="ux-disclaimer-title"><?= htmlspecialchars(UX_EDITORIAL_DISCLAIMER['title']) ?></strong>
        <p class="ux-disclaimer-text"><?= htmlspecialchars($text) ?></p>
      </div>
    </aside>
    <?php
}

function ux_footer(string $activeSection = ''): void {
    global $UX_NAV, $UX_FOOTER_COLUMNS;
    $currentPath = function_exists('ux_request_path') ? ux_request_path() : '/';
    ?>
  </main>

  <!-- Footer Global Informativo (4 Columnas) -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <a href="<?= htmlspecialchars(ux_url('/')) ?>" class="footer-logo" aria-label="<?= htmlspecialchars(UX_BRAND['name']) ?>">
            <?= ux_logo_svg() ?>
          </a>
          <p class="footer-desc">
            <?= htmlspecialchars(UX_BRAND['meaning']) ?> · <?= htmlspecialchars(UX_BRAND['description']) ?>
          </p>
        </div>

        <?php foreach (['salud_nutricion', 'saberes'] as $colKey):
          $col = $UX_FOOTER_COLUMNS[$colKey] ?? null;
          if (!$col) continue;
        ?>
        <div class="footer-col">
          <h4><?= htmlspecialchars($col['title']) ?></h4>
          <ul class="footer-links">
            <?php foreach ($col['links'] as $link): ?>
            <li><a href="<?= htmlspecialchars(ux_url($link['url'])) ?>"><?= htmlspecialchars($link['label']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endforeach; ?>

        <div class="footer-col">
          <h4><?= htmlspecialchars($UX_FOOTER_COLUMNS['editorial']['title'] ?? 'Ukux Ulew') ?></h4>
          <ul class="footer-links">
            <?php foreach ($UX_FOOTER_COLUMNS['editorial']['links'] ?? [] as $link): ?>
            <li><a href="<?= htmlspecialchars(ux_url($link['url'])) ?>"><?= htmlspecialchars($link['label']) ?></a></li>
            <?php endforeach; ?>
            <li class="footer-contact-item"><a href="mailto:<?= htmlspecialchars(UX_BRAND['email']) ?>"><?= htmlspecialchars(UX_BRAND['email']) ?></a></li>
            <li class="footer-contact-item"><?= htmlspecialchars(UX_BRAND['hours']) ?></li>
          </ul>
        </div>
      </div>

      <div class="footer-disclaimer" role="note">
        <strong><?= htmlspecialchars(UX_EDITORIAL_DISCLAIMER['title']) ?>:</strong>
        <span><?= htmlspecialchars(UX_EDITORIAL_DISCLAIMER['short']) ?></span>
      </div>

      <div class="footer-bottom">
        <span>&copy; 2026 <?= htmlspecialchars(UX_BRAND['name']) ?>. Prontuario informativo de acceso libre.</span>
        <div class="footer-legal">
          <a href="<?= htmlspecialchars(ux_url('/acerca')) ?>">Criterio Editorial</a>
          <a href="<?= htmlspecialchars(ux_url('/contacto#privacidad')) ?>">Aviso de Privacidad</a>
          <a href="<?= htmlspecialchars(ux_url('/contacto#uso-informativo')) ?>">Uso Informativo</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Backdrop y Menú Móvil del Prontuario -->
  <div id="drawer-backdrop" class="mobile-nav-backdrop"></div>

  <aside id="mobile-nav-drawer" class="mobile-nav-drawer" aria-label="Menú móvil">
    <div class="drawer-header">
      <a href="<?= htmlspecialchars(ux_url('/')) ?>" class="brand-logo brand-logo-sm" aria-label="<?= htmlspecialchars(UX_BRAND['name']) ?>"><?= ux_logo_svg() ?></a>
      <button type="button" class="icon-close-btn" data-close-overlay aria-label="Cerrar menú">&times;</button>
    </div>
    <div class="mobile-theme-block">
      <span class="mobile-theme-label">Diseño visual</span>
      <?= ux_theme_switcher_markup() ?>
    </div>
    <nav class="mobile-nav-links" aria-label="Navegación móvil">
      <?php foreach ($UX_NAV ?? [] as $item):
        $itemActive = ux_nav_is_active($item['url'], $currentPath, $activeSection);
      ?>
        <a href="<?= htmlspecialchars(ux_url($item['url'])) ?>" class="<?= $itemActive ? 'active' : '' ?>"><?= htmlspecialchars($item['label']) ?></a>
        <?php foreach ($item['children'] ?? [] as $child):
          $childActive = ($currentPath === $child['url']);
        ?>
          <a href="<?= htmlspecialchars(ux_url($child['url'])) ?>" class="sub-link <?= $childActive ? 'active' : '' ?>"><?= htmlspecialchars($child['label']) ?></a>
        <?php endforeach; ?>
      <?php endforeach; ?>
      <a href="<?= htmlspecialchars(ux_url('/acerca')) ?>" class="<?= $currentPath === '/acerca' ? 'active' : '' ?>">Acerca y Criterio Editorial</a>
      <a href="<?= htmlspecialchars(ux_url('/contacto')) ?>" class="<?= $currentPath === '/contacto' ? 'active' : '' ?>">Contacto</a>
    </nav>
    <div class="drawer-cta">
      <button type="button" class="btn btn-primary btn-full mb-xs" data-open-search>Buscar en el prontuario</button>
      <a href="<?= htmlspecialchars(ux_url('/glosario')) ?>" class="btn btn-outline btn-full">Explorar Glosario A–Z</a>
    </div>
  </aside>

  <!-- Buscador Ligero Global del Prontuario -->
  <div id="ux-search-modal" class="ux-search-modal" role="dialog" aria-modal="true" aria-labelledby="ux-search-modal-title" hidden>
    <div class="ux-search-dialog">
      <div class="ux-search-header">
        <div class="ux-search-input-wrap">
          <svg class="icon ux-search-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="M21 21l-4.35-4.35" /></svg>
          <input
            type="search"
            id="ux-global-search-input"
            class="ux-search-input"
            placeholder="Buscar guías, plantas del boticario o conceptos del glosario..."
            aria-label="Buscar en el prontuario"
            autocomplete="off"
          >
        </div>
        <button type="button" class="icon-close-btn" data-close-search aria-label="Cerrar buscador">&times;</button>
      </div>
      <div class="ux-search-meta">
        <span id="ux-search-modal-title">Búsqueda rápida en el prontuario</span>
        <span class="ux-search-hint">Esc para cerrar</span>
      </div>
      <div id="ux-global-search-results" class="ux-search-results" role="listbox" aria-label="Resultados de búsqueda"></div>
    </div>
  </div>

  <?php ux_whatsapp_button(['aria_label' => 'Contactar por WhatsApp al 5584628220']); ?>

  <script src="<?= htmlspecialchars(ux_asset_url('/assets/js/app.js')) ?>"></script>
</body>
</html>
<?php
}
