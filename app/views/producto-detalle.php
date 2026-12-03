<?php
/** @var array $product */
global $UX_PRODUCTS;
ux_header(
    $product['name'] . ' — Tienda Ukux Ulew',
    $product['short_desc'],
    'tienda'
);
$otherProducts = array_filter($UX_PRODUCTS, fn($p) => $p['slug'] !== $product['slug']);
$otherProducts = array_slice($otherProducts, 0, 3);
?>

<section class="section section-main section-pb-sm">
  <div class="container">
    <nav class="breadcrumb" aria-label="Ruta de navegación">
      <a href="<?= htmlspecialchars(ux_url('/')) ?>">Inicio</a> <span>/</span> <a href="<?= htmlspecialchars(ux_url('/tienda')) ?>">Tienda</a> <span>/</span> <span><?= htmlspecialchars($product['name']) ?></span>
    </nav>

    <div class="hero-grid grid-align-start">
      <div class="hero-img-frame landscape">
        <img src="<?= htmlspecialchars(ux_asset_url($product['image'])) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
      </div>

      <div>
        <span class="eyebrow"><?= htmlspecialchars($product['category_label']) ?></span>
        <h1 class="display-title product-title-detail"><?= htmlspecialchars($product['name']) ?></h1>
        <?= ux_stars(5) ?>
        <div class="plan-price product-price-detail">
          <?= ux_mxn($product['price']) ?> <span>&bull; <?= htmlspecialchars($product['weight']) ?></span>
        </div>

        <p class="lead mb-md"><?= htmlspecialchars($product['long_desc']) ?></p>

        <div class="product-purchase-row">
          <label for="product-qty" class="qty-label">Cantidad</label>
          <input id="product-qty" type="number" min="1" max="10" value="1" class="qty-input">
          <button
            type="button"
            class="btn btn-primary"
            data-add-cart
            data-use-qty="1"
            data-id="<?= $product['slug'] ?>"
            data-name="<?= htmlspecialchars($product['name']) ?>"
            data-price="<?= $product['price'] ?>"
            data-image="<?= htmlspecialchars(ux_asset_url($product['image'])) ?>"
            data-url="<?= htmlspecialchars(ux_url('/tienda/' . $product['slug'])) ?>"
          >Añadir al carrito</button>
          <a href="<?= htmlspecialchars(ux_url('/reservar?modo=pedido')) ?>" class="btn btn-outline">Comprar ahora</a>
        </div>

        <div class="card info-box mb-sm">
          <h4 class="info-box-title">Ingredientes botánicos</h4>
          <ul class="plan-features features-plain">
            <?php foreach ($product['ingredients'] as $ing): ?>
            <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg><span><?= htmlspecialchars($ing) ?></span></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="card info-box">
          <h4 class="info-box-title">Ritual de uso sugerido</h4>
          <p class="plan-intro"><?= htmlspecialchars($product['ritual']) ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Productos complementarios -->
<section class="section section-alt">
  <div class="container">
    <div class="section-header-split">
      <div>
        <span class="eyebrow">Completa Tu Ritual</span>
        <h2 class="section-title">También te puede <em>acompañar</em></h2>
      </div>
      <a href="<?= htmlspecialchars(ux_url('/tienda')) ?>" class="btn btn-outline btn-sm">Ver todo el catálogo</a>
    </div>

    <div class="grid-3">
      <?php foreach ($otherProducts as $p): ?>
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
            <a href="<?= htmlspecialchars(ux_url('/tienda/' . $p['slug'])) ?>" class="btn btn-outline btn-sm">Ver producto</a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php ux_footer('tienda'); ?>
