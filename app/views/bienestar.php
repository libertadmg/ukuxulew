<?php
ux_header(
    'Movimiento Consciente, Respiración y Presencia — Ukux Ulew',
    'Guías accesibles de respiración (Pranayama), movilidad suave, yoga restaurativo en casa y pausas activas para la vida diaria.',
    'bienestar'
);
?>

<!-- 1. Hero del Pilar Movimiento y Presencia -->
<section class="hero section-main">
  <div class="container">
    <?php ux_breadcrumbs([['label' => 'Inicio', 'url' => '/'], ['label' => 'Movimiento y Presencia']]); ?>
    <div class="hero-grid">
      <div>
        <span class="eyebrow">Pilar 05 &bull; Movimiento y Calma</span>
        <h1 class="display-title">Movimiento consciente para <em>habitar el cuerpo con calma</em></h1>
        <p class="lead">
          Moverse no requiere rutinas extenuantes ni acrobacias. Esta guía reúne principios básicos de respiración (<em>Pranayama</em>), movilidad articular suave, posturas restaurativas con cojines de casa y pausas activas para liberar la tensión acumulada.
        </p>
        <div class="hero-actions">
          <a href="#secuencias" class="btn btn-primary">Ver Secuencias en Casa</a>
          <a href="#pranayama" class="btn btn-outline">Principios de Pranayama</a>
        </div>
      </div>

      <div class="hero-media">
        <div class="hero-img-frame landscape">
          <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/yoga-hero.jpg')) ?>" alt="Espacio sereno de práctica con esterilla de lino natural y luz cálida de mañana">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 2. Lectura estructurada con TOC -->
<section class="section section-alt">
  <div class="container ux-reading-layout">
    <aside class="ux-toc" aria-label="Índice de esta guía">
      <div class="ux-toc-title">Índice de esta guía</div>
      <ul class="ux-toc-list">
        <li><a href="#pranayama" class="ux-toc-link">Pranayama básico</a></li>
        <li><a href="#secuencias" class="ux-toc-link">Secuencias orientativas</a></li>
        <li><a href="#pausas-activas" class="ux-toc-link">Pausas activas en escritorio</a></li>
        <li><a href="#practica-diaria" class="ux-toc-link">En la práctica diaria</a></li>
      </ul>
    </aside>

    <article class="ux-reading-container ux-reading-prose">
      <h2 id="pranayama">Principios de respiración consciente (Pranayama)</h2>
      <p>
        La respiración es el único proceso autonómico que ocurre de forma automática y, al mismo tiempo, puede regularse de manera voluntaria. Respirar por la nariz, de forma lenta y diafragmática, filtra y entibia el aire, mejora el intercambio de oxígeno y activa el sistema parasimpático.
      </p>

      <div class="ux-table-wrap">
        <table class="ux-table">
          <thead>
            <tr>
              <th>Técnica</th>
              <th>Cómo practicarla</th>
              <th>Momento ideal</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Respiración diafragmática</strong></td>
              <td>Una mano en el abdomen, otra en el pecho; inhala por la nariz dejando expandir el abdomen y exhala sin forzar.</td>
              <td>Al despertar o antes de comer (3–5 min).</td>
            </tr>
            <tr>
              <td><strong>Nadi Shodhana (alterna)</strong></td>
              <td>Alterna suavemente la entrada de aire por fosa nasal izquierda y derecha sin retener el aliento si eres principiante.</td>
              <td>Media tarde para equilibrar fatiga mental.</td>
            </tr>
            <tr>
              <td><strong>Bhramari (zumbido suave)</strong></td>
              <td>Inhala por la nariz y exhala emitiendo un sonido suave y grave con los labios cerrados; la vibración relaja la mandíbula.</td>
              <td>Antes de dormir o tras momentos de tensión.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <h2 id="secuencias">Secuencias orientativas de movilidad y descanso</h2>
      <p>
        Puedes adaptar estas prácticas según tu nivel de energía del día, utilizando únicamente un tapete o una cobija doblada y un par de cojines firmes:
      </p>
      <ul>
        <li><strong>Despertar articular (10 min):</strong> giros suaves de cuello, hombros y muñecas; flexión y extensión de columna en cuatro puntos (<em>gato–vaca</em>) al ritmo de la respiración.</li>
        <li><strong>Pausa digestiva (5 min):</strong> sentarse erguido con hombros sueltos o recostarse sobre el costado izquierdo unos minutos tras descansar un rato, favoreciendo el tránsito cómodo.</li>
        <li><strong>Cierre restaurativo (12 min):</strong> elevar las piernas suavemente sobre la pared o una silla (<em>Viparita Karani</em>) con un cojín bajo la pelvis para favorecer el retorno venoso y aquietar la mente.</li>
      </ul>

      <h2 id="pausas-activas">Pausas activas para jornadas frente a pantalla</h2>
      <p>
        Permanecer sentado varias horas seguidas acorta los flexores de la cadera y sobrecarga la zona cervical. Cada 60 a 90 minutos, levántate un par de minutos, entrelaza las manos hacia el techo, abre el pecho suavemente y mira por una ventana hacia un punto lejano.
      </p>

      <aside id="practica-diaria" class="ux-callout ux-callout--practice">
        <h3 class="ux-callout-title">En la práctica diaria: 4 principios sin lesión ni exigencia</h3>
        <ul>
          <li>Respeta el rango cómodo de tus articulaciones; nunca fuerces una postura hasta sentir dolor agudo.</li>
          <li>Mantén la respiración fluida: si sientes que contienes el aliento, reduce la intensidad del estiramiento.</li>
          <li>Prefiere 10 minutos diarios de movilidad suave antes que una sesión intensa aislada el domingo.</li>
          <li>Reserva 3 minutos de silencio al terminar para notar cómo responde tu cuerpo.</li>
        </ul>
      </aside>

      <aside class="ux-callout ux-callout--caution">
        <h3 class="ux-callout-title">Precaución</h3>
        <p>Si presentas lesiones de columna, vértigo, hipertensión no controlada o estás en embarazo, adapta las posturas invertidas y consulta con un profesional de la salud o fisioterapia antes de iniciar prácticas nuevas.</p>
      </aside>

      <?php ux_health_disclaimer('full'); ?>
    </article>
  </div>
</section>

<?php ux_related_guides(['sistema-nervioso-y-estres', 'habitos-cotidianos', 'ritmo-circadiano-y-descanso'], 'section-main'); ?>

<?php ux_footer('bienestar'); ?>
