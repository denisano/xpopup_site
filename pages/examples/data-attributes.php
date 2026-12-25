<?php
$pageTitle = "XPopup / Примеры / Без JavaScript: data-атрибуты";

ob_start();
?>
<div>
	<h1>XPopup без JavaScript: действия и настройки через data-атрибуты</h1>
	<p class="lead">
		XPopup можно использовать полностью декларативно: открывать окна, закрывать их,
		возвращаться назад, настраивать внешний вид и содержимое, а также размещать кнопки
		и ссылки внутри контента — только с помощью HTML и атрибутов
		<code>data-xpopup-*</code>. JavaScript нужен лишь для подключения самой библиотеки.
	</p>

	<div class="alert alert-success">
		<strong>Как это работает:</strong> сценарий <code>xpopup_autorun.js</code> вешает
		делегированные обработчики на <code>document</code> для элементов с атрибутами
		<code>data-xpopup-open</code>, <code>data-xpopup-close</code> и
		<code>data-xpopup-back</code>. Поэтому такие элементы работают не только в исходном
		HTML страницы, но и в контенте, который был добавлен позже — например, загружен
		по AJAX или открыт как inline-блок.
	</div>

	<!-- ============================================================ -->
	<h2>1. Подключение</h2>
	<!-- ============================================================ -->
	<p>
		Подключите jQuery, стили XPopup и скрипты в том же порядке, что и обычно. Для
		автоматических действий через <code>data-xpopup-*</code> обязательно нужен
		<code>xpopup_autorun.js</code> — он подключается последним. Дополнительный
		пользовательский JavaScript для открытия и закрытия окон не требуется.
	</p>
	<script>
		printCodeSnippet('html', 'Подключение XPopup', `
<link rel="stylesheet" href="assets/xpopup/src/css/xpopup.css">
<link rel="stylesheet" href="assets/xpopup/src/css/xpopup-icons.css">
<link rel="stylesheet" href="assets/xpopup/src/css/xpopup-skins.css">

<script src="vendor/jquery/jquery.min.js"><\/script>
<script src="assets/xpopup/src/js/jquery.xpopup.js"><\/script>
<script src="assets/xpopup/src/js/xpopup_utils.js"><\/script>
<script src="assets/xpopup/src/js/xpopup_storage.js"><\/script>
<script src="assets/xpopup/src/js/xpopup_window_image.js"><\/script>
<script src="assets/xpopup/src/js/xpopup_window_ui.js"><\/script>
<script src="assets/xpopup/src/js/xpopup_window_size.js"><\/script>
<script src="assets/xpopup/src/js/xpopup_window_anim.js"><\/script>
<script src="assets/xpopup/src/js/xpopup_window_ctrl.js"><\/script>
<script src="assets/xpopup/src/js/xpopup_gallery.js"><\/script>
<script src="assets/xpopup/src/js/xpopup_types.js"><\/script>
<script src="assets/xpopup/src/js/xpopup_autorun.js"><\/script>
		`);
	</script>

	<!-- ============================================================ -->
	<h2>2. Базовые действия</h2>
	<!-- ============================================================ -->
	<p>
		Достаточно добавить один из атрибутов ниже на ссылку или кнопку. Значение атрибута
		может быть пустым.
	</p>
	<div class="table-responsive">
		<table class="table table-sm table-bordered">
			<thead>
				<tr>
					<th>Атрибут</th>
					<th>Действие</th>
					<th>Пример</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><code>data-xpopup-open</code></td>
					<td>Открыть окно. Источник контента берётся из <code>href</code> /
						<code>src</code> элемента или из <code>data-xpopup-content</code>.
						Тип контента определяется автоматически или задаётся через
						<code>data-xpopup-type</code>.</td>
					<td><code>&lt;a href="#my-content" data-xpopup-open&gt;Открыть&lt;/a&gt;</code></td>
				</tr>
				<tr>
					<td><code>data-xpopup-close</code></td>
					<td>Закрыть открытые окна XPopup. Вызывает <code>XPopup.close()</code>.</td>
					<td><code>&lt;button data-xpopup-close&gt;Закрыть&lt;/button&gt;</code></td>
				</tr>
				<tr>
					<td><code>data-xpopup-back</code></td>
					<td>Вернуться к родительскому окну в цепочке. Вызывает
						<code>XPopup.back()</code>; у корневого окна родителя нет.</td>
					<td><code>&lt;button data-xpopup-back&gt;Назад&lt;/button&gt;</code></td>
				</tr>
			</tbody>
		</table>
	</div>

	<p>
		Любая опция XPopup передаётся как атрибут <code>data-xpopup-&lt;имя-опции&gt;</code>.
		Имя опции записывается в kebab-case: <code>headerCaption</code> →
		<code>data-xpopup-header-caption</code>, <code>headerActions</code> →
		<code>data-xpopup-header-actions</code>. Массивы и объекты (например,
		<code>headerActions</code> и <code>footerActions</code>) задаются JSON-строкой.
	</p>
	<script>
		printCodeSnippet('html', 'Базовые примеры', `
<!-- Inline-контент: href начинается с # -->
<a href="#my-inline-content"
   data-xpopup-open
   data-xpopup-header-caption="Моё окно"
   data-xpopup-skin="vk"
   data-xpopup-width="520">
   Открыть inline-окно
</a>

<!-- Кнопка без href: контент задаём через data-xpopup-content -->
<button type="button"
        data-xpopup-open
        data-xpopup-type="inline"
        data-xpopup-content="#my-inline-content"
        data-xpopup-header-caption="Окно из кнопки">
   Открыть ещё раз
</button>

<!-- Относительный путь к файлу: AJAX -->
<a href="data/ajax-content-1.php"
   data-xpopup-open
   data-xpopup-type="ajax"
   data-xpopup-header-caption="Контент с сервера">
   Загрузить по AJAX
</a>

<!-- Кнопки внутри любого контента -->
<button type="button" data-xpopup-close>Закрыть</button>
<button type="button" data-xpopup-back>Назад</button>
		`);
	</script>

	<!-- ============================================================ -->
	<h2>3. Живые примеры</h2>
	<!-- ============================================================ -->
	<div class="cards">

		<!-- Пример 1: inline с настройками на триггере -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Пример 1. Inline-окно с настройками на ссылке <a class="anchor-link"
						href="#example-1">#</a></h3>
				<p class="card-text">
					Обычная HTML-ссылка с <code>data-xpopup-open</code> открывает скрытый блок
					<code>#nojs-inline-1</code>. Скин, заголовок, подзаголовок, иконка и ширина
					заданы прямо на ссылке. Внутри окна — кнопка закрытия с
					<code>data-xpopup-close</code>.
				</p>
				<div>
					<a class="btn btn-xs btn-primary"
						href="#nojs-inline-1"
						data-xpopup-open
						data-xpopup-skin="vk"
						data-xpopup-header-caption="Окно из HTML-ссылки"
						data-xpopup-header-subcaption="Открыто без JavaScript"
						data-xpopup-header-icon-class="b-xpopup-ico b-xpopup-ico_file"
						data-xpopup-width="520">
						Открыть inline-окно
					</a>
				</div>
			</div>
			<div class="card-code">
				<script>
					printCodeSnippet('html', 'Ссылка-триггер', `
<a href="#nojs-inline-1"
   data-xpopup-open
   data-xpopup-skin="vk"
   data-xpopup-header-caption="Окно из HTML-ссылки"
   data-xpopup-header-subcaption="Открыто без JavaScript"
   data-xpopup-header-icon-class="b-xpopup-ico b-xpopup-ico_file"
   data-xpopup-width="520">
   Открыть inline-окно
</a>
					`);
					printCodeSnippet('html', 'Содержимое inline-окна', `
<div id="nojs-inline-1" style="display:none;">
   <p>Это содержимое inline-окна. Оно открылось только благодаря data-атрибутам.</p>
   <button type="button" class="btn btn-primary" data-xpopup-close>
      Закрыть
   </button>
</div>
					`);
				</script>
			</div>
		</div>

		<!-- Пример 2: AJAX + вложенные действия -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Пример 2. AJAX-окно, внутри которого работают data-xpopup-действия
					<a class="anchor-link" href="#example-2">#</a></h3>
				<p class="card-text">
					Ключевой пример: попап загружается по AJAX, а внутри загруженного фрагмента
					есть ссылки и кнопки с <code>data-xpopup-open</code>,
					<code>data-xpopup-back</code> и <code>data-xpopup-close</code>. Они работают
					сразу, без повторной инициализации и без JavaScript-кода на странице.
				</p>
				<p class="card-text">
					В AJAX-фрагменте также есть <code>.b-xpopup-data-container</code> с
					<code>data-xpopup-header-actions</code> — меню действий в шапке
					(⋮) строится из JSON. Попробуйте открыть вложенное inline-окно или второе
					AJAX-окно, а затем вернуться кнопкой «Назад».
				</p>
				<div>
					<a class="btn btn-xs btn-primary"
						href="data/nojs-ajax-content.php"
						data-xpopup-open
						data-xpopup-type="ajax"
						data-xpopup-header-caption="AJAX-окно без JavaScript"
						data-xpopup-width="600">
						Открыть AJAX-окно
					</a>
				</div>
			</div>
			<div class="card-code">
				<script>
					printCodeSnippet('html', 'Ссылка-триггер (AJAX)', `
<a href="data/nojs-ajax-content.php"
   data-xpopup-open
   data-xpopup-type="ajax"
   data-xpopup-header-caption="AJAX-окно без JavaScript"
   data-xpopup-width="600">
   Открыть AJAX-окно
</a>
					`);
					printCodeSnippet('html', 'data/nojs-ajax-content.php — контент и вложенные действия', `
<div class="b-xpopup-data-container"
     data-xpopup-header-subcaption="Загружено по AJAX · HTML без JavaScript"
     data-xpopup-header-actions='[
       {"title":"Wikipedia","url":"https://ru.wikipedia.org/","iconClass":"b-xpopup-ico b-xpopup-ico_share"},
       {"type":"separator"},
       {"title":"Google","url":"https://google.com/","iconClass":"b-xpopup-ico b-xpopup-ico_search"}
     ]'>

   <!-- Ссылка открывает вложенное inline-окно -->
   <a href="#nojs-inline-nested"
      data-xpopup-open
      data-xpopup-header-caption="Вложенное inline-окно"
      data-xpopup-width="460">
      Открыть вложенное inline-окно
   </a>

   <!-- Кнопка открывает ещё одно AJAX-окно -->
   <a href="data/nojs-ajax-content-2.php"
      data-xpopup-open
      data-xpopup-type="ajax"
      data-xpopup-header-caption="Второе AJAX-окно">
      Открыть вложенное AJAX-окно
   </a>

   <!-- Закрывает открытые окна -->
   <button type="button" data-xpopup-close>Закрыть попап</button>
</div>
					`);
					printCodeSnippet('html', 'Вложенное inline-окно — возврат и закрытие', `
<div id="nojs-inline-nested" style="display:none;">
   <p>Это окно открыто ссылкой из AJAX-контента.</p>
   <button type="button" data-xpopup-back>← Назад к AJAX-окну</button>
   <button type="button" data-xpopup-close>Закрыть все окна</button>
</div>
					`);
					printCodeSnippet('html', 'data/nojs-ajax-content-2.php — второе AJAX-окно', `
<div class="b-xpopup-data-container"
     data-xpopup-header-subcaption="Вложенный AJAX-ответ">
   <p>Это второе AJAX-окно, открытое кнопкой из первого AJAX-окна.</p>
   <button type="button" data-xpopup-back>← Назад к первому окну</button>
   <button type="button" data-xpopup-close>Закрыть все окна</button>
</div>
					`);
				</script>
			</div>
		</div>

		<!-- Пример 3: настройки из контента и JSON-действия -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Пример 3. Настройка из контента: JSON-действия в шапке и подвале
					<a class="anchor-link" href="#example-3">#</a></h3>
				<p class="card-text">
					Контент может сам управлять настройками окна через
					<code>.b-xpopup-data-container</code>. У такого контейнера наивысший приоритет:
					в примере ссылка задаёт скин <code>vk</code> и заголовок «Триггер», но контейнер
					переопределяет их на <code>strong</code> и «Заголовок из контента». Здесь же через
					data-атрибуты заданы JSON-меню действий в шапке и кнопка закрытия в подвале.
				</p>
				<div>
					<a class="btn btn-xs btn-primary"
						href="#nojs-content-3"
						data-xpopup-open
						data-xpopup-skin="vk"
						data-xpopup-header-caption="Заголовок триггера">
						Открыть окно с настройками в контенте
					</a>
				</div>
			</div>
			<div class="card-code">
				<script>
					printCodeSnippet('html', 'Ссылка-триггер и контент с настройками', `
<a href="#nojs-content-3"
   data-xpopup-open
   data-xpopup-skin="vk"
   data-xpopup-header-caption="Заголовок триггера">
   Открыть окно
</a>

<div id="nojs-content-3" style="display:none;">
   <div class="b-xpopup-data-container"
        data-xpopup-skin="strong"
        data-xpopup-header-caption="Заголовок из контента"
        data-xpopup-header-subcaption=".b-xpopup-data-container"
        data-xpopup-width="560"
        data-xpopup-header-actions='[
          {"title":"Wikipedia","url":"https://ru.wikipedia.org/","iconClass":"b-xpopup-ico b-xpopup-ico_share"},
          {"type":"separator"},
          {"title":"Google","url":"https://google.com/","iconClass":"b-xpopup-ico b-xpopup-ico_search"}
        ]'
        data-xpopup-footer-actions='[
          {"xtype":"close","text":"Закрыть","classes":"btn btn-secondary","position":"right"}
        ]'>

      <p>Скин и заголовок взяты из этого контейнера, а не из ссылки-триггера.</p>
      <button type="button" class="btn btn-primary" data-xpopup-close>
         Закрыть окно
      </button>
   </div>
</div>
					`);
				</script>
			</div>
		</div>

		<!-- Пример 4: новый бокс поверх текущего через data-xpopup-box-id="next" -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Пример 4. Новый бокс поверх текущего без JavaScript
					<a class="anchor-link" href="#example-4">#</a></h3>
				<p class="card-text">
					Атрибут <code>data-xpopup-box-id="next"</code> делает то же, что и
					<code>boxId: 'next'</code> в JavaScript: каждое нажатие открывает новый
					независимый бокс поверх уже открытых, без знания его числового id.
					Нажмите несколько раз — появятся несколько боксов.
				</p>
				<div>
					<button type="button" class="btn btn-xs btn-primary"
						data-xpopup-open
						data-xpopup-type="inline"
						data-xpopup-box-id="next"
						data-xpopup-header-caption="Новый бокс поверх текущего"
						data-xpopup-html="<div><p>Это новый независимый бокс, открытый через data-xpopup-box-id=&quot;next&quot;.</p><p>Нажмите кнопку на странице ещё раз — появится следующий бокс поверх этого.</p><p>Дочерние окна, открытые без data-xpopup-box-id, останутся в этом же боксе.</p></div>">
						Открыть ещё один бокс
					</button>
				</div>
			</div>
			<div class="card-code">
				<script>
					printCodeSnippet('html', 'Кнопка открывает новый бокс поверх текущего', `
<button type="button"
        data-xpopup-open
        data-xpopup-type="inline"
        data-xpopup-box-id="next"
        data-xpopup-header-caption="Новый бокс поверх текущего"
        data-xpopup-html="<div>Содержимое нового бокса</div>">
   Открыть ещё один бокс
</button>
					`);
					printCodeSnippet('text', 'Как выбирается id нового бокса', `
'next' — специальное значение boxId. При открытии оно разрешается в конкретный
числовой id: максимум из существующих числовых id (и активного) + 1;
если боксов ещё нет — 1. Обычно это активный + 1, но новый бокс всегда
оказывается выше остальных по z-index.

Дочерние окна, открытые без data-xpopup-box-id, остаются в том же боксе.
Атрибут действует только на окно, на элементе-триггере которого он указан.
					`);
				</script>
			</div>
		</div>

	</div><!-- /.cards -->

	<!-- ============================================================ -->
	<h2>4. Справочник по data-атрибутам</h2>
	<!-- ============================================================ -->
	<p>
		Ниже перечислены основные атрибуты. Полный список опций смотрите в
		<a href="<?= pageUrl('examples/options') ?>">конструкторе опций</a> и
		<a href="<?= pageUrl('examples/api') ?>">API справочнике</a>: любая опция из
		<code>XPopup.defaults</code> доступна как <code>data-xpopup-*</code>.
	</p>
	<div class="table-responsive">
		<table class="table table-sm table-bordered">
			<thead>
				<tr>
					<th>Группа</th>
					<th>Атрибуты</th>
					<th>Примечание</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td>Действия</td>
					<td>
						<code>data-xpopup-open</code>,
						<code>data-xpopup-close</code>,
						<code>data-xpopup-back</code>
					</td>
					<td>Работают на любых элементах, в том числе внутри AJAX/inline-контента.</td>
				</tr>
				<tr>
					<td>Контент и тип</td>
					<td>
						<code>data-xpopup-type</code>,
						<code>data-xpopup-content</code>,
						<code>data-xpopup-html</code>
					</td>
					<td><code>type</code>: <code>inline</code>, <code>ajax</code>,
						<code>image</code>, <code>iframe</code>. Если не указан —
						определяется по <code>href</code>/<code>src</code> и содержимому.
						<code>html</code> — готовая HTML-строка для немедленного показа
						(удобно, если одно окно открывается несколько раз).</td>
				</tr>
				<tr>
					<td>Боксы</td>
					<td>
						<code>data-xpopup-box-id</code>
					</td>
					<td>Явный id бокса. Значение <code>next</code> открывает новый независимый
						бокс поверх всех существующих (id = максимальный числовой + 1).
						Дочерние окна без атрибута остаются в том же боксе.</td>
				</tr>
				<tr>
					<td>Шапка</td>
					<td>
						<code>data-xpopup-header-caption</code>,
						<code>data-xpopup-header-subcaption</code>,
						<code>data-xpopup-header-icon-class</code>,
						<code>data-xpopup-header-icon-url</code>,
						<code>data-xpopup-header-icon-link</code>,
						<code>data-xpopup-header-hide</code>,
						<code>data-xpopup-header-sticked</code>,
						<code>data-xpopup-header-actions</code>,
						<code>data-xpopup-header-actions-hide</code>,
						<code>data-xpopup-header-actions-selector</code>
					</td>
					<td><code>header-actions</code> — JSON-массив пунктов меню (ссылки, разделители,
						заголовки).</td>
				</tr>
				<tr>
					<td>Подвал и навигация</td>
					<td>
						<code>data-xpopup-footer-actions</code>,
						<code>data-xpopup-footer-hide</code>,
						<code>data-xpopup-back-btn</code>
					</td>
					<td><code>footer-actions</code> — JSON-массив кнопок; <code>xtype: "close"</code>
						создаёт кнопку закрытия.</td>
				</tr>
				<tr>
					<td>Скин и размеры</td>
					<td>
						<code>data-xpopup-skin</code>,
						<code>data-xpopup-skin-mod</code>,
						<code>data-xpopup-dark-mode</code>,
						<code>data-xpopup-width</code>,
						<code>data-xpopup-height</code>,
						<code>data-xpopup-min-width</code>,
						<code>data-xpopup-max-width</code>,
						<code>data-xpopup-size-mode</code>
					</td>
					<td><code>data-xpopup-dark-mode</code>: <code>light</code>, <code>dark</code>
						или <code>auto</code>. Размеры: числа или проценты, например <code>"600"</code>,
						<code>"80%"</code>.</td>
				</tr>
				<tr>
					<td>Закрытие и модальность</td>
					<td>
						<code>data-xpopup-modal</code>,
						<code>data-xpopup-close-on-bg-click</code>,
						<code>data-xpopup-close-on-content-click</code>,
						<code>data-xpopup-close-on-esc</code>,
						<code>data-xpopup-close-btn-type</code>
					</td>
					<td><code>close-btn-type</code>: <code>auto</code>, <code>inside</code>,
						<code>outside</code>, <code>none</code>.</td>
				</tr>
				<tr>
					<td>Анимации</td>
					<td>
						<code>data-xpopup-box-animation</code>,
						<code>data-xpopup-box-animation-open</code>,
						<code>data-xpopup-box-animation-close</code>,
						<code>data-xpopup-bg-animation</code>,
						<code>data-xpopup-resize-animation</code>
					</td>
					<td>Например, <code>data-xpopup-box-animation-open="slide-down"</code>.</td>
				</tr>
				<tr>
					<td>Прочее</td>
					<td>
						<code>data-xpopup-body-scrollable</code>,
						<code>data-xpopup-change-url</code>,
						<code>data-xpopup-change-url-history</code>,
						<code>data-xpopup-extra-class</code>,
						<code>data-xpopup-name</code>
					</td>
					<td><code>change-url</code> добавляет <code>#xpopup=...</code> в URL;
						<code>extra-class</code> и <code>name</code> добавляют классы на корневой бокс для
						переопределения CSS-переменных конкретного окна.</td>
				</tr>
			</tbody>
		</table>
	</div>

	<!-- ============================================================ -->
	<h2>5. Как это устроено и что важно знать</h2>
	<!-- ============================================================ -->
	<ul>
		<li>
			<code>xpopup_autorun.js</code> подписывается на клики по
			<code>[data-xpopup-open]</code>, <code>[data-xpopup-close]</code> и
			<code>[data-xpopup-back]</code> через делегирование на <code>document</code>.
			Поэтому ссылки и кнопки в только что загруженном AJAX-фрагменте работают без
			вызова <code>.xpopup()</code> или других обработчиков.
		</li>
		<li>
			При клике по <code>data-xpopup-open</code> XPopup читает
			<code>data-xpopup-*</code> с нажатого элемента и передаёт его как
			<code>triggerEl</code> — это обеспечивает возврат фокуса на триггер после
			закрытия окна.
		</li>
		<li>
			<code>data-xpopup-close</code> вызывает <code>XPopup.close()</code> и закрывает
			открытые окна. Если нужно вернуться не ко всей странице, а к предыдущему окну
			цепочки, используйте <code>data-xpopup-back</code>.
		</li>
		<li>
			Настройки из <code>.b-xpopup-data-container</code> внутри контента имеют приоритет
			над атрибутами триггера. Подробнее —
			на странице <a href="<?= pageUrl('examples/data-container') ?>">«Настройки из
			контента»</a>.
		</li>
		<li>
			Если нужны обработчики-функции, AJAX-запросы с обновлением пунктов меню или
			программное управление окнами, смотрите
			<a href="<?= pageUrl('examples/header-actions') ?>">действия в шапке</a> и
			<a href="<?= pageUrl('examples/api') ?>">API справочник</a>. Открытие окна по
			хэшу <code>#xpopup=...</code> описано в разделе
			<a href="<?= pageUrl('examples/history-api') ?>">History API</a>.
		</li>
	</ul>

	<!-- Скрытый контент для живых примеров -->
	<div id="nojs-inline-1" style="display:none;">
		<div>
			<p>
				Это содержимое inline-окна. Оно открылось только благодаря атрибутам
				<code>data-xpopup-open</code> на ссылке и <code>data-xpopup-*</code> с настройками.
			</p>
			<button type="button" class="btn btn-sm btn-primary" data-xpopup-close>
				Закрыть
			</button>
		</div>
	</div>

	<div id="nojs-inline-nested" style="display:none;">
		<div>
			<p>
				Это вложенное inline-окно, открытое ссылкой из AJAX-контента. Кнопка «Назад»
				вернёт к первому AJAX-окну, а «Закрыть все окна» закроет всю цепочку.
			</p>
			<div style="display:flex; flex-wrap:wrap; gap:8px;">
				<button type="button" class="btn btn-sm btn-primary" data-xpopup-back>
					← Назад к AJAX-окну
				</button>
				<button type="button" class="btn btn-sm btn-outline-secondary" data-xpopup-close>
					Закрыть все окна
				</button>
			</div>
		</div>
	</div>

	<div id="nojs-content-3" style="display:none;">
		<div class="b-xpopup-data-container"
			data-xpopup-skin="strong"
			data-xpopup-header-caption="Заголовок из контента"
			data-xpopup-header-subcaption=".b-xpopup-data-container"
			data-xpopup-width="560"
			data-xpopup-header-actions='[{"title":"Wikipedia","url":"https://ru.wikipedia.org/","iconClass":"b-xpopup-ico b-xpopup-ico_share"},{"type":"separator"},{"title":"Google","url":"https://google.com/","iconClass":"b-xpopup-ico b-xpopup-ico_search"}]'
			data-xpopup-footer-actions='[{"xtype":"close","text":"Закрыть","classes":"btn btn-secondary","position":"right"}]'>
			<p>
				Скин <code>strong</code>, заголовок и действия в шапке/подвале заданы этим
				контейнером. Он имеет наивысший приоритет, поэтому значения со ссылки-триггера
				(<code>vk</code> и «Заголовок триггера») переопределены.
			</p>
			<p>
				Меню действий в шапке (⋮) собрано из JSON в
				<code>data-xpopup-header-actions</code>.
			</p>
			<button type="button" class="btn btn-sm btn-primary" data-xpopup-close>
				Закрыть окно
			</button>
		</div>
	</div>

</div>
<?php
$pageBody = ob_get_clean();
