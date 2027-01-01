// ---- Buscador móvil ----
document.addEventListener('DOMContentLoaded', () => {
    const openBtn  = document.getElementById('open-mobile-search');
    const closeBtn = document.getElementById('close-mobile-search');
    const modal    = document.getElementById('mobile-search-modal');

    if (!modal) return;

    document.body.appendChild(modal);

    if (openBtn) {
        openBtn.addEventListener('click', (e) => {
            e.preventDefault(); 

            modal.classList.remove('hidden');

            document.body.style.overflow = 'hidden';

            const input = modal.querySelector('.input_search');
            if (input) {
                input.focus({ preventScroll: true });
            }
        });
    }

    const cerrarModal = () => {
        modal.classList.add('hidden');
        
        document.body.style.overflow = '';
    };

    if (closeBtn) {
        closeBtn.addEventListener('click', cerrarModal);
    }
    modal.addEventListener('click', (e) => {
        if (e.target === modal) cerrarModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            cerrarModal();
        }
    });
});
