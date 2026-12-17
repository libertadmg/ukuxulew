<?php
ux_header(
    'Alimentación Estacional (Ritucharya) — Ukux Ulew',
    'Cómo adaptar ingredientes, temperaturas y cocciones según el clima y las estaciones del año en México bajo el principio de Ritucharya.',
    'nutricion'
);
?>

<section class="hero section-main">
  <div class="container">
    <?php ux_breadcrumbs([
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Nutrición Consciente', 'url' => '/nutricion'],
        ['label' => 'Alimentación Estacional (Ritucharya)'],
    ]); ?>
    <span class="eyebrow">Nutrición Consciente &bull; 8 min de lectura</span>
    <h1 class="display-title">Alimentación Estacional (<em>Ritucharya</em>)</h1>
    <p class="lead">
      El cuerpo no necesita exactamente los mismos alimentos en una tarde calurosa de abril que en una mañana fría de diciembre. <em>Ritucharya</em> es el arte de ajustar nuestra cocina al clima real que habitamos para mantener la homeostasis sin esfuerzo.
    </p>
  </div>
</section>

<section class="section section-alt">
  <div class="container ux-reading-layout">
    <aside class="ux-toc" aria-label="Índice de esta guía">
      <div class="ux-toc-title">Índice de esta guía</div>
      <ul class="ux-toc-list">
        <li><a href="#principio-ritucharya" class="ux-toc-link">Principio de los opuestos</a></li>
        <li><a href="#mapa-estaciones" class="ux-toc-link">Mapa estacional en México</a></li>
        <li><a href="#cocciones-y-mercados" class="ux-toc-link">Cocciones y mercado local</a></li>
        <li><a href="#practica-diaria" class="ux-toc-link">En la práctica diaria</a></li>
      </ul>
    </aside>

    <article class="ux-reading-container ux-reading-prose">
      <h2 id="principio-ritucharya">El principio de los opuestos</h2>
      <p>
        La lógica estacional parte de una observación sencilla: las cualidades del ambiente se acumulan en el cuerpo, y los alimentos de características opuestas ayudan a compensarlas. En temporadas frías y secas, los caldos, raíces y grasas saludables devuelven humedad y calor; en épocas de calor intenso, las frutas jugosas, hojas verdes y cocciones ligeras evitan el exceso de inflamación y fatiga térmica.
      </p>

      <h2 id="mapa-estaciones">Guía estacional adaptada al clima de México</h2>
      <div class="ux-table-wrap">
        <table class="ux-table">
          <thead>
            <tr>
              <th>Temporada</th>
              <th>Tendencia climática y corporal</th>
              <th>Qué priorizar en la cocina</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Secas cálidas (marzo–mayo)</strong></td>
              <td>Calor seco, deshidratación, irritabilidad o acidez (<em>Pitta</em> elevado).</td>
              <td>Verduras frescas al vapor o crudas al mediodía, cilantro, pepino, calabacita, agua natural y frutas de temporada.</td>
            </tr>
            <tr>
              <td><strong>Lluvias (junio–septiembre)</strong></td>
              <td>Humedad ambiental, digestión más lenta y sensación de pesadez.</td>
              <td>Platos tibios y recién hechos, quelites, ejotes, especias carminativas (jengibre, comino, orégano) y menor carga de frituras.</td>
            </tr>
            <tr>
              <td><strong>Otoño / Transición (octubre–noviembre)</strong></td>
              <td>Viento, cambios bruscos de temperatura y sequedad en piel y mucosas (<em>Vata</em>).</td>
              <td>Cremas de calabaza, camote, avena cocida, aceite de ajonjolí o oliva y horarios de comida muy regulares.</td>
            </tr>
            <tr>
              <td><strong>Invierno (diciembre–febrero)</strong></td>
              <td>Frío matutino y nocturno; mayor demanda energética y necesidad de abrigo.</td>
              <td>Guisos lentos, leguminosas con epazote o laurel, caldos minerales, cúrcuma, canela y raíz de jengibre.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <h2 id="cocciones-y-mercados">Por qué el mercado local es tu mejor brújula</h2>
      <p>
        Desde el punto de vista nutricional, los vegetales cosechados en su temporada conservan mayor densidad de micronutrientes, polifenoles y sabor natural, además de requerir menos conservación prolongada. Visitar el mercado semanal y observar qué frutas, hierbas y tubérculos abundan en ese mes es la forma más práctica de aplicar <em>Ritucharya</em> sin complicaciones.
      </p>

      <aside id="practica-diaria" class="ux-callout ux-callout--practice">
        <h3 class="ux-callout-title">En la práctica diaria: 4 ajustes estacionales</h3>
        <ul>
          <li>Elige tres verduras de temporada distinta cada semana para diversificar tu microbiota.</li>
          <li>Ajusta la temperatura del desayuno según el clima: avena o huevos tibios en mañanas frías; fruta fresca con semillas en mañanas cálidas.</li>
          <li>Durante la época de lluvias, prioriza alimentos bien cocidos y evita dejar sobras refrigeradas por muchos días.</li>
          <li>En días de calor extremo, hidrátate con agua natural o infusiones tibias/frescas de hierbabuena o jamaica sin exceso de azúcar.</li>
        </ul>
      </aside>

      <?php ux_health_disclaimer('short'); ?>
    </article>
  </div>
</section>

<?php ux_related_guides(['fuego-digestivo-y-microbiota', 'especias-y-cocina-viva', 'doshas'], 'section-main'); ?>

<?php ux_footer('nutricion'); ?>
