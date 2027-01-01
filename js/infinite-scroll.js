// Carga más productos al bajar; si falla, vuelve la paginación
(function () {
  'use strict';

  // ---- Configuración ----

  var CFG = {
    ITEM_SEL: 'ul.products > li.product',
    LIST_SEL: 'ul.products',
    NAV_SEL: 'nav.woocommerce-pagination',
    NEXT_SEL: 'a.next.page-numbers',
    ROOT_MARGIN: '600px 0px',
    AUTO_PAGES: 2
  };

  var state = {
    list: null,
    nav: null,
    sentinel: null,
    status: null,
    button: null,
    observer: null,
    controller: null,
    nextUrl: '',
    loading: false,
    done: false,
    autoLeft: CFG.AUTO_PAGES,
    seen: null
  };

  // ---- Arranque ----

  function init() {
    if (!('IntersectionObserver' in window) || !window.fetch || !window.DOMParser) return;

    state.list = document.querySelector(CFG.LIST_SEL);
    state.nav = document.querySelector(CFG.NAV_SEL);
    if (!state.list || !state.nav) return;

    state.nextUrl = getNextUrl(document);
    if (!state.nextUrl) return;

    state.seen = {};
    rememberItems(state.list.querySelectorAll('li.product'));

    buildUi();
    startObserver();

    window.addEventListener('pagehide', function () {
      if (state.controller) state.controller.abort();
    });
  }

  // Enlace a la página siguiente, del mismo origen, o vacío
  function getNextUrl(scope) {
    var link = scope.querySelector(CFG.NAV_SEL + ' ' + CFG.NEXT_SEL);
    if (!link) return '';

    var raw = link.getAttribute('href');
    if (!raw) return '';

    try {
      var url = new URL(raw, window.location.href);
      return url.origin === window.location.origin ? url.href : '';
    } catch (e) {
      return '';
    }
  }

  function buildUi() {
    state.sentinel = document.createElement('div');
    state.sentinel.setAttribute('aria-hidden', 'true');
    state.nav.parentNode.insertBefore(state.sentinel, state.nav);

    state.status = document.createElement('p');
    state.status.className = 'sr-only';
    state.status.setAttribute('role', 'status');
    state.status.setAttribute('aria-live', 'polite');
    state.nav.parentNode.insertBefore(state.status, state.nav);

    state.nav.hidden = true;
  }

  function startObserver() {
    state.observer = new IntersectionObserver(onIntersect, { rootMargin: CFG.ROOT_MARGIN });
    state.observer.observe(state.sentinel);
  }

  // ---- Carga ----

  function onIntersect(entries) {
    if (state.loading || state.done) return;
    if (!entries[0].isIntersecting) return;

    if (state.autoLeft <= 0) {
      showButton();
      return;
    }

    state.autoLeft -= 1;
    loadNext();
  }

  function loadNext() {
    if (state.loading || state.done || !state.nextUrl) return;

    state.loading = true;
    if (state.button) state.button.disabled = true;
    announce('Cargando mas productos…');

    state.controller = new AbortController();

    fetchDocument(state.nextUrl, state.controller.signal)
      .then(function (doc) {
        var added = appendItems(extractItems(doc));
        registerReveal(added);

        state.nextUrl = getNextUrl(doc);
        state.loading = false;
        if (state.button) state.button.disabled = false;

        announce(state.list.querySelectorAll('li.product').length + ' productos cargados');

        if (!state.nextUrl) finish();
      })
      .catch(function (err) {
        if (err && err.name === 'AbortError') return;
        degrade();
      });
  }

  function fetchDocument(url, signal) {
    return fetch(url, { credentials: 'same-origin', signal })
      .then(function (res) {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.text();
      })
      .then(function (html) {
        return new DOMParser().parseFromString(html, 'text/html');
      });
  }

  function extractItems(doc) {
    var items = [];

    Array.prototype.forEach.call(doc.querySelectorAll(CFG.ITEM_SEL), function (li) {
      var key = itemKey(li);
      if (key && state.seen[key]) return;
      if (key) state.seen[key] = true;
      items.push(li);
    });

    return items;
  }

  function appendItems(items) {
    if (!items.length) return [];

    var fragment = document.createDocumentFragment();
    var added = [];

    items.forEach(function (li) {
      var node = document.importNode(li, true);

      Array.prototype.forEach.call(node.querySelectorAll('script'), function (s) {
        s.parentNode.removeChild(s);
      });

      fragment.appendChild(node);
      added.push(node);
    });

    state.list.appendChild(fragment);
    return added;
  }

  function registerReveal(nodes) {
    if (window.vitaleadReveal && nodes.length) window.vitaleadReveal.observe(nodes);
  }

  // ---- Estado e interfaz ----

  function itemKey(li) {
    if (li.id) return li.id;

    var link = li.querySelector('a[href]');
    return link ? link.getAttribute('href') : '';
  }

  function rememberItems(nodes) {
    Array.prototype.forEach.call(nodes, function (li) {
      var key = itemKey(li);
      if (key) state.seen[key] = true;
    });
  }

  function announce(message) {
    if (state.status) state.status.textContent = message;
  }

  function showButton() {
    if (state.button) return;

    state.observer.disconnect();

    state.button = document.createElement('button');
    state.button.type = 'button';
    state.button.className = 'load-more-mobile w-full mt-6 py-3 text-center font-mono text-orange-600';
    state.button.textContent = 'load';
    state.button.addEventListener('click', loadNext);

    state.sentinel.parentNode.insertBefore(state.button, state.sentinel);
  }

  function finish() {
    state.done = true;
    cleanUp();
    announce('no more products');
  }

  function degrade() {
    state.done = true;
    state.loading = false;
    cleanUp();
    state.nav.hidden = false;
    announce('');
  }

  function cleanUp() {
    if (state.observer) state.observer.disconnect();
    if (state.sentinel) state.sentinel.remove();
    if (state.button) state.button.remove();
    state.sentinel = null;
    state.button = null;
  }

  init();
})();
