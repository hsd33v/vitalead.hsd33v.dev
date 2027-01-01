// ---- Pestañas verticales ----
const VERTICAL_TAB_MS = 700;

function slideVerticalPanel(panel, open) {
    const fromHeight = panel.offsetHeight;
    const fromOpacity = getComputedStyle(panel).opacity;
    panel.getAnimations().forEach((a) => a.cancel());

    panel.style.display = 'block';
    panel.style.overflow = 'hidden';
    const toHeight = open ? panel.scrollHeight : 0;
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const anim = panel.animate(
        [
            { height: fromHeight + 'px', opacity: fromOpacity },
            { height: toHeight + 'px', opacity: open ? 1 : 0 },
        ],
        { duration: reduced ? 0 : VERTICAL_TAB_MS, easing: 'ease-in-out' }
    );
    anim.onfinish = () => {
        panel.style.overflow = '';
        if (!open) panel.style.display = 'none';
    };
}

function openVerticalTab(evt, tabName) {
    const next = document.getElementById(tabName);

    document.querySelectorAll('.verticalcontent').forEach((panel) => {
        if (panel !== next && panel.offsetHeight > 0) slideVerticalPanel(panel, false);
    });
    document.querySelectorAll('.vertical').forEach((btn) => btn.classList.remove('active'));
    evt.currentTarget.classList.add('active');

    if (next.offsetHeight > 0 && !next.getAnimations().length) {
        next.style.display = 'block';
        return;
    }
    slideVerticalPanel(next, true);
}
document.addEventListener("DOMContentLoaded", function() {
    var el = document.getElementById("verticalOpen");
    if (el) el.click();
    startVerticalTabsAutoplayOnce(document.querySelector(".tab"), 6000);
});

// ---- Recorrido automático, una vuelta ----
function startVerticalTabsAutoplayOnce(container, intervalMs) {
    if (!container) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const buttons = Array.from(container.querySelectorAll('button.vertical'));
    if (buttons.length < 2) return;

    const start = Math.max(0, buttons.findIndex((btn) => btn.classList.contains('active')));

    let index = start;

    const stop = () => {
        clearInterval(timer);
        container.removeEventListener('click', onUserClick);
    };

    const timer = setInterval(() => {
        index = (index + 1) % buttons.length;
        buttons[index].click();
        if (index === start) stop();
    }, intervalMs);

    const onUserClick = (e) => {
        if (!e.isTrusted || !e.target.closest('button.vertical')) return;
        stop();
    };
    container.addEventListener('click', onUserClick);
}

