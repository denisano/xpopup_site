/**
 * Общие улучшения интерфейса: прокручиваемые таблицы, кнопка «Наверх»
 * и сворачивание оглавления на мобильных.
 */
(function () {
    'use strict';

    function initTables() {
        var tables = document.querySelectorAll('.docs-content table');
        for (var i = 0; i < tables.length; i++) {
            var table = tables[i];
            if (table.closest('.table-responsive')) continue;

            var wrapper = document.createElement('div');
            wrapper.className = 'table-responsive';
            wrapper.setAttribute('role', 'region');
            wrapper.setAttribute('tabindex', '0');
            wrapper.setAttribute('aria-label', 'Таблица с горизонтальной прокруткой');
            table.parentNode.insertBefore(wrapper, table);
            wrapper.appendChild(table);
        }
    }

    function initToC() {
        if (!window.matchMedia || !window.matchMedia('(max-width: 767.98px)').matches) return;
        var tocs = document.querySelectorAll('.docs-toc[open]');
        for (var i = 0; i < tocs.length; i++) {
            tocs[i].removeAttribute('open');
        }
    }

    function initBackToTop() {
        var button = document.getElementById('docs-back-to-top');
        if (!button) return;

        var update = function () {
            if (window.scrollY > 500) {
                button.hidden = false;
            } else {
                button.hidden = true;
            }
        };

        window.addEventListener('scroll', update, { passive: true });
        update();

        button.addEventListener('click', function () {
            var reduceMotion = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });

            var main = document.getElementById('main-content');
            if (main && typeof main.focus === 'function') {
                main.focus({ preventScroll: true });
            }
        });
    }

    function init() {
        initTables();
        initToC();
        initBackToTop();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
