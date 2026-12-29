<?php
/**
 * Переключатель языка сайта (RU/EN) на базе Google Translate.
 *
 * Разметка кнопок и скрытый служебный контейнер виджета.
 * Логика переключения и загрузки скрипта — assets/js/lang-switch.js,
 * стили — assets/css/lang-switch.css.
 */
?>
<div class="xpopup-lang-switch notranslate" id="xpopup-lang-switch" translate="no"
	role="group" aria-label="Язык сайта / Site language">
	<button type="button" class="xpopup-lang-btn" data-lang="ru" aria-pressed="true">RU</button>
	<button type="button" class="xpopup-lang-btn" data-lang="en" aria-pressed="false">EN</button>
</div>

<!-- Служебный контейнер Google Translate (скрыт стилями) -->
<div id="google_translate_element" aria-hidden="true"></div>
