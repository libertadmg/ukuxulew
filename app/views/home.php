<?php
ux_header(
    'Ukux Ulew — Hábitos de Bienestar Integral, Ayurveda y Estilo de Vida',
    'Ukux Ulew es una marca mexicana de bienestar integral enfocada en hábitos saludables, equilibrio cotidiano, ayurveda, yoga, nutrición consciente y retiros.',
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
      <h1 class="display-title">Hábitos de bienestar para <em>volver a tu raíz</em></h1>
      <p class="lead">
        En Ukux Ulew te acompañamos a construir un estilo de vida saludable y equilibrado a través de hábitos cotidianos sostenibles. Integramos descanso, movimiento consciente, ayurveda y la nutrición como pilares complementarios para tu bienestar.
      </p>
      <div class="hero-actions">
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Sesi%C3%B3n+Inicial+de+Bienestar+Integral')) ?>" class="btn btn-primary">Agendar Sesión</a>
        <a href="#servicios" class="btn btn-outline">Ver Servicios</a>
      </div>
      <div class="hero-meta">
        <div class="hero-meta-item">
          <strong>Cercanía</strong>
          <span>Te acompañamos en tu proceso de transformación</span>
        </div>
        <div class="hero-meta-item">
          <strong>Integral</strong>
          <span>Acompañamiento personalizado en cada etapa</span>
        </div>
        <div class="hero-meta-item">
          <strong>CDMX &amp; Online</strong>
          <span>Sesiones, programas y retiros</span>
        </div>
      </div>
    </div>

    <div class="hero-media">
      <div class="hero-img-frame arch">
        <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/hero-inicio.jpg')) ?>" alt="Alimentos botánicos orgánicos, higos frescos, hierbas y matcha ceremonial en cerámica artesanal">
      </div>
      <div class="floating-note">
        <div class="note-label">Ritual Ukux Ulew</div>
        <p>«Los hábitos cotidianos son la raíz silenciosa desde la que florece tu equilibrio.»</p>
      </div>
    </div>
  </div>
</section>

<!-- 2. Enfoque Integral: Hábitos y Pilares de Bienestar -->
<section class="section section-alt">
  <div class="container">
    <div class="grid-2 mb-lg">
      <div>
        <span class="eyebrow">Enfoque Integral &bull; Hábitos Sostenibles</span>
        <h2 class="section-title">Un estilo de vida <em>equilibrado</em> sin rigidez ni culpa</h2>
      </div>
      <div>
        <p class="lead mb-md">
          Creemos en el bienestar construido día a día. Acompañamos la creación de rutinas realistas de descanso, manejo del estrés, movimiento y alimentación consciente, entendiendo la nutrición como una herramienta práctica dentro de tu equilibrio integral.
        </p>
        <div class="link-group">
          <a href="<?= htmlspecialchars(ux_url('/servicios/habitos-rutinas')) ?>" class="link-arrow">Hábitos y rutinas <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
          <a href="<?= htmlspecialchars(ux_url('/nutricion')) ?>" class="link-arrow">Pilar nutricional <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
          <a href="<?= htmlspecialchars(ux_url('/servicios')) ?>" class="link-arrow">Todos los servicios <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
        </div>
      </div>
    </div>

    <div class="grid-3">
      <article class="card metric-card">
        <div class="metric-value">Hábitos</div>
        <h4>Ritmos, Descanso y Rutinas</h4>
        <p>Evaluamos tu descanso, niveles de estrés, horarios y cultura cotidiana en cada sesión para diseñar hábitos que puedas sostener.</p>
      </article>
      <article class="card metric-card">
        <div class="metric-value">Pilar</div>
        <h4>Nutrición como Herramienta</h4>
        <p>Integramos la alimentación estacional y consciente como un apoyo práctico para tu digestión y energía, sin dietas restrictivas.</p>
      </article>
      <article class="card metric-card">
        <div class="metric-value">Calma</div>
        <h4>Cuerpo, Mente y Movimiento</h4>
        <p>Combinamos yoga consciente, respiración y principios ayurvédicos para regular tu sistema nervioso y cultivar presencia.</p>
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
        <p>Sesiones constitucionales de Doshas, fitoterapia botánica y terapias Abhyanga para armonizar cuerpo y mente.</p>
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
        <p>Acompañamiento de Dinacharya, higiene del sueño y micro-rituales realistas que transforman tu semana laboral.</p>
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

<!-- 4. Servicios Personalizados -->
<section id="servicios" class="section section-alt">
  <div class="container">
    <div class="section-header-split">
      <div>
        <span class="eyebrow">Acompañamiento Personalizado</span>
        <h2 class="section-title">Nuestros <em>servicios</em></h2>
        <p class="lead">Elige el formato de acompañamiento que mejor se adapte a tu momento. Modalidad presencial en CDMX y en línea, con procesos diseñados de forma personalizada para ti.</p>
      </div>
      <a href="<?= htmlspecialchars(ux_url('/reservar')) ?>" class="btn btn-primary btn-sm">Iniciar Proceso</a>
    </div>

    <div class="grid-3">
      <article class="card plan-card">
        <span class="plan-duration">Sesión Individual &bull; 90 min</span>
        <h3>Sesión Inicial de Bienestar Integral</h3>
        <p class="plan-intro">Encuentro personalizado para revisar tus hábitos de descanso, manejo del estrés, energía y alimentación, creando tu ruta práctica de bienestar.</p>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Diagnóstico integral de rutinas y estilo de vida</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Guía de hábitos y alimentación como pilar de apoyo</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Sesi%C3%B3n+Inicial+de+Bienestar+Integral')) ?>" class="btn btn-outline btn-full">Iniciar Proceso</a>
      </article>

      <article class="card plan-card featured">
        <span class="plan-tag">Más elegido</span>
        <span class="plan-duration">Proceso Completo &bull; 12 Semanas</span>
        <h3>Programa Raíz — 12 Semanas</h3>
        <p class="plan-intro">Acompañamiento sostenido para consolidar hábitos de sueño, bienestar digestivo, movimiento y alimentación consciente en tu día a día.</p>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Sesión inicial + 5 encuentros quincenales de seguimiento</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Protocolo de sueño, rutinas y soporte por WhatsApp</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Programa+Ra%C3%ADz+%E2%80%94+12+Semanas')) ?>" class="btn btn-primary btn-full">Iniciar Proceso</a>
      </article>

      <article class="card plan-card">
        <span class="plan-duration">Sesión Focalizada &bull; 75 min</span>
        <h3>Auditoría de Rutina y Sueño</h3>
        <p class="plan-intro">Evaluación práctica de tus ritmos circadianos, descanso y organización semanal con micro-ajustes realistas y sostenibles.</p>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Mapa de energía y ritmos diarios personalizados</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Plan de higiene del sueño para 30 días</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Auditor%C3%ADa+de+Rutina+y+Sue%C3%B1o')) ?>" class="btn btn-outline btn-full">Iniciar Proceso</a>
      </article>

      <article class="card plan-card">
        <span class="plan-duration">Acompañamiento &bull; 3 Semanas</span>
        <h3>Programa 21 Días Dinacharya</h3>
        <p class="plan-intro">Proceso guiado paso a paso para transformar tus mañanas y noches con rituales serenos, respiración y hábitos saludables.</p>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Audios guiados de 5 min y bitácora práctica</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>2 sesiones en vivo de acompañamiento</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Programa+21+D%C3%ADas+Dinacharya')) ?>" class="btn btn-outline btn-full">Iniciar Proceso</a>
      </article>

      <article class="card plan-card">
        <span class="plan-duration">Sesión 1 a 1 &bull; 90 min</span>
        <h3>Sesión Constitucional Ayurvédica</h3>
        <p class="plan-intro">Lectura de tu constitución (Doshas) para alinear tus hábitos cotidianos, descanso, infusiones y alimentación estacional con tu naturaleza.</p>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Evaluación de Doshas y equilibrio digestivo</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Rutina diaria sugerida y fitoterapia botánica</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Sesi%C3%B3n+Constitucional+Ayurv%C3%A9dica')) ?>" class="btn btn-outline btn-full">Iniciar Proceso</a>
      </article>

      <article class="card plan-card">
        <span class="plan-duration">Movimiento &bull; Mensual</span>
        <h3>Membresía Ukux Yoga Ilimitada</h3>
        <p class="plan-intro">Acceso completo a prácticas presenciales y en línea para cultivar movilidad, regulación del sistema nervioso y constancia semanal.</p>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Clases en sala Roma Norte y en vivo online</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Biblioteca de prácticas y audios de respiración</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Membres%C3%ADa+Ukux+Ilimitada')) ?>" class="btn btn-outline btn-full">Iniciar Proceso</a>
      </article>
    </div>
  </div>
</section>

<!-- 5. Selección de la Tienda Botánica -->
<section class="section section-main">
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

<!-- 6. Retiro Destacado y Reseñas con Dorado Cúrcuma (#D4A359) -->
<section class="section section-alt">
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
          <p class="testimonial-quote">«Por primera vez sentí que un acompañamiento de hábitos y alimentación se adaptaba a mi ritmo real. En pocas semanas mejoró mi digestión y mi descanso.»</p>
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
          <span>Acompañamiento Integral &amp; Ayurveda · Guadalajara</span>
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

<!-- 7. CTA Final -->
<section class="section section-main section-pt-xs">
  <div class="container">
    <div class="cta-banner">
      <span class="eyebrow eyebrow-center">Tu Primer Paso</span>
      <h2 class="section-title">Te acompañamos en tu proceso de <em>transformación</em></h2>
      <p class="lead">Agenda una sesión inicial de bienestar de 90 minutos y diseña tus nuevos hábitos con acompañamiento personalizado en cada etapa.</p>
      <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Sesi%C3%B3n+Inicial+de+Bienestar+Integral')) ?>" class="btn btn-accent">Iniciar Proceso</a>
    </div>
  </div>
</section>

<?php ux_footer('home'); ?>
