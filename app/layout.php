<?php
/**
 * Ukux Ulew — Layout Global (Logo SVG currentColor, Selector de Temas, Navbar, Cross-Linking y Footer)
 */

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

function ux_header(string $title, string $description, string $activeSection = ''): void {
    $isNutricion = str_starts_with($activeSection, 'nutricion');
    $isServicios = str_starts_with($activeSection, 'servicios');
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
  <?php if (function_exists('ux_mw_is_enabled_globally') && (ux_mw_is_enabled_globally() || $activeSection === 'confirmacion')): ?>
  <link rel="stylesheet" href="<?= htmlspecialchars(ux_asset_url('/assets/css/intent-middleware.css')) ?>">
  <?php endif; ?>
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

  <!-- Navbar Global Sticky -->
  <header class="site-header">
    <div class="container header-inner">
      <a href="<?= htmlspecialchars(ux_url('/')) ?>" class="brand-logo" aria-label="<?= UX_BRAND['name'] ?> — Inicio">
        <?= ux_logo_svg() ?>
      </a>

      <nav class="main-nav" aria-label="Navegación principal">
        <div class="nav-dropdown">
          <a href="<?= htmlspecialchars(ux_url('/nutricion')) ?>" class="nav-link nav-link-featured <?= $isNutricion ? 'active' : '' ?>">
            <span>Nutrición</span>
            <svg class="icon icon-chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6" /></svg>
          </a>
          <div class="nav-dropdown-menu" role="menu">
            <a href="<?= htmlspecialchars(ux_url('/nutricion')) ?>" class="dropdown-item <?= $activeSection === 'nutricion' ? 'active' : '' ?>">
              Nutrición Holística
              <small>Enfoque integral y método</small>
            </a>
            <a href="<?= htmlspecialchars(ux_url('/nutricion/planes')) ?>" class="dropdown-item <?= $activeSection === 'nutricion-planes' ? 'active' : '' ?>">
              Planes 1 a 1
              <small>Sesiones y acompañamiento</small>
            </a>
            <a href="<?= htmlspecialchars(ux_url('/nutricion/programas')) ?>" class="dropdown-item <?= $activeSection === 'nutricion-programas' ? 'active' : '' ?>">
              Programas Detox &amp; Ayurveda
              <small>Protocolos digestivos guiados</small>
            </a>
          </div>
        </div>

        <div class="nav-dropdown">
          <a href="<?= htmlspecialchars(ux_url('/servicios')) ?>" class="nav-link <?= $isServicios ? 'active' : '' ?>">
            <span>Servicios</span>
            <svg class="icon icon-chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6" /></svg>
          </a>
          <div class="nav-dropdown-menu" role="menu">
            <a href="<?= htmlspecialchars(ux_url('/servicios')) ?>" class="dropdown-item <?= $activeSection === 'servicios' ? 'active' : '' ?>">
              Todos los Servicios
              <small>Ecosistema de salud integral</small>
            </a>
            <a href="<?= htmlspecialchars(ux_url('/servicios/ayurveda')) ?>" class="dropdown-item <?= $activeSection === 'servicios-ayurveda' ? 'active' : '' ?>">
              Ayurveda
              <small>Sesiones Dosha y terapias</small>
            </a>
            <a href="<?= htmlspecialchars(ux_url('/servicios/yoga')) ?>" class="dropdown-item <?= $activeSection === 'servicios-yoga' ? 'active' : '' ?>">
              Yoga
              <small>Presencial, online y terapéutico</small>
            </a>
            <a href="<?= htmlspecialchars(ux_url('/servicios/habitos-rutinas')) ?>" class="dropdown-item <?= $activeSection === 'servicios-habitos' ? 'active' : '' ?>">
              Hábitos y Rutinas
              <small>Coaching, Dinacharya y descanso</small>
            </a>
          </div>
        </div>

        <a href="<?= htmlspecialchars(ux_url('/retiros')) ?>" class="nav-link <?= $activeSection === 'retiros' ? 'active' : '' ?>">Retiros</a>
        <a href="<?= htmlspecialchars(ux_url('/tienda')) ?>" class="nav-link <?= $activeSection === 'tienda' ? 'active' : '' ?>">Tienda</a>
        <a href="<?= htmlspecialchars(ux_url('/filosofia')) ?>" class="nav-link <?= $activeSection === 'filosofia' ? 'active' : '' ?>">Filosofía</a>
        <a href="<?= htmlspecialchars(ux_url('/quienes-somos')) ?>" class="nav-link <?= $activeSection === 'quienes-somos' ? 'active' : '' ?>">Quiénes Somos</a>
        <a href="<?= htmlspecialchars(ux_url('/contacto')) ?>" class="nav-link <?= $activeSection === 'contacto' ? 'active' : '' ?>">Contacto</a>
      </nav>

      <div class="header-actions">
        <?= ux_theme_switcher_markup('theme-switcher-desktop') ?>
        <a href="<?= htmlspecialchars(ux_url('/reservar')) ?>" class="btn btn-primary btn-sm header-cta-desktop">Agendar Sesión</a>
        <button type="button" class="cart-btn" data-open-cart aria-label="Abrir carrito">
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M6 7h12l-1 13H7L6 7z" />
            <path d="M9 7V5a3 3 0 0 1 6 0v2" />
          </svg>
          <span class="cart-count" data-cart-count>2</span>
        </button>
        <button type="button" class="menu-toggle" data-open-menu aria-label="Abrir menú">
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
 * Bloque obligatorio de Cross-linking en cada página de servicio:
 * "Productos y Retiros Relacionados" -> /tienda y /retiros
 */
function ux_related_block(array $productSlugs, string $retreatSlug, string $bgClass = 'section-alt'): void {
    global $UX_PRODUCTS, $UX_RETREATS;
    $retreat = $UX_RETREATS[$retreatSlug] ?? reset($UX_RETREATS);
    ?>
    <section class="section <?= $bgClass ?>">
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="eyebrow">Acompaña Tu Práctica</span>
            <h2 class="section-title">Productos y <em>Retiros Relacionados</em></h2>
            <p class="lead">Extiende los beneficios de tus sesiones con fórmulas de nuestro boticario y nuestras inmersiones presenciales.</p>
          </div>
          <div class="btn-group">
            <a href="<?= htmlspecialchars(ux_url('/tienda')) ?>" class="btn btn-outline btn-sm">Ir a la Tienda</a>
            <a href="<?= htmlspecialchars(ux_url('/retiros')) ?>" class="btn btn-primary btn-sm">Ver Retiros</a>
          </div>
        </div>

        <div class="grid-3">
          <?php foreach (array_slice($productSlugs, 0, 2) as $slug):
            if (!isset($UX_PRODUCTS[$slug])) continue;
            $p = $UX_PRODUCTS[$slug];
          ?>
          <article class="card card-interactive product-card">
            <a href="<?= htmlspecialchars(ux_url('/tienda/' . $p['slug'])) ?>" class="product-media">
              <span class="badge <?= $p['badge_accent'] ? 'badge-accent' : '' ?>"><?= htmlspecialchars($p['badge']) ?></span>
              <img src="<?= htmlspecialchars(ux_asset_url($p['image'])) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
            </a>
            <div class="product-body">
              <div class="product-cat"><?= htmlspecialchars($p['category_label']) ?></div>
              <h3 class="product-title"><a href="<?= htmlspecialchars(ux_url('/tienda/' . $p['slug'])) ?>"><?= htmlspecialchars($p['name']) ?></a></h3>
              <p class="product-desc"><?= htmlspecialchars($p['short_desc']) ?></p>
              <div class="product-footer">
                <span class="product-price"><?= ux_mxn($p['price']) ?></span>
                <button
                  type="button"
                  class="btn btn-primary btn-sm"
                  data-add-cart
                  data-id="<?= $p['slug'] ?>"
                  data-name="<?= htmlspecialchars($p['name']) ?>"
                  data-price="<?= $p['price'] ?>"
                  data-image="<?= htmlspecialchars(ux_asset_url($p['image'])) ?>"
                  data-url="<?= htmlspecialchars(ux_url('/tienda/' . $p['slug'])) ?>"
                >Añadir</button>
              </div>
            </div>
          </article>
          <?php endforeach; ?>

          <article class="card card-interactive product-card">
            <a href="<?= htmlspecialchars(ux_url('/retiros/' . $retreat['slug'])) ?>" class="product-media">
              <span class="badge badge-accent">Retiro Presencial</span>
              <img src="<?= htmlspecialchars(ux_asset_url($retreat['image'])) ?>" alt="<?= htmlspecialchars($retreat['name']) ?>">
            </a>
            <div class="product-body">
              <div class="product-cat"><?= htmlspecialchars($retreat['dates']) ?></div>
              <h3 class="product-title"><a href="<?= htmlspecialchars(ux_url('/retiros/' . $retreat['slug'])) ?>"><?= htmlspecialchars($retreat['name']) ?></a></h3>
              <p class="product-desc"><?= htmlspecialchars($retreat['short_desc']) ?></p>
              <div class="product-footer">
                <span class="product-price"><?= ux_mxn($retreat['price']) ?></span>
                <a href="<?= htmlspecialchars(ux_url('/retiros/' . $retreat['slug'])) ?>" class="btn btn-outline btn-sm">Ver retiro</a>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>
<?php
}

function ux_footer(string $activeSection = ''): void {
    ?>
  </main>

  <!-- Footer Global (4 Columnas) -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <a href="<?= htmlspecialchars(ux_url('/')) ?>" class="footer-logo" aria-label="<?= UX_BRAND['name'] ?>">
            <?= ux_logo_svg() ?>
          </a>
          <p class="footer-desc">
            Hábitos de bienestar integral, Ayurveda y nutrición consciente desde el corazón de la tierra. Recibe cartas mensuales con rituales cotidianos y fechas de retiros.
          </p>
          <?php if (function_exists('ux_mw_scope_enabled') && ux_mw_scope_enabled('form_newsletter')): ?>
          <form action="<?= htmlspecialchars(ux_url(ux_mw_config()['api_endpoint'] ?? '/api/intencion')) ?>" method="POST" class="newsletter-form" data-mw-contact-form aria-label="Registro por teléfono celular o correo electrónico">
            <input type="hidden" name="stage" value="submit_footer_contact">
            <input type="hidden" name="scope" value="form_newsletter">
            <input type="hidden" name="intent_type" value="newsletter">
            <input type="hidden" name="item_name" value="Suscripción y novedades Ukux Ulew">
            <input type="hidden" name="source_path" value="<?= htmlspecialchars(ux_mw_current_path()) ?>">
            <input type="hidden" name="action_label" value="Footer · Registrarme">
            <input type="text" name="contacto" autocomplete="on" placeholder="Celular (10 dígitos) o correo" required aria-label="Teléfono celular o correo electrónico">
            <button type="submit" class="btn btn-accent btn-sm">Registrarme</button>
          </form>
          <div class="newsletter-msg" data-mw-form-error aria-live="polite"></div>
          <?php else: ?>
          <form class="newsletter-form" aria-label="Suscripción a newsletter">
            <input type="email" placeholder="Tu correo electrónico" required aria-label="Correo electrónico">
            <button type="submit" class="btn btn-accent btn-sm">Suscribirme</button>
          </form>
          <div class="newsletter-msg" aria-live="polite"></div>
          <?php endif; ?>
        </div>

        <div class="footer-col">
          <h4>Servicios y Nutrición</h4>
          <ul class="footer-links">
            <li><a href="<?= htmlspecialchars(ux_url('/nutricion')) ?>">Nutrición Holística</a></li>
            <li><a href="<?= htmlspecialchars(ux_url('/nutricion/planes')) ?>">Planes 1 a 1</a></li>
            <li><a href="<?= htmlspecialchars(ux_url('/nutricion/programas')) ?>">Programas Detox &amp; Ayurveda</a></li>
            <li><a href="<?= htmlspecialchars(ux_url('/servicios/ayurveda')) ?>">Ayurveda</a></li>
            <li><a href="<?= htmlspecialchars(ux_url('/servicios/yoga')) ?>">Yoga Consciente</a></li>
            <li><a href="<?= htmlspecialchars(ux_url('/servicios/habitos-rutinas')) ?>">Hábitos y Rutinas</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Retiros y Tienda</h4>
          <ul class="footer-links">
            <li><a href="<?= htmlspecialchars(ux_url('/retiros')) ?>">Catálogo de Retiros</a></li>
            <li><a href="<?= htmlspecialchars(ux_url('/retiros/silencio-y-tierra-valle-de-bravo')) ?>">Silencio &amp; Tierra · Valle de Bravo</a></li>
            <li><a href="<?= htmlspecialchars(ux_url('/tienda')) ?>">Tienda Botánica</a></li>
            <li><a href="<?= htmlspecialchars(ux_url('/filosofia')) ?>">Filosofía y Saberes</a></li>
            <li><a href="<?= htmlspecialchars(ux_url('/quienes-somos')) ?>">Quiénes Somos</a></li>
            <li><a href="<?= htmlspecialchars(ux_url('/reservar')) ?>">Agendar Sesión</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Contacto y Redes</h4>
          <ul class="footer-links">
            <li class="footer-contact-item"><a href="mailto:<?= UX_BRAND['email'] ?>"><?= UX_BRAND['email'] ?></a></li>
            <li class="footer-contact-item"><a href="<?= UX_BRAND['whatsapp'] ?>" target="_blank" rel="noopener">WhatsApp: <?= UX_BRAND['phone'] ?></a></li>
            <li class="footer-contact-item"><?= UX_BRAND['address'] ?></li>
            <li class="footer-contact-item"><?= UX_BRAND['hours'] ?></li>
          </ul>
          <div class="social-row">
            <a href="<?= htmlspecialchars(ux_url('/contacto')) ?>" class="social-btn" aria-label="Instagram"><svg class="icon" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5" /><circle cx="12" cy="12" r="4" /><circle cx="17.5" cy="6.5" r="0.5" /></svg></a>
            <a href="<?= htmlspecialchars(ux_url('/contacto')) ?>" class="social-btn" aria-label="Pinterest"><svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M10 17l2-7" /><path d="M9.5 11.5c0-2 1.5-3.5 3.5-3.5s3 1.2 3 2.8c0 1.8-1.2 3.2-2.7 3.2-.9 0-1.6-.5-1.8-1.2" /></svg></a>
            <a href="<?= UX_BRAND['whatsapp'] ?>" target="_blank" rel="noopener" class="social-btn" aria-label="WhatsApp"><svg class="icon" viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 8.5 8.5 0 0 1-3.8-.9L3 20.5l1.5-4.9A8.4 8.4 0 1 1 21 11.5z" /></svg></a>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; 2026 <?= UX_BRAND['name'] ?>. Todos los derechos reservados.<?= $activeSection === 'home' ? '' : ' Precios en pesos mexicanos (MXN).' ?></span>
        <div class="footer-legal">
          <a href="<?= htmlspecialchars(ux_url('/contacto#privacidad')) ?>">Aviso de Privacidad</a>
          <a href="<?= htmlspecialchars(ux_url('/contacto#terminos')) ?>">Términos y Condiciones</a>
          <a href="<?= htmlspecialchars(ux_url('/contacto#envios')) ?>">Envíos en México</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Backdrop y Drawers -->
  <div id="drawer-backdrop" class="mobile-nav-backdrop"></div>

  <aside id="mobile-nav-drawer" class="mobile-nav-drawer" aria-label="Menú móvil">
    <div class="drawer-header">
      <a href="<?= htmlspecialchars(ux_url('/')) ?>" class="brand-logo brand-logo-sm" aria-label="<?= UX_BRAND['name'] ?>"><?= ux_logo_svg() ?></a>
      <button type="button" class="icon-close-btn" data-close-overlay aria-label="Cerrar menú">&times;</button>
    </div>
    <div class="mobile-theme-block">
      <span class="mobile-theme-label">Diseño visual</span>
      <?= ux_theme_switcher_markup() ?>
    </div>
    <nav class="mobile-nav-links">
      <a href="<?= htmlspecialchars(ux_url('/nutricion')) ?>" class="<?= $activeSection === 'nutricion' ? 'active' : '' ?>">Nutrición Holística</a>
      <a href="<?= htmlspecialchars(ux_url('/nutricion/planes')) ?>" class="sub-link <?= $activeSection === 'nutricion-planes' ? 'active' : '' ?>">Planes 1 a 1</a>
      <a href="<?= htmlspecialchars(ux_url('/nutricion/programas')) ?>" class="sub-link <?= $activeSection === 'nutricion-programas' ? 'active' : '' ?>">Programas Detox &amp; Ayurveda</a>
      <a href="<?= htmlspecialchars(ux_url('/servicios')) ?>" class="<?= $activeSection === 'servicios' ? 'active' : '' ?>">Servicios</a>
      <a href="<?= htmlspecialchars(ux_url('/servicios/ayurveda')) ?>" class="sub-link <?= $activeSection === 'servicios-ayurveda' ? 'active' : '' ?>">Ayurveda</a>
      <a href="<?= htmlspecialchars(ux_url('/servicios/yoga')) ?>" class="sub-link <?= $activeSection === 'servicios-yoga' ? 'active' : '' ?>">Yoga</a>
      <a href="<?= htmlspecialchars(ux_url('/servicios/habitos-rutinas')) ?>" class="sub-link <?= $activeSection === 'servicios-habitos' ? 'active' : '' ?>">Hábitos y Rutinas</a>
      <a href="<?= htmlspecialchars(ux_url('/retiros')) ?>" class="<?= $activeSection === 'retiros' ? 'active' : '' ?>">Retiros</a>
      <a href="<?= htmlspecialchars(ux_url('/tienda')) ?>" class="<?= $activeSection === 'tienda' ? 'active' : '' ?>">Tienda</a>
      <a href="<?= htmlspecialchars(ux_url('/filosofia')) ?>" class="<?= $activeSection === 'filosofia' ? 'active' : '' ?>">Filosofía</a>
      <a href="<?= htmlspecialchars(ux_url('/quienes-somos')) ?>" class="<?= $activeSection === 'quienes-somos' ? 'active' : '' ?>">Quiénes Somos</a>
      <a href="<?= htmlspecialchars(ux_url('/contacto')) ?>" class="<?= $activeSection === 'contacto' ? 'active' : '' ?>">Contacto</a>
    </nav>
    <div class="drawer-cta">
      <a href="<?= htmlspecialchars(ux_url('/reservar')) ?>" class="btn btn-primary btn-full">Agendar Sesión</a>
    </div>
  </aside>

  <aside id="cart-drawer" class="cart-drawer" aria-label="Carrito de compra">
    <div class="drawer-header">
      <h3 class="drawer-title">Tu Carrito Ukux Ulew</h3>
      <button type="button" class="icon-close-btn" data-close-overlay aria-label="Cerrar carrito">&times;</button>
    </div>
    <div data-cart-list class="cart-items"></div>
    <div class="cart-summary">
      <div class="summary-row"><span class="text-secondary">Subtotal</span><strong data-cart-subtotal>$0 MXN</strong></div>
      <div class="summary-row"><span class="text-secondary">Envío (cortesía desde $1,500 MXN)</span><span data-cart-shipping>Cortesía</span></div>
      <div class="summary-row summary-total"><span>Total</span><span data-cart-total>$0 MXN</span></div>
      <a href="<?= htmlspecialchars(ux_url('/reservar?modo=pedido')) ?>" class="btn btn-primary btn-full">Ir al Checkout Unificado</a>
    </div>
  </aside>

  <!-- Botón Flotante de Contacto por WhatsApp (5584628220) -->
  <div class="whatsapp-float-layer" aria-hidden="false">
    <a
      href="https://wa.me/525584628220?text=Hola%20Ukux%20Ulew%2C%20me%20gustar%C3%ADa%20recibir%20informaci%C3%B3n."
      target="_blank"
      rel="noopener noreferrer"
      class="whatsapp-float-btn"
      data-mw-direct-whatsapp="1"
      aria-label="Contactar por WhatsApp al 55 8462 8220"
      title="Escríbenos por WhatsApp · 55 8462 8220"
    >
      <svg class="whatsapp-float-icon" viewBox="0 0 32 32" aria-hidden="true">
        <path d="M16.01 3.2c-7.07 0-12.8 5.73-12.8 12.8 0 2.26.59 4.46 1.71 6.4L3.1 28.8l6.58-1.72a12.76 12.76 0 0 0 6.33 1.67h.01c7.06 0 12.8-5.74 12.8-12.8 0-3.42-1.33-6.64-3.75-9.05A12.72 12.72 0 0 0 16.01 3.2zm0 23.38h-.01a10.6 10.6 0 0 1-5.41-1.48l-.39-.23-3.9 1.02 1.04-3.8-.25-.4a10.56 10.56 0 0 1-1.63-5.68c0-5.85 4.76-10.61 10.62-10.61 2.84 0 5.5 1.1 7.5 3.11a10.55 10.55 0 0 1 3.11 7.5c0 5.86-4.76 10.62-10.68 10.57zm5.82-7.95c-.32-.16-1.88-.93-2.18-1.03-.29-.11-.5-.16-.72.16-.21.32-.82 1.03-1.01 1.24-.19.21-.37.24-.69.08-.32-.16-1.35-.5-2.57-1.59-.95-.85-1.59-1.9-1.78-2.22-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.19.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.72-1.73-.98-2.37-.26-.62-.52-.54-.72-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.09-1.12 2.66 0 1.57 1.14 3.09 1.3 3.3.16.21 2.25 3.44 5.45 4.82.76.33 1.36.53 1.82.68.76.24 1.46.21 2.01.13.61-.09 1.88-.77 2.15-1.51.27-.74.27-1.38.19-1.51-.08-.13-.29-.21-.61-.37z" />
      </svg>
      <span class="whatsapp-float-label">WhatsApp</span>
    </a>
  </div>

  <?php if (function_exists('ux_mw_client_config') && ux_mw_route_enabled()): ?>
  <script>window.UX_INTENT_MIDDLEWARE = <?= json_encode(ux_mw_client_config(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;</script>
  <script src="<?= htmlspecialchars(ux_asset_url('/assets/js/intent-middleware.js')) ?>"></script>
  <?php endif; ?>
  <script src="<?= htmlspecialchars(ux_asset_url('/assets/js/app.js')) ?>"></script>
</body>
</html>
<?php
}
