<?php
ux_header(
    'Filosofía y Raíz: Corazón de la Tierra — Ukux Ulew',
    'Conoce la filosofía editorial de Ukux Ulew — Corazón de la Tierra: saberes ancestrales, ética ecológica, linaje medicina y puente entre tradición y ciencia.',
    'filosofia'
);
?>

<!-- 1. Hero Editorial · Nosotras & Corazón de la Tierra -->
<section class="hero section-main">
  <div class="container">
    <?php ux_breadcrumbs([['label' => 'Inicio', 'url' => '/'], ['label' => 'Filosofía y Raíz']]); ?>
    <div class="hero-grid">
      <div>
        <span class="eyebrow">Raíz Editorial &bull; Ukux Ulew &mdash; Corazón de la Tierra</span>
        <h1 class="display-title">Saberes ancestrales para entretejer <em>bienestar en la vida diaria</em></h1>
        <p class="lead">
          En Ukux Ulew confiamos en los elementos naturales y en el conocimiento compartido para cuidarnos y escucharnos en la cotidianidad. Este prontuario reúne principios de salud, nutrición y tradición botánica en armonía con el planeta y todos los seres vivos.
        </p>

        <div class="chip-list">
          <span class="chip">Saberes ancestrales</span>
          <span class="chip">Rutinas cotidianas</span>
          <span class="chip">Alimentación viva</span>
          <span class="chip">Ética ecológica</span>
          <span class="chip">Redes colaborativas</span>
        </div>

        <div class="hero-actions">
          <a href="<?= htmlspecialchars(ux_url('/salud')) ?>" class="btn btn-primary">Explorar Salud Integral</a>
          <a href="<?= htmlspecialchars(ux_url('/boticario')) ?>" class="btn btn-outline">Consultar Boticario</a>
        </div>
      </div>

      <div class="hero-media">
        <div class="hero-img-frame arch">
          <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/filosofia-hero.jpg')) ?>" alt="Hierbas medicinales secas, cerámica artesanal, miel natural cruda y hojas de salvia sobre lino cálido">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 2. Sección 01 · Redes con Conciencia y Corazón (+15 años de camino) -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">01 / Comunidad y Pureza</span>
      <h2 class="section-title">Redes con <em>conciencia y corazón</em></h2>
      <p class="lead">
        Somos una red de mujeres y hombres que desde hace más de 15 años explora con conciencia, empatía y corazón saberes ancestrales de distintas regiones y culturas para compartir conocimiento práctico, rutinas y principios botánicos que dinamizan el bienestar cotidiano.
      </p>
    </div>

    <div class="grid-4">
      <article class="card pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M12 21s-7-4.5-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 11c0 5.5-7 10-7 10z" /></svg>
        </div>
        <h3>Libre de crueldad animal</h3>
        <p>Fórmulas éticas y respetuosas con todos los seres vivientes.</p>
      </article>

      <article class="card pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M12 21V9" /><path d="M12 13C8.5 13 6 10.5 6 7C9.5 7 12 9.5 12 13Z" /><path d="M12 10C15.5 10 18 7.5 18 4C14.5 4 12 6.5 12 10Z" /></svg>
        </div>
        <h3>Sin químicos tóxicos</h3>
        <p>Cero parabenos ni conservantes dañinos en nuestras sinergias.</p>
      </article>

      <article class="card pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M12 2.7c-3.8 5.1-6.5 8.5-6.5 12a6.5 6.5 0 0 0 13 0c0-3.5-2.7-6.9-6.5-12z" /></svg>
        </div>
        <h3>Cero derivados del petróleo</h3>
        <p>Exclusivamente aceites vegetales puros y materias botánicas nobles.</p>
      </article>

      <article class="card pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M8 14s1.5 2 4 2 4-2 4-2" /><path d="M12 7v5" /></svg>
        </div>
        <h3>Orgánico y sin refinar</h3>
        <p>Sin materias primas sintéticas; ingredientes vivos lo más orgánicos posible.</p>
      </article>
    </div>
  </div>
</section>

<!-- 3. Sección 02 · Mujeres y Hombres Medicina (Linaje e Inspiración) -->
<section class="section section-main">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">02 / Linaje e Inspiración</span>
      <h2 class="section-title">Mujeres y <em>hombres medicina</em></h2>
    </div>

    <div class="filosofia-lineage-grid">
      <article class="card filosofia-quote-card">
        <div class="filosofia-quote-mark" aria-hidden="true">&ldquo;</div>
        <blockquote class="filosofia-quote-text">
          La abuela Ayawitl &mdash;gran sabia de la medicina del temazcalli, la palabra sanadora, las plantas y el canto&mdash; nos abrió una ventana luminosa hacia la sabiduría de mujeres y hombres medicina coherentes, conscientes e impecables.
        </blockquote>
      </article>

      <article class="card filosofia-inspiration-card">
        <div>
          <div class="filosofia-practice-top">
            <span class="eyebrow mb-none">Inspiración Viva</span>
            <span class="icon-circle filosofia-icon-sm" aria-hidden="true">
              <svg class="icon" viewBox="0 0 24 24"><path d="M4 12v0M8 8v8M12 5v14M16 8v8M20 12v0" /></svg>
            </span>
          </div>
          <h3>Rising Appalachia</h3>
          <p class="text-secondary">
            La música, la palabra y la tierra reflejan profundamente lo que nos ha inspirado y movido durante años. Te invitamos a descubrir la propuesta artística y comunitaria de Rising Appalachia.
          </p>
        </div>

        <a href="https://www.risingappalachia.com" target="_blank" rel="noopener noreferrer" class="link-arrow">
          Visitar Rising Appalachia
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
        </a>
      </article>
    </div>
  </div>
