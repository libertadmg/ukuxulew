<?php
ux_header(
    'Ayurveda — Consultas Dosha y Terapias | Ukux Ulew',
    'Consultas constitucionales de Ayurveda, equilibrio de doshas, masaje Abhyanga y protocolos Ritucharya en MXN en Ukux Ulew.',
    'servicios-ayurveda'
);
?>

<section class="hero section-main">
  <div class="container">
    <nav class="breadcrumb" aria-label="Ruta de navegación">
      <a href="<?= htmlspecialchars(ux_url('/')) ?>">Inicio</a> <span>/</span> <a href="<?= htmlspecialchars(ux_url('/servicios')) ?>">Servicios</a> <span>/</span> <span>Ayurveda</span>
    </nav>

    <div class="hero-grid">
      <div>
        <span class="eyebrow">Medicina Ancestral</span>
        <h1 class="display-title">Ayurveda: la ciencia viva del <em>equilibrio constitucional</em></h1>
        <p class="lead">
          Evaluamos tu naturaleza única (Prakriti) y tus desequilibrios actuales (Vikriti) para armonizar digestión, descanso y sistema nervioso con alimentación, especias y terapias tibias.
        </p>
        <div class="hero-actions">
          <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Consulta+Constitucional+Ayurv%C3%A9dica')) ?>" class="btn btn-primary">Agendar Consulta Ayurvédica</a>
          <a href="#doshas" class="btn btn-outline">Conocer los Doshas</a>
        </div>
      </div>

      <div class="hero-media">
        <div class="hero-img-frame landscape">
          <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/ayurveda-hero.jpg')) ?>" alt="Especias ayurvédicas, mortero de piedra, aceites en vidrio ámbar y flores secas">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Los Tres Doshas -->
<section id="doshas" class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Constitución &bull; 01</span>
      <h2 class="section-title">Los tres <em>Doshas</em> que habitan en ti</h2>
      <p class="lead">Cada organismo combina los elementos de la naturaleza en proporciones irrepetibles.</p>
    </div>

    <div class="grid-3">
      <article class="card pillar-card">
        <div class="icon-circle" aria-hidden="true"><svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M3 12h13a3 3 0 1 0-3-3" /><path d="M3 16h9a2.5 2.5 0 1 1-2.5 2.5" /></svg></div>
        <h3>Vata &mdash; Aire &amp; Éter</h3>
        <p>Energía del movimiento, la creatividad y la ligereza. En balance brinda entusiasmo y fluidez mental.</p>
        <div class="dosha-meta">
          <span><strong>Desequilibrio:</strong> sequedad, ansiedad, digestión irregular y sueño ligero.</span>
          <span><strong>Armoniza con:</strong> platos tibios, caldos especiados, ghee, jengibre y rutinas estables.</span>
        </div>
      </article>

      <article class="card pillar-card">
        <div class="icon-circle" aria-hidden="true"><svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M12 3c2 3.5 5 6 5 10a5 5 0 0 1-10 0c0-2.8 1.6-5.2 3-7 0 2 1 3 2 3 0-2.4-.2-4 0-6z" /></svg></div>
        <h3>Pitta &mdash; Fuego &amp; Agua</h3>
        <p>Energía de la transformación, el metabolismo y el enfoque. En calma ofrece lucidez y buena digestión.</p>
        <div class="dosha-meta">
          <span><strong>Desequilibrio:</strong> acidez, inflamación, irritabilidad y exceso de autoexigencia.</span>
          <span><strong>Armoniza con:</strong> hojas verdes, hinojo, cilantro, pétalos de rosa y pausas frescas.</span>
        </div>
      </article>

      <article class="card pillar-card">
        <div class="icon-circle" aria-hidden="true"><svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M12 21V9" /><path d="M12 13C8.5 13 6 10.5 6 7C9.5 7 12 9.5 12 13Z" /><path d="M12 10C15.5 10 18 7.5 18 4C14.5 4 12 6.5 12 10Z" /></svg></div>
        <h3>Kapha &mdash; Tierra &amp; Agua</h3>
        <p>Energía de la estructura, la estabilidad y el sostén emocional. En balance aporta resistencia y calma.</p>
        <div class="dosha-meta">
          <span><strong>Desequilibrio:</strong> pesadez tras comer, letargo matinal y congestión.</span>
          <span><strong>Armoniza con:</strong> comidas ligeras y cálidas, cúrcuma, pimienta negra y movimiento activo.</span>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- Terapias y Consultas -->
<section class="section section-main">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Consultas &amp; Terapias &bull; 02</span>
      <h2 class="section-title">Sesiones de <em>Ayurveda en Ukux Ulew</em></h2>
    </div>

    <div class="grid-3">
      <article class="card plan-card">
        <span class="plan-duration">Online o CDMX &bull; 90 min</span>
        <h3>Consulta Constitucional Ayurvédica</h3>
        <p class="plan-intro">Diagnóstico completo de Prakriti/Vikriti y mapa de alimentación, especias y fitoterapia.</p>
        <div class="plan-price"><?= ux_mxn(2100) ?> <span>/ sesión</span></div>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Lectura constitucional y evaluación de Agni</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Guía personalizada de especias y alimentos afines</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Fórmula de infusiones y rutina diaria sugerida</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Consulta+Constitucional+Ayurv%C3%A9dica')) ?>" class="btn btn-outline btn-full">Reservar Sesión</a>
      </article>

      <article class="card plan-card featured">
        <span class="plan-tag">Experiencia Sensorial</span>
        <span class="plan-duration">Presencial CDMX &bull; 75 min</span>
        <h3>Masaje Abhyanga &amp; Shirodhara</h3>
        <p class="plan-intro">Masaje corporal con aceite medicinal tibio seguido de hilo continuo de aceite en la frente.</p>
        <div class="plan-price"><?= ux_mxn(1850) ?> <span>/ terapia</span></div>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Aceite orgánico macerado elegido para tu dosha</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Relajación profunda del sistema nervioso y sueño</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Infusión Agni tibia al finalizar en sala tranquila</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Masaje+Abhyanga+y+Shirodhara')) ?>" class="btn btn-primary btn-full">Reservar Terapia</a>
      </article>

      <article class="card plan-card">
        <span class="plan-duration">Acompañamiento &bull; 4 Semanas</span>
        <h3>Protocolo Estacional Ritucharya</h3>
        <p class="plan-intro">Transición suave entre estaciones para depurar toxinas metabólicas y renovar energía.</p>
        <div class="plan-price"><?= ux_mxn(3400) ?> <span>/ protocolo</span></div>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>2 sesiones individuales + ajuste de cambio de estación</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Recetario de kitchari medicinal y caldos restaurativos</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Guía de automasaje diario y respiración calmante</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Protocolo+Estacional+Ritucharya')) ?>" class="btn btn-outline btn-full">Reservar Protocolo</a>
      </article>
    </div>
  </div>
</section>

<!-- Cross-linking obligatorio -->
<?php ux_related_block(['aceite-corporal-abhyanga', 'ghee-artesanal-ecologico'], 'agua-y-raiz-oaxaca', 'section-alt'); ?>

<?php ux_footer('servicios-ayurveda'); ?>
