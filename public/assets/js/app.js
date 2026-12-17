/* ==========================================================================
   Ukux Ulew — Interactividad Educativa del Prontuario (Cero dependencias)
   Temas CSS, Menú Móvil, Buscador Global, Filtros, Índice TOC, Progreso y Acordeones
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

  function normalizeText(value) {
    return String(value || '')
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .toLowerCase()
      .trim();
  }

  function escapeHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function showToast(message) {
    let toast = document.getElementById('ux-toast');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'ux-toast';
      toast.className = 'toast';
      toast.setAttribute('role', 'status');
      toast.setAttribute('aria-live', 'polite');
      document.body.appendChild(toast);
    }
    toast.textContent = message;
    toast.classList.add('show');
    clearTimeout(showToast._timer);
    showToast._timer = setTimeout(() => toast.classList.remove('show'), 2800);
  }

  /* ========================================================================
     1. Selector Multi-Tema (intercambio puro de hoja CSS)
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
     2. Menú Móvil y Overlays
     ======================================================================== */

  const backdrop = document.getElementById('drawer-backdrop');
  const mobileDrawer = document.getElementById('mobile-nav-drawer');
  const menuToggleBtn = document.querySelector('[data-open-menu]');

  function closeMobileDrawer() {
    if (backdrop) backdrop.classList.remove('open');
    if (mobileDrawer) mobileDrawer.classList.remove('open');
    if (menuToggleBtn) menuToggleBtn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  function openMobileDrawer() {
    closeSearchModal(false);
    if (backdrop) backdrop.classList.add('open');
    if (mobileDrawer) mobileDrawer.classList.add('open');
    if (menuToggleBtn) menuToggleBtn.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }

  /* ========================================================================
     3. Buscador Global Ligero (consulta índice JSON estático)
     ======================================================================== */

  const searchModal = document.getElementById('ux-search-modal');
  const searchInput = document.getElementById('ux-global-search-input');
  const searchResults = document.getElementById('ux-global-search-results');
  let searchIndexCache = null;
  let searchActiveIndex = -1;
  let lastFocusedElement = null;

  async function loadSearchIndex() {
    if (searchIndexCache) return searchIndexCache;
    try {
      const res = await fetch(uxUrl('/assets/data/search-index.json'));
      if (!res.ok) throw new Error('HTTP ' + res.status);
      const data = await res.json();
      searchIndexCache = Array.isArray(data) ? data : [];
    } catch (_) {
      searchIndexCache = [];
    }
    return searchIndexCache;
  }

  function renderGlobalSearchResults(query) {
    if (!searchResults) return;
    const list = searchIndexCache || [];
    const q = normalizeText(query);

    const matches = q === ''
      ? list.filter((item) => item.type === 'guide').slice(0, 8)
      : list
          .filter((item) => {
            const haystack = normalizeText(
              `${item.title} ${item.subtitle} ${item.summary} ${item.keywords || ''}`
            );
            return haystack.includes(q);
          })
          .slice(0, 14);

    searchActiveIndex = -1;

    if (!matches.length) {
      searchResults.innerHTML = `<div class="ux-search-empty">No encontramos guías, plantas o conceptos para «${escapeHtml(query)}». Intenta con otro término como <em>digestión</em>, <em>sueño</em>, <em>jengibre</em> o <em>agni</em>.</div>`;
      return;
    }

    searchResults.innerHTML = matches
      .map(
        (item, idx) => `
        <a href="${escapeHtml(uxUrl(item.url))}" class="ux-search-item" role="option" data-search-idx="${idx}">
          <div class="ux-search-item-top">
            <span class="ux-search-item-title">${escapeHtml(item.title)}</span>
            <span class="ux-search-badge">${escapeHtml(item.type_label)}</span>
          </div>
          <span class="ux-search-item-sub">${escapeHtml(item.subtitle)}</span>
          <span class="ux-search-item-summary">${escapeHtml(item.summary)}</span>
        </a>`
      )
      .join('');
  }

  async function openSearchModal() {
    if (!searchModal) return;
    closeMobileDrawer();
    lastFocusedElement = document.activeElement;
    searchModal.hidden = false;
    document.body.style.overflow = 'hidden';
    if (searchInput) {
      searchInput.focus();
      searchInput.select();
    }
    if (searchResults && !searchIndexCache) {
      searchResults.innerHTML = '<div class="ux-search-empty">Cargando índice del prontuario...</div>';
    }
    await loadSearchIndex();
    renderGlobalSearchResults(searchInput ? searchInput.value : '');
  }

  function closeSearchModal(restoreFocus = true) {
    if (!searchModal || searchModal.hidden) return;
    searchModal.hidden = true;
    document.body.style.overflow = '';
    if (restoreFocus && lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
      lastFocusedElement.focus();
    }
  }

  if (searchInput) {
    searchInput.addEventListener('input', () => {
      renderGlobalSearchResults(searchInput.value);
    });

    searchInput.addEventListener('keydown', (e) => {
      if (!searchResults) return;
      const items = Array.from(searchResults.querySelectorAll('.ux-search-item'));
      if (!items.length) return;

      if (e.key === 'ArrowDown') {
        e.preventDefault();
        searchActiveIndex = (searchActiveIndex + 1) % items.length;
      } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        searchActiveIndex = (searchActiveIndex - 1 + items.length) % items.length;
      } else if (e.key === 'Enter' && searchActiveIndex >= 0 && items[searchActiveIndex]) {
        e.preventDefault();
        window.location.href = items[searchActiveIndex].href;
        return;
      } else {
        return;
      }

      items.forEach((el, idx) => el.classList.toggle('active', idx === searchActiveIndex));
      if (items[searchActiveIndex]) {
        items[searchActiveIndex].scrollIntoView({ block: 'nearest' });
      }
    });
  }

  if (searchModal) {
    searchModal.addEventListener('click', (e) => {
      if (e.target === searchModal) {
        closeSearchModal();
      }
    });
  }

  /* ========================================================================
     4. Filtros Instantáneos en /boticario y /glosario
     ======================================================================== */

  function setupInstantCatalogFilter({
    gridId,
    cardSelector,
    pillSelector,
    pillAttr,
    cardAttr,
    searchAttr,
    searchInputId,
    countId,
    emptyId,
    resetId,
    unitLabel,
    queryParam,
    allValue
  }) {
    const grid = document.getElementById(gridId);
    if (!grid) return;

    const cards = Array.from(grid.querySelectorAll(cardSelector));
    const pills = Array.from(document.querySelectorAll(pillSelector));
    const input = document.getElementById(searchInputId);
    const countEl = document.getElementById(countId);
    const emptyEl = document.getElementById(emptyId);
    const resetBtn = document.getElementById(resetId);

    const activePill = pills.find((p) => p.classList.contains('active'));
    let currentFilter = activePill ? activePill.getAttribute(pillAttr) : allValue;

    function applyFilter() {
      const q = normalizeText(input ? input.value : '');
      let visibleCount = 0;

      cards.forEach((card) => {
        const cardCat = card.getAttribute(cardAttr) || '';
        const cardText = normalizeText(card.getAttribute(searchAttr) || card.textContent);
        const matchesCat = currentFilter === allValue || cardCat === currentFilter;
        const matchesSearch = q === '' || cardText.includes(q);
        const show = matchesCat && matchesSearch;
        card.hidden = !show;
        if (show) visibleCount++;
      });

      if (countEl) {
        countEl.textContent = `Mostrando ${visibleCount} de ${cards.length} ${unitLabel}`;
      }
      if (emptyEl) {
        emptyEl.hidden = visibleCount > 0;
      }
    }

    pills.forEach((pill) => {
      pill.addEventListener('click', (e) => {
        e.preventDefault();
        currentFilter = pill.getAttribute(pillAttr) || allValue;
        pills.forEach((p) => p.classList.toggle('active', p === pill));
        applyFilter();

        if (window.history && typeof window.history.replaceState === 'function') {
          const url = new URL(window.location.href);
          if (currentFilter === allValue) {
            url.searchParams.delete(queryParam);
          } else {
            url.searchParams.set(queryParam, currentFilter);
          }
          window.history.replaceState({}, '', url.toString());
        }

        const scrollTarget = grid.closest('.section')?.querySelector('.ux-filter-toolbar') || grid;
        if (grid.getBoundingClientRect().top > window.innerHeight - 140) {
          scrollTarget.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    });

    if (input) {
      input.addEventListener('input', applyFilter);
    }

    if (resetBtn) {
      resetBtn.addEventListener('click', () => {
        currentFilter = allValue;
        if (input) input.value = '';
        pills.forEach((p) => p.classList.toggle('active', p.getAttribute(pillAttr) === allValue));
        applyFilter();
        if (window.history && typeof window.history.replaceState === 'function') {
          const url = new URL(window.location.href);
          url.searchParams.delete(queryParam);
          window.history.replaceState({}, '', url.toString());
        }
      });
    }
  }

  setupInstantCatalogFilter({
    gridId: 'boticario-grid',
    cardSelector: '.ux-botanical-card',
    pillSelector: '.filter-pill[data-category]',
    pillAttr: 'data-category',
    cardAttr: 'data-category',
    searchAttr: 'data-search',
    searchInputId: 'boticario-search',
    countId: 'boticario-count',
    emptyId: 'boticario-empty',
    resetId: 'boticario-reset',
    unitLabel: 'fichas',
    queryParam: 'cat',
    allValue: 'all'
  });

  setupInstantCatalogFilter({
    gridId: 'glosario-grid',
    cardSelector: '.ux-glossary-card',
    pillSelector: '.filter-pill[data-letter]',
    pillAttr: 'data-letter',
    cardAttr: 'data-letter',
    searchAttr: 'data-term',
    searchInputId: 'glosario-search',
    countId: 'glosario-count',
    emptyId: 'glosario-empty',
    resetId: 'glosario-reset',
    unitLabel: 'conceptos',
    queryParam: 'letra',
    allValue: 'all'
  });

  /* ========================================================================
     5. Utilidades de Lectura: TOC con IntersectionObserver y Progreso
     ======================================================================== */

  function initReadingToc() {
    const tocLinks = Array.from(document.querySelectorAll('.ux-toc-link[href^="#"]'));
    if (!tocLinks.length) return;

    const sections = tocLinks
      .map((link) => {
        const id = link.getAttribute('href').slice(1);
        const target = document.getElementById(id);
        return target ? { id, link, target } : null;
      })
      .filter(Boolean);

    if (!sections.length) return;

    function setActiveToc(id) {
      sections.forEach(({ id: secId, link }) => {
        const isCurrent = secId === id;
        link.classList.toggle('active', isCurrent);
        if (isCurrent) {
          link.setAttribute('aria-current', 'location');
        } else {
          link.removeAttribute('aria-current');
        }
      });
    }

    setActiveToc(sections[0].id);

    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver(
        (entries) => {
          const visible = entries
            .filter((entry) => entry.isIntersecting)
            .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);
          if (visible.length > 0) {
            setActiveToc(visible[0].target.id);
          }
        },
        {
          rootMargin: '-18% 0px -65% 0px',
          threshold: 0
        }
      );

      sections.forEach(({ target }) => observer.observe(target));
    }

    tocLinks.forEach((link) => {
      link.addEventListener('click', () => {
        setActiveToc(link.getAttribute('href').slice(1));
      });
    });
  }

  function initReadingProgress() {
    const article = document.querySelector('.ux-reading-container');
    if (!article) return;

    const barWrap = document.createElement('div');
    barWrap.className = 'ux-reading-progress';
    barWrap.setAttribute('aria-hidden', 'true');
    const bar = document.createElement('div');
    bar.className = 'ux-reading-progress-bar';
    barWrap.appendChild(bar);
    document.body.appendChild(barWrap);

    let ticking = false;

    function updateProgress() {
      ticking = false;
      const rect = article.getBoundingClientRect();
      const total = article.offsetHeight - window.innerHeight * 0.55;
      if (total <= 0) {
        bar.style.width = '100%';
        return;
      }
      const scrolled = Math.min(Math.max(-rect.top + window.innerHeight * 0.25, 0), total);
      const pct = Math.round((scrolled / total) * 100);
      bar.style.width = `${Math.min(100, Math.max(0, pct))}%`;
    }

    window.addEventListener(
      'scroll',
      () => {
        if (!ticking) {
          window.requestAnimationFrame(updateProgress);
          ticking = true;
        }
      },
      { passive: true }
    );
    updateProgress();
  }

  initReadingToc();
  initReadingProgress();

  /* ========================================================================
     6. Acordeones Accesibles (.faq-list / .faq-item / .faq-trigger)
     ======================================================================== */

  function initAccordions() {
    document.querySelectorAll('.faq-item').forEach((item, index) => {
      const trigger = item.querySelector('.faq-trigger');
      const panel = item.querySelector('.faq-panel');
      if (!trigger || !panel) return;

      const isOpen = item.classList.contains('open');
      if (!panel.id) panel.id = `ux-faq-panel-${index + 1}`;
      trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      trigger.setAttribute('aria-controls', panel.id);
    });
  }

  initAccordions();

  /* ========================================================================
     7. Autoevaluación Orientativa Local (Portada)
     ======================================================================== */

  const assessmentBox = document.getElementById('ux-self-assessment');
  if (assessmentBox) {
    const resultBox = document.getElementById('ux-assessment-result');
    const recommendations = {
      'digestion+practica': {
        title: 'Fuego Digestivo (Agni) y Microbiota',
        desc: 'Ideal para comenzar con horarios estables, señales digestivas y el rol cotidiano de la fibra y los fermentados.',
        url: '/nutricion/fuego-digestivo-y-microbiota',
        cta: 'Leer guía de Agni y microbiota'
      },
      'digestion+ayurveda': {
        title: 'Especias y Cocina Medicinal',
        desc: 'Descubre cómo el jengibre, el comino, el hinojo y la cúrcuma acompañan la digestión según tu constitución.',
        url: '/nutricion/especias-y-cocina-viva',
        cta: 'Explorar guía de especias'
      },
      'digestion+plantas': {
        title: 'Boticario: Semilla de Hinojo y Raíz de Jengibre',
        desc: 'Consulta fichas prácticas con preparación casera en infusión y precauciones de uso.',
        url: '/boticario/hinojo',
        cta: 'Ver ficha de Hinojo en el Boticario'
      },
      'descanso+practica': {
        title: 'Ritmo Circadiano y Descanso Reparador',
        desc: 'Guía concreta sobre luz matutina, melatonina natural y transición nocturna sin pantallas.',
        url: '/salud/ritmo-circadiano-y-descanso',
        cta: 'Leer guía de ritmo circadiano'
      },
      'descanso+ayurveda': {
        title: 'Guía de los Tres Doshas',
        desc: 'Comprende por qué el exceso de movimiento mental (Vata) altera el sueño y cómo equilibrarlo.',
        url: '/ayurveda/doshas',
        cta: 'Explorar guía de Doshas'
      },
      'descanso+plantas': {
        title: 'Boticario: Flor de Manzanilla y Ashwagandha',
        desc: 'Revisa sus usos tradicionales para acompañar el cierre del día y cuándo conviene tener precaución.',
        url: '/boticario/manzanilla',
        cta: 'Ver ficha de Manzanilla'
      },
      'calma+practica': {
        title: 'Sistema Nervioso, Estrés y Calma',
        desc: 'Reconoce señales de desgaste cotidiano y practica pausas somáticas breves en casa o en el trabajo.',
        url: '/salud/sistema-nervioso-y-estres',
        cta: 'Leer guía de sistema nervioso'
      },
      'calma+ayurveda': {
        title: 'Movimiento y Presencia (Pranayama)',
        desc: 'Principios accesibles de respiración consciente y yoga restaurativo para regular el ritmo interno.',
        url: '/bienestar',
        cta: 'Ir a Movimiento y Presencia'
      },
      'calma+plantas': {
        title: 'Boticario: Sésamo y Rosa (Abhyanga) y Manzanilla',
        desc: 'Conoce la tradición del automasaje tibio y las infusiones suaves para el sistema nervioso.',
        url: '/boticario/sesamo-y-rosa',
        cta: 'Ver ficha de Sésamo y Rosa'
      },
      'rutina+practica': {
        title: 'Hábitos Sostenibles (Dinacharya)',
        desc: 'Construye una rutina realista de mañana, mediodía y noche sin rigidez ni perfeccionismo.',
        url: '/salud/habitos-cotidianos',
        cta: 'Leer guía de Dinacharya'
      },
      'rutina+ayurveda': {
        title: 'Alimentación Estacional (Ritucharya)',
        desc: 'Adapta tus comidas, temperaturas y horarios al clima y a las estaciones del año en México.',
        url: '/nutricion/alimentacion-estacional',
        cta: 'Explorar Ritucharya'
      },
      'rutina+plantas': {
        title: 'Boticario Informativo Completo',
        desc: 'Explora todas las fichas botánicas por categoría para integrar elementos sencillos en tu día.',
        url: '/boticario',
        cta: 'Explorar el Boticario'
      }
    };

    assessmentBox.addEventListener('change', () => {
      const focus = assessmentBox.querySelector('input[name="ux_focus"]:checked');
      const style = assessmentBox.querySelector('input[name="ux_style"]:checked');
      if (!focus || !style || !resultBox) return;

      const rec = recommendations[`${focus.value}+${style.value}`];
      if (!rec) return;

      resultBox.hidden = false;
      resultBox.innerHTML = `
        <h4>Sugerencia de lectura: ${escapeHtml(rec.title)}</h4>
        <p>${escapeHtml(rec.desc)}</p>
        <a href="${escapeHtml(uxUrl(rec.url))}" class="btn btn-primary btn-sm">${escapeHtml(rec.cta)} &rarr;</a>
      `;
    });
  }

  /* ========================================================================
     8. Delegación Global de Eventos y Formulario de Contacto Editorial
     ======================================================================== */

  document.addEventListener('click', (e) => {
    const themeBtn = e.target.closest('[data-set-theme]');
    if (themeBtn) {
      applyTheme(themeBtn.dataset.setTheme, true);
      return;
    }

    if (e.target.closest('[data-open-search]')) {
      openSearchModal();
      return;
    }

    if (e.target.closest('[data-close-search]')) {
      closeSearchModal();
      return;
    }

    if (e.target.closest('[data-open-menu]')) {
      openMobileDrawer();
      return;
    }

    if (e.target.closest('[data-close-overlay]') || e.target === backdrop) {
      closeMobileDrawer();
      return;
    }

    const faqBtn = e.target.closest('.faq-trigger');
    if (faqBtn) {
      const item = faqBtn.closest('.faq-item');
      const list = faqBtn.closest('.faq-list');
      if (!item) return;

      const willOpen = !item.classList.contains('open');
      if (list) {
        list.querySelectorAll('.faq-item').forEach((other) => {
          other.classList.remove('open');
          const otherBtn = other.querySelector('.faq-trigger');
          if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
        });
      }
      if (willOpen) {
        item.classList.add('open');
      }
      faqBtn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    }
  });

  document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      if (searchModal && !searchModal.hidden) {
        closeSearchModal();
      } else {
        openSearchModal();
      }
      return;
    }

    if (e.key === 'Escape') {
      closeMobileDrawer();
      closeSearchModal();
    }
  });

  const contactForm = document.getElementById('contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const nombreInput = contactForm.querySelector('input[name="nombre"]');
      const nombre = nombreInput && nombreInput.value.trim() ? nombreInput.value.trim() : 'Gracias';
      contactForm.reset();
      showToast(`${nombre}, recibimos tu mensaje editorial en Ukux Ulew.`);
    });
  }

  /* ========================================================================
     Tablas Responsivas: inyecta data-label desde <thead> para tarjetas móviles
     ======================================================================== */
  function initResponsiveTables() {
    document.querySelectorAll('.ux-table').forEach((table) => {
      const headers = Array.from(table.querySelectorAll('thead th')).map((th) =>
        th.textContent.replace(/\s+/g, ' ').trim()
      );
      if (!headers.length) return;

      table.querySelectorAll('tbody tr').forEach((row) => {
        Array.from(row.children).forEach((cell, idx) => {
          if (cell.tagName === 'TD' && headers[idx] && !cell.hasAttribute('data-label')) {
            cell.setAttribute('data-label', headers[idx]);
          }
        });
      });
    });
  }

  initResponsiveTables();
})();