</section>

<!-- 4. Sección 03 · Rutinas Ayurvédicas para el Bienestar Sostenible -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">03 / Ciencia y Tradición</span>
      <h2 class="section-title">Rutinas ayurvédicas para el <em>bienestar sostenible</em></h2>
      <p class="lead">
        El equilibrio y la armonía nacen de hábitos cotidianos sostenibles. Unimos la sabiduría del Ayurveda con la evidencia científica contemporánea en dos prácticas fundamentales:
      </p>
    </div>

    <div class="grid-2 grid-align-stretch">
      <article class="card filosofia-practice-card">
        <div class="filosofia-practice-top">
          <span class="tag-soft">01 &bull; Ritmo Circadiano</span>
          <svg class="icon icon-lg filosofia-practice-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v3M5.6 5.6l2.1 2.1M18.4 5.6l-2.1 2.1M3 16h18" /><path d="M7 16a5 5 0 0 1 10 0" /></svg>
        </div>
        <h3>Levantarse temprano: un regalo para tu salud mental y física</h3>
        <p class="text-secondary">
          Culturas de todo el mundo han honrado la quietud del amanecer. Hoy la ciencia confirma que la exposición a la luz solar matutina regula el ritmo circadiano, mejora el sueño profundo y favorece la claridad mental, abriendo un espacio sereno para meditar, moverte y organizar tu día con menos estrés.
        </p>
      </article>

      <article class="card filosofia-practice-card">
        <div class="filosofia-practice-top">
          <span class="tag-soft">02 &bull; Fuego Digestivo</span>
          <svg class="icon icon-lg filosofia-practice-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3c2 3.5 5 6 5 10a5 5 0 0 1-10 0c0-2.8 1.6-5.2 3-7 0 2 1 3 2 3 0-2.4-.2-4 0-6z" /></svg>
        </div>
        <h3>Fortalecer el Agni: optimizando tu digestión</h3>
        <p class="text-secondary">
          Para el Ayurveda una digestión eficiente es la raíz de la vitalidad; la ciencia respalda su vínculo directo con la absorción de nutrientes y el sistema inmune. Cultivamos el Agni con alimentos adecuados, cocción tibia y especias medicinales como la cúrcuma, reconocida por su acción antiinflamatoria y antioxidante.
        </p>
      </article>
    </div>
  </div>
</section>

<!-- 5. Sección 04 · La Miel en el Ayurveda: Medicina Viva -->
<section class="section section-main">
  <div class="container filosofia-honey-grid">
    <div class="hero-img-frame">
      <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/filosofia-miel.jpg')) ?>" alt="Miel orgánica cruda cayendo de un cucharón de madera sobre cerámica artesanal junto a cúrcuma y manzanilla">
    </div>

    <div>
      <span class="eyebrow">04 / Boticario Ancestral</span>
      <h2 class="section-title">La miel en el Ayurveda: una <em>auténtica medicina</em></h2>
      <p class="lead mb-md">
        En el Ayurveda la miel cruda y sin refinar es considerada una medicina viva que, usada con conocimiento, ayuda a armonizar distintos desequilibrios tanto a nivel interno como en aplicaciones externas.
      </p>

      <div class="filosofia-honey-cards">
        <article class="card filosofia-benefit-card">
          <svg class="icon filosofia-benefit-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 4v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z" /></svg>
          <h3>Potente antibacteriano</h3>
          <p>Acción antibacteriana natural a nivel interno y externo.</p>
        </article>

        <article class="card filosofia-benefit-card">
          <svg class="icon filosofia-benefit-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-4.5-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 11c0 5.5-7 10-7 10z" /></svg>
          <h3>Cicatrizante natural</h3>
          <p>Favorece la regeneración suave de piel y mucosas.</p>
        </article>

        <article class="card filosofia-benefit-card">
          <svg class="icon filosofia-benefit-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4" /><path d="M12 2v3M12 19v3M4.93 4.93l2.12 2.12M16.95 16.95l2.12 2.12M2 12h3M19 12h3" /></svg>
          <h3>Aliado inmune</h3>
          <p>Estimulante y soporte cotidiano del sistema inmunológico.</p>
        </article>
      </div>
    </div>
  </div>
</section>

<!-- 6. Cierre Editorial · Continuar Explorando el Prontuario -->
<section class="section section-alt">
  <div class="container">
    <div class="cta-banner">
      <span class="eyebrow eyebrow-center">Prontuario Ukux Ulew</span>
      <h2 class="section-title">Cerrando el círculo hacia el <em>bienestar</em></h2>
      <p class="lead">
        Construir un esquema propio de armonía comienza con observar el descanso, la digestión y los ciclos de la naturaleza. Continúa tu lectura en las guías fundamentales del prontuario.
      </p>
      <div class="btn-group btn-group-center">
        <a href="<?= htmlspecialchars(ux_url('/salud/habitos-cotidianos')) ?>" class="btn btn-primary">Hábitos Sostenibles (Dinacharya)</a>
        <a href="<?= htmlspecialchars(ux_url('/ayurveda/miel-y-medicina-viva')) ?>" class="btn btn-outline">La Miel y Elementos Vivos</a>
        <a href="<?= htmlspecialchars(ux_url('/glosario')) ?>" class="btn btn-outline">Ir al Glosario A–Z</a>
      </div>
    </div>
  </div>
</section>

<?php ux_related_guides(['salud', 'nutricion', 'ayurveda'], 'section-main'); ?>

<?php ux_footer('filosofia'); ?>
