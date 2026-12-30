/**
 * Переключатель языка сайта (RU/EN) через Google Translate.
 *
 * Механизм:
 * - язык хранится в cookie `googtrans` в формате `/ru/en`, который читает
 *   скрипт Google Translate при загрузке страницы;
 * - «RU» очищает cookie и перезагружает страницу (оригинальный русский);
 * - «EN» выставляет `googtrans=/ru/en` и перезагружает страницу.
 */
(function() {
    'use strict';

    var PAGE_LANG = 'ru';
    var TARGET_LANG = 'en';
    var COOKIE_NAME = 'googtrans';

    function readCookie(name) {
        var cookies = document.cookie ? document.cookie.split(';') : [];
        var prefix = name + '=';
        for (var i = 0; i < cookies.length; i++) {
            var part = cookies[i].trim();
            if (part.indexOf(prefix) === 0) {
                var value = part.slice(prefix.length);
                try {
                    return decodeURIComponent(value);
                } catch (e) {
                    return value;
                }
            }
        }
        return '';
    }

    function getCurrentLang() {
        var value = readCookie(COOKIE_NAME);
        // Формат значения: /ru/en (или /ru/ru и т.п.)
        return value.slice(-(TARGET_LANG.length + 1)) === '/' + TARGET_LANG
            ? TARGET_LANG
            : PAGE_LANG;
    }

    function clearTranslateCookie() {
        var expired = '; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
        document.cookie = COOKIE_NAME + '=' + expired;
        var host = location.hostname;
        if (host && host.indexOf('.') !== -1) {
            document.cookie = COOKIE_NAME + '=' + expired + '; domain=' + host;
        }
    }

    function applyLang(lang) {
        if (lang !== TARGET_LANG && lang !== PAGE_LANG) return;
        if (lang === getCurrentLang()) return;

        clearTranslateCookie();

        if (lang === TARGET_LANG) {
            var value = '/' + PAGE_LANG + '/' + TARGET_LANG;
            document.cookie = COOKIE_NAME + '=' + value + '; path=/';
            var host = location.hostname;
            if (host && host.indexOf('.') !== -1) {
                document.cookie = COOKIE_NAME + '=' + value + '; path=/; domain=' + host;
            }
        }

        window.location.reload();
    }

    function updateButtons() {
        var current = getCurrentLang();
        var buttons = document.querySelectorAll('#xpopup-lang-switch button[data-lang]');
        for (var i = 0; i < buttons.length; i++) {
            var btn = buttons[i];
            var active = btn.getAttribute('data-lang') === current;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        }
    }

    function initGoogleTranslate() {
        if (window.__xpopupGoogleTranslateLoaded) return;
        if (!document.getElementById('google_translate_element')) return;
        window.__xpopupGoogleTranslateLoaded = true;

        window.googleTranslateElementInit = function() {
            if (!window.google || !window.google.translate) return;
            new window.google.translate.TranslateElement(
                {
                    pageLanguage: PAGE_LANG,
                    includedLanguages: PAGE_LANG + ',' + TARGET_LANG,
                    autoDisplay: false
                },
                'google_translate_element'
            );
        };

        var script = document.createElement('script');
        script.async = true;
        script.src =
            'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
        document.head.appendChild(script);
    }

    document.addEventListener('DOMContentLoaded', function() {
        updateButtons();

        var switcher = document.getElementById('xpopup-lang-switch');
        if (switcher) {
            switcher.addEventListener('click', function(e) {
                var btn = e.target && e.target.closest
                    ? e.target.closest('button[data-lang]')
                    : null;
                if (!btn) return;
                applyLang(btn.getAttribute('data-lang'));
            });
        }

        initGoogleTranslate();
    });
})();
