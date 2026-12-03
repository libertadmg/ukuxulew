<?php
ux_header(
    'Yoga Consciente — Presencial, Online y Terapéutico | Ukux Ulew',
    'Clases de Hatha Orgánico, Yin Yoga Restaurativo, Pranayama y Yoga Terapéutico en CDMX y online en MXN en Ukux Ulew.',
    'servicios-yoga'
);
?>

<section class="hero section-main">
  <div class="container">
    <nav class="breadcrumb" aria-label="Ruta de navegación">
      <a href="<?= htmlspecialchars(ux_url('/')) ?>">Inicio</a> <span>/</span> <a href="<?= htmlspecialchars(ux_url('/servicios')) ?>">Servicios</a> <span>/</span> <span>Yoga</span>
    </nav>

    <div class="hero-grid">
      <div>
        <span class="eyebrow">Movimiento &amp; Respiración</span>
        <h1 class="display-title">Yoga Consciente para <em>habitar el cuerpo con calma</em></h1>
        <p class="lead">
          Prácticas lentas y respetuosas que priorizan el aliento (Pranayama), la movilidad articular y la regulación del sistema nervioso en nuestra sala de Roma Norte y en directo online.
        </p>
        <div class="hero-actions">
          <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Clase+de+Prueba+de+Yoga')) ?>" class="btn btn-primary">Reservar Clase de Prueba</a>
          <a href="#horarios" class="btn btn-outline">Ver Horarios</a>
        </div>
      </div>

      <div class="hero-media">
        <div class="hero-img-frame landscape">
          <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/yoga-hero.jpg')) ?>" alt="Estudio minimalista de yoga con esterilla de lino natural y luz cálida de mañana">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Disciplinas -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Disciplinas &bull; 01</span>
      <h2 class="section-title">Prácticas pensadas para <em>cada momento</em></h2>
    </div>

    <div class="grid-4">
      <article class="card pillar-card">
        <div class="icon-circle" aria-hidden="true"><svg class="icon icon-lg" viewBox="0 0 24 24"><circle cx="12" cy="5" r="2" /><path d="M4 17c2-3 5-4 8-4s6 1 8 4" /><path d="M12 13v6" /></svg></div>
        <h3>Hatha Orgánico</h3>
        <p>Secuencias pausadas para fortalecer articulaciones, mejorar la postura y cultivar estabilidad física sin prisa.</p>
        <span class="tag-soft">60 min · Todos los niveles</span>
      </article>
      <article class="card pillar-card">
        <div class="icon-circle" aria-hidden="true"><svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z" /></svg></div>
        <h3>Yin Yoga Restaurativo</h3>
        <p>Posturas sostenidas con bolsters de lino para liberar tensión profunda e inducir calma parasimpática.</p>
        <span class="tag-soft">75 min · Descanso profundo</span>
      </article>
      <article class="card pillar-card">
        <div class="icon-circle" aria-hidden="true"><svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M3 12h13a3 3 0 1 0-3-3" /><path d="M3 16h9a2.5 2.5 0 1 1-2.5 2.5" /></svg></div>
        <h3>Pranayama &amp; Silencio</h3>
        <p>Respiración consciente rítmica y meditación guiada para bajar el cortisol y aclarar la mente.</p>
        <span class="tag-soft">45 min · Mañana y tarde</span>
      </article>
      <article class="card pillar-card">
        <div class="icon-circle" aria-hidden="true"><svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M12 21s-7-4.5-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 11c0 5.5-7 10-7 10z" /></svg></div>
        <h3>Yoga Terapéutico 1 a 1</h3>
        <p>Sesiones privadas adaptadas a embarazo, fatiga crónica, salud digestiva o recuperación postural.</p>
        <span class="tag-soft">60 min · Personalizado</span>
      </article>
    </div>
  </div>
</section>

