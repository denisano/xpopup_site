{{-- Поиск по документации: триггер + модальное окно --}}
<div class="site-search-trigger notranslate" id="site-search-trigger" role="button" tabindex="0"
    translate="no" aria-label="Поиск по документации" aria-haspopup="dialog"
    aria-controls="site-search-overlay" aria-expanded="false">
    <span class="site-search-trigger__icon" aria-hidden="true">🔍</span>
    <span class="site-search-trigger__label">Поиск</span>
    <kbd class="site-search-trigger__kbd">Ctrl K</kbd>
</div>

<div class="site-search-overlay notranslate" id="site-search-overlay" hidden translate="no">
    <div class="site-search-dialog" role="dialog" aria-modal="true" aria-label="Поиск по документации">
        <div class="site-search-head">
            <span class="site-search-head__icon" aria-hidden="true">🔍</span>
            <input type="search" id="site-search-input" class="site-search-input"
                placeholder="Поиск по документации…" autocomplete="off" spellcheck="false"
                aria-label="Поисковый запрос">
            <button type="button" class="site-search-close" id="site-search-close" aria-label="Закрыть поиск">Esc</button>
        </div>
        <div class="site-search-results" id="site-search-results" role="listbox" aria-label="Результаты поиска"></div>
        <div class="site-search-hint">↑↓ — выбрать, Enter — открыть, Esc — закрыть</div>
    </div>
</div>
