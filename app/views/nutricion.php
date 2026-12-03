<?php
ux_header(
    'Nutrición Holística — Ukux Ulew',
    'Nutrición Holística bio-individual, planes 1 a 1 y programas detox ayurvédicos en Ukux Ulew.',
    'nutricion'
);
?>

<section class="hero section-main">
  <div class="container">
    <div class="subnav-bar" aria-label="Subsecciones de Nutrición">
      <a href="<?= htmlspecialchars(ux_url('/nutricion')) ?>" class="filter-pill active">Resumen Nutrición</a>
      <a href="<?= htmlspecialchars(ux_url('/nutricion/planes')) ?>" class="filter-pill">Planes 1 a 1</a>
      <a href="<?= htmlspecialchars(ux_url('/nutricion/programas')) ?>" class="filter-pill">Programas Detox &amp; Ayurveda</a>
    </div>

    <div class="hero-grid">
      <div>
        <span class="eyebrow">Pilar Principal &bull; Ukux Ulew</span>
        <h1 class="display-title">Nutrición Holística: <em>alimento como medicina cotidiana</em></h1>
        <p class="lead">
          Dejamos atrás las dietas restrictivas para enfocarnos en tu bio-individualidad, el equilibrio de tu microbiota y el poder antiinflamatorio de la cocina real y estacional.
        </p>
        <div class="hero-actions">
          <a href="<?= htmlspecialchars(ux_url('/nutricion/planes')) ?>" class="btn btn-primary">Ver Planes 1 a 1</a>
          <a href="<?= htmlspecialchars(ux_url('/nutricion/programas')) ?>" class="btn btn-outline">Explorar Programas Detox</a>
        </div>
      </div>

      <div class="hero-media">
        <div class="hero-img-frame landscape">
          <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/hero-nutricion.jpg')) ?>" alt="Bowl orgánico de temporada con vegetales asados, semillas germinadas y hierbas frescas">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Metodología en 4 pasos -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Nuestro Método</span>
      <h2 class="section-title">Cuatro pilares para <em>restaurar tu vitalidad</em></h2>
      <p class="lead">Un acompañamiento estructurado, sereno y medible que respeta tus tiempos, preferencias y vida cotidiana.</p>
    </div>

    <div class="grid-4">
      <article class="card step-card">
        <div class="step-num">01</div>
        <h3>Escucha Bio-Individual</h3>
        <p>Evaluamos tu historia clínica, analíticas recientes, ciclos hormonales, descanso y relación emocional con la comida.</p>
      </article>
      <article class="card step-card">
        <div class="step-num">02</div>
        <h3>Digestión y Microbiota</h3>
        <p>Fortalecemos la barrera intestinal y el fuego digestivo (Agni) mediante fibras prebióticas, fermentados y especias suaves.</p>
      </article>
      <article class="card step-card">
        <div class="step-num">03</div>
        <h3>Cocina Estacional</h3>
        <p>Integramos ingredientes de mercado local y principios ayurvédicos para armonizar temperatura, digestibilidad y energía.</p>
      </article>
      <article class="card step-card">
        <div class="step-num">04</div>
        <h3>Integración Sostenible</h3>
        <p>Recetarios sencillos, lista de despensa inteligente y ajustes graduales para que el bienestar se sostenga a largo plazo.</p>
      </article>
    </div>
  </div>
</section>

<!-- Dos caminos de Nutrición -->
<section class="section section-main">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Caminos Nutricionales</span>
      <h2 class="section-title">Elige el formato ideal <em>para tu momento</em></h2>
    </div>

    <div class="grid-2">
      <article class="card pillar-card">
        <span class="eyebrow">Personalizado</span>
        <h3>Planes de Alimentación y Consultas 1 a 1</h3>
        <p>Acompañamiento clínico individual en CDMX u online: desde una Consulta Nutricional Inicial ($1,950 MXN) hasta nuestro Programa Raíz de 12 Semanas ($7,800 MXN).</p>
        <div class="btn-group">
          <a href="<?= htmlspecialchars(ux_url('/nutricion/planes')) ?>" class="btn btn-primary btn-sm">Ver Planes 1 a 1</a>
          <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Consulta+Nutricional+Inicial')) ?>" class="btn btn-outline btn-sm">Agendar ahora</a>
        </div>
      </article>

      <article class="card pillar-card">
        <span class="eyebrow">Protocolos Guiados</span>
        <h3>Programas Detox y Nutrición Ayurvédica</h3>
        <p>Protocolos enfocados de 14 días a 8 semanas para desinflamar, reiniciar tu microbiota y renovar tu energía con menús de kitchari, caldos e infusiones (desde $2,950 MXN).</p>
        <div class="btn-group">
          <a href="<?= htmlspecialchars(ux_url('/nutricion/programas')) ?>" class="btn btn-primary btn-sm">Ver Programas Detox</a>
          <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Reinicio+Digestivo+6+Semanas')) ?>" class="btn btn-outline btn-sm">Inscribirme</a>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- Enfoque Clínico + Sabiduría Ancestral -->
<section class="section section-alt">
  <div class="container grid-2">
    <div>
      <span class="eyebrow">Casos Que Acompañamos</span>
      <h2 class="section-title">Ciencia clínica y <em>sabiduría ancestral</em> en diálogo</h2>
      <p class="lead">Acompañamos procesos digestivos, hormonales y de energía sostenida sin conteo de calorías ni prohibiciones rígidas.</p>
      <div class="chip-list">
        <span class="chip">Fatiga crónica</span>
        <span class="chip">Digestión sensible e inflamación</span>
        <span class="chip">Equilibrio hormonal</span>
        <span class="chip">Estrés y calidad de sueño</span>
        <span class="chip">Salud de la microbiota</span>
        <span class="chip">Alimentación consciente</span>
      </div>
      <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Consulta+Nutricional+Inicial')) ?>" class="btn btn-primary">Hablar sobre mi caso</a>
    </div>
    <div class="hero-img-frame landscape">
      <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/consulta-nutricion.jpg')) ?>" alt="Mesa de consulta holística con cuaderno de lino, taza de cerámica terracota y hierbas botánicas">
    </div>
  </div>
</section>

<!-- Cross-linking obligatorio -->
<?php ux_related_block(['infusion-digestiva-agni', 'ghee-artesanal-ecologico'], 'silencio-y-tierra-valle-de-bravo', 'section-main'); ?>

<?php ux_footer('nutricion'); ?>
