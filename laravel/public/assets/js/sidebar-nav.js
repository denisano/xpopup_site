// Toggle для мобильной версии
(function() {
    const toggle = document.getElementById('xpopup-sidebar-toggle');
    const sidebar = document.getElementById('xpopup-sidebar-content');
    let overlay = document.querySelector('.xpopup-sidebar-overlay');

    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'xpopup-sidebar-overlay';
        document.body.appendChild(overlay);
    }

    if (toggle) {
        toggle.addEventListener('click', function(e) {
            e.stopPropagation();
            sidebar.classList.toggle('open');
            overlay.classList.toggle('open');
            document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
        });
    }

    overlay.addEventListener('click', function() {
        sidebar.classList.remove('open');
        overlay.classList.remove('open');
        document.body.style.overflow = '';
    });

    // Закрытие при клике на ссылку на мобильном
    if (sidebar) {
        sidebar.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 991) {
                    sidebar.classList.remove('open');
                    overlay.classList.remove('open');
                    document.body.style.overflow = '';
                }
            });
        });
    }

    // Закрытие по Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && sidebar && sidebar.classList.contains('open')) {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
            document.body.style.overflow = '';
        }
    });
})();
