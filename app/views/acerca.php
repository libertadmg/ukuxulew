<?php
ux_header(
    'Quiénes Somos y Criterio Editorial — Ukux Ulew',
    'Origen de Ukux Ulew, red colaborativa, metodología de investigación y redacción del prontuario y aviso ético de salud.',
    'acerca'
);
?>

<section class="hero section-main">
  <div class="container">
    <?php ux_breadcrumbs([
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Acerca del Prontuario'],
    ]); ?>

    <div class="hero-grid">
      <div>
        <span class="eyebrow">Criterio Editorial &bull; Ukux Ulew</span>
        <h1 class="display-title">Conocimiento vivo con <em>raíz, claridad y ética</em></h1>
        <p class="lead">
          <em>Ukux Ulew</em> significa «Corazón de la Tierra». Somos una comunidad y archivo editorial nacido en México con más de quince años de diálogo entre la nutrición integrativa, el Ayurveda tradicional y la observación respetuosa de los ritmos del cuerpo.
        </p>
        <div class="hero-actions">
          <a href="#metodologia" class="btn btn-primary">Cómo redactamos las guías</a>
          <a href="<?= htmlspecialchars(ux_url('/filosofia')) ?>" class="btn btn-outline">Leer nuestra filosofía</a>
        </div>
      </div>

      <div class="hero-media">
        <div class="hero-img-frame landscape">
          <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/quienes-hero.jpg')) ?>" alt="Espacio editorial Ukux Ulew con cerámica artesanal y luz natural">
        </div>
        <div class="floating-note">
          <div class="note-label">Acceso Abierto</div>
          <p>Un prontuario gratuito y libre de intereses comerciales para consultar en casa.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Metodología de Investigación y Redacción -->
<section id="metodologia" class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">01 / Metodología Editorial</span>
      <h2 class="section-title">Cómo se investigan y redactan <em>nuestras guías</em></h2>
      <p class="lead">Cada página del prontuario sigue cuatro principios editoriales para ofrecer información honesta, útil y verificable.</p>
    </div>

    <div class="grid-4">
      <article class="card pillar-card">
        <div class="icon-circle"><svg class="icon" viewBox="0 0 24 24"><path d="M12 3l8 4v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z" /></svg></div>
        <h3>Tradición y Evidencia</h3>
        <p>Diferenciamos con transparencia qué proviene del saber ayurvédico o herbolario tradicional y qué respalda la fisiología y nutrición contemporánea.</p>
      </article>
      <article class="card pillar-card">
        <div class="icon-circle"><svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 8v8M8 12h8" /></svg></div>
        <h3>Lenguaje Llano</h3>
        <p>Evitamos tecnicismos innecesarios y conectamos cada concepto técnico con nuestro <a href="<?= htmlspecialchars(ux_url('/glosario')) ?>" class="text-link-primary">Glosario A–Z</a>.</p>
      </article>
      <article class="card pillar-card">
        <div class="icon-circle"><svg class="icon" viewBox="0 0 24 24"><path d="M12 21V9" /><path d="M12 13C8.5 13 6 10.5 6 7C9.5 7 12 9.5 12 13Z" /><path d="M12 10C15.5 10 18 7.5 18 4C14.5 4 12 6.5 12 10Z" /></svg></div>
        <h3>Práctica Accesible</h3>
        <p>Todas las guías cierran con acciones cotidianas aplicables en casa sin depender de productos exclusivos ni protocolos rígidos.</p>
      </article>
      <article class="card pillar-card">
        <div class="icon-circle"><svg class="icon" viewBox="0 0 24 24"><path d="M12 21s-7-4.5-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 11c0 5.5-7 10-7 10z" /></svg></div>
        <h3>Cero Dogmas</h3>
        <p>Promovemos una relación serena con la comida, el descanso y el movimiento, libre de culpas o promesas milagrosas.</p>
      </article>
    </div>
  </div>
</section>

<!-- Red Colaborativa -->
<section id="red" class="section section-main">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">02 / Red Colaborativa</span>
      <h2 class="section-title">Voces detrás de <em>la curaduría</em></h2>
      <p class="lead">El prontuario reúne aportes interdisciplinarios en nutrición, saberes ayurvédicos y movimiento consciente.</p>
    </div>

    <div class="grid-3">
      <article class="card team-card">
        <div class="team-media"><img src="<?= htmlspecialchars(ux_asset_url('/assets/images/equipo-clara.jpg')) ?>" alt="Clara Mendoza — Curaduría en Nutrición y Microbiota"></div>
        <div class="team-body">
          <div class="team-role">Nutrición Consciente &amp; Microbiota</div>
          <h3>Clara Mendoza</h3>
          <p>Especialista en nutrición clínica e integrativa. Coordina la revisión de guías sobre digestión, alimentación estacional y cronobiología.</p>
        </div>
      </article>
      <article class="card team-card">
        <div class="team-media"><img src="<?= htmlspecialchars(ux_asset_url('/assets/images/equipo-maya.jpg')) ?>" alt="Maya Serrano — Curaduría en Ayurveda y Boticario"></div>
        <div class="team-body">
          <div class="team-role">Ayurveda &amp; Boticario Informativo</div>
          <h3>Maya Serrano</h3>
          <p>Educadora en Ayurveda y herbolaria tradicional. Documenta las fichas botánicas, usos culinarios de especias y precauciones de uso.</p>
        </div>
      </article>
      <article class="card team-card">
        <div class="team-media"><img src="<?= htmlspecialchars(ux_asset_url('/assets/images/equipo-ines.jpg')) ?>" alt="Inés Valdivia — Movimiento y Respiración"></div>
        <div class="team-body">
          <div class="team-role">Movimiento &amp; Regulación Somática</div>
          <h3>Inés Valdivia</h3>
          <p>Instructora de yoga restaurativo y pranayama. Redacta las secuencias orientativas de respiración, pausas activas y descanso.</p>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- Aviso Ético y Médico + Comunidad -->
<section class="section section-alt">
  <div class="container grid-2">
    <div class="hero-img-frame landscape">
      <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/quienes-espacio.jpg')) ?>" alt="Archivo editorial y sala de lectura de Ukux Ulew">
    </div>
    <div>
      <span class="eyebrow">03 / Ética y Responsabilidad</span>
      <h2 class="section-title">Un archivo educativo, <em>no un diagnóstico</em></h2>
      <p class="lead mb-md">
        Creemos que la información clara empodera, pero nunca reemplaza la escucha clínica individualizada. Si deseas sugerir un tema nuevo o reportar una mejora editorial, escríbenos.
      </p>
      <?php ux_health_disclaimer('full'); ?>
      <div class="mt-md">
        <a href="<?= htmlspecialchars(ux_url('/contacto')) ?>" class="link-arrow">Ir a Contacto y Comunidad <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </div>
    </div>
  </div>
</section>

<?php
ux_related_guides(['filosofia', 'salud', 'nutricion'], 'section-main');
ux_footer('acerca');
