/// Usefull functions ///
function escapeHtml(html) {
    const entityMap = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
        '/': '&#x2F;',
        '`': '&#x60;',
        '=': '&#x3D;',
        '\t': '&nbsp;',
    };
    return String(html).replace(/[&<>"'`=\/\t]/g, function fromEntityMap(s) {
        return entityMap[s];
    });
}
const __snippetAnchors = new WeakMap();

function printCodeSnippet(lang, title, string) {
    const langMap = {
        html: 'language-html',
        javascript: 'language-javascript',
        js: 'language-javascript',
        bash: 'language-bash',
        sh: 'language-bash',
        css: 'language-css',
        php: 'language-php',
        text: 'language-none',
    };
    const langClass = langMap[lang] || 'language-none';

    const pre = document.createElement('pre');
    pre.className = 'code';

    const label = document.createElement('label');
    label.textContent = title == null ? '' : String(title);
    pre.appendChild(label);

    const code = document.createElement('code');
    code.className = langClass;
    // Сохраняем отображение табов как неразрывных пробелов, как было
    // при прежней генерации через escapeHtml и потоковую запись.
    code.textContent = '\n' + String(string).replace(/\t/g, '\u00a0') + '\n    ';
    pre.appendChild(code);

    // Прежний вывод вставлял разметку сразу после текущего <script>,
    // поэтому блок кода оказывался внутри нужной карточки. Сохраняем это
    // позиционирование: несколько вызовов из одного скрипта должны идти
    // в порядке вызова.
    const currentScript = document.currentScript;
    if (currentScript && currentScript.parentNode) {
        const anchor = __snippetAnchors.get(currentScript) || currentScript;
        anchor.parentNode.insertBefore(pre, anchor.nextSibling);
        __snippetAnchors.set(currentScript, pre);
    } else {
        (document.body || document.documentElement).appendChild(pre);
    }
}

function onReady(fn) {
    if (document.readyState != 'loading') {
        fn();
    } else {
        document.addEventListener('DOMContentLoaded', fn);
    }
}
