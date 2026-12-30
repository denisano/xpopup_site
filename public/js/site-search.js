/**
 * Клиентский поиск по документации XPopup.
 * Индекс: GET /search-index.json (строится на PHP, кэшируется).
 * Поддержка русского: нормализация (ё→е), простой стеммер окончаний,
 * префиксный матчинг, AND по словам, подсветка совпадений.
 */
(function () {
    'use strict';

    var overlay = document.getElementById('site-search-overlay');
    var trigger = document.getElementById('site-search-trigger');
    var input = document.getElementById('site-search-input');
    var resultsEl = document.getElementById('site-search-results');
    var closeBtn = document.getElementById('site-search-close');
    if (!overlay || !trigger || !input || !resultsEl) return;

    var index = null;
    var loadingPromise = null;
    var selectedIndex = -1;
    var currentResults = [];
    var lastFocused = null;

    var ENDINGS = [
        'иями', 'ями', 'ами', 'ого', 'его', 'ому', 'ему', 'ыми', 'ими',
        'ией', 'иях', 'ение', 'ения', 'ений', 'ении', 'ость', 'ости',
        'ать', 'ить', 'еть', 'ует', 'ает', 'ают', 'яют', 'ах', 'ях',
        'ам', 'ям', 'ом', 'ем', 'ов', 'ев', 'ей', 'ий', 'ый', 'ой',
        'ая', 'ое', 'ые', 'ие', 'ую', 'юю', 'ка', 'ки', 'ке', 'ку',
        'ок', 'а', 'я', 'ы', 'и', 'е', 'о', 'у', 'ю', 'ь'
    ];

    function normalize(value) {
        return String(value || '').toLowerCase().replace(/ё/g, 'е');
    }

    function stem(token) {
        if (token.length <= 3) return token;
        for (var i = 0; i < ENDINGS.length; i++) {
            var ending = ENDINGS[i];
            if (token.length - ending.length >= 3 && token.slice(-ending.length) === ending) {
                return token.slice(0, token.length - ending.length);
            }
        }
        return token;
    }

    function tokenize(value) {
        var normalized = normalize(value);
        var words = normalized.match(/[a-z0-9а-я]+/g) || [];
        var result = [];
        for (var i = 0; i < words.length; i++) {
            if (words[i].length > 1) result.push(words[i]);
        }
        return result;
    }

    function prepareIndex(data) {
        var docs = [];
        if (!data || !Array.isArray(data.pages)) return docs;
        data.pages.forEach(function (page) {
            (page.sections || []).forEach(function (section) {
                var title = section.title || '';
                var text = section.text || '';
                var titleTokens = tokenize(page.title + ' ' + title);
                var bodyTokens = tokenize(text);
                var stems = Object.create(null);
                titleTokens.concat(bodyTokens).forEach(function (token) {
                    stems[token] = true;
                    stems[stem(token)] = true;
                });
                docs.push({
                    url: page.url,
                    pageTitle: page.title || '',
                    sectionTitle: title,
                    anchor: section.id || '',
                    text: text,
                    titleTokens: titleTokens,
                    bodyTokens: bodyTokens,
                    stems: stems
                });
            });
        });
        return docs;
    }

    function loadIndex() {
        if (index) return Promise.resolve(index);
        if (loadingPromise) return loadingPromise;
        loadingPromise = fetch('/search-index.json', { credentials: 'same-origin' })
            .then(function (response) {
                if (!response.ok) throw new Error('HTTP ' + response.status);
                return response.json();
            })
            .then(function (data) {
                index = prepareIndex(data);
                loadingPromise = null;
                return index;
            })
            .catch(function (error) {
                loadingPromise = null;
                throw error;
            });
        return loadingPromise;
    }

    function tokenMatches(stems, queryToken) {
        var base = stem(queryToken);
        if (Object.prototype.hasOwnProperty.call(stems, queryToken)) return true;
        if (Object.prototype.hasOwnProperty.call(stems, base)) return true;
        for (var token in stems) {
            if (token.indexOf(base) === 0 || base.indexOf(token) === 0) return true;
        }
        return false;
    }

    function scoreDoc(doc, queryTokens, rawQuery) {
        var score = 0;
        for (var i = 0; i < queryTokens.length; i++) {
            var token = queryTokens[i];
            if (!tokenMatches(doc.stems, token)) return 0;
            var titleHits = 0;
            var bodyHits = 0;
            for (var t = 0; t < doc.titleTokens.length; t++) {
                if (doc.titleTokens[t].indexOf(stem(token)) === 0) titleHits++;
            }
            for (var b = 0; b < doc.bodyTokens.length; b++) {
                if (doc.bodyTokens[b].indexOf(stem(token)) === 0) bodyHits++;
            }
            score += titleHits * 8 + Math.min(bodyHits, 5) * 1.5;
        }
        var hay = normalize(doc.pageTitle + ' ' + doc.sectionTitle + ' ' + doc.text);
        var phrase = normalize(rawQuery).trim();
        if (phrase && hay.indexOf(phrase) !== -1) score += 12;
        return score;
    }

    function escapeRegExp(value) {
        return value.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    function buildSnippet(doc, rawQuery) {
        var text = doc.text || '';
        var lower = normalize(text);
        var queryWords = tokenize(rawQuery).map(function (t) { return t.slice(0, Math.max(3, t.length - 2)); });
        var firstPos = -1;
        queryWords.forEach(function (word) {
            if (!word) return;
            var pos = lower.indexOf(word);
            if (pos !== -1 && (firstPos === -1 || pos < firstPos)) firstPos = pos;
        });
        var start = firstPos > 70 ? firstPos - 70 : 0;
        var snippet = text.slice(start, start + 190).trim();
        if (start > 0) snippet = '…' + snippet;
        if (start + 190 < text.length) snippet += '…';
        return snippet;
    }

    function appendHighlighted(container, snippet, rawQuery) {
        var words = tokenize(rawQuery)
            .map(function (w) { return w.slice(0, Math.max(3, w.length - 2)); })
            .filter(function (w, i, arr) { return w.length >= 2 && arr.indexOf(w) === i; })
            .sort(function (a, b) { return b.length - a.length; });
        if (!words.length) {
            container.textContent = snippet;
            return;
        }
        var source = normalize(snippet);
        var regex = new RegExp('(' + words.map(escapeRegExp).join('|') + ')', 'gi');
        var lastIndex = 0;
        var match;
        while ((match = regex.exec(source)) !== null) {
            if (match.index > lastIndex) {
                container.appendChild(document.createTextNode(snippet.slice(lastIndex, match.index)));
            }
            var mark = document.createElement('mark');
            mark.textContent = snippet.slice(match.index, match.index + match[0].length);
            container.appendChild(mark);
            lastIndex = match.index + match[0].length;
            if (match[0].length === 0) regex.lastIndex++;
        }
        if (lastIndex < snippet.length) {
            container.appendChild(document.createTextNode(snippet.slice(lastIndex)));
        }
    }

    function renderStatus(text) {
        resultsEl.innerHTML = '';
        var div = document.createElement('div');
        div.className = 'site-search-status';
        div.textContent = text;
        resultsEl.appendChild(div);
        currentResults = [];
        selectedIndex = -1;
    }

    function renderResults(rawQuery) {
        var queryTokens = tokenize(rawQuery);
        if (!queryTokens.length) {
            renderStatus('Введите запрос, например: галерея, скин, XPopup.open');
            return;
        }
        var scored = [];
        for (var i = 0; i < index.length; i++) {
            var score = scoreDoc(index[i], queryTokens, rawQuery);
            if (score > 0) scored.push({ doc: index[i], score: score });
        }
        scored.sort(function (a, b) { return b.score - a.score; });
        scored = scored.slice(0, 30);

        resultsEl.innerHTML = '';
        currentResults = scored;
        selectedIndex = -1;

        if (!scored.length) {
            renderStatus('Ничего не найдено по запросу «' + rawQuery + '»');
            return;
        }

        scored.forEach(function (entry, idx) {
            var doc = entry.doc;
            var item = document.createElement('button');
            item.type = 'button';
            item.className = 'site-search-item';
            item.setAttribute('role', 'option');
            item.setAttribute('data-index', String(idx));

            var crumbs = document.createElement('div');
            crumbs.className = 'site-search-item__crumbs';
            crumbs.textContent = doc.pageTitle + (doc.sectionTitle ? ' → ' + doc.sectionTitle : '');
            item.appendChild(crumbs);

            var title = document.createElement('div');
            title.className = 'site-search-item__title';
            title.textContent = doc.sectionTitle || doc.pageTitle;
            item.appendChild(title);

            var snippet = document.createElement('div');
            snippet.className = 'site-search-item__snippet';
            appendHighlighted(snippet, buildSnippet(doc, rawQuery), rawQuery);
            item.appendChild(snippet);

            item.addEventListener('click', function () {
                openResult(idx);
            });
            resultsEl.appendChild(item);
        });
    }

    function updateSelection() {
        var items = resultsEl.querySelectorAll('.site-search-item');
        for (var i = 0; i < items.length; i++) {
            items[i].classList.toggle('is-selected', i === selectedIndex);
            items[i].setAttribute('aria-selected', i === selectedIndex ? 'true' : 'false');
        }
        if (selectedIndex >= 0 && items[selectedIndex]) {
            items[selectedIndex].scrollIntoView({ block: 'nearest' });
        }
    }

    function openResult(idx) {
        var entry = currentResults[idx];
        if (!entry) return;
        var doc = entry.doc;
        var target = doc.url + (doc.anchor ? '#' + doc.anchor : '');
        close();
        window.location.href = target;
    }

    function open() {
        lastFocused = document.activeElement && document.activeElement !== document.body
            ? document.activeElement
            : null;
        overlay.hidden = false;
        trigger.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
        input.value = '';
        input.focus();
        renderStatus('Загрузка индекса…');
        loadIndex()
            .then(function () {
                renderStatus('Введите запрос, например: галерея, скин, XPopup.open');
            })
            .catch(function () {
                renderStatus('Не удалось загрузить поисковый индекс');
            });
    }

    function close() {
        overlay.hidden = true;
        trigger.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
        var target = lastFocused && document.contains(lastFocused) ? lastFocused : trigger;
        if (target && typeof target.focus === 'function') target.focus();
        lastFocused = null;
    }

    function getDialogFocusable() {
        var nodes = overlay.querySelectorAll(
            'input:not([disabled]), button:not([disabled]), a[href], [tabindex]:not([tabindex="-1"])'
        );
        var list = [];
        for (var i = 0; i < nodes.length; i++) {
            if (nodes[i].getClientRects().length > 0) list.push(nodes[i]);
        }
        return list;
    }

    function isOpen() {
        return !overlay.hidden;
    }

    var searchTimer = null;
    input.addEventListener('input', function () {
        var value = input.value;
        if (searchTimer) clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            if (!index) {
                loadIndex().then(function () { renderResults(value); }).catch(function () {
                    renderStatus('Не удалось загрузить поисковый индекс');
                });
                return;
            }
            renderResults(value);
        }, 120);
    });

    input.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (currentResults.length) {
                selectedIndex = (selectedIndex + 1) % currentResults.length;
                updateSelection();
            }
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (currentResults.length) {
                selectedIndex = (selectedIndex - 1 + currentResults.length) % currentResults.length;
                updateSelection();
            }
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (selectedIndex >= 0) openResult(selectedIndex);
            else if (currentResults.length) openResult(0);
        }
    });

    resultsEl.addEventListener('mouseover', function (e) {
        var item = e.target && e.target.closest ? e.target.closest('.site-search-item') : null;
        if (!item) return;
        var idx = parseInt(item.getAttribute('data-index'), 10);
        if (!isNaN(idx) && idx !== selectedIndex) {
            selectedIndex = idx;
            updateSelection();
        }
    });

    trigger.addEventListener('click', open);
    trigger.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            open();
        }
    });
    if (closeBtn) closeBtn.addEventListener('click', close);
    overlay.addEventListener('mousedown', function (e) {
        if (e.target === overlay) close();
    });

    document.addEventListener('keydown', function (e) {
        var isShortcut = (e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k';
        if (isShortcut) {
            e.preventDefault();
            if (isOpen()) close();
            else open();
            return;
        }
        if (e.key === 'Tab' && isOpen()) {
            var focusable = getDialogFocusable();
            if (!focusable.length) return;
            var first = focusable[0];
            var last = focusable[focusable.length - 1];
            if (e.shiftKey) {
                if (document.activeElement === first || !overlay.contains(document.activeElement)) {
                    e.preventDefault();
                    last.focus();
                }
            } else if (document.activeElement === last) {
                e.preventDefault();
                first.focus();
            }
            return;
        }
        if (e.key === 'Escape' && isOpen()) {
            e.preventDefault();
            close();
            return;
        }
        if (e.key === '/' && !isOpen()) {
            var active = document.activeElement;
            var tag = active && active.tagName;
            if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || (active && active.isContentEditable)) return;
            e.preventDefault();
            open();
        }
    });
})();
