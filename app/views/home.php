<?php
ux_header(
    'Ukux Ulew — Nutrición Holística, Ayurveda y Salud Integral',
    'Ukux Ulew es una marca mexicana de bienestar integral enfocada en Nutrición Holística, Ayurveda, Yoga, Retiros, Hábitos y Boticario Botánico.',
    'home'
);
global $UX_PRODUCTS, $UX_RETREATS;
$featuredProducts = ['infusion-digestiva-agni', 'elixir-adaptogeno-ashwagandha', 'aceite-corporal-abhyanga'];
$nextRetreat = $UX_RETREATS['silencio-y-tierra-valle-de-bravo'] ?? reset($UX_RETREATS);
?>

<!-- 1. Hero Editorial -->
<section class="hero section-main">
  <div class="container hero-grid">
    <div>
      <span class="eyebrow">Bienestar Integral &bull; Corazón de la Tierra</span>
      <h1 class="display-title">Nutrición consciente para <em>volver a tu raíz</em></h1>
      <p class="lead">
        En Ukux Ulew acompañamos tu salud integral uniendo nutrición holística bio-individual, medicina ayurvédica, yoga consciente y rituales cotidianos diseñados para perdurar.
      </p>
      <div class="hero-actions">
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Consulta+Nutricional+Inicial')) ?>" class="btn btn-primary">Agendar Consulta</a>
        <a href="<?= htmlspecialchars(ux_url('/nutricion')) ?>" class="btn btn-outline">Explorar Nutrición</a>
      </div>
      <div class="hero-meta">
        <div class="hero-meta-item">
          <strong>+1,400</strong>
          <span>Procesos acompañados</span>
        </div>
        <div class="hero-meta-item">
          <strong>100%</strong>
          <span>Enfoque bio-individual</span>
        </div>
        <div class="hero-meta-item">
          <strong>CDMX &amp; Online</strong>
          <span>Consultas y retiros</span>
        </div>
      </div>
    </div>

    <div class="hero-media">
      <div class="hero-img-frame arch">
        <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/hero-inicio.jpg')) ?>" alt="Alimentos botánicos orgánicos, higos frescos, hierbas y matcha ceremonial en cerámica artesanal">
      </div>
      <div class="floating-note">
        <div class="note-label">Ritual Ukux Ulew</div>
        <p>«La digestión es la raíz silenciosa desde la que florece toda vitalidad.»</p>
      </div>
    </div>
  </div>
</section>

<!-- 2. Pilar Principal: Nutrición Holística -->
<section class="section section-alt">
  <div class="container">
    <div class="grid-2 mb-lg">
      <div>
        <span class="eyebrow">Pilar Principal &bull; Nutrición</span>
        <h2 class="section-title">Nutrición <em>Holística</em> sin rigidez ni culpa</h2>
      </div>
      <div>
        <p class="lead mb-md">
          Entendemos el alimento como medicina cotidiana. Combinamos nutrición clínica integrativa con principios ayurvédicos y cocina de temporada para restaurar tu microbiota, tu energía y tu equilibrio hormonal.
        </p>
        <div class="link-group">
          <a href="<?= htmlspecialchars(ux_url('/nutricion')) ?>" class="link-arrow">Ver metodología <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
          <a href="<?= htmlspecialchars(ux_url('/nutricion/planes')) ?>" class="link-arrow">Planes 1 a 1 <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
          <a href="<?= htmlspecialchars(ux_url('/nutricion/programas')) ?>" class="link-arrow">Programas Detox <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
        </div>
      </div>
    </div>

    <div class="grid-3">
      <article class="card metric-card">
        <div class="metric-value">100%</div>
        <h4>Mapa Bio-Individual</h4>
        <p>Evaluamos tu historia clínica, analíticas, descanso, estrés y cultura alimentaria real en cada consulta.</p>
      </article>
      <article class="card metric-card">
        <div class="metric-value">Agni</div>
        <h4>Salud Digestiva &amp; Microbiota</h4>
        <p>Fortalecemos la asimilación de nutrientes y reducimos inflamación silenciosa con cocina viva y especias.</p>
      </article>
      <article class="card metric-card">
        <div class="metric-value">Viva</div>
        <h4>Alimentación Estacional</h4>
        <p>Menús realistas y placenteros con ingredientes frescos de estación disponibles en mercados locales.</p>
      </article>
    </div>
  </div>
