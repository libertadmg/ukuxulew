<?php
ux_header(
    'Ukux Ulew — Prontuario Informativo de Salud, Nutrición y Bienestar Integral',
    'Biblioteca viva y prontuario editorial de Ukux Ulew (Corazón de la Tierra): guías prácticas de salud integral, nutrición consciente, Ayurveda, boticario informativo y calma cotidiana.',
    'home'
);
?>

<!-- 1. Hero Editorial del Prontuario -->
<section class="hero section-main">
  <div class="container hero-grid">
    <div>
      <span class="eyebrow">Prontuario Editorial &bull; Corazón de la Tierra.</span>
      <h1 class="display-title">Conocimiento vivo para <em>volver a tu raíz</em></h1>
      <p class="lead">
        Ukux Ulew es un prontuario informativo de acceso abierto sobre salud integral, nutrición consciente y saberes ancestrales. Aquí reunimos guías claras, prácticas y sin dogmas para acompañar tu descanso, digestión, movimiento y calma cotidiana.
      </p>
      <div class="hero-actions">
        <a href="#empezar" class="btn btn-primary">¿Por dónde empezar?</a>
        <a href="<?= htmlspecialchars(ux_url('/glosario')) ?>" class="btn btn-outline">Consultar Glosario A–Z</a>
      </div>
      <div class="hero-meta">
        <div class="hero-meta-item">
          <strong>Salud Integral</strong>
          <span>Ritmos circadianos, calma y hábitos diarios</span>
        </div>
        <div class="hero-meta-item">
          <strong>Nutrición Real</strong>
          <span>Fuego digestivo, estaciones y especias</span>
        </div>
        <div class="hero-meta-item">
          <strong>Ayurveda Vivo</strong>
          <span>Doshas, boticario y presencia corporal</span>
        </div>
      </div>
    </div>

    <div class="hero-media">
      <div class="hero-img-frame arch">
        <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/hero-inicio.jpg')) ?>" alt="Alimentos botánicos orgánicos, higos frescos, hierbas y cerámica artesanal">
      </div>
      <div class="floating-note">
        <div class="note-label">Criterio Ukux Ulew</div>
        <p>«Comprender cómo funciona tu cuerpo en cada estación es la forma más amable de cuidarte.»</p>
      </div>
    </div>
  </div>
</section>

