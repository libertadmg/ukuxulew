<?php
/**
 * Ukux Ulew — Layout Global (Header Sticky, Dropdown Servicios, Cross-Linking y Footer)
 */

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
    ?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title) ?></title>
  <meta name="description" content="<?= htmlspecialchars($description) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>

  <!-- Navbar Global Sticky -->
  <header class="site-header">
    <div class="container header-inner">
      <a href="/" class="brand-logo" aria-label="<?= UX_BRAND['name'] ?> — Inicio">
        <img src="<?= UX_BRAND['logo_sage'] ?>" alt="<?= UX_BRAND['name'] ?>">
      </a>

      <nav class="main-nav" aria-label="Navegación principal">
        <div class="nav-dropdown">
          <a href="/nutricion" class="nav-link nav-link-featured <?= $isNutricion ? 'active' : '' ?>">
            <span>Nutrición</span>
            <svg class="icon" style="width:14px;height:14px;" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6" /></svg>
          </a>
          <div class="nav-dropdown-menu" role="menu">
            <a href="/nutricion" class="dropdown-item <?= $activeSection === 'nutricion' ? 'active' : '' ?>">
              Nutrición Holística
              <small>Enfoque integral y método</small>
            </a>
            <a href="/nutricion/planes" class="dropdown-item <?= $activeSection === 'nutricion-planes' ? 'active' : '' ?>">
              Planes 1 a 1
              <small>Consultas y acompañamiento</small>
            </a>
            <a href="/nutricion/programas" class="dropdown-item <?= $activeSection === 'nutricion-programas' ? 'active' : '' ?>">
              Programas Detox &amp; Ayurveda
              <small>Protocolos digestivos guiados</small>
            </a>
          </div>
        </div>

        <div class="nav-dropdown">
          <a href="/servicios" class="nav-link <?= $isServicios ? 'active' : '' ?>">
            <span>Servicios</span>
            <svg class="icon" style="width:14px;height:14px;" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6" /></svg>
          </a>
          <div class="nav-dropdown-menu" role="menu">
            <a href="/servicios" class="dropdown-item <?= $activeSection === 'servicios' ? 'active' : '' ?>">
              Todos los Servicios
              <small>Ecosistema de salud integral</small>
            </a>
            <a href="/servicios/ayurveda" class="dropdown-item <?= $activeSection === 'servicios-ayurveda' ? 'active' : '' ?>">
              Ayurveda
              <small>Consultas Dosha y terapias</small>
            </a>
            <a href="/servicios/yoga" class="dropdown-item <?= $activeSection === 'servicios-yoga' ? 'active' : '' ?>">
              Yoga
              <small>Presencial, online y terapéutico</small>
            </a>
            <a href="/servicios/habitos-rutinas" class="dropdown-item <?= $activeSection === 'servicios-habitos' ? 'active' : '' ?>">
              Hábitos y Rutinas
              <small>Coaching, Dinacharya y descanso</small>
            </a>
          </div>
        </div>

        <a href="/retiros" class="nav-link <?= $activeSection === 'retiros' ? 'active' : '' ?>">Retiros</a>
        <a href="/tienda" class="nav-link <?= $activeSection === 'tienda' ? 'active' : '' ?>">Tienda</a>
        <a href="/quienes-somos" class="nav-link <?= $activeSection === 'quienes-somos' ? 'active' : '' ?>">Quiénes Somos</a>
        <a href="/contacto" class="nav-link <?= $activeSection === 'contacto' ? 'active' : '' ?>">Contacto</a>
      </nav>

      <div class="header-actions">
        <a href="/reservar" class="btn btn-primary btn-sm header-cta-desktop">Agendar Consulta</a>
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
          <div style="display:flex; gap:12px; flex-wrap:wrap;">
            <a href="/tienda" class="btn btn-outline btn-sm">Ir a la Tienda</a>
            <a href="/retiros" class="btn btn-primary btn-sm">Ver Retiros</a>
          </div>
        </div>

        <div class="grid-3">
          <?php foreach (array_slice($productSlugs, 0, 2) as $slug):
            if (!isset($UX_PRODUCTS[$slug])) continue;
            $p = $UX_PRODUCTS[$slug];
          ?>
          <article class="card card-interactive product-card">
            <a href="/tienda/<?= $p['slug'] ?>" class="product-media">
              <span class="badge <?= $p['badge_accent'] ? 'badge-accent' : '' ?>"><?= htmlspecialchars($p['badge']) ?></span>
              <img src="<?= $p['image'] ?>" alt="<?= htmlspecialchars($p['name']) ?>">
            </a>
            <div class="product-body">
              <div class="product-cat"><?= htmlspecialchars($p['category_label']) ?></div>
              <h3 class="product-title"><a href="/tienda/<?= $p['slug'] ?>"><?= htmlspecialchars($p['name']) ?></a></h3>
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
                  data-image="<?= $p['image'] ?>"
                  data-url="/tienda/<?= $p['slug'] ?>"
                >Añadir</button>
              </div>
            </div>
          </article>
          <?php endforeach; ?>

          <article class="card card-interactive product-card">
            <a href="/retiros/<?= $retreat['slug'] ?>" class="product-media">
              <span class="badge badge-accent">Retiro Presencial</span>
              <img src="<?= $retreat['image'] ?>" alt="<?= htmlspecialchars($retreat['name']) ?>">
            </a>
            <div class="product-body">
              <div class="product-cat"><?= htmlspecialchars($retreat['dates']) ?></div>
              <h3 class="product-title"><a href="/retiros/<?= $retreat['slug'] ?>"><?= htmlspecialchars($retreat['name']) ?></a></h3>
              <p class="product-desc"><?= htmlspecialchars($retreat['short_desc']) ?></p>
              <div class="product-footer">
                <span class="product-price"><?= ux_mxn($retreat['price']) ?></span>
                <a href="/retiros/<?= $retreat['slug'] ?>" class="btn btn-outline btn-sm">Ver retiro</a>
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
          <a href="/" class="footer-logo" aria-label="<?= UX_BRAND['name'] ?>">
            <img src="<?= UX_BRAND['logo_linen'] ?>" alt="<?= UX_BRAND['name'] ?>">
          </a>
          <p class="footer-desc">
            Nutrición holística, Ayurveda y salud integral desde el corazón de la tierra. Recibe cartas mensuales con recetas medicinales y fechas de retiros.
          </p>
          <form class="newsletter-form" aria-label="Suscripción a newsletter">
            <input type="email" placeholder="Tu correo electrónico" required aria-label="Correo electrónico">
            <button type="submit" class="btn btn-accent btn-sm">Suscribirme</button>
          </form>
          <div class="newsletter-msg" aria-live="polite"></div>
        </div>

        <div class="footer-col">
          <h4>Servicios y Nutrición</h4>
          <ul class="footer-links">
            <li><a href="/nutricion">Nutrición Holística</a></li>
            <li><a href="/nutricion/planes">Planes 1 a 1</a></li>
            <li><a href="/nutricion/programas">Programas Detox &amp; Ayurveda</a></li>
            <li><a href="/servicios/ayurveda">Ayurveda</a></li>
            <li><a href="/servicios/yoga">Yoga Consciente</a></li>
            <li><a href="/servicios/habitos-rutinas">Hábitos y Rutinas</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Retiros y Tienda</h4>
          <ul class="footer-links">
            <li><a href="/retiros">Catálogo de Retiros</a></li>
            <li><a href="/retiros/silencio-y-tierra-valle-de-bravo">Silencio &amp; Tierra · Valle de Bravo</a></li>
            <li><a href="/tienda">Tienda Botánica</a></li>
            <li><a href="/quienes-somos">Quiénes Somos</a></li>
            <li><a href="/reservar">Agendar Consulta</a></li>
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
            <a href="/contacto" class="social-btn" aria-label="Instagram"><svg class="icon" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5" /><circle cx="12" cy="12" r="4" /><circle cx="17.5" cy="6.5" r="0.5" /></svg></a>
            <a href="/contacto" class="social-btn" aria-label="Pinterest"><svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M10 17l2-7" /><path d="M9.5 11.5c0-2 1.5-3.5 3.5-3.5s3 1.2 3 2.8c0 1.8-1.2 3.2-2.7 3.2-.9 0-1.6-.5-1.8-1.2" /></svg></a>
            <a href="<?= UX_BRAND['whatsapp'] ?>" target="_blank" rel="noopener" class="social-btn" aria-label="WhatsApp"><svg class="icon" viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 8.5 8.5 0 0 1-3.8-.9L3 20.5l1.5-4.9A8.4 8.4 0 1 1 21 11.5z" /></svg></a>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; 2026 <?= UX_BRAND['name'] ?>. Todos los derechos reservados. Precios en pesos mexicanos (MXN).</span>
        <div class="footer-legal">
          <a href="/contacto#privacidad">Aviso de Privacidad</a>
          <a href="/contacto#terminos">Términos y Condiciones</a>
          <a href="/contacto#envios">Envíos en México</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Backdrop y Drawers -->
  <div id="drawer-backdrop" class="mobile-nav-backdrop"></div>

  <aside id="mobile-nav-drawer" class="mobile-nav-drawer" aria-label="Menú móvil">
    <div class="drawer-header">
      <a href="/" class="brand-logo"><img src="<?= UX_BRAND['logo_sage'] ?>" alt="<?= UX_BRAND['name'] ?>" style="height:24px;"></a>
      <button type="button" class="icon-close-btn" data-close-overlay aria-label="Cerrar menú">&times;</button>
    </div>
    <nav class="mobile-nav-links">
      <a href="/nutricion" class="<?= $activeSection === 'nutricion' ? 'active' : '' ?>">Nutrición Holística</a>
      <a href="/nutricion/planes" class="sub-link <?= $activeSection === 'nutricion-planes' ? 'active' : '' ?>">Planes 1 a 1</a>
      <a href="/nutricion/programas" class="sub-link <?= $activeSection === 'nutricion-programas' ? 'active' : '' ?>">Programas Detox &amp; Ayurveda</a>
      <a href="/servicios" class="<?= $activeSection === 'servicios' ? 'active' : '' ?>">Servicios</a>
      <a href="/servicios/ayurveda" class="sub-link <?= $activeSection === 'servicios-ayurveda' ? 'active' : '' ?>">Ayurveda</a>
      <a href="/servicios/yoga" class="sub-link <?= $activeSection === 'servicios-yoga' ? 'active' : '' ?>">Yoga</a>
      <a href="/servicios/habitos-rutinas" class="sub-link <?= $activeSection === 'servicios-habitos' ? 'active' : '' ?>">Hábitos y Rutinas</a>
      <a href="/retiros" class="<?= $activeSection === 'retiros' ? 'active' : '' ?>">Retiros</a>
      <a href="/tienda" class="<?= $activeSection === 'tienda' ? 'active' : '' ?>">Tienda</a>
      <a href="/quienes-somos" class="<?= $activeSection === 'quienes-somos' ? 'active' : '' ?>">Quiénes Somos</a>
      <a href="/contacto" class="<?= $activeSection === 'contacto' ? 'active' : '' ?>">Contacto</a>
    </nav>
    <div style="margin-top: 20px;">
      <a href="/reservar" class="btn btn-primary btn-full">Agendar Consulta</a>
    </div>
  </aside>

  <aside id="cart-drawer" class="cart-drawer" aria-label="Carrito de compra">
    <div class="drawer-header">
      <h3 style="font-size: 1.55rem;">Tu Carrito Ukux Ulew</h3>
      <button type="button" class="icon-close-btn" data-close-overlay aria-label="Cerrar carrito">&times;</button>
    </div>
    <div data-cart-list class="cart-items"></div>
    <div class="cart-summary">
      <div class="summary-row"><span class="text-secondary">Subtotal</span><strong data-cart-subtotal>$0 MXN</strong></div>
      <div class="summary-row"><span class="text-secondary">Envío (cortesía desde $1,500 MXN)</span><span data-cart-shipping>Cortesía</span></div>
      <div class="summary-row summary-total"><span>Total</span><span data-cart-total>$0 MXN</span></div>
      <a href="/reservar?modo=pedido" class="btn btn-primary btn-full">Ir al Checkout Unificado</a>
    </div>
  </aside>

  <script src="/assets/js/app.js"></script>
</body>
</html>
<?php
}