</section>

<!-- 3. Ecosistema de Servicios -->
<section class="section section-main">
  <div class="container">
    <div class="section-header-split">
      <div>
        <span class="eyebrow">Ecosistema Ukux Ulew</span>
        <h2 class="section-title">Cuatro caminos hacia el <em>equilibrio</em></h2>
        <p class="lead">Unimos disciplinas complementarias para sostener la claridad mental, el movimiento armónico y la calma cotidiana.</p>
      </div>
      <a href="<?= htmlspecialchars(ux_url('/servicios')) ?>" class="btn btn-outline btn-sm">Ver todos los servicios</a>
    </div>

    <div class="grid-4">
      <article class="card card-interactive pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4" /><path d="M12 2v3M12 19v3M4.93 4.93l2.12 2.12M16.95 16.95l2.12 2.12M2 12h3M19 12h3" /></svg>
        </div>
        <h3>Ayurveda</h3>
        <p>Consultas constitucionales de Doshas, fitoterapia botánica y terapias Abhyanga para armonizar cuerpo y mente.</p>
        <a href="<?= htmlspecialchars(ux_url('/servicios/ayurveda')) ?>" class="link-arrow">Descubrir <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>

      <article class="card card-interactive pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><circle cx="12" cy="5" r="2" /><path d="M4 17c2-3 5-4 8-4s6 1 8 4" /><path d="M12 13v6" /></svg>
        </div>
        <h3>Yoga Consciente</h3>
        <p>Clases presenciales en Roma Norte, sesiones en vivo online y yoga terapéutico enfocado en regular tu sistema nervioso.</p>
        <a href="<?= htmlspecialchars(ux_url('/servicios/yoga')) ?>" class="link-arrow">Descubrir <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>

      <article class="card card-interactive pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
        </div>
        <h3>Hábitos y Rutinas</h3>
        <p>Coaching de Dinacharya, higiene del sueño y micro-rituales realistas que transforman tu semana laboral.</p>
        <a href="<?= htmlspecialchars(ux_url('/servicios/habitos-rutinas')) ?>" class="link-arrow">Descubrir <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>

      <article class="card card-interactive pillar-card">
        <div class="icon-circle" aria-hidden="true">
          <svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M3 20h18" /><path d="M5 20l6-12 4 7 2-3 4 8" /></svg>
        </div>
        <h3>Retiros Presenciales</h3>
        <p>Inmersiones de 4 días en Valle de Bravo, Oaxaca y Tepoztlán con cocina medicinal y silencio en naturaleza.</p>
        <a href="<?= htmlspecialchars(ux_url('/retiros')) ?>" class="link-arrow">Descubrir <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
      </article>
    </div>
  </div>
</section>

