<?php
$pageTitle = "XPopup / Примеры / Интернационализация (i18n)";

ob_start();
?>
<div>
	<h1>🌍 Интернационализация (i18n)</h1>
	<p class="lead">
		XPopup переводит встроенные подписи интерфейса (кнопки действий, сообщения об ошибках)
		через систему i18n. В комплекте два языка — <code>ru</code> (по умолчанию) и <code>en</code>.
		Язык можно задать глобально или для отдельного окна, а словарь — расширить своим.
	</p>

	<div class="alert alert-info">
		<strong>Важно:</strong> встроенных словарей только два — <code>ru</code> и <code>en</code>.
		Язык интерфейса задаётся опцией <code>lang</code> (отдельное окно) или глобально через
		<code>$.xpopup.setGlobalSettings({ common: { lang: 'en' } })</code>.
		Переключатель в панели глобальных настроек сайта (иконка ⚙️) делает то же самое.
	</div>

	<div class="alert alert-secondary">
		<strong>Что переводят встроенные словари:</strong> заголовки кнопок и всплывающие подсказки
		(закрыть, назад, действия, увеличить/уменьшить, поделиться, скачать, предыдущий/следующий),
		а также текст ошибок загрузки (inline не найден, AJAX не загрузился, битый кадр галереи).
		Заголовки и контент, которые вы передаёте сами, плагин не переводит — это ответственность
		приложения.
	</div>

	<!-- ============================================================ -->
	<h2>Опция lang и быстрый пример</h2>
	<!-- ============================================================ -->

	<div class="cards">
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Перевод встроенных подписей <a class="anchor-link" href="#i18n-lang">#</a></h3>
				<p class="card-text">
					Откройте окно с <code>lang: 'ru'</code> и <code>lang: 'en'</code> и сравните
					подпись кнопки «Закрыть/Close» в подвале, а также подсказки кнопок панели действий
					изображения.
				</p>
				<div class="mb-2">
					<button type="button" class="btn btn-xs btn-primary js-i18n-open-ru">Окно с lang: ru</button>
					<button type="button" class="btn btn-xs btn-primary js-i18n-open-en">Window with lang: en</button>
					<button type="button" class="btn btn-xs btn-outline-secondary js-i18n-image-ru">Изображение (ru)</button>
					<button type="button" class="btn btn-xs btn-outline-secondary js-i18n-image-en">Image (en)</button>
				</div>
				<p class="card-text mb-0">
					Ошибки загрузки тоже локализуются:
					<button type="button" class="btn btn-xs btn-outline-danger js-i18n-error-ru">Нет контента (ru)</button>
					<button type="button" class="btn btn-xs btn-outline-danger js-i18n-error-en">Missing content (en)</button>
				</p>
			</div>
			<script>
				$(document).ready(function() {
					$(".js-i18n-open-ru").click(function() {
						$.xpopup.open({
							type: 'inline',
							lang: 'ru',
							headerCaption: 'Язык интерфейса: ru',
							content: '#i18n-content-ru',
							footerActions: [{ xtype: 'close' }],
							width: 460
						}, this);
					});

					$(".js-i18n-open-en").click(function() {
						$.xpopup.open({
							type: 'inline',
							lang: 'en',
							headerCaption: 'Interface language: en',
							content: '#i18n-content-en',
							footerActions: [{ xtype: 'close' }],
							width: 460
						}, this);
					});

					$(".js-i18n-image-ru").click(function() {
						$.xpopup.open({
							type: 'image',
							lang: 'ru',
							content: 'assets/images/example1/1.jpg',
							headerCaption: 'Подсказки на русском',
							imageShareAction: 'always',
							imageDownloadAction: 'always'
						}, this);
					});

					$(".js-i18n-image-en").click(function() {
						$.xpopup.open({
							type: 'image',
							lang: 'en',
							content: 'assets/images/example1/1.jpg',
							headerCaption: 'Tooltips in English',
							imageShareAction: 'always',
							imageDownloadAction: 'always'
						}, this);
					});

					$(".js-i18n-error-ru").click(function() {
						$.xpopup.open({
							type: 'inline',
							lang: 'ru',
							headerCaption: 'Ошибка (ru)',
							content: '#i18n-content-does-not-exist'
						}, this);
					});

					$(".js-i18n-error-en").click(function() {
						$.xpopup.open({
							type: 'inline',
							lang: 'en',
							headerCaption: 'Error (en)',
							content: '#i18n-content-does-not-exist'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Язык для отдельного окна', `
$.xpopup.open({
    type: 'inline',
    lang: 'en',                       // 'ru' (по умолчанию) или 'en'
    headerCaption: 'Interface language: en',
    content: '#i18n-content-en',
    footerActions: [{ xtype: 'close' }] // подпись кнопки станет "Close"
});

// Подсказки кнопок действий изображения тоже переводятся
$.xpopup.open({
    type: 'image',
    lang: 'en',
    content: 'photo.jpg',
    imageShareAction: 'always',       // title="Share"
    imageDownloadAction: 'always'     // title="Download"
});
					`);
					printCodeSnippet('javascript', 'Глобальный язык для всех окон', `
$.xpopup.setGlobalSettings({
    common: { lang: 'en' }
});
					`);
				</script>
			</div>
		</div>
	</div>

	<!-- ============================================================ -->
	<h2>Встроенные ключи словаря</h2>
	<!-- ============================================================ -->

	<p>
		Плагин вызывает <code>$.xpopup.t(key, args, winData)</code> со следующими ключами.
		Их можно переопределить своим словарём <code>i18n</code>.
	</p>

	<div class="table-responsive">
		<table class="table table-striped table-bordered">
			<thead class="thead-light">
				<tr>
					<th>Ключ</th>
					<th><code>ru</code></th>
					<th><code>en</code></th>
					<th>Где используется</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><code>Label__Close</code></td>
					<td>Закрыть</td>
					<td>Close</td>
					<td>Кнопка действия <code>xtype: 'close'</code> без текста, <code>title</code> и
						<code>aria-label</code> кнопки закрытия</td>
				</tr>
				<tr>
					<td><code>Label__Actions</code></td>
					<td>Действия</td>
					<td>Actions</td>
					<td>Переключатель выпадающих действий в шапке (текст, <code>title</code>, <code>aria-label</code>)</td>
				</tr>
				<tr>
					<td><code>Label__Back</code></td>
					<td>Назад</td>
					<td>Back</td>
					<td>Кнопка «Назад»: <code>title</code> и <code>aria-label</code></td>
				</tr>
				<tr>
					<td><code>Label__Download</code></td>
					<td>Скачать</td>
					<td>Download</td>
					<td><code>title</code> и <code>aria-label</code> кнопки скачивания изображения</td>
				</tr>
				<tr>
					<td><code>Label__Share</code></td>
					<td>Поделиться</td>
					<td>Share</td>
					<td><code>title</code> и <code>aria-label</code> кнопки «Поделиться»</td>
				</tr>
				<tr>
					<td><code>Label__ZoomIn</code></td>
					<td>Увеличить</td>
					<td>Zoom in</td>
					<td>Подпись кнопки-лупы (обычный масштаб)</td>
				</tr>
				<tr>
					<td><code>Label__ZoomOut</code></td>
					<td>Уменьшить</td>
					<td>Zoom out</td>
					<td>Подпись кнопки-лупы (увеличенное изображение)</td>
				</tr>
				<tr>
					<td><code>Label__Previous</code></td>
					<td>Предыдущий</td>
					<td>Prev</td>
					<td><code>aria-label</code> стрелки «Предыдущий» в галерее и цепочке окон</td>
				</tr>
				<tr>
					<td><code>Label__Next</code></td>
					<td>Следующий</td>
					<td>Next</td>
					<td><code>aria-label</code> стрелки «Следующий» в галерее и цепочке окон</td>
				</tr>
				<tr>
					<td><code>Label__Window</code></td>
					<td>Окно</td>
					<td>Window</td>
					<td>Запасное доступное имя диалога, если нет заголовка, кадра и <code>title</code> триггера</td>
				</tr>
				<tr>
					<td><code>Msg__Failed_to_load_Xurl</code></td>
					<td>Не удалось загрузить: %url</td>
					<td>Failed to load: %url</td>
					<td>Ошибка AJAX-загрузки (плейсхолдер <code>%url</code>)</td>
				</tr>
				<tr>
					<td><code>Msg__Content_not_found</code></td>
					<td>Контент не найден</td>
					<td>Content not found</td>
					<td>Inline-селектор не найден в документе</td>
				</tr>
				<tr>
					<td><code>Msg__The_image_Xurl_is_not_available</code></td>
					<td>Изображение %url не доступно</td>
					<td>The image %url is not available</td>
					<td>Error-слайд битого кадра галереи</td>
				</tr>
				<tr>
					<td><code>Msg__The_content_could_not_be_loaded</code></td>
					<td>Контент не может быть загружен</td>
					<td>The content could not be loaded</td>
					<td>Зарезервирован в словаре; текущий код использует для ошибок ключи выше</td>
				</tr>
				<tr>
					<td><code>Msg__Error</code></td>
					<td>Ошибка</td>
					<td>Error</td>
					<td>Зарезервирован в словаре; текущий код его не вызывает</td>
				</tr>
				<tr>
					<td><code>Msg__Incorrect_data_to_open_the_window</code></td>
					<td>Некорректные данные для открытия окна</td>
					<td>Incorrect data to open the window</td>
					<td>Некорректные данные/неизвестный тип окна</td>
				</tr>
			</tbody>
		</table>
	</div>

	<p class="text-muted">
		Подписи <code>Label__*</code> используются одновременно как видимый текст/подсказка
		(<code>title</code>) и как доступные имена <code>aria-label</code> для кнопок диалога
		(закрытие, «Назад», меню действий, стрелки, зум, «Поделиться», «Скачать»).
		<code>Label__Window</code> — запасное имя диалога, если у окна нет заголовка,
		заголовка кадра и <code>title</code> у триггера. Подробнее —
		<a href="<?= pageUrl('examples/accessibility') ?>">Доступность: ARIA и фокус</a>.
	</p>

	<!-- ============================================================ -->
	<h2>Функция $.xpopup.t() и плейсхолдеры</h2>
	<!-- ============================================================ -->

	<div class="cards">
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Перевод строк и подстановка аргументов <a class="anchor-link" href="#i18n-t">#</a></h3>
				<p class="card-text">
					<code>$.xpopup.t(key, args, winData)</code> берёт словарь из
					<code>winData.opts.i18n</code> (или глобальных настроек), язык — из
					<code>winData.opts.lang</code> (по умолчанию <code>'ru'</code>).
					Если передан только <code>key</code> — возвращается строка без подстановок.
					Если ключ не найден в словаре — возвращается сам ключ.
				</p>
				<p class="card-text">
					Тип подстановки определяется первым символом имени аргумента:
				</p>
				<ul>
					<li><code>!variable</code> — вставляется как есть, <strong>без экранирования</strong> (сырой HTML);</li>
					<li><code>@variable</code> — экранируется (<code>escapeHtml</code>), безопасно для вывода в HTML;</li>
					<li><code>%variable</code> — экранируется и оборачивается в <code>&lt;em&gt;...&lt;/em&gt;</code> для акцента.</li>
				</ul>
				<p class="card-text">
					Плейсхолдер в строке перевода должен совпадать с ключом аргумента вместе с префиксом
					(например, строка содержит <code>%url</code>, значит в <code>args</code> передаётся
					<code>{ '%url': url }</code>). Можно передать один и тот же текст под разными префиксами,
					чтобы получить разные варианты экранирования.
				</p>
				<div class="mb-2">
					<button type="button" class="btn btn-xs btn-primary js-i18n-custom-ru">Окно с кастомным словарём (ru)</button>
					<button type="button" class="btn btn-xs btn-primary js-i18n-custom-en">Custom dictionary window (en)</button>
				</div>
				<div class="alert alert-info mb-0">
					<strong>Результат <code>t()</code> для демо-ключа <code>Demo__Greeting</code> (ru):</strong>
					<pre class="js-i18n-t-result mb-0 mt-2" style="white-space:pre-wrap;"></pre>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					// Расширяем встроенный словарь, не теряя стандартные ключи.
					// i18n в опциях/настройках заменяет словарь целиком (shallow merge),
					// поэтому мержим глубоко с $.xpopup.defaults.i18n.
					const customI18n = $.extend(true, {}, $.xpopup.defaults.i18n, {
						ru: {
							Demo__Greeting: 'Привет, %name! Email: @email. Сырой HTML: !html'
						},
						en: {
							Demo__Greeting: 'Hello, %name! Email: @email. Raw HTML: !html'
						}
					});

					const demoArgs = {
						'%name': 'Иван <b>(%name — экранирован и в &lt;em&gt;)</b>',
						'@email': '<script>alert(1)<\/script>@mail.ru',
						'!html': '<u>подчёркнутый HTML (%html не экранируется)</u>'
					};

					function translateDemo(lang) {
						return $.xpopup.t('Demo__Greeting', demoArgs, {
							opts: { lang: lang, i18n: customI18n }
						});
					}

					function openCustomDemo(lang) {
						const greeting = translateDemo(lang);
						const html =
							'<div style="padding:15px;">' +
							'<p class="js-i18n-t-result" style="white-space:pre-wrap;">' + greeting + '</p>' +
							'<hr>' +
							'<p style="font-size:12px; color:#666; margin-bottom:0;">' +
							'В этом окне заданы <code>lang: "' + lang + '"</code> и собственный словарь ' +
							'<code>i18n</code>, расширенный через <code>$.extend(true, {}, $.xpopup.defaults.i18n, ...)</code>. ' +
							'Кнопка закрытия в подвале тоже переведена.' +
							'</p>' +
							'</div>';

						$.xpopup.open({
							type: 'inline',
							lang: lang,
							i18n: customI18n,
							headerCaption: lang === 'ru' ? 'Кастомный словарь (ru)' : 'Custom dictionary (en)',
							html: html,
							footerActions: [{ xtype: 'close' }],
							width: 520
						});
					}

					$(".js-i18n-t-result").html(translateDemo('ru'));

					$(".js-i18n-custom-ru").click(function() {
						openCustomDemo('ru');
					});
					$(".js-i18n-custom-en").click(function() {
						openCustomDemo('en');
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Свой словарь и вызов t()', `
// Словарь i18n заменяет встроенный целиком,
// поэтому расширяем его копию, а не перезаписываем.
const myI18n = $.extend(true, {}, $.xpopup.defaults.i18n, {
    ru: {
        Demo__Greeting: 'Привет, %name! Email: @email. HTML: !html'
    },
    en: {
        Demo__Greeting: 'Hello, %name! Email: @email. HTML: !html'
    }
});

// Глобально (все окна):
// $.xpopup.setGlobalSettings({ common: { lang: 'en', i18n: myI18n } });

// Для одного окна:
$.xpopup.open({
    type: 'inline',
    lang: 'en',
    i18n: myI18n,
    content: '#my-content'
});

// Перевод строки:
// winData можно получить через $.xpopup.getCurrentWindow()
const args = {
    '%name': 'Иван <b>',          // экранирован + <em>
    '@email': 'a@mail.ru',        // экранирован
    '!html': '<u>HTML</u>'        // как есть (доверенный HTML!)
};
const text = $.xpopup.t('Demo__Greeting', args, {
    opts: { lang: 'en', i18n: myI18n }
});

// Готовый пример со встроенным ключом и плейсхолдером %url:
const err = $.xpopup.t(
    'Msg__Failed_to_load_Xurl',
    { '%url': 'data/ajax.php' },
    { opts: { lang: 'en' } }
);
// → 'Failed to load: <em>data/ajax.php</em>'
					`);
				</script>
			</div>
		</div>

		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Правила и приоритеты <a class="anchor-link" href="#i18n-rules">#</a></h3>
				<ul class="mb-0">
					<li>
						<strong>Язык окна:</strong> <code>winData.opts.lang</code>, по умолчанию
						<code>'ru'</code>. Задаётся опцией <code>lang</code> при <code>open()</code> или
						глобально <code>setGlobalSettings({ common: { lang } })</code>.
					</li>
					<li>
						<strong>Словарь окна:</strong> <code>winData.opts.i18n</code>, иначе глобальный
						<code>defaults.i18n</code>.
					</li>
					<li>
						<strong>Fallback языка:</strong> если для <code>lang</code> нет словаря, берётся
						<code>i18n.ru</code>, иначе пустой объект <code>{}</code> (и тогда вернётся сам ключ).
					</li>
					<li>
						<strong>Замена словаря:</strong> <code>i18n</code> в опцияx окна и в
						<code>setGlobalSettings({ common: { i18n } })</code> заменяет словарь целиком
						(верхнеуровневый shallow-merge). Для добавления своих строк копируйте
						<code>$.xpopup.defaults.i18n</code> через <code>$.extend(true, {}, ...)</code>.
					</li>
					<li>
						<strong>Неизвестный ключ:</strong> <code>t()</code> вернёт сам ключ — это удобно для
						отладки недостающих переводов.
					</li>
					<li>
						<strong>Данные из контента и триггера:</strong> язык можно переопределить
						через <code>.b-xpopup-data-container</code> (атрибут <code>data-xpopup-lang</code>,
						см. <a href="<?= pageUrl('examples/data-container') ?>">Управление из контента</a>)
						или <code>data-xpopup-lang</code> на триггере. Словарь <code>i18n</code>
						передавайте опцией окна или глобально — в виде JSON-атрибута его хранить
						неудобно.
					</li>
				</ul>
			</div>
		</div>
	</div>

	<!-- ============================================================ -->
	<h2>Свой язык (пример добавления)</h2>
	<!-- ============================================================ -->

	<p>
		Чтобы добавить, например, немецкий язык, скопируйте встроенный словарь, добавьте секцию
		<code>de</code> и передайте словарь глобально. Для неизвестных ключей сработает fallback на
		<code>ru</code>, поэтому переводить можно постепенно.
	</p>

	<script>
		printCodeSnippet('javascript', 'Добавление нового языка без потери встроенных', `
const i18n = $.extend(true, {}, $.xpopup.defaults.i18n, {
    de: {
        Label__Close: 'Schließen',
        Label__Share: 'Teilen',
        Label__Download: 'Herunterladen',
        Label__ZoomIn: 'Vergrößern',
        Label__ZoomOut: 'Verkleinern',
        Msg__Failed_to_load_Xurl: 'Laden fehlgeschlagen: %url'
    }
});

$.xpopup.setGlobalSettings({
    common: { lang: 'de', i18n: i18n }
});
		`);
		printCodeSnippet('javascript', 'Перевод в своём коде', `
// Строка из встроенного словаря
const closeLabel = $.xpopup.t('Label__Close', null, $.xpopup.getCurrentWindow());

// Экранирование данных пользователя: используйте @ или %
const message = $.xpopup.t(
    'Msg__The_image_Xurl_is_not_available',
    { '%url': location.href },
    $.xpopup.getCurrentWindow()
);

// Сырой HTML подставляйте только для доверенных данных (!)
const custom = $.xpopup.t('Msg__Custom', { '!details': trustedHtml });
		`);
	</script>

	<!-- Скрытый контент для примеров -->
	<div id="i18n-content-ru" style="display:none;">
		<div style="padding:15px;">
			<p>Язык этого окна — <code>ru</code>. Посмотрите на кнопку в подвале: подпись
				«Закрыть» подставлена из встроенного русского словаря.</p>
			<p class="mb-0">Заголовок и этот текст переданы вами и не переводятся автоматически —
				это задача приложения.</p>
		</div>
	</div>

	<div id="i18n-content-en" style="display:none;">
		<div style="padding:15px;">
			<p>This window uses <code>lang: 'en'</code>. The footer button is rendered from the
				built-in English dictionary as “Close”.</p>
			<p class="mb-0">Your own captions and content are not translated automatically —
				that is the application's responsibility.</p>
		</div>
	</div>

</div>
<?php
$pageBody = ob_get_clean();
