<?php
$pageTitle = "XPopup / Примеры / Плагины";

ob_start();
?>
<div>
	<h1>Плагины и свой контент</h1>
	<p class="lead">
		XPopup строится на плагинной архитектуре: типы контента, управление окнами и галерея —
		это тоже плагины. Вы можете подключать собственные типы контента, добавлять методы,
		перехватывать хуки жизненного цикла и менять опции окна до его отрисовки.
	</p>

	<!-- ============================================================ -->
	<h2>Как устроена система плагинов</h2>
	<!-- ============================================================ -->

	<p>
		Плагин регистрируется методом <code>$.xpopup.registerPlugin(name, plugin)</code>.
		Имя задаёт тип плагина:
	</p>
	<ul>
		<li><code>content_type.&lt;тип&gt;</code> — источник контента для опции <code>type</code>
			(например, <code>content_type.hello</code> → <code>open({ type: 'hello' })</code>);</li>
		<li><code>custom.&lt;имя&gt;</code> или любое имя без точки — вспомогательный плагин
			(наблюдатель событий, интеграция, набор методов);</li>
		<li>служебные встроенные плагины — <code>window_ctrl</code>, <code>gallery</code>.</li>
	</ul>

	<p>
		При регистрации <code>registerPlugin()</code> автоматически добавляет плагину методы
		<code>getStorage()</code>, <code>getWindowCtrl()</code>, <code>getBoxCtrl()</code> и
		<code>getWindowData()</code> (возвращает опции текущего окна; <code>getWindowData(true)</code>
		внутри хука — опции собираемого окна). Обработчики событий вызываются с
		<code>this</code>, указывающим на сам плагин, и получают объект контекста
		<code>ctx</code>: <code>{ hook, data, options, winData, elements }</code>.
	</p>

	<div class="alert alert-info">
		<strong>Встроенные плагины:</strong>
		<ul class="mb-0 mt-1">
			<li><code>content_type.ajax</code>, <code>content_type.inline</code>,
				<code>content_type.image</code>, <code>content_type.iframe</code> — типы контента;</li>
			<li><code>custom.fotorama</code> — интеграция с галереей Fotorama;</li>
			<li><code>gallery</code> — галерея изображений (свайпы, предзагрузка, кэш);</li>
			<li><code>window_ctrl</code> — рендеринг и управление окнами (нужен для <code>open()</code>).</li>
		</ul>
	</div>

	<!-- ============================================================ -->
	<h2>Живые примеры</h2>
	<!-- ============================================================ -->

	<div class="cards">

		<!-- Пример 1: собственный тип контента -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Свой тип контента: <code>content_type.hello</code> <a class="anchor-link" href="#example-1">#</a></h3>
				<p class="card-text">
					Плагин регистрирует тип <code>hello</code>: получает строку <code>content</code>,
					имитирует асинхронную загрузку и собирает HTML через <code>renderTemplate()</code>.
					Успех и ошибка передаются через <code>successCallback</code> и <code>errorCallback</code>.
				</p>
				<div>
					<button class="btn btn-xs btn-primary js-plugin-hello">Открыть type: 'hello'</button>
					<button class="btn btn-xs btn-primary js-plugin-hello-delay">С задержкой 900 мс</button>
					<button class="btn btn-xs btn-warning js-plugin-hello-error">Показать ошибку плагина</button>
					<button class="btn btn-xs btn-secondary js-plugin-hello-update">Открыть inline → update() в hello</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					// Регистрируем тип контента. Плагин доступен как $.xpopup.pluginGet('content_type.hello').
					$.xpopup.registerPlugin('content_type.hello', {
						defaults: {
							headerCaption: 'Привет от плагина',
							width: 520,
							helloDelay: 0,
							helloMarkup:
								'<div style="padding:20px;">' +
									'<p style="font-size:16px; margin-bottom:8px;"><strong>{text}</strong></p>' +
									'<p style="color:#888; margin-bottom:0;">Заголовок окна: {caption}</p>' +
								'</div>'
						},

						// Вызывается, когда нужно получить и собрать контент окна.
						fetchAndBuildContent(successCallback, errorCallback) {
							const plugin = this;
							const winData = plugin.getStorage().getBoxNewWindow();
							const text = winData.opts.content == null ? '' : String(winData.opts.content);

							function finish() {
								winData._helloTimer = null;

								// Демонстрация ветки ошибки: content начинается с "error" или пустой.
								if (!text.trim() || text.indexOf('error') === 0) {
									const msg = text.trim()
										? text.slice(6).trim() || 'Ошибка из плагина hello'
										: 'Плагин hello: не передан content';
									winData.opts.html =
										'<div class="b-xpopup-error">' + $.xpopup.escapeHtml(msg) + '</div>';
									errorCallback(winData, msg);
									return;
								}

								const $html = $($.xpopup.getUtils().renderTemplate(winData.opts.helloMarkup, {
									text: $.xpopup.escapeHtml(text),
									caption: $.xpopup.escapeHtml(winData.opts.headerCaption || '')
								}));
								winData.opts.html = $html;
								successCallback(winData);
							}

							// Отменяем предыдущий таймер при повторной загрузке/обновлении.
							if (winData._helloTimer) {
								clearTimeout(winData._helloTimer);
								winData._helloTimer = null;
							}

							const delay = Math.max(0, Number(winData.opts.helloDelay) || 0);
							if (delay > 0) {
								winData._helloTimer = setTimeout(finish, delay);
							} else {
								finish();
							}
						},

						// Вызывается при закрытии окна или замене контента.
						disposeContent(activeWinData, elements) {
							if (activeWinData && activeWinData._helloTimer) {
								clearTimeout(activeWinData._helloTimer);
								activeWinData._helloTimer = null;
							}
							if (elements.$content) {
								elements.$content.remove();
								elements.$content = null;
							}
						}
					});

					$('.js-plugin-hello').click(function() {
						$.xpopup.open({
							type: 'hello',
							content: 'Этот текст передан в опции content и отрисован плагином.',
							headerCaption: 'Свой тип контента',
							boxAnimation: false,
							bgAnimation: false
						}, this);
					});

					$('.js-plugin-hello-delay').click(function() {
						$.xpopup.open({
							type: 'hello',
							content: 'Контент «загрузился» через 900 мс.',
							headerCaption: 'Асинхронный плагин',
							helloDelay: 900,
							preloader: true,
							loader: 'circle',
							boxAnimation: false,
							bgAnimation: false
						}, this);
					});

					$('.js-plugin-hello-error').click(function() {
						$.xpopup.open({
							type: 'hello',
							content: 'error: Сервер вернул ошибку 503',
							headerCaption: 'Ошибка плагина',
							boxAnimation: false,
							bgAnimation: false
						}, this);
					});

					$('.js-plugin-hello-update').click(function() {
						$.xpopup.open({
							id: 'plugin-hello-switch',
							type: 'inline',
							headerCaption: 'Сначала inline',
							content: '#plugin-content-inline',
							width: 520,
							boxAnimation: false,
							bgAnimation: false
						}, this);
					});

					$(document).on('click', '.js-plugin-hello-switch', function() {
						$.xpopup.update({
							type: 'hello',
							content: 'Тип изменён через update({ type: "hello", content: ... })',
							headerCaption: 'Теперь это плагин hello'
						});
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Минимальный плагин типа контента', `
$.xpopup.registerPlugin('content_type.hello', {
    defaults: {
        headerCaption: 'Привет',
        width: 520,
        helloMarkup: '<div style="padding:20px;"><strong>{text}</strong></div>'
    },

    // successCallback(winData) / errorCallback(winData, errMsg)
    fetchAndBuildContent(successCallback, errorCallback) {
        const winData = this.getStorage().getBoxNewWindow();
        const text = String(winData.opts.content || '');

        if (!text) {
            const msg = 'Пустой content';
            winData.opts.html = '<div class="b-xpopup-error">' + msg + '</div>';
            errorCallback(winData, msg);
            return;
        }

        // renderTemplate() подставляет {text} в markup
        winData.opts.html = $($.xpopup.getUtils().renderTemplate(
            winData.opts.helloMarkup,
            { text: $.xpopup.escapeHtml(text) }
        ));
        successCallback(winData);
    },

    disposeContent(activeWinData, elements) {
        // Освобождаем свои ресурсы (таймеры, запросы, DOM)
        if (elements.$content) {
            elements.$content.remove();
            elements.$content = null;
        }
    }
});

// Использование
$.xpopup.open({
    type: 'hello',
    content: 'Привет, мир!'
});
					`);
				</script>
			</div>
		</div>

		<!-- Пример 2: pluginGet / pluginInvoke / наблюдатель -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">pluginGet(), pluginInvoke() и хук жизненного цикла <a class="anchor-link" href="#example-2">#</a></h3>
				<p class="card-text">
					Наблюдатель <code>custom.observer</code> подписан на хуки <code>onWindowReady</code> и
					<code>onBoxClosed</code> (вызываются для событий <code>xpopup_window_ready</code> и
					<code>xpopup_box_closed</code>). Также у него есть собственный метод <code>ping()</code>,
					который вызывается через <code>pluginInvoke()</code>.
				</p>
				<div>
					<button class="btn btn-xs btn-primary js-plugin-observer-open">Открыть окно (сработает onWindowReady)</button>
					<button class="btn btn-xs btn-primary js-plugin-observer-ping">Вызвать pluginInvoke('custom.observer', 'ping')</button>
					<button class="btn btn-xs btn-secondary js-plugin-observer-info">Проверить pluginGet()</button>
				</div>
				<div class="alert alert-info mt-2 mb-0">
					<strong>Счётчики наблюдателя:</strong>
					onWindowReady — <span class="js-plugin-observer-ready">0</span>,
					onBoxClosed — <span class="js-plugin-observer-closed">0</span>
					<div><strong>pluginInvoke():</strong> <span class="js-plugin-observer-ping-result">—</span></div>
					<div><strong>pluginGet():</strong> <span class="js-plugin-observer-info-result">—</span></div>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					let readyCount = 0;
					let closedCount = 0;

					$.xpopup.registerPlugin('custom.observer', {
						// Хук для xpopup_window_ready (any type)
						onWindowReady() {
							readyCount++;
							$('.js-plugin-observer-ready').text(readyCount);
						},
						// Хук для xpopup_box_closed
						onBoxClosed() {
							closedCount++;
							$('.js-plugin-observer-closed').text(closedCount);
						},
						// Собственный метод плагина
						ping(message) {
							return 'pong' + (message ? ': ' + message : '');
						}
					});

					$('.js-plugin-observer-open').click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'Наблюдатель: onWindowReady',
							content: '#plugin-content-observer',
							width: 460,
							boxAnimation: false,
							bgAnimation: false
						}, this);
					});

					$('.js-plugin-observer-ping').click(function() {
						const result = $.xpopup.pluginInvoke('custom.observer', 'ping', 'из API');
						$('.js-plugin-observer-ping-result').text(
							result === null ? 'плагин или метод не найдены' : String(result)
						);
					});

					$('.js-plugin-observer-info').click(function() {
						const names = ['content_type.ajax', 'content_type.inline',
							'content_type.image', 'content_type.iframe', 'gallery',
							'window_ctrl', 'custom.observer', 'content_type.hello'];
						const found = names.map(function(name) {
							const p = $.xpopup.pluginGet(name);
							return name + ': ' + (p ? 'да' : 'нет');
						});
						$('.js-plugin-observer-info-result').text(found.join(' · '));
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Наблюдатель и вызов методов плагина', `
$.xpopup.registerPlugin('custom.observer', {
    onWindowReady() {
        console.log('Окно готово:', this.getStorage().getCurrentWindow().id);
    },
    onBoxClosed() {
        console.log('Бокс закрыт');
    },
    ping(message) {
        return 'pong: ' + message;
    }
});

// Получить плагин по имени
const observer = $.xpopup.pluginGet('custom.observer');
console.log(!!observer);

// Получить плагин типа контента
const ajaxPlugin = $.xpopup.pluginGetContentTypePlugin('ajax');

// Вызвать метод плагина (args передаются как есть)
const res = $.xpopup.pluginInvoke('custom.observer', 'ping', 'привет'); // 'pong: привет'

// Вызвать хук у всех плагинов вручную
$.xpopup.pluginInvokeAll('window_settings_alter', opts);
					`);
				</script>
			</div>
		</div>

		<!-- Пример 3: изменение опций через window_settings_alter -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Хук <code>onWindowSettingsAlter</code> — правка опций до открытия <a class="anchor-link" href="#example-3">#</a></h3>
				<p class="card-text">
					Хук <code>window_settings_alter</code> вызывается для каждого окна в конце сборки
					его итоговых опций. В обработчике <code>ctx.options</code> — изменяемый объект
					опций нового окна (также доступен через <code>this.getWindowData(true)</code>).
					Плагин ниже добавляет подвал и подзаголовок, если передан флаг <code>demoFooter: true</code>.
				</p>
				<div>
					<button class="btn btn-xs btn-primary js-plugin-settings-open">Открыть окно с demoFooter: true</button>
					<button class="btn btn-xs btn-primary js-plugin-settings-plain">Открыть обычное окно</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$.xpopup.registerPlugin('custom.demo_footer', {
						onWindowSettingsAlter(ctx) {
							const o = ctx.options;
							if (!o || !o.demoFooter) return;
							o.headerSubcaption = o.headerSubcaption || 'Подзаголовок добавлен плагином';
							if (!o.footerActions) {
								o.footerActions = [
									{
										xtype: 'close',
										text: 'Закрыть (кнопка из плагина)',
										classes: 'btn btn-secondary',
										position: 'right'
									}
								];
							}
						}
					});

					$('.js-plugin-settings-open').click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'Хук onWindowSettingsAlter',
							demoFooter: true,
							content: '#plugin-content-settings',
							width: 500,
							boxAnimation: false,
							bgAnimation: false
						}, this);
					});

					$('.js-plugin-settings-plain').click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'Без demoFooter',
							content: '#plugin-content-settings',
							width: 500,
							boxAnimation: false,
							bgAnimation: false
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Правка опций нового окна', `
$.xpopup.registerPlugin('custom.demo_footer', {
    onWindowSettingsAlter(ctx) {
        // ctx.options — опции собираемого окна (getWindowData(true) тоже работает)
        const o = ctx.options;
        if (!o || !o.demoFooter) return;

        o.headerSubcaption = 'Добавлено плагином';
        o.footerActions = [
            { xtype: 'close', text: 'Закрыть', classes: 'btn btn-secondary' }
        ];
    }
});

$.xpopup.open({
    type: 'inline',
    headerCaption: 'Заголовок',
    demoFooter: true,       // наш флаг
    content: '#my-content'
});
					`);
				</script>
			</div>
		</div>

	</div><!-- /.cards -->

	<!-- ============================================================ -->
	<h2>Хуки плагинов</h2>
	<!-- ============================================================ -->
	<p>
		Хуки — это методы плагина, которые <code>pluginInvokeAll()</code> вызывает при
		событиях XPopup: имя события <code>xpopup_&lt;имя&gt;</code> преобразуется
		в метод <code>on&lt;Имя&gt;</code> (snake_case → PascalCase). Хук получает
		<code>this</code> = плагин и явный контекст <code>ctx</code>. Для события
		<code>window_ready</code> это <code>onWindowReady(ctx)</code>, для
		<code>box_closed</code> — <code>onBoxClosed(ctx)</code> и т.д. Поля контекста:
		<code>hook</code> — имя хука, <code>data</code> — payload события,
		<code>options</code> — изменяемые опции для <code>window_settings_alter</code>
		(иначе <code>null</code>), <code>winData</code> — данные окна,
		<code>elements</code> — DOM-элементы активного бокса. Контекст передаётся в каждый
		вызов, поэтому вложенные <code>pluginInvokeAll()</code> и ошибки в одном плагине
		не влияют на остальные обработчики.
	</p>

	<div class="table-responsive">
		<table class="table table-striped table-bordered">
			<thead class="thead-light">
				<tr>
					<th>Событие / хук</th>
					<th>Метод плагина</th>
					<th>Когда вызывается</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><code>window_settings_alter</code></td>
					<td><code>onWindowSettingsAlter</code></td>
					<td>При сборке итоговых опций окна; <code>ctx.options</code> (и <code>getWindowData(true)</code>) — изменяемые опции нового окна</td>
				</tr>
				<tr>
					<td><code>xpopup_window_loading</code></td>
					<td><code>onWindowLoading</code></td>
					<td>Началась загрузка контента окна</td>
				</tr>
				<tr>
					<td><code>xpopup_window_render_content_before</code></td>
					<td><code>onWindowRenderContentBefore</code></td>
					<td>Перед фактическим рендером контента (<code>_performRender</code>)</td>
				</tr>
				<tr>
					<td><code>xpopup_window_ready</code></td>
					<td><code>onWindowReady</code></td>
					<td>Контент окна загружен и отображён</td>
				</tr>
				<tr>
					<td><code>xpopup_window_change_before</code> / <code>_after</code></td>
					<td><code>onWindowChangeBefore</code> / <code>onWindowChangeAfter</code></td>
					<td>Перед и после обновления опций или замены контента</td>
				</tr>
				<tr>
					<td><code>xpopup_window_dispose_before</code> / <code>_after</code></td>
					<td><code>onWindowDisposeBefore</code> / <code>onWindowDisposeAfter</code></td>
					<td>Перед и после уничтожения окна</td>
				</tr>
				<tr>
					<td><code>xpopup_window_new_status</code></td>
					<td><code>onWindowNewStatus</code></td>
					<td>Смена статуса окна (fetching → loading → ready / error / closed)</td>
				</tr>
				<tr>
					<td><code>xpopup_window_ajax_request_before</code></td>
					<td><code>onWindowAjaxRequestBefore</code></td>
					<td>Перед AJAX-запросом (можно изменить объект настроек <code>$.ajax</code>)</td>
				</tr>
				<tr>
					<td><code>xpopup_window_ajax_success</code></td>
					<td><code>onWindowAjaxSuccess</code></td>
					<td>После успешного AJAX-ответа (можно задать <code>ajaxResponseOptions</code>)</td>
				</tr>
				<tr>
					<td><code>xpopup_box_open_before</code> / <code>_after</code></td>
					<td><code>onBoxOpenBefore</code> / <code>onBoxOpenAfter</code></td>
					<td>Перед открытием и после открытия бокса</td>
				</tr>
				<tr>
					<td><code>xpopup_box_close_before</code>, <code>_closing</code>, <code>_close_after</code>, <code>_closed</code></td>
					<td><code>onBoxCloseBefore</code>, <code>onBoxClosing</code>, <code>onBoxCloseAfter</code>, <code>onBoxClosed</code></td>
					<td>Этапы закрытия бокса</td>
				</tr>
				<tr>
					<td><code>xpopup_popup_closed</code></td>
					<td><code>onPopupClosed</code></td>
					<td>Все боксы закрыты</td>
				</tr>
			</tbody>
		</table>
	</div>

	<div class="alert alert-warning">
		<strong>Тонкость:</strong> <code>onWindowSettingsAlter</code> вызывается напрямую через
		<code>pluginInvokeAll("window_settings_alter", opts)</code>, а не через <code>emit()</code>.
		Константа <code>EVENT_WINDOW_SETTINGS_ALTER</code> объявлена в API, но DOM-событие
		<code>xpopup_window_settings_alter</code> ядром не генерируется.
	</div>

	<!-- ============================================================ -->
	<h2>Глобальные настройки плагинов</h2>
	<!-- ============================================================ -->
	<p>
		<code>$.xpopup.setGlobalSettings(settings)</code> поверхностно объединяет настройки с
		<code>defaults</code> плагина. Ключ верхнего уровня — имя плагина (или <code>common</code>
		для общих опций). Для встроенных типов контента доступны
		<code>content_type.ajax</code>, <code>content_type.image</code>, <code>content_type.inline</code>,
		<code>content_type.iframe</code>, <code>custom.fotorama</code>, <code>gallery</code>,
		<code>window_ctrl</code>. Для своего плагина — его зарегистрированное имя.
	</p>
	<script>
		printCodeSnippet('javascript', 'Настройки конкретных плагинов', `
$.xpopup.setGlobalSettings({
    // Общие опции для всех окон
    common: {
        skin: 'default',
        boxAnimation: true
    },
    // Тип контента image: свой markup и зум
    'content_type.image': {
        imageZoomScale: 3,
        boxAnimationOpen: 'zoom-in'
    },
    // AJAX-окна: без прелоадера по умолчанию
    'content_type.ajax': {
        preloader: false
    },
    // Наш тип hello: другая задержка и оформление
    'content_type.hello': {
        helloDelay: 400
    },
    // Вспомогательный плагин
    'custom.demo_footer': {
        // свои поля defaults плагина
    }
});

// Внимание: поверхностное объединение — вложенные объекты
// (например, i18n или markup) заменяются целиком.
// Для глубокого объединения используйте $.extend(true, ...).
	`);
	</script>

	<!-- ============================================================ -->
	<h2>Шаблон markup и renderTemplate()</h2>
	<!-- ============================================================ -->
	<p>
		Плагин контента может хранить HTML-шаблон в <code>defaults.markup</code> (так делают
		<code>content_type.image</code> и <code>content_type.iframe</code>), а затем подставлять
		данные утилитой <code>xpopupUtils.renderTemplate(template, values)</code>.
		Плейсхолдеры имеют вид <code>{name}</code>, подставляемые значения нужно экранировать
		через <code>$.xpopup.escapeHtml()</code>.
	</p>
	<script>
		printCodeSnippet('javascript', 'Шаблон и подстановка значений', `
const utils = $.xpopup.getUtils();

const markup = '<div style="padding:20px;">' +
    '<h5>{title}</h5>' +
    '<p>{text}</p>' +
'</div>';

const html = utils.renderTemplate(markup, {
    title: $.xpopup.escapeHtml('Заголовок'),
    text: $.xpopup.escapeHtml('Текст с <b>тегами</b>')
});

// renderTemplate не экранирует сам — экранируйте значения заранее
	`);
	</script>

	<!-- Скрытый контент для примеров -->
	<div id="plugin-content-inline" style="display:none;">
		<div style="padding:20px;">
			<p>Это обычный inline-контент. Нажмите кнопку ниже — окно переключится
				на тип <code>hello</code> через <code>update()</code>.</p>
			<button type="button" class="btn btn-xs btn-primary js-plugin-hello-switch">
				Заменить на плагин hello
			</button>
		</div>
	</div>

	<div id="plugin-content-observer" style="display:none;">
		<div style="padding:20px;">
			<p class="mb-0">Пока это окно открыто, наблюдатель уже увеличил счётчик
				<code>onWindowReady</code>. После закрытия увеличится <code>onBoxClosed</code>.</p>
		</div>
	</div>

	<div id="plugin-content-settings" style="display:none;">
		<div style="padding:20px;">
			<p class="mb-0">Опции этого окна были изменены плагином в хуке
				<code>onWindowSettingsAlter</code> до его отрисовки.</p>
		</div>
	</div>

</div>
<?php
$pageBody = ob_get_clean();