<!-- 4. Selección de la Tienda Botánica -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header-split">
      <div>
        <span class="eyebrow">Boticario Ukux Ulew</span>
        <h2 class="section-title">Selección de la <em>Tienda Botánica</em></h2>
        <p class="lead">Formulaciones en lotes pequeños con ingredientes orgánicos certificados y envío a todo México.</p>
      </div>
      <a href="<?= htmlspecialchars(ux_url('/tienda')) ?>" class="btn btn-outline">Ver toda la tienda</a>
    </div>

    <div class="grid-3">
      <?php foreach ($featuredProducts as $slug): $p = $UX_PRODUCTS[$slug]; ?>
      <article class="card card-interactive product-card">
        <a href="<?= htmlspecialchars(ux_url('/tienda/' . $p['slug'])) ?>" class="product-media">
          <span class="badge <?= $p['badge_accent'] ? 'badge-accent' : '' ?>"><?= htmlspecialchars($p['badge']) ?></span>
          <img src="<?= htmlspecialchars(ux_asset_url($p['image'])) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
        </a>
        <div class="product-body">
          <div class="product-cat"><?= htmlspecialchars($p['category_label']) ?></div>
          <h3 class="product-title"><a href="<?= htmlspecialchars(ux_url('/tienda/' . $p['slug'])) ?>"><?= htmlspecialchars($p['name']) ?></a></h3>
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
              data-image="<?= htmlspecialchars(ux_asset_url($p['image'])) ?>"
              data-url="<?= htmlspecialchars(ux_url('/tienda/' . $p['slug'])) ?>"
            >Añadir</button>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5. Retiro Destacado y Reseñas con Dorado Cúrcuma (#D4A359) -->
<section class="section section-main">
  <div class="container">
    <article class="card retreat-card">
      <div class="retreat-media">
        <img src="<?= htmlspecialchars(ux_asset_url($nextRetreat['image'])) ?>" alt="<?= htmlspecialchars($nextRetreat['name']) ?>">
      </div>
      <div class="retreat-content">
        <span class="eyebrow">Próximo Retiro &bull; <?= htmlspecialchars($nextRetreat['dates']) ?></span>
        <h2 class="section-title"><?= htmlspecialchars($nextRetreat['name']) ?></h2>
        <p class="text-secondary"><?= htmlspecialchars($nextRetreat['long_desc']) ?></p>
        <div class="retreat-meta">
          <span>&bull; <?= htmlspecialchars($nextRetreat['spots']) ?></span>
          <span>&bull; Desde <?= ux_mxn($nextRetreat['price_double']) ?></span>
          <span class="text-accent-strong">&bull; <?= htmlspecialchars($nextRetreat['badge']) ?></span>
        </div>
        <div class="btn-group">
          <a href="<?= htmlspecialchars(ux_url('/retiros/' . $nextRetreat['slug'])) ?>" class="btn btn-primary">Ver detalles del retiro</a>
          <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=' . urlencode($nextRetreat['name']))) ?>" class="btn btn-outline">Reservar plaza</a>
        </div>
      </div>
    </article>

    <div class="section-header section-header-tight">
      <span class="eyebrow">Comunidad</span>
      <h2 class="section-title">Voces que <em>confían en Ukux Ulew</em></h2>
    </div>

    <div class="grid-3">
      <article class="card testimonial-card">
        <div>
          <?= ux_stars(5) ?>
          <p class="testimonial-quote">«Por primera vez sentí que un plan nutricional se adaptaba a mi ritmo real. En seis semanas desapareció la inflamación que arrastraba desde hacía años.»</p>
        </div>
        <div class="testimonial-author">
          <strong>Camila Mendoza</strong>
          <span>Programa Raíz — 12 Semanas · CDMX</span>
        </div>
      </article>

      <article class="card testimonial-card">
        <div>
          <?= ux_stars(5) ?>
          <p class="testimonial-quote">«Integrar pequeños rituales ayurvédicos y las infusiones de Ukux Ulew cambió mi calidad de sueño y mi claridad mental. El trato es impecable y cálido.»</p>
        </div>
        <div class="testimonial-author">
          <strong>Javier Morales</strong>
          <span>Consulta Nutrición &amp; Ayurveda · Guadalajara</span>
        </div>
      </article>

      <article class="card testimonial-card">
        <div>
          <?= ux_stars(5) ?>
          <p class="testimonial-quote">«El retiro en Valle de Bravo fue un punto de inflexión. Volví a casa con herramientas concretas de cocina estacional y una calma que todavía conservo.»</p>
        </div>
        <div class="testimonial-author">
          <strong>Sofía Del Valle</strong>
          <span>Retiro Silencio &amp; Tierra · Monterrey</span>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- 6. CTA Final -->
<section class="section section-main section-pt-xs">
  <div class="container">
    <div class="cta-banner">
      <span class="eyebrow eyebrow-center">Tu Primer Paso</span>
      <h2 class="section-title">Comienza tu proceso de <em>salud integral</em></h2>
      <p class="lead">Agenda una consulta inicial de 90 minutos ($1,950 MXN) y recibe tu mapa nutricional bio-individual.</p>
      <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Consulta+Nutricional+Inicial')) ?>" class="btn btn-accent">Agendar Consulta Inicial</a>
    </div>
  </div>
</section>

<?php ux_footer('home'); ?>
