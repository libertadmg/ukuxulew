<?php
/**
 * Ukux Ulew — Enrutador centralizado del Prontuario Informativo
 */

require_once __DIR__ . '/url.php';
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/layout.php';

$path = ux_request_path();

// Mapa de redirecciones permanentes (301) desde URLs comerciales anteriores
$legacyRedirects = [
    '/tienda' => '/boticario',
    '/servicios' => '/salud',
    '/servicios/ayurveda' => '/ayurveda',
    '/servicios/habitos-rutinas' => '/salud/habitos-cotidianos',
    '/servicios/yoga' => '/bienestar',
    '/nutricion/planes' => '/nutricion',
    '/nutricion/programas' => '/nutricion',
    '/retiros' => '/filosofia',
    '/reservar' => '/contacto',
    '/confirmacion' => '/contacto',
    '/quienes-somos' => '/acerca',
];

if (isset($legacyRedirects[$path])) {
    header('Location: ' . ux_url($legacyRedirects[$path]), true, 301);
    exit;
}

if (preg_match('#^/retiros/([a-z0-9-]+)$#', $path)) {
    header('Location: ' . ux_url('/filosofia'), true, 301);
    exit;
}

if (preg_match('#^/tienda/([a-z0-9-]+)$#', $path, $m)) {
    $legacyProductMap = [
        'infusion-digestiva-agni' => '/boticario/hinojo',
        'elixir-adaptogeno-ashwagandha' => '/boticario/ashwagandha',
        'aceite-corporal-abhyanga' => '/boticario/sesamo-y-rosa',
        'ghee-artesanal-ecologico' => '/boticario/ghee',
        'kit-ritual-dinacharya' => '/boticario/cobre-dinacharya',
        'guia-editorial-nutricion-estacional' => '/nutricion/alimentacion-estacional',
    ];
    $target = $legacyProductMap[$m[1]] ?? '/boticario';
    header('Location: ' . ux_url($target), true, 301);
    exit;
}

// Descarga directa del APK Android desde la raíz del sitio
if ($path === '/descargar-app' || $path === '/ukuxulew.apk') {
    $apkFile = dirname(__DIR__) . '/ukuxulew.apk';
    if (is_file($apkFile)) {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: application/vnd.android.package-archive');
        header('Content-Disposition: attachment; filename="ukuxulew.apk"');
        header('Content-Length: ' . (string) filesize($apkFile));
        header('Cache-Control: no-cache, must-revalidate');
        readfile($apkFile);
        exit;
    }
}

// Rutas estáticas del Prontuario
$staticRoutes = [
    '/' => 'home.php',
    '/aplicacion' => 'aplicacion.php',
    '/filosofia' => 'filosofia.php',
    '/salud' => 'salud.php',
    '/salud/ritmo-circadiano-y-descanso' => 'salud-ritmo-circadiano.php',
    '/salud/sistema-nervioso-y-estres' => 'salud-sistema-nervioso.php',
    '/salud/habitos-cotidianos' => 'salud-habitos.php',
    '/nutricion' => 'nutricion.php',
    '/nutricion/fuego-digestivo-y-microbiota' => 'nutricion-fuego-digestivo.php',
    '/nutricion/alimentacion-estacional' => 'nutricion-estacional.php',
    '/nutricion/especias-y-cocina-viva' => 'nutricion-especias.php',
    '/ayurveda' => 'ayurveda.php',
    '/ayurveda/doshas' => 'ayurveda-doshas.php',
    '/ayurveda/miel-y-medicina-viva' => 'ayurveda-miel.php',
    '/boticario' => 'boticario.php',
    '/bienestar' => 'bienestar.php',
    '/libreria' => 'libreria.php',
    '/glosario' => 'glosario.php',
    '/acerca' => 'acerca.php',
    '/contacto' => 'contacto.php',
];

if (isset($staticRoutes[$path])) {
    $viewFile = __DIR__ . '/views/' . $staticRoutes[$path];
    if (is_file($viewFile)) {
        require $viewFile;
        return;
    }

    // Respaldo temporal para vistas legadas o pendientes de construir
    $guide = null;
    foreach ($UX_GUIDES as $item) {
        if ($item['route'] === $path) {
            $guide = $item;
            break;
        }
    }
    $pageTitle = ($guide['title'] ?? 'Prontuario Ukux Ulew') . ' — Ukux Ulew';
    $pageDesc = $guide['summary'] ?? UX_BRAND['description'];
    ux_header($pageTitle, $pageDesc, $path);
    ?>
    <section class="section section-main">
      <div class="container not-found-box">
        <span class="eyebrow eyebrow-center"><?= htmlspecialchars($guide['category_label'] ?? 'Prontuario Informativo') ?></span>
        <h1 class="display-title"><?= htmlspecialchars($guide['title'] ?? 'Sección en preparación') ?></h1>
        <p class="lead lead-center"><?= htmlspecialchars($pageDesc) ?></p>
        <div class="btn-group btn-group-center">
          <a href="<?= htmlspecialchars(ux_url('/')) ?>" class="btn btn-primary">Volver al Prontuario</a>
          <a href="<?= htmlspecialchars(ux_url('/glosario')) ?>" class="btn btn-outline">Ir al Glosario</a>
        </div>
      </div>
    </section>
    <?php
    ux_footer($path);
    return;
}

// Ruta dinámica para fichas del Boticario Informativo
if (preg_match('#^/boticario/([a-z0-9-]+)$#', $path, $m)) {
    $slug = $m[1];
    if (isset($UX_BOTANICALS[$slug])) {
        $botanical = $UX_BOTANICALS[$slug];
        $viewFile = __DIR__ . '/views/boticario-ficha.php';
        if (is_file($viewFile)) {
            require $viewFile;
            return;
        }

        ux_header($botanical['name'] . ' — Boticario Ukux Ulew', $botanical['short_desc'], $path);
        ?>
        <section class="section section-main">
          <div class="container not-found-box">
            <span class="eyebrow eyebrow-center"><?= htmlspecialchars($botanical['category_label']) ?></span>
            <h1 class="display-title"><?= htmlspecialchars($botanical['name']) ?></h1>
            <p class="lead lead-center"><?= htmlspecialchars($botanical['short_desc']) ?></p>
            <div class="btn-group btn-group-center">
              <a href="<?= htmlspecialchars(ux_url('/boticario')) ?>" class="btn btn-primary">Explorar Boticario</a>
              <a href="<?= htmlspecialchars(ux_url('/glosario')) ?>" class="btn btn-outline">Ir al Glosario</a>
            </div>
          </div>
        </section>
        <?php
        ux_footer($path);
        return;
    }
}

// Página 404 editorial (sin menciones comerciales)
http_response_code(404);
ux_header('Página no encontrada — Ukux Ulew', 'La guía o ficha solicitada no se encuentra en el prontuario.', '');
?>
<section class="section section-main">
  <div class="container not-found-box">
    <span class="eyebrow eyebrow-center">Error 404</span>
    <h1 class="display-title">Esta guía no existe <em>todavía</em></h1>
    <p class="lead lead-center">Te invitamos a volver a la portada del prontuario o consultar el glosario de conceptos y el boticario informativo.</p>
    <div class="btn-group btn-group-center">
      <a href="<?= htmlspecialchars(ux_url('/')) ?>" class="btn btn-primary">Explorar Prontuario</a>
      <a href="<?= htmlspecialchars(ux_url('/glosario')) ?>" class="btn btn-outline">Ir al Glosario</a>
    </div>
  </div>
</section>
<?php
ux_footer('');
