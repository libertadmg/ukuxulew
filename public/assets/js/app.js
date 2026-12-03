/* ==========================================================================
   Ukux Ulew — Interacciones compartidas (Temas CSS, Carrito MXN, Menú, Filtros, FAQ)
   ========================================================================== */

(function () {
  const THEME_KEY = 'ukux_ulew_theme';
  const BASE_PATH = (document.documentElement.dataset.basePath || '').replace(/\/+$/, '');
  const THEMES = {
    organico: 'Claro · Orgánico',
    nocturno: 'Oscuro · Santuario Nocturno',
    editorial: 'Editorial · Tierra & Cal'
  };

  function uxUrl(path) {
    if (!path) return BASE_PATH || '/';
    if (/^(?:https?:)?\/\//i.test(path) || /^(?:mailto|tel|javascript|data):/i.test(path) || path.startsWith('#')) {
      return path;
    }
    const clean = '/' + String(path).replace(/^\/+/, '');
    if (BASE_PATH && (clean === BASE_PATH || clean.startsWith(BASE_PATH + '/'))) {
      return clean;
    }
    return clean === '/' ? (BASE_PATH ? `${BASE_PATH}/` : '/') : `${BASE_PATH}${clean}`;
  }

  function stripBasePath(path) {
    if (!path) return '';
    const str = String(path);
    if (BASE_PATH && (str === BASE_PATH || str.startsWith(BASE_PATH + '/'))) {
      return str.slice(BASE_PATH.length) || '/';
    }
    return str;
  }

  const CART_KEY = 'ukux_ulew_cart_mxn_v1';
  const FREE_SHIPPING_MIN = 1500;
  const SHIPPING_FEE = 145;

  const DEFAULT_CART = [
    {
      id: 'infusion-digestiva-agni',
      name: 'Infusión Digestiva Agni',
      price: 480,
      qty: 1,
      image: '/assets/images/tienda-infusion-agni.jpg',
      url: '/tienda/infusion-digestiva-agni'
    },
    {
      id: 'elixir-adaptogeno-ashwagandha',
      name: 'Elixir Adaptógeno Ashwagandha KSM-66',
      price: 760,
      qty: 1,
      image: '/assets/images/tienda-ashwagandha.jpg',
      url: '/tienda/elixir-adaptogeno-ashwagandha'
    }
  ];

  function showToast(message) {
    let toast = document.getElementById('ux-toast');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'ux-toast';
      toast.className = 'toast';
      document.body.appendChild(toast);
    }
    toast.textContent = message;
    toast.classList.add('show');
    clearTimeout(showToast._timer);
    showToast._timer = setTimeout(() => toast.classList.remove('show'), 2800);
  }

  /* ========================================================================
     Selector Multi-Tema (intercambio puro de hoja CSS)
     ======================================================================== */

  function syncThemeButtons(theme) {
    document.querySelectorAll('[data-set-theme]').forEach((btn) => {
      const isActive = btn.dataset.setTheme === theme;
      btn.classList.toggle('active', isActive);
      btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
    });
  }

  function applyTheme(theme, notify) {
    if (!THEMES[theme]) theme = 'organico';
    const link = document.getElementById('ux-theme-stylesheet');
    if (link) {
      link.setAttribute('href', uxUrl(`/assets/css/themes/${theme}.css`));
    }
    document.documentElement.setAttribute('data-theme', theme);
    try {
      localStorage.setItem(THEME_KEY, theme);
    } catch (_) {}
    syncThemeButtons(theme);
    if (notify) {
      showToast(`Diseño aplicado: ${THEMES[theme]}`);
    }
  }

  syncThemeButtons(document.documentElement.getAttribute('data-theme') || 'organico');

  /* ========================================================================
     Carrito MXN
     ======================================================================== */

  function formatMXN(amount) {
    return '$' + Number(amount).toLocaleString('es-MX') + ' MXN';
  }

  function loadCart() {
    try {
      const raw = localStorage.getItem(CART_KEY);
      if (!raw) return DEFAULT_CART.slice();
      const parsed = JSON.parse(raw);
      return Array.isArray(parsed) ? parsed : DEFAULT_CART.slice();
    } catch (_) {
      return DEFAULT_CART.slice();
    }
  }

  function saveCart(cart) {
    try {
      localStorage.setItem(CART_KEY, JSON.stringify(cart));
    } catch (_) {}
  }

  let cart = loadCart();

  function renderCart() {
    const totalQty = cart.reduce((acc, item) => acc + item.qty, 0);
    const subtotal = cart.reduce((acc, item) => acc + item.price * item.qty, 0);
    const shipping = subtotal === 0 || subtotal >= FREE_SHIPPING_MIN ? 0 : SHIPPING_FEE;
    const total = subtotal + shipping;

    document.querySelectorAll('[data-cart-count]').forEach((el) => {
      el.textContent = String(totalQty);
      el.classList.toggle('empty', totalQty === 0);
    });

    const itemsHTML =
      cart.length === 0
        ? `<p class="cart-empty-msg">Tu carrito botánico está vacío. Explora nuestras fórmulas en <a href="${uxUrl('/tienda')}" class="text-link-primary">la tienda</a>.</p>`
        : cart
            .map(
              (item) => `
          <div class="cart-item">
            <img src="${uxUrl(item.image)}" alt="${item.name}">
            <div>
              <h5><a href="${uxUrl(item.url || '/tienda')}">${item.name}</a></h5>
              <span class="cart-item-price">${formatMXN(item.price)}</span>
              <div class="cart-qty">
                <button class="qty-btn" type="button" data-qty-delta="-1" data-id="${item.id}" aria-label="Disminuir">−</button>
                <span class="cart-qty-value">${item.qty}</span>
                <button class="qty-btn" type="button" data-qty-delta="1" data-id="${item.id}" aria-label="Aumentar">+</button>
              </div>
            </div>
            <button type="button" class="icon-close-btn cart-remove-btn" data-remove-id="${item.id}" aria-label="Eliminar">×</button>
          </div>`
            )
            .join('');

    document.querySelectorAll('[data-cart-list]').forEach((el) => {
      el.innerHTML = itemsHTML;
    });
    document.querySelectorAll('[data-cart-subtotal]').forEach((el) => {
      el.textContent = formatMXN(subtotal);
    });
    document.querySelectorAll('[data-cart-shipping]').forEach((el) => {
      el.textContent = shipping === 0 ? 'Cortesía' : formatMXN(shipping);
    });
    document.querySelectorAll('[data-cart-total]').forEach((el) => {
      el.textContent = formatMXN(total);
    });
  }

  function addToCart(product) {
    const existing = cart.find((item) => item.id === product.id);
    if (existing) {
      existing.qty += product.qty || 1;
    } else {
      cart.push({ ...product, qty: product.qty || 1 });
    }
    saveCart(cart);
    renderCart();
    showToast(`Añadido al carrito: ${product.name}`);
  }

  const backdrop = document.getElementById('drawer-backdrop');
  const mobileDrawer = document.getElementById('mobile-nav-drawer');
  const cartDrawer = document.getElementById('cart-drawer');

  function closeAllOverlays() {
    if (backdrop) backdrop.classList.remove('open');
    if (mobileDrawer) mobileDrawer.classList.remove('open');
    if (cartDrawer) cartDrawer.classList.remove('open');
    document.body.style.overflow = '';
  }

  function openDrawer(drawer) {
    closeAllOverlays();
    if (backdrop) backdrop.classList.add('open');
    if (drawer) drawer.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  document.addEventListener('click', (e) => {
    const themeBtn = e.target.closest('[data-set-theme]');
    if (themeBtn) {
      applyTheme(themeBtn.dataset.setTheme, true);
      return;
    }

    const addBtn = e.target.closest('[data-add-cart]');
    if (addBtn) {
      const qtyInput = document.getElementById('product-qty');
      const qty = qtyInput && addBtn.dataset.useQty ? Math.max(1, Number(qtyInput.value) || 1) : 1;
      addToCart({
        id: addBtn.dataset.id,
        name: addBtn.dataset.name,
        price: Number(addBtn.dataset.price),
        image: stripBasePath(addBtn.dataset.image || ''),
        url: stripBasePath(addBtn.dataset.url || '/tienda'),
        qty
      });
      return;
    }

    const qtyBtn = e.target.closest('[data-qty-delta]');
    if (qtyBtn) {
      const id = qtyBtn.dataset.id;
      const delta = Number(qtyBtn.dataset.qtyDelta);
      const item = cart.find((i) => i.id === id);
      if (item) {
        item.qty += delta;
        if (item.qty <= 0) cart = cart.filter((i) => i.id !== id);
        saveCart(cart);
        renderCart();
      }
      return;
    }

    const remBtn = e.target.closest('[data-remove-id]');
    if (remBtn) {
      cart = cart.filter((i) => i.id !== remBtn.dataset.removeId);
      saveCart(cart);
      renderCart();
      return;
    }

    if (e.target.closest('[data-open-cart]')) {
      openDrawer(cartDrawer);
      return;
    }

    if (e.target.closest('[data-open-menu]')) {
      openDrawer(mobileDrawer);
      return;
    }

    if (e.target.closest('[data-close-overlay]') || e.target === backdrop) {
      closeAllOverlays();
      return;
    }

    const faqBtn = e.target.closest('.faq-trigger');
    if (faqBtn) {
      const item = faqBtn.closest('.faq-item');
      const isOpen = item.classList.contains('open');
      document.querySelectorAll('.faq-item.open').forEach((openItem) => openItem.classList.remove('open'));
      if (!isOpen) item.classList.add('open');
      return;
    }

    const guideBtn = e.target.closest('[data-download-guide]');
    if (guideBtn) {
      e.preventDefault();
      showToast('Guía de 7 Micro-Rituales Matutinos lista. Revisa tu bandeja o agenda en /reservar.');
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeAllOverlays();
  });

  /* Unified Reservation / Checkout Form (/reservar) */
  const reserveForm = document.getElementById('unified-reserve-form');
  if (reserveForm) {
    reserveForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const nombre = reserveForm.querySelector('input[name="nombre"]').value.trim() || 'Gracias';
      const tipo = reserveForm.querySelector('select[name="tipo"]').value;
      const feedback = document.getElementById('reserve-feedback');
      if (feedback) {
        feedback.classList.add('visible');
        feedback.innerHTML = `<strong>¡Solicitud recibida, ${nombre}!</strong> Hemos registrado tu reserva para <em>${tipo}</em>. En menos de 24 horas hábiles recibirás tu confirmación y enlace de pago seguro en MXN.`;
      }
      showToast('Reserva registrada con éxito en Ukux Ulew.');
      reserveForm.reset();
    });
  }

  /* Contact Form */
  const contactForm = document.getElementById('contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const nombre = contactForm.querySelector('input[name="nombre"]').value.trim() || 'Gracias';
      contactForm.reset();
      showToast(`${nombre}, recibimos tu mensaje en Ukux Ulew. Responderemos en menos de 24h.`);
    });
  }

  /* Newsletter Forms */
  document.querySelectorAll('.newsletter-form').forEach((form) => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const input = form.querySelector('input[type="email"]');
      const msg = form.parentElement.querySelector('.newsletter-msg');
      if (input && input.value.trim()) {
        input.value = '';
        if (msg) msg.textContent = 'Bienvenida a la comunidad editorial de Ukux Ulew.';
      }
    });
  });

  /* Shop Filters & Sorting */
  const shopGrid = document.getElementById('shop-products-grid');
  const filterBtns = document.querySelectorAll('[data-filter-cat]');
  const sortSelect = document.getElementById('shop-sort');

  if (shopGrid && filterBtns.length) {
    let activeCat = 'todos';

    function applyShopView() {
      const cards = Array.from(shopGrid.querySelectorAll('[data-product-card]'));
      cards.forEach((card) => {
        const match = activeCat === 'todos' || card.dataset.category === activeCat;
        card.style.display = match ? '' : 'none';
      });
      if (sortSelect) {
        const mode = sortSelect.value;
        cards.sort((a, b) => {
          if (mode === 'price-asc') return Number(a.dataset.price) - Number(b.dataset.price);
          if (mode === 'price-desc') return Number(b.dataset.price) - Number(a.dataset.price);
          return Number(a.dataset.order) - Number(b.dataset.order);
        });
        cards.forEach((c) => shopGrid.appendChild(c));
      }
    }

    filterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        activeCat = btn.dataset.filterCat;
        filterBtns.forEach((b) => b.classList.toggle('active', b === btn));
        applyShopView();
      });
    });

    if (sortSelect) sortSelect.addEventListener('change', applyShopView);
  }

  renderCart();
})();
