<div class="b-xpopup-data-container"
     data-xpopup-header-subcaption="Загружено по AJAX · HTML без JavaScript"
     data-xpopup-header-actions='[{"title":"Wikipedia","url":"https://ru.wikipedia.org/","iconClass":"fas fa-external-link-alt"},{"type":"separator"},{"title":"Google","url":"https://google.com/","iconClass":"fas fa-search"}]'>
  <p>
    Этот фрагмент загружен через AJAX. Все кнопки и ссылки ниже — обычный HTML
    с атрибутами <code>data-xpopup-*</code>; обработчики уже работают, потому что
    <code>xpopup_autorun.js</code> делегирует клики на <code>document</code>.
  </p>

  <div style="display:flex; flex-wrap:wrap; gap:8px; margin:12px 0;">
    <a class="btn btn-sm btn-primary"
       href="#nojs-inline-nested"
       data-xpopup-open
       data-xpopup-header-caption="Вложенное inline-окно"
       data-xpopup-width="460">
      Открыть вложенное inline-окно
    </a>

    <a class="btn btn-sm btn-outline-primary"
       href="data/nojs-ajax-content-2.php"
       data-xpopup-open
       data-xpopup-type="ajax"
       data-xpopup-header-caption="Второе AJAX-окно"
       data-xpopup-width="500">
      Открыть вложенное AJAX-окно
    </a>

    <button type="button"
            class="btn btn-sm btn-outline-secondary"
            data-xpopup-close>
      Закрыть попап
    </button>
  </div>

  <div class="alert alert-info" style="margin-bottom:0;">
    Откройте меню действий в шапке (⋮) — оно тоже задано через
    <code>data-xpopup-header-actions</code> с JSON-массивом ссылок.
  </div>
</div>
