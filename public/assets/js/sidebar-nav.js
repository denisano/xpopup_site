// Мобильное меню: aria-expanded, inert для скрытого сайдбара и focus-trap.
(function () {
    'use strict';

    var toggle = document.getElementById('xpopup-sidebar-toggle');
    var sidebar = document.getElementById('xpopup-sidebar-content');
    if (!toggle || !sidebar) return;

    var overlay = document.querySelector('.xpopup-sidebar-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'xpopup-sidebar-overlay';
        document.body.appendChild(overlay);
    }

    var mq = window.matchMedia('(max-width: 991px)');

    function isMobile() {
        return mq.matches;
    }

    function isOpen() {
        return sidebar.classList.contains('open');
    }

    function lockSidebar() {
        if ('inert' in sidebar) sidebar.inert = true;
        sidebar.setAttribute('aria-hidden', 'true');
    }

    function unlockSidebar() {
        if ('inert' in sidebar) sidebar.inert = false;
        sidebar.removeAttribute('aria-hidden');
    }

    function getFocusable() {
        var nodes = sidebar.querySelectorAll(
            'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
        );
        var list = [];
        for (var i = 0; i < nodes.length; i++) {
            if (nodes[i].getClientRects().length > 0) list.push(nodes[i]);
        }
        if (toggle.getClientRects().length > 0) list.push(toggle);
        return list;
    }

    function openMenu() {
        sidebar.classList.add('open');
        overlay.classList.add('open');
        unlockSidebar();
        toggle.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';

        var focusFirst = function () {
            if (!isOpen()) return;
            var first = sidebar.querySelector('.xpopup-sidebar-main a[href]') ||
                sidebar.querySelector('a[href], button:not([disabled])');
            if (first) first.focus();
        };
        // Форсируем пересчёт стилей (visibility), затем фокусируем пункт меню.
        void sidebar.offsetWidth;
        focusFirst();
        window.setTimeout(focusFirst, 50);
    }

    function closeMenu(returnFocus) {
        sidebar.classList.remove('open');
        overlay.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
        if (isMobile()) {
            lockSidebar();
        } else {
            unlockSidebar();
        }
        if (returnFocus) toggle.focus();
    }

    function syncViewport() {
        if (isMobile()) {
            if (!isOpen()) {
                lockSidebar();
            }
        } else {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
            document.body.style.overflow = '';
            toggle.setAttribute('aria-expanded', 'false');
            unlockSidebar();
        }
    }

    toggle.addEventListener('click', function (e) {
        e.stopPropagation();
        if (isOpen()) {
            closeMenu(true);
        } else {
            openMenu();
        }
    });

    overlay.addEventListener('click', function () {
        closeMenu(true);
    });

    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (isMobile()) closeMenu(false);
        });
    });

    document.addEventListener('keydown', function (e) {
        if (!isOpen()) return;

        if (e.key === 'Escape') {
            e.preventDefault();
            closeMenu(true);
            return;
        }

        if (e.key === 'Tab') {
            var focusable = getFocusable();
            if (!focusable.length) return;
            e.preventDefault();
            var index = focusable.indexOf(document.activeElement);
            if (index === -1) {
                focusable[0].focus();
                return;
            }
            var next = e.shiftKey
                ? (index - 1 + focusable.length) % focusable.length
                : (index + 1) % focusable.length;
            focusable[next].focus();
        }
    });

    if (mq.addEventListener) {
        mq.addEventListener('change', syncViewport);
    } else if (mq.addListener) {
        mq.addListener(syncViewport);
    }

    syncViewport();
})();
