<?php
ux_header(
    'La Miel y los Elementos Vivos — Ukux Ulew',
    'Usos tradicionales de la miel cruda sin refinar, grasas nobles como el ghee y aceites vegetales puros en el cuidado diario según el Ayurveda.',
    'ayurveda'
);
?>

<section class="hero section-main">
  <div class="container">
    <?php ux_breadcrumbs([
        ['label' => 'Inicio', 'url' => '/'],
        ['label' => 'Ayurveda', 'url' => '/ayurveda'],
        ['label' => 'La Miel y los Elementos Vivos'],
    ]); ?>
    <div class="hero-grid">
      <div>
        <span class="eyebrow">Sabiduría Ayurvédica &bull; 7 min de lectura</span>
        <h1 class="display-title">La Miel y los <em>Elementos Vivos</em></h1>
        <p class="lead">
          En la tradición ayurvédica, ciertas materias nobles sin refinar —como la miel cruda, el <em>ghee</em> y los aceites vegetales prensados en frío— cumplen un doble papel: nutren los tejidos y actúan como vehículos (<em>Anupana</em>) que llevan los principios de plantas y especias con suavidad.
        </p>
      </div>
      <div class="hero-media">
        <div class="hero-img-frame">
          <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/filosofia-miel.jpg')) ?>" alt="Miel orgánica cruda cayendo de un cucharón de madera sobre cerámica artesanal junto a cúrcuma y manzanilla">
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container ux-reading-layout">
    <aside class="ux-toc" aria-label="Índice de esta guía">
      <div class="ux-toc-title">Índice de esta guía</div>
      <ul class="ux-toc-list">
        <li><a href="#miel-cruda" class="ux-toc-link">La miel cruda y sus cuidados</a></li>
        <li><a href="#ghee-aceites" class="ux-toc-link">Ghee y aceites vegetales puros</a></li>
        <li><a href="#regla-calor" class="ux-toc-link">Precaución clave con el calor</a></li>
        <li><a href="#practica-diaria" class="ux-toc-link">En la práctica diaria</a></li>
      </ul>
    </aside>

    <article class="ux-reading-container ux-reading-prose">
      <h2 id="miel-cruda">La miel cruda sin refinar en el Ayurveda</h2>
      <p>
        La miel cruda conserva enzimas naturales, polen, antioxidantes y compuestos fenólicos que se pierden en los procesos industriales de pasteurización y ultra-filtrado. Tanto la tradición ayurvédica como la evidencia actual reconocen su acción antimicrobiana suave, su capacidad para calmar la irritación de garganta y su utilidad en el cuidado externo de pequeñas rozaduras o piel reseca.
      </p>

      <h2 id="ghee-aceites">Ghee y aceites vegetales prensados en frío</h2>
      <p>
        El <strong>ghee</strong> (mantequilla clarificada lentamente hasta retirar agua, lactosa y caseína) es valorado por su estabilidad al cocinar y su aporte de ácido butírico, un ácido graso de cadena corta asociado al bienestar de la mucosa intestinal. Por su parte, los aceites vegetales puros de primera presión —como el aceite de sésamo (ajonjolí) o coco— son la base del automasaje tradicional <em>Abhyanga</em> para nutrir la piel y calmar la sequedad de <em>Vata</em>.
      </p>

      <aside id="regla-calor" class="ux-callout ux-callout--caution">
        <h3 class="ux-callout-title">Precaución fundamental: nunca calentar ni hervir la miel</h3>
        <p>
          Tanto el Ayurveda clásico como la ciencia alimentaria coinciden en evitar cocinar, hornear o disolver miel en líquidos hirviendo: las altas temperaturas destruyen sus enzimas beneficiosas y generan compuestos no deseados (como el HMF en exceso). Añádela siempre cuando tu infusión esté tibia y lista para beber. Asimismo, <strong>nunca se debe dar miel a menores de 1 año</strong> por riesgo de botulismo infantil.
        </p>
      </aside>

      <aside id="practica-diaria" class="ux-callout ux-callout--practice">
        <h3 class="ux-callout-title">En la práctica diaria: 3 usos sencillos y respetuosos</h3>
        <ul>
          <li><strong>Infusión tibia de garganta:</strong> espera a que tu té de jengibre o manzanilla baje de temperatura (tibio al tacto) antes de añadir media cucharadita de miel cruda.</li>
          <li><strong>Cocción limpia con ghee o aceite estable:</strong> usa pequeñas cantidades para saltear especias enteras y verduras de temporada.</li>
          <li><strong>Automasaje tibio en pies:</strong> aplica unas gotas de aceite de ajonjolí tibio en las plantas de los pies antes de dormir para favorecer la calma nocturna.</li>
        </ul>
      </aside>

      <?php ux_health_disclaimer('full'); ?>
    </article>
  </div>
</section>

<?php ux_related_guides(['especias-y-cocina-viva', 'ayurveda', 'filosofia'], 'section-main'); ?>

<?php ux_footer('ayurveda'); ?>
