<?php
ux_header(
    'Especias y Cocina Medicinal Cotidiana — Ukux Ulew',
    'Guía práctica de especias cotidianas (cúrcuma, jengibre, hinojo, cardamomo, comino), combinaciones digestivas y caldos base saludables.',
    'nutricion'
);
?>

<section class="hero section-main">
  <div class="container">
    <?php ux_breadcrumbs([
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Nutrición Consciente', 'url' => '/nutricion'],
        ['label' => 'Especias y Cocina Medicinal'],
    ]); ?>
    <span class="eyebrow">Nutrición Consciente &bull; 7 min de lectura</span>
    <h1 class="display-title">Especias y <em>Cocina Medicinal</em> Cotidiana</h1>
    <p class="lead">
      Antes de pensar en suplementos complejos, la despensa cotidiana ofrece un botiquín aromático extraordinario. Usadas en pequeñas cantidades al cocinar, las especias mejoran la digestibilidad de los alimentos y aportan compuestos bioactivos protectores.
    </p>
  </div>
</section>

<section class="section section-alt">
  <div class="container ux-reading-layout">
    <aside class="ux-toc" aria-label="Índice de esta guía">
      <div class="ux-toc-title">Índice de esta guía</div>
      <ul class="ux-toc-list">
        <li><a href="#cinco-especias" class="ux-toc-link">Cinco especias esenciales</a></li>
        <li><a href="#biodisponibilidad" class="ux-toc-link">Cómo activarlas al cocinar</a></li>
        <li><a href="#caldo-base" class="ux-toc-link">Base culinaria y kitchari suave</a></li>
        <li><a href="#practica-diaria" class="ux-toc-link">En la práctica diaria</a></li>
      </ul>
    </aside>

    <article class="ux-reading-container ux-reading-prose">
      <h2 id="cinco-especias">Cinco especias esenciales en la cocina diaria</h2>
      <div class="ux-table-wrap">
        <table class="ux-table">
          <thead>
            <tr>
              <th>Especia</th>
              <th>Perfil tradicional y evidencia</th>
              <th>Uso culinario sencillo</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Jengibre</strong></td>
              <td>Calienta suavemente, estimula el vaciamiento gástrico y alivia náuseas leves.</td>
              <td>Rallado en salteados, sopas o en infusión fresca antes de comer.</td>
            </tr>
            <tr>
              <td><strong>Cúrcuma</strong></td>
              <td>Rica en curcuminoides con acción antioxidante y moduladora de la inflamación.</td>
              <td>En arroces, cremas de verduras, lentejas o leche dorada tibia.</td>
            </tr>
            <tr>
              <td><strong>Hinojo</strong></td>
              <td>Semilla dulce y refrescante que relaja el músculo liso intestinal y reduce gases.</td>
              <td>Masticar media cucharadita tras comer o preparar en infusión tibia.</td>
            </tr>
            <tr>
              <td><strong>Comino</strong></td>
              <td>Favorece la secreción de enzimas digestivas y reduce la pesadez de leguminosas.</td>
              <td>Tostado entero en aceite al inicio de frijoles, lentejas o guisos.</td>
            </tr>
            <tr>
              <td><strong>Cardamomo</strong></td>
              <td>Aromático, refresca el aliento y suaviza la acidez de bebidas estimulantes.</td>
              <td>Una vaina ligeramente machacada en infusiones, avena o café.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <h2 id="biodisponibilidad">Cómo activar su aroma y biodisponibilidad</h2>
      <p>
        Muchos compuestos beneficiosos de las especias son liposolubles (se disuelven mejor en grasa que en agua). Tostar suavemente las semillas enteras durante 20 a 30 segundos en un poco de aceite de oliva, aceite de coco o <em>ghee</em> a fuego medio-bajo —sin quemarlas— libera sus aceites esenciales y facilita su absorción. En el caso de la cúrcuma, combinarla con una pizca de pimienta negra y una fuente de grasa aumenta notablemente la disponibilidad de la curcumina.
      </p>

      <h2 id="caldo-base">Caldos minerales y platos de descanso digestivo</h2>
      <p>
        Cuando el cuerpo se siente inflamado o convaleciente, preparaciones simples como un caldo de verduras con jengibre, laurel y cúrcuma, o un plato tibio de arroz basmati con lenteja roja partida (<em>kitchari</em>) y comino, ofrecen energía fácil de asimilar sin sobrecargar el intestino.
      </p>

      <aside id="practica-diaria" class="ux-callout ux-callout--practice">
        <h3 class="ux-callout-title">En la práctica diaria: 4 hábitos de despensa</h3>
        <ul>
          <li>Compra especias en grano o vaina entera cuando sea posible; conservan sus aceites volátiles mucho más tiempo que las molidas.</li>
          <li>Guárdalas en frascos de vidrio cerrados, lejos del calor directo de la estufa y la luz solar.</li>
          <li>Añade comino, laurel o epazote al cocer frijoles y garbanzos para hacerlos más amables con el intestino.</li>
          <li>Prepara una infusión sencilla de semillas de hinojo después de comidas abundantes.</li>
        </ul>
      </aside>

      <aside class="ux-callout ux-callout--caution">
        <h3 class="ux-callout-title">Precaución</h3>
        <p>El uso culinario cotidiano es seguro para la mayoría de las personas, pero dosis concentradas de cúrcuma o jengibre (en extractos) pueden interactuar con anticoagulantes o irritar úlceras gástricas activas.</p>
      </aside>

      <?php ux_health_disclaimer('full'); ?>
    </article>
  </div>
</section>

<?php ux_related_guides(['fuego-digestivo-y-microbiota', 'alimentacion-estacional', 'miel-y-medicina-viva'], 'section-main'); ?>

<?php ux_footer('nutricion'); ?>
