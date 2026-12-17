<?php
ux_header(
    'Nutrición Consciente: Alimento como Medicina Viva — Ukux Ulew',
    'Principios de alimentación real, bio-individualidad, fuego digestivo (Agni), cocina estacional (Ritucharya) y especias cotidianas en el prontuario de Ukux Ulew.',
    'nutricion'
);
?>

<!-- 1. Hero del Pilar Nutrición Consciente -->
<section class="hero section-main">
  <div class="container">
    <?php ux_breadcrumbs([['label' => 'Inicio', 'url' => '/'], ['label' => 'Nutrición Consciente']]); ?>
    <div class="hero-grid">
      <div>
        <span class="eyebrow">Pilar 02 &bull; Nutrición Consciente</span>
        <h1 class="display-title">Alimento como <em>medicina cotidiana</em>, sin dietas ni culpa</h1>
        <p class="lead">
          Comer bien no consiste en contar calorías ni seguir listas restrictivas. Este pilar explora la bio-individualidad, el cuidado del fuego digestivo (<em>Agni</em>) y la cocina real de temporada para nutrir tu energía y claridad mental.
        </p>
        <div class="hero-actions">
          <a href="#guias-nutricion" class="btn btn-primary">Explorar Guías de Nutrición</a>
          <a href="<?= htmlspecialchars(ux_url('/boticario')) ?>" class="btn btn-outline">Consultar Boticario</a>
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

<!-- 2. Las 3 Guías del Pilar Nutrición -->
<section id="guias-nutricion" class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Guías de Consulta</span>
      <h2 class="section-title">Tres ejes de la <em>cocina consciente</em></h2>
      <p class="lead">Puente práctico entre el saber ayurvédico sobre la digestión y la ciencia contemporánea de la nutrición.</p>
    </div>

    <div class="grid-3">
      <article class="card card-interactive pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M12 3c2 3.5 5 6 5 10a5 5 0 0 1-10 0c0-2.8 1.6-5.2 3-7 0 2 1 3 2 3 0-2.4-.2-4 0-6z" /></svg>
        </div>
        <span class="tag-soft">9 min de lectura</span>
        <h3>Fuego Digestivo (Agni) y Microbiota</h3>
        <p>Cómo dialogan la capacidad digestiva tradicional y el ecosistema intestinal moderno: señales de equilibrio, fibra y fermentados.</p>
        <a href="<?= htmlspecialchars(ux_url('/nutricion/fuego-digestivo-y-microbiota')) ?>" class="link-arrow">Leer guía completa <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>

      <article class="card card-interactive pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4" /><path d="M12 2v3M12 19v3M4.93 4.93l2.12 2.12M16.95 16.95l2.12 2.12M2 12h3M19 12h3" /></svg>
        </div>
        <span class="tag-soft">8 min de lectura</span>
        <h3>Alimentación Estacional (Ritucharya)</h3>
        <p>Cómo adaptar ingredientes, temperaturas y técnicas de cocción al clima y las estaciones del año en México.</p>
        <a href="<?= htmlspecialchars(ux_url('/nutricion/alimentacion-estacional')) ?>" class="link-arrow">Leer guía completa <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>

      <article class="card card-interactive pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M12 21V9" /><path d="M12 13C8.5 13 6 10.5 6 7C9.5 7 12 9.5 12 13Z" /><path d="M12 10C15.5 10 18 7.5 18 4C14.5 4 12 6.5 12 10Z" /></svg>
        </div>
        <span class="tag-soft">7 min de lectura</span>
        <h3>Especias y Cocina Medicinal</h3>
        <p>Guía práctica de especias cotidianas (cúrcuma, jengibre, hinojo, cardamomo, comino), combinaciones digestivas y caldos base.</p>
        <a href="<?= htmlspecialchars(ux_url('/nutricion/especias-y-cocina-viva')) ?>" class="link-arrow">Leer guía completa <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>
    </div>
  </div>
</section>

<!-- 3. Principios de Bio-individualidad -->
<section class="section section-main">
  <div class="container grid-2 grid-align-center">
    <div>
      <span class="eyebrow">Criterio Nutricional</span>
      <h2 class="section-title">No solo eres lo que comes, sino <em>lo que digieres</em></h2>
      <p class="lead mb-md">
        Un mismo alimento puede resultar ligero y nutritivo para una persona en verano, y pesado o irritante para otra en invierno. Observar cómo responde tu digestión, tu nivel de energía y tu saciedad vale más que cualquier regla universal.
      </p>
      <div class="chip-list">
        <span class="chip">Bio-individualidad</span>
        <span class="chip">Masticación consciente</span>
        <span class="chip">Ingredientes de mercado local</span>
        <span class="chip">Horarios estables</span>
      </div>
      <?php ux_health_disclaimer('short'); ?>
    </div>
    <div class="hero-img-frame landscape">
      <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/consulta-nutricion.jpg')) ?>" alt="Cuaderno editorial, taza de cerámica artesanal y hierbas botánicas sobre mesa de madera">
    </div>
  </div>
</section>

<?php ux_related_guides(['salud', 'ayurveda', 'filosofia'], 'section-alt'); ?>

<?php ux_footer('nutricion'); ?>