<!-- 2. Bloque: ¿Por dónde empezar? -->
<section id="empezar" class="section section-alt">
  <div class="container">
    <div class="section-header-split">
      <div>
        <span class="eyebrow">Rutas de Lectura</span>
        <h2 class="section-title">¿Por dónde <em>empezar</em>?</h2>
        <p class="lead">Elige el punto de partida que mejor responda a lo que tu cuerpo y tu rutina necesitan observar hoy.</p>
      </div>
      <a href="<?= htmlspecialchars(ux_url('/acerca')) ?>" class="btn btn-outline btn-sm">Criterio editorial</a>
    </div>

    <div class="grid-2" style="margin-bottom:30px">
      <article class="card card-interactive pillar-card">
        <span class="tag-soft">Digestión y Energía</span>
        <h3>Quiero mejorar mi digestión</h3>
        <p>Explora cómo dialogan el concepto ayurvédico de <em>Agni</em> (fuego digestivo) y la ciencia de la microbiota: señales de equilibrio, horarios, fibra y fermentados cotidianos.</p>
        <a href="<?= htmlspecialchars(ux_url('/nutricion/fuego-digestivo-y-microbiota')) ?>" class="link-arrow">Leer guía de Agni y microbiota <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>

      <article class="card card-interactive pillar-card">
        <span class="tag-soft">Descanso y Luz</span>
        <h3>Busco descansar mejor</h3>
        <p>Comprende cómo la luz natural, la temperatura y la higiene nocturna sincronizan tus relojes biológicos para favorecer un sueño profundo y un despertar lúcido.</p>
        <a href="<?= htmlspecialchars(ux_url('/salud/ritmo-circadiano-y-descanso')) ?>" class="link-arrow">Leer guía de ritmo circadiano <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>

      <article class="card card-interactive pillar-card">
        <span class="tag-soft">Autoconocimiento</span>
        <h3>Quiero entender el Ayurveda</h3>
        <p>Descubre los tres Doshas (<em>Vata</em>, <em>Pitta</em> y <em>Kapha</em>) como un mapa práctico de cualidades elementales para leer tus cambios físicos y emocionales sin etiquetas rígidas.</p>
        <a href="<?= htmlspecialchars(ux_url('/ayurveda/doshas')) ?>" class="link-arrow">Explorar guía de los Doshas <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>

      <article class="card card-interactive pillar-card">
        <span class="tag-soft">Vida Cotidiana</span>
        <h3>Deseo crear rutinas sostenibles</h3>
        <p>Aprende a diseñar un esquema realista de mañana, mediodía y noche (<em>Dinacharya</em>) adaptado a tu ritmo laboral y familiar, sin culpas ni perfeccionismo.</p>
        <a href="<?= htmlspecialchars(ux_url('/salud/habitos-cotidianos')) ?>" class="link-arrow">Leer guía de hábitos sostenibles <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>
    </div>

    <div class="card ux-assessment mt-lg" id="ux-self-assessment">
      <div class="ux-assessment-head">
        <div>
          <span class="tag-soft">Orientación Local · Sin registro</span>
          <h3>¿No sabes por dónde empezar?</h3>
          <p class="ux-assessment-sub">Responde dos preguntas rápidas en tu navegador para descubrir qué guía del prontuario te conviene leer primero. No se envía ni guarda ningún dato.</p>
        </div>
      </div>
      <div class="ux-assessment-grid">
        <fieldset class="ux-assessment-group">
          <legend>1. ¿Qué sientes más presente esta semana?</legend>
          <div class="ux-assessment-options">
            <label class="ux-choice-pill"><input type="radio" name="ux_focus" value="digestion"> Pesadez digestiva o inflamación</label>
            <label class="ux-choice-pill"><input type="radio" name="ux_focus" value="descanso"> Cansancio o sueño poco reparador</label>
            <label class="ux-choice-pill"><input type="radio" name="ux_focus" value="calma"> Tensión mental o estrés sostenido</label>
            <label class="ux-choice-pill"><input type="radio" name="ux_focus" value="rutina"> Falta de estructura en mis horarios</label>
          </div>
        </fieldset>
        <fieldset class="ux-assessment-group">
          <legend>2. ¿Cómo prefieres abordar el tema hoy?</legend>
          <div class="ux-assessment-options">
            <label class="ux-choice-pill"><input type="radio" name="ux_style" value="practica"> Acciones prácticas en casa</label>
            <label class="ux-choice-pill"><input type="radio" name="ux_style" value="ayurveda"> Comprenderlo desde el Ayurveda</label>
            <label class="ux-choice-pill"><input type="radio" name="ux_style" value="plantas"> Consultar plantas e infusiones</label>
          </div>
        </fieldset>
      </div>
      <div id="ux-assessment-result" class="ux-assessment-result" aria-live="polite" hidden></div>
    </div>
  </div>
</section>

