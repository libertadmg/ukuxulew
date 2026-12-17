<?php
ux_header(
    'Sistema Nervioso, Estrés y Calma — Ukux Ulew',
    'Guía práctica para reconocer señales de desgaste cotidiano, regular el sistema nervioso autónomo con pausas somáticas y cultivar calma sostenible.',
    'salud'
);
?>

<section class="hero section-main">
  <div class="container">
    <?php ux_breadcrumbs([
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Salud Integral', 'url' => '/salud'],
        ['label' => 'Sistema Nervioso y Calma'],
    ]); ?>
    <span class="eyebrow">Salud Integral &bull; 7 min de lectura</span>
    <h1 class="display-title">Sistema Nervioso, <em>Estrés y Calma</em></h1>
    <p class="lead">
      El estrés puntual es una respuesta biológica útil; el problema aparece cuando el sistema nervioso permanece atrapado en modo de alerta crónica. Aprender a leer tus señales somáticas permite regresar al equilibrio antes del agotamiento.
    </p>
  </div>
</section>

<section class="section section-alt">
  <div class="container ux-reading-layout">
    <aside class="ux-toc" aria-label="Índice de esta guía">
      <div class="ux-toc-title">Índice de esta guía</div>
      <ul class="ux-toc-list">
        <li><a href="#respuesta-autonoma" class="ux-toc-link">Simpático y parasimpático</a></li>
        <li><a href="#senales-desgaste" class="ux-toc-link">Señales de desgaste</a></li>
        <li><a href="#pausas-somaticas" class="ux-toc-link">Pausas somáticas breves</a></li>
        <li><a href="#practica-diaria" class="ux-toc-link">En la práctica diaria</a></li>
      </ul>
    </aside>

    <article class="ux-reading-container ux-reading-prose">
      <h2 id="respuesta-autonoma">El péndulo entre activación y reposo</h2>
      <p>
        El sistema nervioso autónomo alterna entre dos ramas complementarias: el sistema <strong>simpático</strong>, que moviliza energía para resolver retos y mantenernos atentos, y el sistema <strong>parasimpático</strong> (mediado en gran parte por el nervio vago), encargado de la digestión, la reparación celular y la sensación de seguridad.
      </p>
      <p>
        En la vida urbana actual solemos encadenar estímulos —pantallas, tráfico, noticias, multitarea— sin ofrecerle al cuerpo señales claras de que el peligro o la urgencia terminaron. El Ayurveda relaciona esta sobreestimulación mental con un agravamiento de <em>Vata</em>: dispersión, sequedad, respiración alta y sueño fragmentado.
      </p>

      <aside id="senales-desgaste" class="ux-callout ux-callout--observe">
        <h3 class="ux-callout-title">Señales tempranas de sobrecarga nerviosa</h3>
        <ul>
          <li>Tensión sostenida en mandíbula, cuello o base del cráneo sin causa física aparente.</li>
          <li>Respiración superficial en la parte alta del pecho y suspiros frecuentes.</li>
          <li>Digestión errática (distensión, acidez o falta de apetito en días de prisa).</li>
          <li>Dificultad para soltar pensamientos repetitivos al llegar la noche.</li>
        </ul>
      </aside>

      <h2 id="pausas-somaticas">Pausas somáticas: hablarle al cuerpo en su propio idioma</h2>
      <p>
        No siempre es posible convencer a la mente de calmarse mediante argumentos racionales. Sin embargo, sí podemos enviarle señales fisiológicas directas al tronco encefálico a través de la exhalación lenta, el contacto térmico y la descarga muscular suave.
      </p>

      <div class="ux-table-wrap">
        <table class="ux-table">
          <thead>
            <tr>
              <th>Micro-pausa</th>
              <th>Duración</th>
              <th>Mecanismo fisiológico</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Suspiro fisiológico doble</strong></td>
              <td>60 segundos</td>
              <td>Dos inhalaciones nasales seguidas y una exhalación larga por la boca reducen la frecuencia cardíaca de inmediato.</td>
            </tr>
            <tr>
              <td><strong>Exhalación 4–6</strong></td>
              <td>3 minutos</td>
              <td>Alargar la exhalación (inhala en 4 tiempos, exhala en 6) estimula el freno vagal parasimpático.</td>
            </tr>
            <tr>
              <td><strong>Mirada panorámica</strong></td>
              <td>2 minutos</td>
              <td>Apartar la vista de la pantalla hacia el horizonte o vegetación relaja la musculatura ocular y atenúa la alerta.</td>
            </tr>
            <tr>
              <td><strong>Calor en manos o pies</strong></td>
              <td>5 minutos</td>
              <td>Lavar manos con agua tibia o envolver los pies en calor favorece la vasodilatación y el descenso de tensión.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <aside id="practica-diaria" class="ux-callout ux-callout--practice">
        <h3 class="ux-callout-title">En la práctica diaria: 4 gestos de regulación</h3>
        <ul>
          <li>Programa tres micro-pausas de 2 minutos entre bloques de trabajo para soltar hombros y exhalar largo.</li>
          <li>Evita consumir noticias o mensajes laborales durante los primeros y últimos 30 minutos del día.</li>
          <li>Come sentado y sin pantallas al menos una vez al día para que el sistema parasimpático dirija la digestión.</li>
          <li>Camina 15 minutos sin audífonos para permitir que el sistema nervioso procese el ruido acumulado.</li>
        </ul>
      </aside>

      <aside class="ux-callout ux-callout--caution">
        <h3 class="ux-callout-title">Precaución y acompañamiento</h3>
        <p>Si experimentas crisis de ansiedad, agotamiento severo o síntomas físicos persistentes (palpitaciones, mareo o dolor torácico), acude a valoración médica o psicológica profesional.</p>
      </aside>

      <?php ux_health_disclaimer('full'); ?>
    </article>
  </div>
</section>

<?php ux_related_guides(['ritmo-circadiano-y-descanso', 'bienestar', 'doshas'], 'section-main'); ?>

<?php ux_footer('salud'); ?>
