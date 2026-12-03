<?php
ux_header(
    'Boticario & Tienda Consciente — Ukux Ulew',
    'Catálogo de productos holísticos Ukux Ulew en MXN: infusiones ayurvédicas, adaptógenos, aceites botánicos, ghee artesanal, kits Dinacharya y libros.',
    'tienda'
);
global $UX_PRODUCTS;
?>

<section class="section section-main section-pb-sm">
  <div class="container">
    <div class="section-header section-header-tight">
      <span class="eyebrow">Boticario &amp; Bienestar</span>
      <h1 class="display-title">Boticario &amp; <em>Tienda Consciente</em></h1>
      <p class="lead">Formulaciones botánicas puras elaboradas en lotes pequeños con ingredientes orgánicos certificados. Precios en pesos mexicanos (MXN) y envío de cortesía desde $1,500 MXN.</p>
    </div>

    <!-- Barra de Filtros -->
    <div class="shop-toolbar">
      <div class="filter-pills" role="tablist" aria-label="Filtrar por categoría">
        <button type="button" class="filter-pill active" data-filter-cat="todos">Todos</button>
        <button type="button" class="filter-pill" data-filter-cat="infusiones">Infusiones Ayurvédicas</button>
        <button type="button" class="filter-pill" data-filter-cat="adaptogenos">Adaptógenos &amp; Nutrición</button>
        <button type="button" class="filter-pill" data-filter-cat="aceites">Aceites Botánicos</button>
        <button type="button" class="filter-pill" data-filter-cat="kits">Kits de Rutina</button>
        <button type="button" class="filter-pill" data-filter-cat="libros">Libros y Guías</button>
      </div>

      <label class="sort-control">
        <span>Ordenar por:</span>
        <select id="shop-sort" aria-label="Ordenar productos">
          <option value="featured">Destacados</option>
          <option value="price-asc">Precio: menor a mayor</option>
          <option value="price-desc">Precio: mayor a menor</option>
        </select>
      </label>
    </div>

    <!-- Cuadrícula de Productos -->
    <div id="shop-products-grid" class="grid-3">
      <?php foreach ($UX_PRODUCTS as $p): ?>
      <article class="card card-interactive product-card" data-product-card data-category="<?= $p['category'] ?>" data-price="<?= $p['price'] ?>" data-order="<?= $p['order'] ?>">
        <a href="<?= htmlspecialchars(ux_url('/tienda/' . $p['slug'])) ?>" class="product-media">
          <span class="badge <?= $p['badge_accent'] ? 'badge-accent' : '' ?>"><?= htmlspecialchars($p['badge']) ?></span>
          <img src="<?= htmlspecialchars(ux_asset_url($p['image'])) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
        </a>
        <div class="product-body">
          <div class="product-cat"><?= htmlspecialchars($p['category_label']) ?></div>
          <h2 class="product-title"><a href="<?= htmlspecialchars(ux_url('/tienda/' . $p['slug'])) ?>"><?= htmlspecialchars($p['name']) ?></a></h2>
          <p class="product-desc"><?= htmlspecialchars($p['short_desc']) ?></p>
          <div class="product-footer">
            <span class="product-price"><?= ux_mxn($p['price']) ?></span>
            <button
              type="button"
              class="btn btn-primary btn-sm"
              data-add-cart
              data-id="<?= $p['slug'] ?>"
              data-name="<?= htmlspecialchars($p['name']) ?>"
              data-price="<?= $p['price'] ?>"
              data-image="<?= htmlspecialchars(ux_asset_url($p['image'])) ?>"
              data-url="<?= htmlspecialchars(ux_url('/tienda/' . $p['slug'])) ?>"
            >Añadir al carrito</button>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Ritual Mensual -->
<section class="section section-alt">
  <div class="container">
    <article class="card retreat-card retreat-card-flush">
      <div class="retreat-media">
        <img src="<?= htmlspecialchars(ux_asset_url('/assets/images/tienda-ritual-mensual.jpg')) ?>" alt="Ritual Mensual Ukux Ulew con tetera artesanal y guía estacional">
      </div>
      <div class="retreat-content">
        <span class="eyebrow">Suscripción Estacional</span>
        <h2 class="section-title">Ritual Mensual <em>Ukux Ulew</em></h2>
        <p class="text-secondary mb-md">
          Recibe cada mes en casa dos infusiones botánicas de estación, un elixir o aceite de edición limitada y nuestro cuadernillo impreso con recetas y prácticas de calma. Pausa cuando desees.
        </p>
        <div class="btn-group">
          <button
            type="button"
            class="btn btn-accent"
            data-add-cart
            data-id="ritual-mensual-ukux"
            data-name="Suscripción Ritual Mensual Ukux Ulew"
            data-price="980"
            data-image="<?= htmlspecialchars(ux_asset_url('/assets/images/tienda-ritual-mensual.jpg')) ?>"
            data-url="<?= htmlspecialchars(ux_url('/tienda')) ?>"
          >Añadir Suscripción · <?= ux_mxn(980) ?>/mes</button>
          <span class="meta-note">Envío sostenible incluido</span>
        </div>
      </div>
    </article>
  </div>
</section>

<!-- Sellos de Confianza -->
<section class="section section-main">
  <div class="container">
    <div class="grid-4 trust-grid">
      <article class="card trust-item">
        <div class="icon-circle"><svg class="icon" viewBox="0 0 24 24"><path d="M12 21V9" /><path d="M12 13C8.5 13 6 10.5 6 7C9.5 7 12 9.5 12 13Z" /><path d="M12 10C15.5 10 18 7.5 18 4C14.5 4 12 6.5 12 10Z" /></svg></div>
        <h4>100% Orgánicos</h4>
        <p>Plantas y especias certificadas, libres de pesticidas y aromas sintéticos.</p>
      </article>
      <article class="card trust-item">
        <div class="icon-circle"><svg class="icon" viewBox="0 0 24 24"><path d="M7 7h10l-1 13H8L7 7z" /><path d="M9 4h6v3H9z" /></svg></div>
        <h4>Vidrio Ámbar</h4>
        <p>Protección UV natural en envases reutilizables y reciclables.</p>
      </article>
      <article class="card trust-item">
        <div class="icon-circle"><svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4" /><path d="M6 20a6 6 0 0 1 12 0" /></svg></div>
        <h4>Formulado por Clínicas</h4>
        <p>Creado por nuestras especialistas en nutrición holística y Ayurveda.</p>
      </article>
      <article class="card trust-item">
        <div class="icon-circle"><svg class="icon" viewBox="0 0 24 24"><path d="M3 7h12v10H3z" /><path d="M15 10h4l2 3v4h-6z" /></svg></div>
        <h4>Envíos a Todo México</h4>
        <p>Entrega en 2–4 días hábiles y cortesía en pedidos desde $1,500 MXN.</p>
      </article>
    </div>
  </div>
</section>

<?php ux_footer('tienda'); ?>
