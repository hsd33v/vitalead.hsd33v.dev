document.addEventListener('DOMContentLoaded', () => {

  const track = document.querySelector('.scroll-track'); 
  const list  = document.querySelector('.scroll-list');  

  if (!track || !list) return;

  // Píxeles por segundo
  const SPEED = 40;          
  const MOMENTUM_MIN = 20;   
  const FRICTION = 0.95;     
  const DRAG_THRESHOLD = 6;  
  const MAX_VELOCITY = 2500; 

  let position = 0;
  let last = null;
  let isPaused = false;
  let rafId = null;
  let active = false;
  let listWidth = 0;

  let isDragging = false;
  let momentum = 0;     
  let velocity = 0;     
  let startX = 0;       
  let dragStartPos = 0; 
  let lastX = 0;
  let lastT = 0;
  let moved = false;    
  const shouldAnimate = () =>
    window.innerWidth < 1280 || track.hasAttribute('data-scroll-always');

  function normalize() {
    const unit = listWidth;
    if (unit > 0) {
      position = position % unit;
      if (position > 0) position -= unit;
    }
  }

  function loop(ts) {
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
// Copias para cubrir el ancho
  function buildClones() {
    const unit = list.offsetWidth;
    const copies = unit > 0 ? Math.ceil(window.innerWidth / unit) + 1 : 1;
    for (let i = 0; i < copies; i++) {
      track.appendChild(list.cloneNode(true));
    }
  }

  function removeClones() {
    while (track.lastChild && track.lastChild !== list) {
      track.removeChild(track.lastChild);
    }
  }

  function start() {
    if (active) return;
    active = true;
    buildClones();
    position = 0;
    momentum = 0;
    last = null;
    track.classList.add('is-draggable'); 
    rafId = requestAnimationFrame(loop);
  }

  function stop() {
    if (!active) return;
    active = false;
    if (rafId) cancelAnimationFrame(rafId);
    rafId = null;
    removeClones();
    position = 0;
    momentum = 0;
    track.classList.remove('is-draggable');
    track.style.transform = ''; 
  }

  function update() {
    stop();
    if (shouldAnimate()) start();
  }

  const pause = () => {
    isPaused = true;
  };

  const resume = () => {
    isPaused = false;
  };

  track.addEventListener('mouseenter', pause);
  track.addEventListener('mouseleave', resume);

  // ---- Arrastre ----
  function onPointerDown(e) {
    if (!active) return; 
    isDragging = true;
    moved = false;
    momentum = 0;
    velocity = 0;
    startX = lastX = e.clientX;
    lastT = e.timeStamp;
    dragStartPos = position;
    track.classList.add('dragging');
  }

  function onPointerMove(e) {
    if (!isDragging) return;
    const dx = e.clientX - startX;
    if (!moved && Math.abs(dx) > DRAG_THRESHOLD) {
      moved = true;
      if (track.setPointerCapture) track.setPointerCapture(e.pointerId);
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
    track.classList.remove('dragging');
    momentum = Math.max(-MAX_VELOCITY, Math.min(MAX_VELOCITY, velocity));
  }

  track.addEventListener('pointerdown', onPointerDown);
  track.addEventListener('pointermove', onPointerMove);
  track.addEventListener('pointerup', onPointerUp);
  track.addEventListener('pointercancel', onPointerUp);

  track.addEventListener('click', (e) => {
    if (moved) {
      e.preventDefault();
      e.stopPropagation();
    }
  }, true);

  // Ancho en caché: leerlo en cada fotograma fuerza el layout
  const measureList = () => { listWidth = list.offsetWidth; };
  if ('ResizeObserver' in window) new ResizeObserver(measureList).observe(list);
  window.addEventListener('load', measureList, { once: true });

  let resizeTimer = null;
  window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(update, 150);
  });

  update(); 

});