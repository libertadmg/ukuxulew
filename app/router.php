<?php
/**
 * Ukux Ulew — Enrutador centralizado para el árbol completo de rutas limpias
 */

require_once __DIR__ . '/data.php';
require_once __DIR__ . '/layout.php';

$rawPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = '/' . trim($rawPath, '/');
if ($path === '/index.php') {
    $path = '/';
}
// Normalize trailing /index.php if accessed via physical directory shim
if (str_ends_with($path, '/index.php')) {
    $path = substr($path, 0, -10) ?: '/';
}

$staticRoutes = [
    '/' => 'home.php',
    '/nutricion' => 'nutricion.php',
    '/nutricion/planes' => 'nutricion-planes.php',
    '/nutricion/programas' => 'nutricion-programas.php',
    '/servicios' => 'servicios.php',
    '/servicios/ayurveda' => 'servicio-ayurveda.php',
    '/servicios/yoga' => 'servicio-yoga.php',
    '/servicios/habitos-rutinas' => 'servicio-habitos.php',
    '/retiros' => 'retiros.php',
    '/tienda' => 'tienda.php',
    '/quienes-somos' => 'quienes-somos.php',
    '/contacto' => 'contacto.php',
    '/reservar' => 'reservar.php',
];

if (isset($staticRoutes[$path])) {
    require __DIR__ . '/views/' . $staticRoutes[$path];
    return;
}

if (preg_match('#^/retiros/([a-z0-9-]+)$#', $path, $m)) {
    $slug = $m[1];
    if (isset($UX_RETREATS[$slug])) {
        $retreat = $UX_RETREATS[$slug];
        require __DIR__ . '/views/retiro-detalle.php';
        return;
    }
}

if (preg_match('#^/tienda/([a-z0-9-]+)$#', $path, $m)) {
    $slug = $m[1];
    if (isset($UX_PRODUCTS[$slug])) {
        $product = $UX_PRODUCTS[$slug];
        require __DIR__ . '/views/producto-detalle.php';
        return;
    }
}

http_response_code(404);
ux_header('Página no encontrada — Ukux Ulew', 'La página solicitada no existe.', '');
?>
<section class="section section-main">
  <div class="container" style="text-align:center; max-width:620px;">
    <span class="eyebrow" style="justify-content:center;">Error 404</span>
    <h1 class="display-title">Esta ruta no existe <em>todavía</em></h1>
    <p class="lead" style="margin: 0 auto 28px;">Te invitamos a volver al inicio o explorar nuestras consultas de nutrición, servicios, retiros y tienda botánica.</p>
    <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
      <a href="/" class="btn btn-primary">Volver al Inicio</a>
      <a href="/tienda" class="btn btn-outline">Ir a la Tienda</a>
    </div>
  </div>
</section>
<?php
ux_footer('');