<!-- Horario y Membresías MXN -->
<section id="horarios" class="section section-main">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Agenda &amp; Tarifas &bull; 02</span>
      <h2 class="section-title">Horarios y <em>Membresías en MXN</em></h2>
    </div>

    <div class="schedule-wrap">
      <table class="schedule-table">
        <thead>
          <tr><th>Día</th><th>Hora (CDMX)</th><th>Práctica</th><th>Modalidad</th><th>Guía</th></tr>
        </thead>
        <tbody>
          <tr><td>Lunes y Miércoles</td><td>07:30 – 08:30</td><td><span class="schedule-class">Hatha Orgánico &amp; Despertar</span></td><td><span class="tag-soft">Sala Roma &amp; Online</span></td><td>Inés Valdivia</td></tr>
          <tr><td>Martes y Jueves</td><td>13:00 – 13:45</td><td><span class="schedule-class">Pranayama &amp; Pausa Digestiva</span></td><td><span class="tag-soft">Online Directo</span></td><td>Inés Valdivia</td></tr>
          <tr><td>Martes y Jueves</td><td>19:00 – 20:15</td><td><span class="schedule-class">Yin Yoga Restaurativo</span></td><td><span class="tag-soft">Sala Roma &amp; Online</span></td><td>Inés Valdivia</td></tr>
          <tr><td>Sábado</td><td>09:30 – 11:00</td><td><span class="schedule-class">Práctica Estacional + Infusión</span></td><td><span class="tag-soft">Sala Roma &amp; Online</span></td><td>Inés Valdivia</td></tr>
        </tbody>
      </table>
    </div>

    <div class="grid-3">
      <article class="card plan-card">
        <span class="plan-duration">Flexible</span>
        <h3>Clase Suelta</h3>
        <p class="plan-intro">Ideal para probar nuestra sala o sumarte semanas puntuales.</p>
        <div class="plan-price"><?= ux_mxn(380) ?> <span>/ clase</span></div>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Tapete, bolsters de lino e infusión tibia incluidos</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Clase+de+Prueba+de+Yoga')) ?>" class="btn btn-outline btn-full">Reservar Clase</a>
      </article>

      <article class="card plan-card featured">
        <span class="plan-tag">Más elegido</span>
        <span class="plan-duration">Sin plazo forzoso</span>
        <h3>Membresía Ukux Ilimitada</h3>
        <p class="plan-intro">Acceso completo a clases presenciales en Roma Norte, en directo y grabadas.</p>
        <div class="plan-price"><?= ux_mxn(1850) ?> <span>/ mes</span></div>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Clases ilimitadas en sala y en vivo online</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Biblioteca con +60 prácticas y audios de Pranayama</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>10% de cortesía en talleres y retiros Ukux Ulew</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Membres%C3%ADa+Ukux+Ilimitada')) ?>" class="btn btn-primary btn-full">Unirme a la Membresía</a>
      </article>

      <article class="card plan-card">
        <span class="plan-duration">Vigencia 3 meses</span>
        <h3>Bono 8 Clases</h3>
        <p class="plan-intro">Combina práctica presencial y en línea a tu propio ritmo.</p>
        <div class="plan-price"><?= ux_mxn(2600) ?> <span>/ bono</span></div>
        <ul class="plan-features">
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Válido para Hatha, Yin y Pranayama</span></li>
          <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span>Reprogramación libre con 12 h de aviso</span></li>
        </ul>
        <a href="<?= htmlspecialchars(ux_url('/reservar?servicio=Bono+8+Clases+de+Yoga')) ?>" class="btn btn-outline btn-full">Adquirir Bono</a>
      </article>
    </div>
  </div>
</section>

<!-- Cross-linking obligatorio -->
<?php ux_related_block(['elixir-adaptogeno-ashwagandha', 'aceite-corporal-abhyanga'], 'solsticio-de-calma-tepoztlan', 'section-alt'); ?>

<?php ux_footer('servicios-yoga'); ?>
