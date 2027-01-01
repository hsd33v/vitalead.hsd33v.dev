// ---- Cinta de artículos ----
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".marquee-posts").forEach(initPostsMarquee);

  function initPostsMarquee(marquee) {
    let track = marquee.querySelector(":scope > .marquee-posts-track");
    if (!track) {
      if (!marquee.children.length) return;
      track = document.createElement("div");
      track.className = "marquee-posts-track";
      track.append(...marquee.children);
      marquee.appendChild(track);
    }

    const items = Array.from(track.children);
    if (!items.length) return;
    const clones = [];

    marquee.addEventListener("dragstart", e => e.preventDefault());

    const SPEED = 80;
    const MOMENTUM_MIN = 20;
    const FRICTION = 0.95;
    const DRAG_THRESHOLD = 6;
    const MAX_VELOCITY = 2500;

    let position = 0;
    let last     = null;
    let isPaused = false;

    let isDragging = false;
    let momentum = 0;
    let velocity = 0;
    let startX = 0;
    let dragStartPos = 0;
    let lastX = 0;
    let lastT = 0;
    let moved = false;

    let setWidth = 0;

    function itemSteps() {
      return items.map((el, i) => {
        const next = items[i + 1] || clones[0];
        if (next) return next.offsetLeft - el.offsetLeft;
        const cs = getComputedStyle(el);
        return el.offsetWidth + parseFloat(cs.marginLeft) + parseFloat(cs.marginRight);
      });
    }

    function clonesNeeded(steps, viewportWidth) {
      const total = steps.reduce((a, b) => a + b, 0);
      if (total <= 0) return 0;
      let k = 0;
      let covered = 0;
      while (covered < viewportWidth) {
        covered += steps[k % steps.length];
        k++;
      }
      return k + 1;
    }

    function measure() {
      const steps = itemSteps();
      setWidth = steps.reduce((a, b) => a + b, 0);
      const need = clonesNeeded(steps, marquee.clientWidth);
      while (clones.length < need) {
        const clone = items[clones.length % items.length].cloneNode(true);
        // Las copias no repiten id
        clone.querySelectorAll("[id]").forEach(el => el.removeAttribute("id"));
        track.appendChild(clone);
        clones.push(clone);
      }
    }

    if ("ResizeObserver" in window) new ResizeObserver(measure).observe(track);
    window.addEventListener("load", measure, { once: true });
    window.addEventListener("resize", measure);

    function getSetWidth() {
      return setWidth;
    }

    function normalize() {
      const unit = getSetWidth();
      if (unit > 0) {
        position = position % unit;
        if (position > 0) position -= unit;
      }
    }

    let isVisible = false;
    let rafId = 0;

    function start() {
      if (rafId) return;
      last = null;
      track.style.willChange = "transform";
      rafId = requestAnimationFrame(loop);
    }

    function loop(ts) {
      if (!isVisible && !isDragging) {
        rafId = 0;
        track.style.willChange = "";
        return;
      }

      if (!last) last = ts;
      const delta = (ts - last) / 1000;
      last = ts;

      if (isDragging) {
        rafId = requestAnimationFrame(loop);
        return;
      }

      if (Math.abs(momentum) > MOMENTUM_MIN) {
        position += momentum * delta;
        momentum *= Math.pow(FRICTION, delta * 60);
      } else {
        momentum = 0;
        if (!isPaused) position -= SPEED * delta;
      }

      normalize();
      track.style.transform = `translateX(${position}px)`;
      rafId = requestAnimationFrame(loop);
    }

    if ("IntersectionObserver" in window) {
      new IntersectionObserver(([entry]) => {
        isVisible = entry.isIntersecting;
        if (isVisible) start();
      }).observe(marquee);
    } else {
      isVisible = true;
      start();
    }

    marquee.addEventListener("mouseenter", () => { isPaused = true;  });
    marquee.addEventListener("mouseleave", () => { isPaused = false; });

    function onPointerDown(e) {
      isDragging = true;
      moved = false;
      momentum = 0;
      velocity = 0;
      startX = lastX = e.clientX;
      lastT = e.timeStamp;
      dragStartPos = position;
      marquee.classList.add("dragging");
      start();
    }

    function onPointerMove(e) {
      if (!isDragging) return;
      const dx = e.clientX - startX;
      if (!moved && Math.abs(dx) > DRAG_THRESHOLD) {
        moved = true;
        if (marquee.setPointerCapture) marquee.setPointerCapture(e.pointerId);
      }

      position = dragStartPos + dx;
      normalize();
      track.style.transform = `translateX(${position}px)`;

      const dt = (e.timeStamp - lastT) / 1000;
      if (dt > 0) velocity = (e.clientX - lastX) / dt;
      lastX = e.clientX;
      lastT = e.timeStamp;
    }

    function onPointerUp() {
      if (!isDragging) return;
      isDragging = false;
      marquee.classList.remove("dragging");
      momentum = Math.max(-MAX_VELOCITY, Math.min(MAX_VELOCITY, velocity));
    }

    marquee.addEventListener("pointerdown", onPointerDown);
    marquee.addEventListener("pointermove", onPointerMove);
    marquee.addEventListener("pointerup", onPointerUp);
    marquee.addEventListener("pointercancel", onPointerUp);

    marquee.addEventListener("click", (e) => {
      if (moved) {
        e.preventDefault();
        e.stopPropagation();
      }
    }, true);
  }
});
