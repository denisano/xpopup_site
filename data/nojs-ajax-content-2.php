<div class="b-xpopup-data-container"
     data-xpopup-header-subcaption="Вложенный AJAX-ответ">
  <p>
    Это второе AJAX-окно. Оно открыто кнопкой
    <code>data-xpopup-open</code> из первого AJAX-фрагмента — без единой строки
    пользовательского JavaScript.
  </p>

  <div style="display:flex; flex-wrap:wrap; gap:8px; margin:12px 0;">
    <button type="button" class="btn btn-sm btn-primary" data-xpopup-back>
      ← Назад к первому окну
    </button>
    <button type="button" class="btn btn-sm btn-outline-secondary" data-xpopup-close>
      Закрыть все окна
    </button>
  </div>

  <p style="margin-bottom:0;">
    Кнопка «Назад» возвращает к первому AJAX-окну, а «Закрыть все окна» вызывает
    <code>$.xpopup.close()</code>.
  </p>
</div>
