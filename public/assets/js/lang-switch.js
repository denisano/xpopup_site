/**
 * Переключатель языка сайта (RU/EN) через Google Translate.
 *
 * Механизм:
 * - язык хранится в cookie `googtrans` в формате `/ru/en`, который читает
 *   скрипт Google Translate при загрузке страницы;
 * - «RU» очищает cookie и перезагружает страницу (оригинальный русский);
 * - «EN» выставляет `googtrans=/ru/en` и перезагружает страницу;
 * - Google Translate подключается только когда выбран английский. Если сервис
 *   недоступен (ошибка загрузки/таймаут), показываем уведомление и возвращаем
 *   русскую версию.
 */
(function() {
    'use strict';

    var PAGE_LANG = 'ru';
    var TARGET_LANG = 'en';
    var COOKIE_NAME = 'googtrans';
    var LOAD_TIMEOUT_MS = 5000;

    var translateState = 'idle'; // idle | loading | ready | failed
    var notice = null;
    var noticeText = null;
    var noticeClose = null;
    var noticeTimer = null;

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

    function hideNotice() {
        if (!notice) return;
        notice.hidden = true;
        if (noticeTimer) {
            clearTimeout(noticeTimer);
            noticeTimer = null;
        }
    }

    function showNotice(text) {
        if (!notice || !noticeText) return;
        noticeText.textContent = text;
        notice.hidden = false;
        if (noticeTimer) clearTimeout(noticeTimer);
        noticeTimer = setTimeout(hideNotice, 10000);
    }

    function applyLang(lang) {
        if (lang !== TARGET_LANG && lang !== PAGE_LANG) return;
        if (lang === getCurrentLang()) return;

        if (lang === TARGET_LANG && translateState === 'failed') {
            showNotice('Сервис перевода Google Translate недоступен — страница осталась на русском языке.');
            updateButtons();
            return;
        }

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

    function failTranslate() {
        if (translateState === 'ready' || translateState === 'failed') return;
        translateState = 'failed';

        if (getCurrentLang() === TARGET_LANG) {
            clearTranslateCookie();
            updateButtons();
            showNotice('Не удалось загрузить Google Translate — показана русская версия страницы.');
        }
    }

    function initGoogleTranslate() {
        if (translateState !== 'idle') return;
        if (getCurrentLang() !== TARGET_LANG) return;
        if (!document.getElementById('google_translate_element')) return;

        translateState = 'loading';
        window.__xpopupGoogleTranslateLoaded = true;

        var finished = false;
        var timer = setTimeout(function() {
            if (!finished) failTranslate();
        }, LOAD_TIMEOUT_MS);

        window.googleTranslateElementInit = function() {
            finished = true;
            clearTimeout(timer);
            if (!window.google || !window.google.translate) {
                failTranslate();
                return;
            }
            try {
                new window.google.translate.TranslateElement(
                    {
                        pageLanguage: PAGE_LANG,
                        includedLanguages: PAGE_LANG + ',' + TARGET_LANG,
                        autoDisplay: false
                    },
                    'google_translate_element'
                );
                translateState = 'ready';
            } catch (e) {
                failTranslate();
            }
        };

        var script = document.createElement('script');
        script.async = true;
        script.src =
            'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
        script.onerror = function() {
            finished = true;
            clearTimeout(timer);
            failTranslate();
        };
        document.head.appendChild(script);
    }

    document.addEventListener('DOMContentLoaded', function() {
        notice = document.getElementById('xpopup-lang-notice');
        noticeText = document.getElementById('xpopup-lang-notice-text');
        noticeClose = document.getElementById('xpopup-lang-notice-close');

        updateButtons();

        if (noticeClose) {
            noticeClose.addEventListener('click', hideNotice);
        }

        var switcher = document.getElementById('xpopup-lang-switch');
        if (switcher) {
            switcher.addEventListener('click', function(e) {
                var btn = e.target && e.target.closest
                    ? e.target.closest('button[data-lang]')
                    : null;
                if (!btn) return;
                hideNotice();
                applyLang(btn.getAttribute('data-lang'));
            });
        }

        initGoogleTranslate();
    });
})();
