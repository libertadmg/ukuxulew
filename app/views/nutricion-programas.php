<?php
ux_header(
    'Programas Detox y Nutrición Ayurvédica — Ukux Ulew',
    'Protocolos guiados de reinicio digestivo, microbiota y detox ayurvédico estacional en pesos mexicanos (MXN) en Ukux Ulew.',
    'nutricion-programas'
);
?>

<section class="section section-main section-pb-sm">
  <div class="container">
    <nav class="breadcrumb" aria-label="Ruta de navegación">
      <a href="<?= htmlspecialchars(ux_url('/')) ?>">Inicio</a> <span>/</span> <a href="<?= htmlspecialchars(ux_url('/nutricion')) ?>">Nutrición</a> <span>/</span> <span>Programas Detox &amp; Ayurveda</span>
    </nav>

    <div class="subnav-bar">
      <a href="<?= htmlspecialchars(ux_url('/nutricion')) ?>" class="filter-pill">Resumen Nutrición</a>
      <a href="<?= htmlspecialchars(ux_url('/nutricion/planes')) ?>" class="filter-pill">Planes 1 a 1</a>
      <a href="<?= htmlspecialchars(ux_url('/nutricion/programas')) ?>" class="filter-pill active">Programas Detox &amp; Ayurveda</a>
    </div>

    <div class="section-header section-header-tight">
      <span class="eyebrow">Protocolos Guiados</span>
      <h1 class="display-title">Programas Detox y <em>Nutrición Ayurvédica</em></h1>
      <p class="lead">Protocolos cálidos y fisiológicos —sin jugos extremos ni ayunos agresivos— diseñados para desinflamar, depurar suavemente y fortalecer tu digestión.</p>
    </div>

    <div class="grid-3">
      <article class="card plan-card">
        <span class="plan-duration">Protocolo Estacional &bull; 14 Días</span>
        <h3>Detox Ayurvédico Kitchari</h3>
        <p class="plan-intro">Depuración tibia de cambio de estación con comidas de fácil asimilación, caldos especiados e infusiones carminativas.</p>
        <div class="plan-price"><?= ux_mxn(2950) ?> <span>/ programa completo</span></div>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Guía diaria de 3 fases: preparación, reinicio y reintroducción</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Recetario de kitchari medicinal y leches doradas</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>2 sesiones grupales en vivo de acompañamiento</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Detox+Ayurv%C3%A9dico+Kitchari+14+D%C3%ADas')) ?>" class="btn btn-outline btn-full">Inscribirme al Detox</a>
      </article>

      <article class="card plan-card featured">
        <span class="plan-tag">Más elegido</span>
        <span class="plan-duration">Protocolo Digestivo &bull; 6 Semanas</span>
        <h3>Reinicio Digestivo &amp; Microbiota</h3>
        <p class="plan-intro">Programa antiinflamatorio suave enfocado en distensión abdominal, digestión lenta y reparación intestinal.</p>
        <div class="plan-price"><?= ux_mxn(4800) ?> <span>/ protocolo completo</span></div>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>3 sesiones individuales (inicio, semana 3 y cierre)</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Plan de caldos, fermentados suaves y reintroducción guiada</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Incluye frasco de Infusión Digestiva Agni (envío incluido)</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Diario de síntomas y seguimiento semanal</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Reinicio+Digestivo+6+Semanas')) ?>" class="btn btn-primary btn-full">Reservar Protocolo</a>
      </article>

      <article class="card plan-card">
        <span class="plan-duration">Salud Femenina &bull; 8 Semanas</span>
        <h3>Nutrición &amp; Equilibrio Hormonal</h3>
        <p class="plan-intro">Alimentación sincronizada con tu ciclo, regulación glucémica y soporte adaptógeno para energía estable.</p>
        <div class="plan-price"><?= ux_mxn(5600) ?> <span>/ programa completo</span></div>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>4 sesiones individuales + lectura de marcadores hormonales</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Recetario antiinflamatorio rico en grasas saludables</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Rutinas de descanso y manejo del estrés cotidiano</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Nutrici%C3%B3n+y+Equilibrio+Hormonal')) ?>" class="btn btn-outline btn-full">Reservar Programa</a>
      </article>
    </div>
  </div>
</section>

<!-- Cross-linking obligatorio -->
<?php ux_related_block(['ghee-artesanal-ecologico', 'kit-ritual-dinacharya'], 'agua-y-raiz-oaxaca', 'section-alt'); ?>

<?php ux_footer('nutricion-programas'); ?>
