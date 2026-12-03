/* ==========================================================================
   Ukux Ulew — Middleware Cliente de Captura de Intenciones (Lanzamiento Temprano)
   Intercepta en fase de captura (capture: true) las interacciones configuradas
   en app/middleware/intent_config.php antes de app.js, sin eliminar los flujos
   originales. Solicita únicamente el teléfono celular, registra la intención en
   /api/intencion y redirige a /confirmacion.
   ========================================================================== */

(function () {
  const cfg = window.UX_INTENT_MIDDLEWARE;
  if (!cfg || !cfg.enabled) {
    return;
  }

  const scopes = cfg.scopes || {};
  const BASE_PATH = (cfg.basePath != null ? String(cfg.basePath) : (document.documentElement.dataset.basePath || '')).replace(/\/+$/, '');
  const API_URL = cfg.apiEndpoint || `${BASE_PATH}/api/intencion`;
  const CONFIRM_URL = cfg.confirmationUrl || `${BASE_PATH}/confirmacion`;
  const CART_KEY = 'ukux_ulew_cart_mxn_v1';

  function currentSourcePath() {
    let p = window.location.pathname || '/';
    if (BASE_PATH && (p === BASE_PATH || p.startsWith(BASE_PATH + '/'))) {
      p = p.slice(BASE_PATH.length) || '/';
    }
    return p + window.location.search;
  }

  function isReservarLink(anchor) {
    if (!anchor) return false;
    const href = anchor.getAttribute('href') || '';
    if (!href || href.startsWith('#') || /^(?:mailto|tel|javascript):/i.test(href)) {
      return false;
    }
    try {
      const url = new URL(href, window.location.href);
      if (url.origin !== window.location.origin) return false;
      const expected = `${BASE_PATH}/reservar`;
      return url.pathname === expected || url.pathname.startsWith(expected + '/');
    } catch (_) {
      return false;
    }
  }

  let activeIntent = null;

  function currentTheme() {
    return document.documentElement.getAttribute('data-theme') || 'organico';
  }

  function readCartSummary() {
    try {
      const raw = localStorage.getItem(CART_KEY);
      if (!raw) return '';
      const items = JSON.parse(raw);
      if (!Array.isArray(items) || items.length === 0) return '';
      return items.map((i) => `${i.name} x${i.qty}`).join(' | ');
    } catch (_) {
      return '';
    }
  }

  function normalizeDigits(raw) {
    return String(raw || '').replace(/\D+/g, '');
  }

  function sendPassiveEvent(intent) {
    if (!cfg.logPassiveEvents) return;
    const payload = JSON.stringify({
      stage: 'intent_opened',
      scope: intent.scope || '',
      intent_type: intent.intent_type || 'general',
      item_id: intent.item_id || '',
      item_name: intent.item_name || '',
      item_price: intent.item_price || '',
      item_qty: intent.item_qty || 1,
      action_label: intent.action_label || '',
      source_path: currentSourcePath(),
      target_url: intent.target_url || '',
      theme: currentTheme(),
    });

    try {
      if (navigator.sendBeacon) {
        const blob = new Blob([payload], { type: 'application/json' });
        navigator.sendBeacon(API_URL, blob);
        return;
      }
    } catch (_) {}

    fetch(API_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: payload,
      keepalive: true,
    }).catch(() => {});
  }

  /* ========================================================================
     Modal Único de Captura de Teléfono Celular
     ======================================================================== */
  function ensureModal() {
    let backdrop = document.getElementById('ux-mw-modal-backdrop');
    if (backdrop) return backdrop;

    backdrop = document.createElement('div');
    backdrop.id = 'ux-mw-modal-backdrop';
    backdrop.className = 'mw-modal-backdrop';
    backdrop.setAttribute('role', 'dialog');
    backdrop.setAttribute('aria-modal', 'true');
    backdrop.setAttribute('aria-labelledby', 'ux-mw-modal-title');
    backdrop.innerHTML = `
      <div class="mw-modal">
        <button type="button" class="icon-close-btn mw-modal-close" data-mw-close aria-label="Cerrar">&times;</button>
        <span class="mw-stage-badge">Atención Personalizada · Ukux Ulew</span>
        <h2 id="ux-mw-modal-title" class="mw-modal-title">Déjanos tu <em>teléfono celular</em></h2>
        <p class="mw-modal-desc" data-mw-desc>
          Compártenos tu número celular y uno de nuestros representantes se pondrá en contacto contigo para atender tu solicitud personalmente.
        </p>

        <div class="mw-context-pill" data-mw-context-box hidden>
          <span class="mw-context-label">Tu interés:</span>
          <strong data-mw-context-name></strong>
        </div>

        <form class="form-grid" id="ux-mw-modal-form" novalidate>
          <div class="form-field">
            <label for="ux-mw-tel-input">Teléfono celular (10 dígitos · WhatsApp o llamada)</label>
            <input
              id="ux-mw-tel-input"
              name="telefono"
              type="tel"
              inputmode="tel"
              autocomplete="tel"
              placeholder="Ej. 55 4162 8900"
              required
            >
            <small class="mw-field-hint">Es el único dato que necesitamos por ahora.</small>
          </div>
          <div class="mw-error-msg" id="ux-mw-modal-error" hidden role="alert"></div>
          <button type="submit" class="btn btn-primary btn-full" id="ux-mw-submit-btn">Enviar mi teléfono</button>
        </form>

        <p class="mw-modal-note">Tus datos se resguardan de forma confidencial conforme a nuestro Aviso de Privacidad.</p>
      </div>
    `;
    document.body.appendChild(backdrop);

    backdrop.addEventListener('click', (e) => {
      if (e.target === backdrop || e.target.closest('[data-mw-close]')) {
        closeModal();
      }
    });

    const form = backdrop.querySelector('#ux-mw-modal-form');
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      await submitPhoneForm(
        form.querySelector('#ux-mw-tel-input'),
        form.querySelector('#ux-mw-modal-error'),
        form.querySelector('#ux-mw-submit-btn'),
        activeIntent || { intent_type: 'general', item_name: 'Solicitud Ukux Ulew', scope: 'modal' }
      );
    });

    return backdrop;
  }

  function closeModal() {
    const backdrop = document.getElementById('ux-mw-modal-backdrop');
    if (backdrop) {
      backdrop.classList.remove('open');
      document.body.style.overflow = '';
    }
  }

  function openModal(intent) {
    activeIntent = intent;
    sendPassiveEvent(intent);

    // Cerrar drawers abiertos (carrito o menú móvil) para evitar capas superpuestas
    const drawerBackdrop = document.getElementById('drawer-backdrop');
    const mobileDrawer = document.getElementById('mobile-nav-drawer');
    const cartDrawer = document.getElementById('cart-drawer');
    if (drawerBackdrop) drawerBackdrop.classList.remove('open');
    if (mobileDrawer) mobileDrawer.classList.remove('open');
    if (cartDrawer) cartDrawer.classList.remove('open');

    const backdrop = ensureModal();
    const ctxBox = backdrop.querySelector('[data-mw-context-box]');
    const ctxName = backdrop.querySelector('[data-mw-context-name]');
    const errBox = backdrop.querySelector('#ux-mw-modal-error');
    const input = backdrop.querySelector('#ux-mw-tel-input');

    if (intent.item_name) {
      ctxName.textContent = intent.item_qty > 1
        ? `${intent.item_name} (x${intent.item_qty})`
        : intent.item_name;
      ctxBox.hidden = false;
    } else {
      ctxBox.hidden = true;
    }

    errBox.hidden = true;
    errBox.textContent = '';
    input.value = '';

    backdrop.classList.add('open');
    document.body.style.overflow = 'hidden';
    setTimeout(() => input.focus(), 60);
  }

  async function submitPhoneForm(inputEl, errorEl, submitBtn, intent) {
    const raw = inputEl ? inputEl.value.trim() : '';
    const digits = normalizeDigits(raw);

    if (digits.length < 10 || digits.length > 15) {
      if (errorEl) {
        errorEl.textContent = 'Por favor ingresa un número de teléfono celular válido de al menos 10 dígitos.';
        errorEl.hidden = false;
      }
      if (inputEl) inputEl.focus();
      return;
    }

    if (errorEl) errorEl.hidden = true;
    const origText = submitBtn ? submitBtn.textContent : '';
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = 'Registrando...';
    }

    const payload = {
      stage: 'submit_phone',
      telefono: raw,
      scope: intent.scope || '',
      intent_type: intent.intent_type || 'general',
      item_id: intent.item_id || '',
      item_name: intent.item_name || 'Solicitud Ukux Ulew',
      item_price: intent.item_price || '',
      item_qty: intent.item_qty || 1,
      action_label: intent.action_label || '',
      source_path: currentSourcePath(),
      target_url: intent.target_url || '',
      cart_summary: intent.cart_summary || readCartSummary(),
      theme: currentTheme(),
    };

    try {
      const res = await fetch(API_URL, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify(payload),
      });
      const data = await res.json();
      if (!res.ok || !data.ok) {
        throw new Error(data.error || 'No fue posible registrar tu solicitud. Intenta de nuevo.');
      }
      window.location.href = data.redirect || CONFIRM_URL;
    } catch (err) {
      if (errorEl) {
        errorEl.textContent = err.message || 'Ocurrió un error de conexión. Intenta nuevamente.';
        errorEl.hidden = false;
      }
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = origText;
      }
    }
  }

  /* ========================================================================
     1. Interceptación de clics con intención (Capture Phase — antes de app.js)
     ======================================================================== */
  document.addEventListener(
    'click',
    (e) => {
      // Ignorar clics dentro del propio modal del middleware
      if (e.target.closest('#ux-mw-modal-backdrop')) {
        return;
      }

      // 1a. Botones de Añadir al Carrito / Suscripción ([data-add-cart])
      if (scopes.action_add_cart) {
        const addBtn = e.target.closest('[data-add-cart]');
        if (addBtn) {
          e.preventDefault();
          e.stopImmediatePropagation();
          const qtyInput = document.getElementById('product-qty');
          const qty = qtyInput && addBtn.dataset.useQty ? Math.max(1, Number(qtyInput.value) || 1) : 1;
          openModal({
            scope: 'action_add_cart',
            intent_type: 'producto',
            item_id: addBtn.dataset.id || '',
            item_name: addBtn.dataset.name || 'Producto Tienda Botánica',
            item_price: addBtn.dataset.price ? `$${Number(addBtn.dataset.price).toLocaleString('es-MX')} MXN` : '',
            item_qty: qty,
            action_label: addBtn.textContent.trim(),
            target_url: addBtn.dataset.url || `${BASE_PATH}/tienda`,
          });
          return;
        }
      }

      // 1b. Enlaces de Agendar / Reservar / Comprar ahora (/reservar...)
      if (scopes.action_reservar_links) {
        const candidateLink = e.target.closest('a[href]');
        const resLink = isReservarLink(candidateLink) ? candidateLink : null;
        if (resLink) {
          e.preventDefault();
          e.stopImmediatePropagation();
          const href = resLink.getAttribute('href') || `${BASE_PATH}/reservar`;
          const url = new URL(href, window.location.href);
          const servicio = url.searchParams.get('servicio');
          const modo = url.searchParams.get('modo');
          let itemName = servicio || '';
          let intentType = 'reserva';

          if (!itemName && modo === 'pedido') {
            intentType = 'pedido_tienda';
            const h1 = document.querySelector('h1.product-title-detail');
            itemName = h1 ? `Compra: ${h1.textContent.trim()}` : 'Pedido de Tienda Botánica';
          } else if (!itemName) {
            itemName = resLink.textContent.trim() || 'Consulta Ukux Ulew';
          }

          openModal({
            scope: 'action_reservar_links',
            intent_type: intentType,
            item_name: itemName,
            action_label: resLink.textContent.trim(),
            target_url: href,
          });
          return;
        }
      }

      // 1c. Descarga de Guía Gratuita ([data-download-guide])
      if (scopes.action_download_guide) {
        const guideBtn = e.target.closest('[data-download-guide]');
        if (guideBtn) {
          e.preventDefault();
          e.stopImmediatePropagation();
          openModal({
            scope: 'action_download_guide',
            intent_type: 'recurso_gratuito',
            item_name: 'Guía de 7 Micro-Rituales Matutinos',
            action_label: guideBtn.textContent.trim(),
            target_url: currentSourcePath(),
          });
          return;
        }
      }

      // 1d. Enlaces directos a WhatsApp con intención de consulta / dossier
      if (scopes.action_whatsapp_cta) {
        const waLink = e.target.closest('a[href*="wa.me"]');
        if (waLink) {
          // Botón flotante de WhatsApp directo: registra el clic sin bloquear la apertura del chat
          if (waLink.hasAttribute('data-mw-direct-whatsapp')) {
            sendPassiveEvent({
              scope: 'floating_whatsapp_direct',
              intent_type: 'whatsapp_directo',
              item_name: 'Botón flotante WhatsApp (5584628220)',
              action_label: waLink.textContent.trim() || 'WhatsApp Flotante',
              target_url: waLink.getAttribute('href') || '',
            });
            return;
          }
          e.preventDefault();
          e.stopImmediatePropagation();
          const href = waLink.getAttribute('href') || '';
          let itemName = 'Atención directa por WhatsApp';
          try {
            const url = new URL(href);
            const txt = url.searchParams.get('text');
            if (txt) itemName = txt;
          } catch (_) {}
          openModal({
            scope: 'action_whatsapp_cta',
            intent_type: 'whatsapp',
            item_name: itemName,
            action_label: waLink.textContent.trim() || 'WhatsApp',
            target_url: href,
          });
          return;
        }
      }
    },
    true
  );

  /* ========================================================================
     2. Formularios inline renderizados por el middleware (/reservar, /contacto, footer)
     ======================================================================== */
  function isValidEmail(val) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
  }

  document.querySelectorAll('[data-mw-contact-form]').forEach((form) => {
    form.addEventListener(
      'submit',
      async (e) => {
        e.preventDefault();
        e.stopImmediatePropagation();
        const input = form.querySelector('input[name="contacto"]');
        const err = form.querySelector('[data-mw-form-error]') || form.parentElement?.querySelector('[data-mw-form-error]');
        const btn = form.querySelector('button[type="submit"]');
        const raw = input ? input.value.trim() : '';
        const digits = normalizeDigits(raw);
        const valid = raw.includes('@') ? isValidEmail(raw) : (digits.length >= 10 && digits.length <= 15);

        if (!valid) {
          if (err) {
            err.textContent = 'Ingresa un celular válido (10 dígitos) o un correo electrónico.';
            err.hidden = false;
          }
          if (input) input.focus();
          return;
        }

        if (err) {
          err.textContent = '';
          err.hidden = true;
        }
        const origText = btn ? btn.textContent : '';
        if (btn) {
          btn.disabled = true;
          btn.textContent = 'Registrando...';
        }

        try {
          const res = await fetch(API_URL, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              Accept: 'application/json',
              'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({
              stage: 'submit_footer_contact',
              contacto: raw,
              scope: form.querySelector('input[name="scope"]')?.value || 'form_newsletter',
              intent_type: form.querySelector('input[name="intent_type"]')?.value || 'newsletter',
              item_name: form.querySelector('input[name="item_name"]')?.value || 'Suscripción y novedades Ukux Ulew',
              action_label: form.querySelector('input[name="action_label"]')?.value || 'Footer · Registrarme',
              source_path: currentSourcePath(),
              theme: currentTheme(),
            }),
          });
          const data = await res.json();
          if (!res.ok || !data.ok) {
            throw new Error(data.error || 'No fue posible completar el registro.');
          }
          window.location.href = data.redirect || CONFIRM_URL;
        } catch (ex) {
          if (err) {
            err.textContent = ex.message || 'Ocurrió un error de conexión. Intenta nuevamente.';
            err.hidden = false;
          }
          if (btn) {
            btn.disabled = false;
            btn.textContent = origText;
          }
        }
      },
      true
    );
  });

  document.querySelectorAll('[data-mw-phone-form]').forEach((form) => {
    const cartField = form.querySelector('[data-mw-cart-summary]');
    if (cartField) {
      cartField.value = readCartSummary();
    }

    form.addEventListener(
      'submit',
      async (e) => {
        e.preventDefault();
        e.stopImmediatePropagation();
        const input = form.querySelector('input[name="telefono"]');
        const err = form.querySelector('[data-mw-form-error]') || form.parentElement?.querySelector('[data-mw-form-error]');
        const btn = form.querySelector('button[type="submit"]');
        await submitPhoneForm(input, err, btn, {
          scope: form.querySelector('input[name="scope"]')?.value || 'inline_form',
          intent_type: form.querySelector('input[name="intent_type"]')?.value || 'consulta',
          item_name: form.querySelector('input[name="item_name"]')?.value || 'Solicitud Ukux Ulew',
          action_label: form.querySelector('input[name="action_label"]')?.value || 'Enviar',
          cart_summary: readCartSummary(),
        });
      },
      true
    );
  });

  // Cerrar modal con tecla Escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeModal();
    }
  });
})();
