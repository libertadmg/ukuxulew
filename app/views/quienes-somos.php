<?php
ux_header(
    'Quiénes Somos — Ukux Ulew',
    'Conoce la historia, filosofía, equipo de especialistas y certificaciones clínicas de Ukux Ulew en Ciudad de México.',
    'quienes-somos'
);
?>

<section class="hero section-main">
  <div class="container hero-grid">
    <div>
      <span class="eyebrow">Nuestra Historia &bull; Ukux Ulew</span>
      <h1 class="display-title">Nacimos para devolver <em>lentitud, rigor y raíz</em> al bienestar</h1>
      <p class="lead">
        <em>Ukux Ulew</em> significa «Corazón de la Tierra». Nacimos en México para tender un puente honesto entre la nutrición clínica integrativa, el Ayurveda tradicional y los ritmos naturales del cuerpo.
      </p>
      <div class="hero-actions">
        <a href="<?= htmlspecialchars(ux_url('/reservar')) ?>" class="btn btn-primary">Agendar Consulta</a>
        <a href="#equipo" class="btn btn-outline">Conocer al Equipo</a>
      </div>
    </div>

    <div class="hero-media">
      <div class="hero-img-frame landscape">
        <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/quienes-hero.jpg')) ?>" alt="Casa-Estudio Ukux Ulew con arquitectura orgánica, cerámica artesanal y luz natural">
      </div>
      <div class="floating-note">
        <div class="note-label">Corazón de la Tierra</div>
        <p>Más de 1,400 procesos acompañados con rigor clínico y calidez humana.</p>
      </div>
    </div>
  </div>
</section>

<!-- Manifiesto y Valores -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">01 / Filosofía</span>
      <h2 class="section-title">Nuestros <em>pilares de cuidado</em></h2>
    </div>
    <div class="grid-4">
      <article class="card pillar-card">
        <div class="icon-circle"><svg class="icon" viewBox="0 0 24 24"><path d="M12 3l8 4v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z" /></svg></div>
        <h3>Rigor con Calidez</h3>
        <p>Unimos evidencia clínica actualizada en microbiota y fisiología con un acompañamiento humano y comprensible.</p>
      </article>
      <article class="card pillar-card">
        <div class="icon-circle"><svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M12 8v8M8 12h8" /></svg></div>
        <h3>Bio-Individualidad</h3>
        <p>Cada cuerpo tiene una historia distinta. Diseñamos procesos hechos a la medida de tu realidad y cultura alimentaria.</p>
      </article>
      <article class="card pillar-card">
        <div class="icon-circle"><svg class="icon" viewBox="0 0 24 24"><path d="M12 21V9" /><path d="M12 13C8.5 13 6 10.5 6 7C9.5 7 12 9.5 12 13Z" /><path d="M12 10C15.5 10 18 7.5 18 4C14.5 4 12 6.5 12 10Z" /></svg></div>
        <h3>Botánica Sostenible</h3>
        <p>Colaboramos con productores agroecológicos en México, lotes pequeños y vidrio ámbar reutilizable.</p>
      </article>
      <article class="card pillar-card">
        <div class="icon-circle"><svg class="icon" viewBox="0 0 24 24"><path d="M12 21s-7-4.5-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 11c0 5.5-7 10-7 10z" /></svg></div>
        <h3>Bienestar Sostenible</h3>
        <p>Preferimos hábitos pequeños que permanecen toda la vida frente a protocolos extremos temporales.</p>
      </article>
    </div>
  </div>
</section>

<!-- Equipo y Certificaciones -->
<section id="equipo" class="section section-main">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">02 / Equipo &amp; Certificaciones</span>
      <h2 class="section-title">Especialistas que <em>te acompañan</em></h2>
    </div>

    <div class="grid-3">
      <article class="card team-card">
        <div class="team-media"><img src="<?= htmlspecialchars(ux_asset_url('/assets/images/equipo-clara.jpg')) ?>" alt="Dra. Clara Mendoza — Nutrición Holística"></div>
        <div class="team-body">
          <div class="team-role">Fundadora &amp; Nutrición Holística</div>
          <h3>Dra. Clara Mendoza</h3>
          <p>Licenciada en Nutrición Clínica con especialidad en Microbiota, Psiconeuroinmunología y Nutrición Integrativa (Céd. Prof. certificada).</p>
        </div>
      </article>
      <article class="card team-card">
        <div class="team-media"><img src="<?= htmlspecialchars(ux_asset_url('/assets/images/equipo-maya.jpg')) ?>" alt="Dra. Maya Serrano — Ayurveda y Fitoterapia"></div>
        <div class="team-body">
          <div class="team-role">Ayurveda &amp; Fitoterapia</div>
          <h3>Dra. Maya Serrano</h3>
          <p>Certificada como Ayurvedic Health Counselor (NAMA) y maestra en Fitoterapia Clínica. Dirige nuestras fórmulas botánicas.</p>
        </div>
      </article>
      <article class="card team-card">
        <div class="team-media"><img src="<?= htmlspecialchars(ux_asset_url('/assets/images/equipo-ines.jpg')) ?>" alt="Inés Valdivia — Yoga Restaurativo y Pranayama"></div>
        <div class="team-body">
          <div class="team-role">Yoga Restaurativo &amp; Pranayama</div>
          <h3>Inés Valdivia</h3>
          <p>Instructora senior E-RYT 500 especializada en Yin Yoga, regulación somática y respiración terapéutica.</p>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- Casa-Estudio CDMX -->
<section class="section section-alt">
  <div class="container grid-2">
    <div class="hero-img-frame landscape">
      <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/quienes-espacio.jpg')) ?>" alt="Casa-Estudio Ukux Ulew en Roma Norte, Ciudad de México">
    </div>
    <div>
      <span class="eyebrow">03 / Casa-Estudio CDMX</span>
      <h2 class="section-title">Nuestro espacio en <em>Roma Norte</em></h2>
      <p class="lead mb-md">
        Ubicada en <strong><?= UX_BRAND['address'] ?></strong>, nuestra casa reúne consultorios de nutrición y Ayurveda, sala íntima de yoga y boticario físico donde puedes conocer y probar nuestras formulaciones.
      </p>
      <a href="<?= htmlspecialchars(ux_url('/contacto')) ?>" class="link-arrow">Ver ubicación y horarios <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
    </div>
  </div>
</section>

<?php ux_footer('quienes-somos'); ?>
