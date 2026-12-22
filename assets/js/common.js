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
function printCodeSnippet(lang, title, string) {
    const snippet = escapeHtml(string);
    const langClass =
        lang === 'html'
            ? 'language-html'
            : lang === 'javascript'
              ? 'language-javascript'
              : lang === 'css'
                ? 'language-css'
                : lang === 'php'
                  ? 'language-php'
                  : 'language-none';
    const html = `
    <pre class='code'><label>${title}</label><code class="${langClass}">
${snippet}
    </code></pre>
    `;
    document.write(html);
}

function onReady(fn) {
    if (document.readyState != 'loading') {
        fn();
    } else {
        document.addEventListener('DOMContentLoaded', fn);
    }
}
