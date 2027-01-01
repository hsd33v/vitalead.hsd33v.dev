// Entrada del hero, inline en index.php
(function () {
  'use strict';

  const HERO_TRANSLATE_MS = 8338 / 6;
  const HERO_OPACITY_MS = 8338 / 9;
  const HERO_ENTRANCE_Y = 120;
  const HERO_DRAG_DELAY_MS = 0;
  const HERO_DRAG_OVERSHOOT_Y = 8;
  const HERO_DRAG_SETTLE_MS = 900; 

  function heroEntrance(el, fromY, fade = true) {
    const slide = el.animate(
      [{ translate: `0 ${fromY}px` }, { translate: '0 0' }],
      { duration: HERO_TRANSLATE_MS, easing: 'ease-out' }
    );
    if (!fade) return [slide];
    return [
      slide,
      el.animate(
        [{ opacity: 0 }, { opacity: getComputedStyle(el).opacity }],
        { duration: HERO_OPACITY_MS, easing: 'ease-out' }
      ),
    ];
  }

  function heroDrag(el) {
    const total = HERO_TRANSLATE_MS + HERO_DRAG_SETTLE_MS;
    const timing = { delay: HERO_DRAG_DELAY_MS, fill: 'backwards' }; 
    return [
      el.animate(
        [
          { translate: `0 ${HERO_ENTRANCE_Y}px`, easing: 'ease-out' },
          { translate: `0 ${-HERO_DRAG_OVERSHOOT_Y}px`, offset: HERO_TRANSLATE_MS / total, easing: 'ease-in-out' },
          { translate: '0 0' },
        ],
        { ...timing, duration: total }
      ),
      
      el.animate(
        [{ opacity: 0 }, { opacity: 1 }],
        { ...timing, duration: HERO_OPACITY_MS, easing: 'ease-out', fill: 'both' }
      ),
    ];
  }

  function initHeroEntrance() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const img = document.querySelector('.imagen-flotante');
    if (!img) return;
  
    const anims = heroEntrance(img, HERO_ENTRANCE_Y, false);
    const reflejo = document.querySelector('.reflejo');
    if (reflejo) anims.push(...heroEntrance(reflejo, -HERO_ENTRANCE_Y));
    const h1 = document.querySelector('h1.hero');
    if (h1) anims.push(...heroDrag(h1));

    anims.forEach((a) => a.pause());
    const start = () => {
      const t = document.timeline.currentTime;
      anims.forEach((a) => { a.startTime = t; });
    };
    // Espera a la imagen para que todo arranque a la vez
    if (img.complete) start();
    else {
      img.addEventListener('load', start, { once: true });
      img.addEventListener('error', start, { once: true });
    }
  }

  initHeroEntrance();
})();
