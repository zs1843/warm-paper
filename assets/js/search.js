(function () {
  const modal = document.querySelector('[data-search-modal]');
  const input = document.querySelector('[data-search-input]');
  const results = document.querySelector('[data-search-results]');
  const openers = document.querySelectorAll('[data-search-open]');
  const closers = document.querySelectorAll('[data-search-close]');
  const keyLabels = document.querySelectorAll('[data-search-key]');
  const themeButtons = document.querySelectorAll('[data-theme-choice]');
  const colorToggle = document.querySelector('[data-color-toggle]');

  const isMac = /Mac|iPhone|iPad|iPod/.test(navigator.platform);
  const shortcut = isMac ? '⌘ K' : 'Ctrl K';
  let activeIndex = -1;
  let lastQuery = '';
  let abortController = null;
  const root = document.documentElement;
  const searchConfig = window.warmPaperSearch || {};

  keyLabels.forEach((label) => {
    label.textContent = shortcut;
  });

  if (input) {
    input.placeholder = searchConfig.placeholder || '搜索文章、页面...';
  }

  function getStoredValue(key, fallback) {
    try {
      return localStorage.getItem(key) || fallback;
    } catch (error) {
      return fallback;
    }
  }

  function storeValue(key, value) {
    try {
      localStorage.setItem(key, value);
    } catch (error) {}
  }

  function setThemePreset(preset) {
    root.dataset.themePreset = preset;
    storeValue('warmPaperThemePreset', preset);
    themeButtons.forEach((button) => {
      const active = button.dataset.themeChoice === preset;
      button.classList.toggle('is-active', active);
      button.setAttribute('aria-pressed', active ? 'true' : 'false');
    });
  }

  function setColorScheme(scheme) {
    root.dataset.colorScheme = scheme;
    storeValue('warmPaperColorScheme', scheme);
    if (colorToggle) {
      colorToggle.setAttribute('aria-pressed', scheme === 'dark' ? 'true' : 'false');
    }
  }

  const initialPreset = getStoredValue('warmPaperThemePreset', root.dataset.themePreset || 'paper');
  const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
  const initialScheme = getStoredValue('warmPaperColorScheme', root.dataset.colorScheme || (prefersDark ? 'dark' : 'light'));
  setThemePreset(initialPreset);
  setColorScheme(initialScheme);

  themeButtons.forEach((button) => {
    button.addEventListener('click', () => setThemePreset(button.dataset.themeChoice || 'paper'));
  });

  if (colorToggle) {
    colorToggle.addEventListener('click', () => {
      setColorScheme(root.dataset.colorScheme === 'dark' ? 'light' : 'dark');
    });
  }

  function setOpen(open) {
    if (!modal || !input) {
      return;
    }

    modal.classList.toggle('is-open', open);
    modal.setAttribute('aria-hidden', open ? 'false' : 'true');
    document.body.classList.toggle('search-open', open);

    if (open) {
      window.setTimeout(() => input.focus(), 20);
    } else {
      input.value = '';
      lastQuery = '';
      activeIndex = -1;
      renderMessage('');
    }
  }

  function renderMessage(message) {
    if (!results) {
      return;
    }

    results.innerHTML = message ? `<div class="paper-search__empty">${escapeHtml(message)}</div>` : '';
  }

  function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, (char) => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#039;',
    }[char]));
  }

  function renderItems(items) {
    activeIndex = -1;

    if (!items.length) {
      renderMessage(searchConfig.empty || '没有找到相关内容');
      return;
    }

    results.innerHTML = items.map((item) => {
      const type = item.subtype === 'page' ? '页面' : '文章';
      return `
        <a class="paper-search__item" href="${item.url}">
          <strong>${escapeHtml(item.title || '未命名')}</strong>
          <span>${type}</span>
        </a>
      `;
    }).join('');
  }

  function updateActive(step) {
    const items = Array.from(results.querySelectorAll('.paper-search__item'));
    if (!items.length) {
      return;
    }

    activeIndex = (activeIndex + step + items.length) % items.length;
    items.forEach((item, index) => item.classList.toggle('is-active', index === activeIndex));
    items[activeIndex].scrollIntoView({ block: 'nearest' });
  }

  function goActive() {
    const item = results.querySelectorAll('.paper-search__item')[activeIndex];
    if (item) {
      window.location.href = item.href;
    }
  }

  function search(query) {
    const trimmed = query.trim();

    if (trimmed.length < 2) {
      renderMessage('');
      return;
    }

    if (trimmed === lastQuery) {
      return;
    }

    lastQuery = trimmed;

    if (abortController) {
      abortController.abort();
    }

    abortController = new AbortController();
    renderMessage(searchConfig.loading || '正在搜索...');

    if (!searchConfig.restUrl) {
      renderMessage(searchConfig.empty || '没有找到相关内容');
      return;
    }

    const url = new URL(searchConfig.restUrl);
    url.searchParams.set('search', trimmed);
    url.searchParams.set('per_page', '12');
    url.searchParams.set('subtype', 'post,page');

    fetch(url.toString(), {
      signal: abortController.signal,
      headers: {
        'X-WP-Nonce': searchConfig.nonce || '',
      },
    })
      .then((response) => response.ok ? response.json() : Promise.reject(response))
      .then(renderItems)
      .catch((error) => {
        if (error.name !== 'AbortError') {
          renderMessage(searchConfig.empty || '没有找到相关内容');
        }
      });
  }

  openers.forEach((button) => button.addEventListener('click', () => setOpen(true)));
  closers.forEach((button) => button.addEventListener('click', () => setOpen(false)));

  if (input) {
    input.addEventListener('input', () => search(input.value));
    input.addEventListener('keydown', (event) => {
      if (event.key === 'ArrowDown') {
        event.preventDefault();
        updateActive(1);
      }
      if (event.key === 'ArrowUp') {
        event.preventDefault();
        updateActive(-1);
      }
      if (event.key === 'Enter') {
        goActive();
      }
    });
  }

  document.addEventListener('keydown', (event) => {
    const modifierPressed = isMac ? event.metaKey : event.ctrlKey;

    if (modifierPressed && event.key.toLowerCase() === 'k') {
      event.preventDefault();
      setOpen(true);
    }

    if (event.key === 'Escape' && modal && modal.classList.contains('is-open')) {
      setOpen(false);
    }
  });

  const tocLinks = Array.from(document.querySelectorAll('[data-toc-link]'));
  const headings = tocLinks
    .map((link) => {
      const rawId = link.getAttribute('href') ? link.getAttribute('href').slice(1) : '';
      let decodedId = rawId;

      try {
        decodedId = decodeURIComponent(rawId);
      } catch (error) {}

      const heading = rawId ? document.getElementById(rawId) || document.getElementById(decodedId) : null;
      return heading ? { link, heading } : null;
    })
    .filter(Boolean);

  function setActiveToc() {
    if (!headings.length) {
      return;
    }

    const offset = 120;
    let active = headings[0];

    headings.forEach((item) => {
      if (item.heading.getBoundingClientRect().top <= offset) {
        active = item;
      }
    });

    tocLinks.forEach((link) => link.classList.toggle('is-active', link === active.link));
  }

  if (headings.length) {
    tocLinks.forEach((link) => {
      link.addEventListener('click', (event) => {
        const item = headings.find((headingItem) => headingItem.link === link);

        if (!item) {
          return;
        }

        const header = document.querySelector('.site-header');
        const headerHeight = header ? header.getBoundingClientRect().height : 0;
        const top = item.heading.getBoundingClientRect().top + window.scrollY - headerHeight - 12;

        event.preventDefault();
        window.history.pushState(null, '', link.getAttribute('href'));
        window.scrollTo({ top, behavior: 'smooth' });
        tocLinks.forEach((tocLink) => tocLink.classList.toggle('is-active', tocLink === link));
      });
    });

    setActiveToc();
    document.addEventListener('scroll', setActiveToc, { passive: true });
    window.addEventListener('resize', setActiveToc);
  }
})();
