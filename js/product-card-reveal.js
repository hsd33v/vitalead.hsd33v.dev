(function () {
  'use strict';

  if (!('IntersectionObserver' in window)) return;

  var SELECTOR = 'ul.products > li.product, .vitalead-reveal-card, .single-product .summary > *, .woocommerce-tabs > ul.tabs, .woocommerce-Tabs-panel > *, h2.vitalead-section-title, .vitalead-reveal, .archive .woocommerce-breadcrumb, .archive .woocommerce-products-header__title, .archive .woocommerce-result-count, .archive .orderby'; // igual que los selectores .pcr de woocommerce.css; sin :is()
  var DURATION_MS = 700; 
  var START_NEXT_AT = 0.09; 
  var queue = [];
  var animating = false;
  var observer = null;

  function revealNext() {
    if (animating || !queue.length) return;
    animating = true;

    queue.shift().classList.add('is-visible');

    setTimeout(function () {
      animating = false;
      revealNext();
    }, DURATION_MS * START_NEXT_AT);
  }

  function init() {
    document.documentElement.classList.add('pcr-ready');

    observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        queue.push(entry.target);
        observer.unobserve(entry.target);
      });
      revealNext();
    }, {
      threshold: 0.15,
      rootMargin: '0px' 
    });

    observe(document.querySelectorAll(SELECTOR));
  }

  function observe(nodes) {
    if (!observer || !nodes) return;
    Array.prototype.forEach.call(nodes, function (node) {
      observer.observe(node);
    });
  }

  init();

  window.vitaleadReveal = { observe: observe };
})();