<!-- 3. Mosaico de los 5 Pilares Informativos -->
<section class="section section-main">
  <div class="container">
    <div class="section-header-split">
      <div>
        <span class="eyebrow">Mapa del Prontuario</span>
        <h2 class="section-title">Cinco pilares de <em>consulta</em></h2>
        <p class="lead">Cada sección reúne guías de fondo, cuadros comparativos y recomendaciones aplicables en casa.</p>
      </div>
      <a href="<?= htmlspecialchars(ux_url('/glosario')) ?>" class="btn btn-primary btn-sm">Ir al Glosario</a>
    </div>

    <div class="grid-3 mb-md">
      <article class="card card-interactive pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
        </div>
        <h3>Salud Integral</h3>
        <p>Ritmo circadiano, regulación del sistema nervioso frente al estrés y hábitos cotidianos sostenibles.</p>
        <a href="<?= htmlspecialchars(ux_url('/salud')) ?>" class="link-arrow">Explorar Salud <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>

      <article class="card card-interactive pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M12 3c2 3.5 5 6 5 10a5 5 0 0 1-10 0c0-2.8 1.6-5.2 3-7 0 2 1 3 2 3 0-2.4-.2-4 0-6z" /></svg>
        </div>
        <h3>Nutrición Consciente</h3>
        <p>Alimento como medicina viva: fuego digestivo, cocina estacional (<em>Ritucharya</em>) y especias cotidianas.</p>
        <a href="<?= htmlspecialchars(ux_url('/nutricion')) ?>" class="link-arrow">Explorar Nutrición <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>

      <article class="card card-interactive pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4" /><path d="M12 2v3M12 19v3M4.93 4.93l2.12 2.12M16.95 16.95l2.12 2.12M2 12h3M19 12h3" /></svg>
        </div>
        <h3>Sabiduría Ayurvédica</h3>
        <p>Introducción práctica al Ayurveda, constitución y desequilibrio de los Doshas y usos de la miel y grasas nobles.</p>
        <a href="<?= htmlspecialchars(ux_url('/ayurveda')) ?>" class="link-arrow">Explorar Ayurveda <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>
    </div>

    <div class="grid-2">
      <article class="card card-interactive pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M12 21V9" /><path d="M12 13C8.5 13 6 10.5 6 7C9.5 7 12 9.5 12 13Z" /><path d="M12 10C15.5 10 18 7.5 18 4C14.5 4 12 6.5 12 10Z" /></svg>
        </div>
        <h3>Boticario Informativo</h3>
        <p>Enciclopedia botánica de consulta por planta o materia noble: perfil tradicional, preparación casera y precauciones de uso.</p>
        <a href="<?= htmlspecialchars(ux_url('/boticario')) ?>" class="link-arrow">Consultar Boticario <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>

      <article class="card card-interactive pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><circle cx="12" cy="5" r="2" /><path d="M4 17c2-3 5-4 8-4s6 1 8 4" /><path d="M12 13v6" /></svg>
        </div>
        <h3>Movimiento y Calma</h3>
        <p>Secuencias suaves de movilidad, respiración consciente (<em>Pranayama</em>) y pausas restaurativas para practicar en casa.</p>
        <a href="<?= htmlspecialchars(ux_url('/bienestar')) ?>" class="link-arrow">Explorar Movimiento y Calma <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>
    </div>
  </div>
</section>

<!-- 4. Destacado de Filosofía ("Corazón de la Tierra") y Glosario -->
<section class="section section-alt">
  <div class="container grid-2 grid-align-center">
    <div class="hero-img-frame">
      <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/filosofia-hero.jpg')) ?>" alt="Hierbas medicinales secas, cerámica artesanal y miel natural cruda">
    </div>
    <div>
      <span class="eyebrow">Filosofía y Raíz</span>
      <h2 class="section-title">Ukux Ulew: <em>Corazón de la Tierra</em></h2>
      <p class="lead mb-md">
        Durante más de 15 años nuestra red colaborativa ha entretejido saberes ancestrales y criterio contemporáneo con un principio ético claro: honrar la tierra, evitar dogmas y acercar herramientas prácticas de cuidado cotidiano.
      </p>
      <div class="btn-group">
        <a href="<?= htmlspecialchars(ux_url('/filosofia')) ?>" class="btn btn-primary">Leer Filosofía y Raíz</a>
        <a href="<?= htmlspecialchars(ux_url('/glosario')) ?>" class="btn btn-outline">Glosario de Conceptos</a>
      </div>
    </div>
  </div>
</section>

<?php ux_related_guides(['ritmo-circadiano-y-descanso', 'fuego-digestivo-y-microbiota', 'doshas'], 'section-main'); ?>

<?php ux_footer('home'); ?>
