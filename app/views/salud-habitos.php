<?php
ux_header(
    'Hábitos Sostenibles y Dinacharya — Ukux Ulew',
    'Guía práctica de Dinacharya: cómo construir rutinas realistas de mañana, mediodía y noche sin rigidez ni perfeccionismo.',
    'salud'
);
?>

<section class="hero section-main">
  <div class="container">
    <?php ux_breadcrumbs([
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Salud Integral', 'url' => '/salud'],
        ['label' => 'Hábitos Sostenibles (Dinacharya)'],
    ]); ?>
    <span class="eyebrow">Salud Integral &bull; 8 min de lectura</span>
    <h1 class="display-title">Hábitos Sostenibles y <em>Dinacharya</em></h1>
    <p class="lead">
      En sánscrito, <em>Dinacharya</em> significa literalmente «seguir el ritmo del día». Lejos de ser una lista rígida de obligaciones, es una arquitectura amable de pequeños gestos que ahorran energía mental y sostienen tu vitalidad.
    </p>
  </div>
</section>

<section class="section section-alt">
  <div class="container ux-reading-layout">
    <aside class="ux-toc" aria-label="Índice de esta guía">
      <div class="ux-toc-title">Índice de esta guía</div>
      <ul class="ux-toc-list">
        <li><a href="#filosofia-dinacharya" class="ux-toc-link">Qué es Dinacharya</a></li>
        <li><a href="#tres-momentos" class="ux-toc-link">Mañana, mediodía y noche</a></li>
        <li><a href="#sin-rigidez" class="ux-toc-link">Constancia sin perfeccionismo</a></li>
        <li><a href="#practica-diaria" class="ux-toc-link">En la práctica diaria</a></li>
      </ul>
    </aside>

    <article class="ux-reading-container ux-reading-prose">
      <h2 id="filosofia-dinacharya">El valor de los anclajes cotidianos</h2>
      <p>
        Cuando cada día carece de estructura, el cerebro gasta una enorme cantidad de energía decidiendo qué hacer a continuación. La propuesta de <em>Dinacharya</em> consiste en establecer tres o cuatro anclajes fijos —al despertar, al comer y antes de dormir— que le indiquen al cuerpo cuándo activarse, cuándo nutrirse y cuándo soltar.
      </p>

      <h2 id="tres-momentos">Los tres momentos clave del día</h2>
      <div class="grid-3 mb-md">
        <article class="card pillar-card">
          <h3>Mañana (06:30–10:00)</h3>
          <p><strong>Despertar el Agni.</strong> Higiene bucal suave (limpieza de lengua), un vaso de agua tibia natural, exposición a luz solar y 5 minutos de respiración antes de revisar el teléfono.</p>
        </article>
        <article class="card pillar-card">
          <h3>Mediodía (12:30–15:00)</h3>
          <p><strong>Nutrición plena.</strong> Realizar la comida principal cuando la capacidad digestiva está más activa, masticar con calma y caminar 10 minutos suaves tras comer.</p>
        </article>
        <article class="card pillar-card">
          <h3>Noche (20:30–22:30)</h3>
          <p><strong>Aterrizaje y reposo.</strong> Cena ligera y temprana, atenuar luces, infusión tibia sin cafeína y un gesto breve de cuidado físico como masajear los pies con aceite tibio.</p>
        </article>
      </div>

      <h2 id="sin-rigidez">Constancia sin perfeccionismo</h2>
      <p>
        Un hábito solo es terapéutico si puedes sostenerlo en semanas reales de trabajo, viajes o imprevistos. La regla editorial de Ukux Ulew es sencilla: <strong>elige una versión mínima de 5 minutos</strong> para los días difíciles. Si no puedes hacer 30 minutos de movimiento, haz 5 minutos de estiramiento; si no puedes preparar un desayuno elaborado, bebe agua tibia con calma antes del café.
      </p>

      <aside class="ux-callout ux-callout--observe">
        <h3 class="ux-callout-title">Señales de que una rutina te está funcionando</h3>
        <ul>
          <li>Sientes menos fricción mental al comenzar la mañana.</li>
          <li>Tu apetito y evacuación tienden a estabilizarse en horarios predecibles.</li>
          <li>Si un día fallas, retomas al día siguiente sin culpa ni sensación de «haberlo arruinado todo».</li>
        </ul>
      </aside>

      <aside id="practica-diaria" class="ux-callout ux-callout--practice">
        <h3 class="ux-callout-title">En la práctica diaria: empieza por un solo anclaje</h3>
        <ul>
          <li>Elige un único gesto matutino (ej. beber agua tibia y mirar luz natural 5 minutos) durante 14 días.</li>
          <li>Asocia el nuevo hábito a algo que ya haces siempre (por ejemplo, después de lavarte los dientes).</li>
          <li>Reserva la hora de comer como un espacio libre de pantallas laborales.</li>
          <li>Prepara por la noche la ropa o infusión del día siguiente para reducir decisiones matutinas.</li>
        </ul>
      </aside>

      <?php ux_health_disclaimer('short'); ?>
    </article>
  </div>
</section>

<?php ux_related_guides(['ritmo-circadiano-y-descanso', 'ayurveda', 'bienestar'], 'section-main'); ?>

<?php ux_footer('salud'); ?>
