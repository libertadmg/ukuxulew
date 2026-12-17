<?php
ux_header(
    'Guía de los Tres Doshas: Vata, Pitta y Kapha — Ukux Ulew',
    'Explicación profunda de Vata, Pitta y Kapha: cualidades elementales, señales de equilibrio y desequilibrio, y orientaciones prácticas de alimentación y descanso.',
    'ayurveda'
);
?>

<section class="hero section-main">
  <div class="container">
    <?php ux_breadcrumbs([
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Ayurveda', 'url' => '/ayurveda'],
        ['label' => 'Guía de los Tres Doshas'],
    ]); ?>
    <span class="eyebrow">Sabiduría Ayurvédica &bull; 10 min de lectura</span>
    <h1 class="display-title">Guía de los Tres <em>Doshas</em>: Vata, Pitta y Kapha</h1>
    <p class="lead">
      Los <em>Doshas</em> son tres principios funcionales presentes en todo ser vivo y en cada estación del año. No son tipos de personalidad rígidos, sino fuerzas dinámicas de movimiento, transformación y cohesión.
    </p>
  </div>
</section>

<!-- Tarjetas resumen de los 3 Doshas -->
<section class="section section-alt">
  <div class="container">
    <h2 class="section-title mb-md">Los tres <em>Doshas</em> en síntesis</h2>
    <div class="grid-3">
      <article class="card pillar-card">
        <div class="icon-circle" aria-hidden="true"><svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M3 12h13a3 3 0 1 0-3-3" /><path d="M3 16h9a2.5 2.5 0 1 1-2.5 2.5" /></svg></div>
        <h3>Vata &mdash; Aire &amp; Éter</h3>
        <p>Energía del movimiento, la creatividad, el impulso nervioso y la ligereza. En equilibrio brinda entusiasmo, agilidad y fluidez.</p>
        <div class="dosha-meta">
          <span><strong>Desequilibrio:</strong> sequedad en piel, ansiedad, digestión irregular y sueño ligero.</span>
          <span><strong>Armoniza con:</strong> platos tibios, caldos, grasas saludables, jengibre y horarios estables.</span>
        </div>
      </article>

      <article class="card pillar-card">
        <div class="icon-circle" aria-hidden="true"><svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M12 3c2 3.5 5 6 5 10a5 5 0 0 1-10 0c0-2.8 1.6-5.2 3-7 0 2 1 3 2 3 0-2.4-.2-4 0-6z" /></svg></div>
        <h3>Pitta &mdash; Fuego &amp; Agua</h3>
        <p>Energía de la transformación, el metabolismo, la temperatura corporal y el enfoque. En calma ofrece lucidez y buena digestión.</p>
        <div class="dosha-meta">
          <span><strong>Desequilibrio:</strong> acidez, inflamación, irritabilidad y exceso de autoexigencia.</span>
          <span><strong>Armoniza con:</strong> hojas verdes, hinojo, cilantro, pétalos de rosa y pausas frescas.</span>
        </div>
      </article>

      <article class="card pillar-card">
        <div class="icon-circle" aria-hidden="true"><svg class="icon icon-lg" viewBox="0 0 24 24"><path d="M12 21V9" /><path d="M12 13C8.5 13 6 10.5 6 7C9.5 7 12 9.5 12 13Z" /><path d="M12 10C15.5 10 18 7.5 18 4C14.5 4 12 6.5 12 10Z" /></svg></div>
        <h3>Kapha &mdash; Tierra &amp; Agua</h3>
        <p>Energía de la estructura, la lubricación articular, la inmunidad y el sostén emocional. En balance aporta resistencia y serenidad.</p>
        <div class="dosha-meta">
          <span><strong>Desequilibrio:</strong> pesadez tras comer, letargo matutino, retención y congestión.</span>
          <span><strong>Armoniza con:</strong> comidas ligeras y cálidas, cúrcuma, pimienta negra y movimiento activo.</span>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- Lectura profunda con tabla comparativa -->
<section class="section section-main">
  <div class="container ux-reading-layout">
    <aside class="ux-toc" aria-label="Índice de esta guía">
      <div class="ux-toc-title">Índice de esta guía</div>
      <ul class="ux-toc-list">
        <li><a href="#tabla-doshas" class="ux-toc-link">Tabla comparativa</a></li>
        <li><a href="#cualidades-opuestas" class="ux-toc-link">Cualidades y equilibrio</a></li>
        <li><a href="#practica-diaria" class="ux-toc-link">En la práctica diaria</a></li>
      </ul>
    </aside>

    <article class="ux-reading-container ux-reading-prose">
      <h2 id="tabla-doshas">Tabla comparativa de orientación cotidiana</h2>
      <div class="ux-table-wrap">
        <table class="ux-table">
          <thead>
            <tr>
              <th>Aspecto</th>
              <th>Vata</th>
              <th>Pitta</th>
              <th>Kapha</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Cualidades clave</strong></td>
              <td>Frío, seco, ligero, móvil</td>
              <td>Cálido, agudo, intenso</td>
              <td>Frío, húmedo, pesado, estable</td>
            </tr>
            <tr>
              <td><strong>Horario afín</strong></td>
              <td>Madrugada y media tarde (02–06 / 14–18)</td>
              <td>Mediodía y medianoche (10–14 / 22–02)</td>
              <td>Mañana y primera noche (06–10 / 18–22)</td>
            </tr>
            <tr>
              <td><strong>Sabores que equilibran</strong></td>
              <td>Dulce natural, ácido suave, salado</td>
              <td>Dulce natural, amargo, astringente</td>
              <td>Picante suave, amargo, astringente</td>
            </tr>
            <tr>
              <td><strong>Movimiento ideal</strong></td>
              <td>Suave, enraizado, ritmo pausado</td>
              <td>Moderado, sin competencia extrema</td>
              <td>Dinámico, estimulante, al aire libre</td>
            </tr>
          </tbody>
        </table>
      </div>

      <h2 id="cualidades-opuestas">Lo similar aumenta, lo opuesto equilibra</h2>
      <p>
        La regla práctica del Ayurveda es tan simple como observar el clima: si sientes sequedad, dispersión y frío (exceso de <em>Vata</em>), busca calor, humedad y calma (un caldo tibio, aceite en la piel, descanso temprano). Si notas calor excesivo, acidez o impaciencia (exceso de <em>Pitta</em>), busca frescura, dulzor natural y moderación. Si percibes pesadez y estancamiento (exceso de <em>Kapha</em>), introduce ligereza, especias cálidas y movimiento vigoroso.
      </p>

      <aside id="practica-diaria" class="ux-callout ux-callout--practice">
        <h3 class="ux-callout-title">En la práctica diaria: 4 pasos de auto-observación</h3>
        <ul>
          <li>Identifica cuál cualidad predomina hoy en tu cuerpo (sequedad, calor o pesadez) sin etiquetarte de forma permanente.</li>
          <li>Ajusta primero la temperatura y textura de tus comidas antes de hacer cambios drásticos.</li>
          <li>Respeta las transiciones de estación: otoño suele pedir más cuidado para Vata; verano para Pitta; invierno tardío para Kapha.</li>
          <li>Combina esta lectura con la guía de <a href="<?= htmlspecialchars(ux_url('/nutricion/alimentacion-estacional')) ?>">Alimentación Estacional</a>.</li>
        </ul>
      </aside>

      <?php ux_health_disclaimer('full'); ?>
    </article>
  </div>
</section>

<?php ux_related_guides(['ayurveda', 'alimentacion-estacional', 'sistema-nervioso-y-estres'], 'section-alt'); ?>

<?php ux_footer('ayurveda'); ?>
