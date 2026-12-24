<?php
$pageTitle = "XPopup / Примеры / Действия в шапке";

ob_start();
?>
<div>
	<h1>Действия в шапке окна: action, AJAX и обновление</h1>
	<p class="lead">
		Опция <code>headerActions</code> создаёт выпадающее меню в шапке окна. Пункты меню могут быть
		обычными ссылками, выполнять JavaScript-обработчик <code>action</code>, отправлять AJAX-запросы
		и обновляться программно — через контекст обработчика или публичные методы
		<code>XPopup.updateHeaderAction()</code> / <code>XPopup.updateHeaderActions()</code>.
		Меню автоматически переворачивается вверх при нехватке места снизу, сдвигается в пределах
		экрана и ограничивает высоту с внутренней прокруткой для длинных списков.
	</p>

	<div class="cards">

		<!-- Справка по формату -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Формат пункта меню <a class="anchor-link" href="#format">#</a></h3>
				<p class="card-text">
					Каждый элемент массива <code>headerActions</code> — объект. Служебные элементы
					<code>{ type: 'separator' }</code> и <code>{ type: 'header', title: '...' }</code>
					рисуют разделитель и подпись группы. Остальные элементы — пункты-ссылки.
				</p>
				<div class="table-responsive">
					<table class="table table-sm table-bordered">
						<thead>
							<tr>
								<th>Поле</th>
								<th>Описание</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td><code>id</code></td>
								<td>Стабильный идентификатор пункта. По нему работают
									<code>updateHeaderAction(id, ...)</code> и <code>ctx.updateAction(...)</code>.
									Если не задан, используется индекс.</td>
							</tr>
							<tr>
								<td><code>title</code></td>
								<td>Текст пункта. Выводится как текст, а не HTML.</td>
							</tr>
							<tr>
								<td><code>url</code> / <code>href</code></td>
								<td>Адрес перехода для обычной ссылки. Для AJAX-пункта — URL запроса, если он не
									указан внутри <code>ajax.url</code>.</td>
							</tr>
							<tr>
								<td><code>iconClass</code> / <code>icon</code></td>
								<td>CSS-класс иконки, например <code>b-xpopup-ico b-xpopup-ico_check</code>.
									Встроенный набор иконок — на странице <a href="<?= pageUrl('examples/icons') ?>">«Система
									иконок»</a>; можно использовать и свои классы/Font Awesome.</td>
							</tr>
							<tr>
								<td><code>hint</code></td>
								<td>Подсказка (атрибут <code>title</code>) у значка справки.</td>
							</tr>
							<tr>
								<td><code>attributes</code>, <code>classes</code></td>
								<td>Дополнительные HTML-атрибуты и CSS-классы ссылки.</td>
							</tr>
							<tr>
								<td><code>disabled</code></td>
								<td><code>true</code> — пункт неактивен: получает класс <code>_disabled</code>,
									<code>aria-disabled="true"</code>, клик не запускает <code>action</code> и AJAX.</td>
							</tr>
							<tr>
								<td><code>action(ctx, event)</code></td>
								<td>Обработчик клика (аналог <code>onclick</code>). <code>this</code> — DOM-элемент
									ссылки. Возврат <code>false</code> отменяет переход и AJAX-запрос.</td>
							</tr>
							<tr>
								<td><code>ajax</code></td>
								<td><code>true</code> или объект настроек <code>$.ajax()</code>
									(<code>url</code>, <code>method</code>/<code>type</code>, <code>data</code>,
									<code>dataType</code>, <code>headers</code> и т.д.). На время запроса пункт
									получает класс <code>_loading</code> и <code>aria-busy="true"</code>, повторные
									клики блокируются.</td>
							</tr>
							<tr>
								<td><code>onSuccess</code>, <code>onError</code>, <code>onComplete</code></td>
								<td>Колбэки AJAX-запроса: <code>onSuccess(response, status, xhr, ctx)</code>,
									<code>onError(xhr, status, error, ctx)</code>,
									<code>onComplete(xhr, status, ctx)</code>.</td>
							</tr>
						</tbody>
					</table>
				</div>
				<p class="card-text">
					Обычный переход по <code>url</code> работает как у обычной ссылки. Если задан
					<code>action</code>, он вызывается первым; чтобы отменить переход (или AJAX), верните
					<code>false</code> или вызовите <code>event.preventDefault()</code>. Если у пункта есть
					<code>ajax</code> и обработчик не вернул <code>false</code>, переход по ссылке отменяется
					и отправляется запрос.
				</p>
			</div>
		</div>

		<!-- Пример 1: action и обычные ссылки -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Пример 1. Обработчик action вместо перехода <a class="anchor-link"
						href="#example-1">#</a></h3>
				<p class="card-text">
					Задача: пункт «Нажать» не переходит по ссылке, а считает клики и обновляет собственный
					заголовок через <code>ctx.updateAction()</code>. Рядом — обычная ссылка на Wikipedia,
					разделитель и недоступный пункт с <code>disabled: true</code>. Обратите внимание: после
					обновления пункта меню остаётся открытым.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-ha-1">Открыть окно с действиями</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					let ha1Clicks = 0;

					$(".b-xpopup-trigger-ha-1").click(function() {
						ha1Clicks = 0;
						XPopup.open({
							type: 'inline',
							content: '#ha-content-1',
							headerCaption: 'Действия с обработчиком',
							width: 560,
							boxAnimation: false,
							bgAnimation: false,
							headerActions: [
								{
									id: 'counter',
									title: 'Нажать (0)',
									iconClass: 'b-xpopup-ico b-xpopup-ico_star',
									url: '#counter',
									action(ctx, event) {
										ha1Clicks++;
										ctx.updateAction({
											title: 'Нажать (' + ha1Clicks + ')'
										});
										ctx.$box.find('.ha1-clicks').text(ha1Clicks);
										return false;
									}
								},
								{ type: 'separator' },
								{
									id: 'wiki',
									title: 'Перейти на Wikipedia',
									iconClass: 'b-xpopup-ico b-xpopup-ico_share',
									url: 'https://ru.wikipedia.org/'
								},
								{
									id: 'disabled',
									title: 'Недоступный пункт',
									hint: 'disabled: true',
									iconClass: 'b-xpopup-ico b-xpopup-ico_lock',
									url: '#disabled',
									disabled: true,
									action() {
										return false;
									}
								}
							]
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Действия с action и disabled', `
XPopup.open({
    type: 'inline',
    content: '#ha-content-1',
    headerCaption: 'Действия с обработчиком',
    headerActions: [
        {
            id: 'counter',
            title: 'Нажать (0)',
            iconClass: 'b-xpopup-ico b-xpopup-ico_star',
            url: '#counter',
            // this — элемент ссылки, ctx — контекст действия
            action(ctx, event) {
                clicks++;
                // Патч только этого пункта: заголовок меняется без перерисовки контента.
                // Меню остаётся открытым, фокус — на обновлённом пункте.
                ctx.updateAction({ title: 'Нажать (' + clicks + ')' });
                ctx.$box.find('.ha1-clicks').text(clicks);
                return false; // отменяем переход по href
            }
        },
        { type: 'separator' },
        {
            id: 'wiki',
            title: 'Перейти на Wikipedia',
            iconClass: 'b-xpopup-ico b-xpopup-ico_share',
            url: 'https://ru.wikipedia.org/'
        },
        {
            id: 'disabled',
            title: 'Недоступный пункт',
            hint: 'disabled: true',
            iconClass: 'b-xpopup-ico b-xpopup-ico_lock',
            url: '#disabled',
            disabled: true,
            action() { return false; } // не вызывается
        }
    ]
}, this);
					`);
				</script>
			</div>
		</div>

		<!-- Пример 2: AJAX -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Пример 2. AJAX-запрос: «Заблокировать» → «Разблокировать» <a
						class="anchor-link" href="#example-2">#</a></h3>
				<p class="card-text">
					Задача: по клику отправить POST-запрос на <code>data/header-action.php</code>, показать
					состояние загрузки и после успеха заменить пункт на противоположное действие. В примере
					есть небольшая задержка ответа (350 мс), чтобы было видно спиннер и атрибут
					<code>aria-busy="true"</code>. Повторный клик во время запроса игнорируется.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-ha-2">Открыть окно модерации</button>
				</div>
			</div>
			<script>
				function createModerationHeaderAction(blocked) {
					return {
						id: 'moderation',
						title: blocked ? 'Разблокировать' : 'Заблокировать',
						iconClass: blocked ? 'b-xpopup-ico b-xpopup-ico_unlock' : 'b-xpopup-ico b-xpopup-ico_lock',
						url: 'data/header-action.php',
						ajax: {
							method: 'POST',
							dataType: 'json',
							data: {
								user: 'demo',
								action: blocked ? 'unblock' : 'block'
							}
						},
						onSuccess(response, status, xhr, ctx) {
							// Заменяем пункт на противоположное действие.
							// Патч содержит новые title, iconClass, ajax и onSuccess.
							ctx.updateAction(createModerationHeaderAction(!!response.blocked));
							ctx.$box.find('.ha2-status').text(response.message);
						},
						onError(xhr, status, error, ctx) {
							let message = error || status || 'Ошибка запроса';
							if (xhr && xhr.responseText) {
								try {
									const data = JSON.parse(xhr.responseText);
									if (data.error) message = data.error;
								} catch (e) {}
							}
							ctx.$box.find('.ha2-status').text('Ошибка: ' + message);
						}
					};
				}

				$(document).ready(function() {
					$(".b-xpopup-trigger-ha-2").click(function() {
						XPopup.open({
							type: 'inline',
							content: '#ha-content-2',
							headerCaption: 'Модерация пользователя',
							width: 540,
							boxAnimation: false,
							bgAnimation: false,
							headerActions: [
								createModerationHeaderAction(false),
								{ type: 'separator' },
								{
									id: 'profile',
									title: 'Открыть профиль',
									iconClass: 'b-xpopup-ico b-xpopup-ico_user',
									url: 'https://example.com/'
								}
							]
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'AJAX-пункт с переключением состояния', `
function createModerationHeaderAction(blocked) {
    return {
        id: 'moderation',
        title: blocked ? 'Разблокировать' : 'Заблокировать',
        iconClass: blocked ? 'b-xpopup-ico b-xpopup-ico_unlock' : 'b-xpopup-ico b-xpopup-ico_lock',
        url: 'data/header-action.php',
        ajax: {
            method: 'POST',
            dataType: 'json',
            data: {
                user: 'demo',
                action: blocked ? 'unblock' : 'block'
            }
        },
        onSuccess(response, status, xhr, ctx) {
            // Новый объект пункта полностью заменяет старый (title, iconClass, ajax, onSuccess).
            ctx.updateAction(createModerationHeaderAction(!!response.blocked));
            ctx.$box.find('.ha2-status').text(response.message);
        },
        onError(xhr, status, error, ctx) {
            let message = error || status || 'Ошибка запроса';
            if (xhr && xhr.responseText) {
                try {
                    const data = JSON.parse(xhr.responseText);
                    if (data.error) message = data.error;
                } catch (e) {}
            }
            ctx.$box.find('.ha2-status').text('Ошибка: ' + message);
        }
    };
}

XPopup.open({
    type: 'inline',
    content: '#ha-content-2',
    headerCaption: 'Модерация пользователя',
    headerActions: [
        createModerationHeaderAction(false),
        { type: 'separator' },
        { id: 'profile', title: 'Открыть профиль', url: 'https://example.com/' }
    ]
}, this);
					`);
				</script>
			</div>
		</div>

		<!-- Пример 3: программное обновление и ошибка AJAX -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Пример 3. Программное обновление пунктов и обработка ошибок <a
						class="anchor-link" href="#example-3">#</a></h3>
				<p class="card-text">
					Кнопки внутри окна меняют меню шапки публичными методами:
					<code>updateHeaderActions()</code> заменяет весь массив, а
					<code>updateHeaderAction(idOrIndex, patch)</code> обновляет один пункт. Пункт «Запросить
					сервер» намеренно обращается к эндпоинту с <code>action=fail</code> (HTTP 503), чтобы
					показать <code>onError</code> и обновление текста пункта на «Повторить запрос».
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-ha-3">Открыть окно управления</button>
				</div>
			</div>
			<script>
				function createRetryHeaderAction() {
					return {
						id: 'retry',
						title: 'Запросить сервер',
						iconClass: 'b-xpopup-ico b-xpopup-ico_refresh',
						url: 'data/header-action.php',
						ajax: {
							method: 'POST',
							dataType: 'json',
							data: {
								action: 'fail'
							}
						},
						onError(xhr, status, error, ctx) {
							let message = error || status || 'Ошибка запроса';
							if (xhr && xhr.responseText) {
								try {
									const data = JSON.parse(xhr.responseText);
									if (data.error) message = data.error;
								} catch (e) {}
							}
							ctx.updateAction({
								title: 'Повторить запрос',
								iconClass: 'b-xpopup-ico b-xpopup-ico_refresh'
							});
							ctx.$box.find('.ha3-status').text('Ошибка 503: ' + message);
						}
					};
				}

				function createExtraHeaderAction() {
					return {
						id: 'extra',
						title: 'Добавленный пункт',
						iconClass: 'b-xpopup-ico b-xpopup-ico_plus',
						url: '#extra',
						action(ctx) {
							ctx.$box.find('.ha3-status').text('Нажат добавленный пункт');
							return false;
						}
					};
				}

				$(document).ready(function() {
					$(".b-xpopup-trigger-ha-3").click(function() {
						XPopup.open({
							type: 'inline',
							content: '#ha-content-3',
							headerCaption: 'Программное управление меню',
							width: 580,
							boxAnimation: false,
							bgAnimation: false,
							headerActions: [createRetryHeaderAction()]
						}, this);
					});

					$(document).on('click', '.js-ha3-add', function() {
						const $status = $(this).closest('.b-xpopup__box').find('.ha3-status');
						const win = XPopup.getCurrentWindow();
						const actions = win && Array.isArray(win.opts.headerActions)
							? win.opts.headerActions.slice()
							: [];
						if (!actions.some(function(item) { return item.id === 'extra'; })) {
							actions.push(createExtraHeaderAction());
						}
						XPopup.updateHeaderActions(actions);
						$status.text('Добавлен пункт «extra» через updateHeaderActions()');
					});

					$(document).on('click', '.js-ha3-rename', function() {
						const $status = $(this).closest('.b-xpopup__box').find('.ha3-status');
						const updated = XPopup.updateHeaderAction('retry', function(item) {
							return {
								title: item.title + ' (проверено)',
								iconClass: 'b-xpopup-ico b-xpopup-ico_check'
							};
						});
						$status.text(updated
							? 'Пункт «retry» переименован через updateHeaderAction(id, function)'
							: 'Пункт «retry» не найден');
					});

					$(document).on('click', '.js-ha3-remove', function() {
						const $status = $(this).closest('.b-xpopup__box').find('.ha3-status');
						const updated = XPopup.updateHeaderAction('extra', function() {
							return null; // вернуть null — удалить пункт
						});
						$status.text(updated
							? 'Пункт «extra» удалён (патч вернул null)'
							: 'Пункта «extra» уже нет');
					});

					$(document).on('click', '.js-ha3-hide', function() {
						const $status = $(this).closest('.b-xpopup__box').find('.ha3-status');
						XPopup.updateHeaderActions(null);
						$status.text('Меню скрыто: updateHeaderActions(null)');
					});

					$(document).on('click', '.js-ha3-show', function() {
						const $status = $(this).closest('.b-xpopup__box').find('.ha3-status');
						XPopup.updateHeaderActions([
							createRetryHeaderAction(),
							createExtraHeaderAction()
						]);
						$status.text('Меню восстановлено: updateHeaderActions([...])');
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Публичные методы обновления пунктов', `
// 1. Заменить весь массив действий (null или [] — убрать меню)
XPopup.updateHeaderActions([
    { id: 'retry', title: 'Запросить сервер', url: 'data/header-action.php', ajax: true },
    { id: 'extra', title: 'Добавленный пункт', url: '#extra' }
]);

// 2. Обновить один пункт по id (или индексу в массиве).
//    Патч-объект объединяется с текущим пунктом.
XPopup.updateHeaderAction('retry', {
    title: 'Повторить запрос',
    iconClass: 'b-xpopup-ico b-xpopup-ico_refresh'
});

// 3. Патч-функция получает копию текущего пункта и его индекс.
//    Возврат null удаляет пункт.
XPopup.updateHeaderAction('extra', function(item, index) {
    return { title: item.title + ' (' + index + ')' };
});
XPopup.updateHeaderAction('extra', function() { return null; });

// 4. Обновить меню фонового окна по его id
XPopup.updateHeaderActions(newActions, 'window-id');

// 5. Из обработчика пункта доступны ctx.updateAction(patch) и ctx.updateActions(array)
action(ctx, event) {
    ctx.updateAction({ title: 'Готово' });
    ctx.updateActions([...]);
    return false;
}
					`);
					printCodeSnippet('javascript', 'Контекст ctx в action и AJAX-колбэках', `
ctx.action        // исходный объект пункта
ctx.actionId      // action.id (если задан)
ctx.actionIndex   // индекс пункта в массиве headerActions
ctx.windowId      // id окна
ctx.winData       // данные окна
ctx.$link         // jQuery-ссылка пункта
ctx.$item         // jQuery-li пункта
ctx.$menu         // jQuery-контейнер выпадающего меню (внутри ul.b-xpopup__header-actions-list)
ctx.$box          // jQuery-бокс окна
ctx.event         // событие click (в action)
ctx.request       // jqXHR запроса (в AJAX-колбэках)
ctx.updateAction(patch)   // обновить текущий пункт
ctx.updateActions(array)  // заменить все действия
ctx.setBusy(bool)         // вручную включить/выключить состояние загрузки
ctx.closeMenu()           // закрыть выпадающее меню
					`);
				</script>
			</div>
		</div>

		<!-- Пример 4: большое меню документа -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Пример 4. Большое меню документа: группы и прокрутка <a class="anchor-link"
						href="#example-4">#</a></h3>
				<p class="card-text">
					Задача: меню из 16 пунктов, сгруппированных как в редакторе документа. Заголовки групп
					(<code>type: 'header'</code>) и разделители (<code>type: 'separator'</code>) помогают
					ориентироваться. Длинное меню автоматически ограничивает высоту и прокручивается, не
					выходит за экран и переворачивается вверх, если снизу не хватает места. Проверьте на
					невысоком окне браузера.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-ha-4">Открыть документ</button>
				</div>
			</div>
			<script>
				function createDocumentActions() {
					const make = (id, title, iconClass) => ({
						id,
						title,
						iconClass,
						url: '#',
						action(ctx) {
							ctx.$box.find('.ha4-status').text(title);
							ctx.closeMenu();
							return false;
						}
					});

					return [
						{ type: 'header', title: 'Файл' },
						make('new', 'Создать документ', 'b-xpopup-ico b-xpopup-ico_plus'),
						make('open', 'Открыть…', 'b-xpopup-ico b-xpopup-ico_folder'),
						make('save', 'Сохранить', 'b-xpopup-ico b-xpopup-ico_download'),
						make('save-as', 'Сохранить как…', 'b-xpopup-ico b-xpopup-ico_copy'),
						{ type: 'separator' },
						{ type: 'header', title: 'Правка' },
						make('undo', 'Отменить', 'b-xpopup-ico b-xpopup-ico_arrow-left'),
						make('redo', 'Повторить', 'b-xpopup-ico b-xpopup-ico_refresh'),
						make('cut', 'Вырезать', 'b-xpopup-ico b-xpopup-ico_edit'),
						make('copy', 'Копировать', 'b-xpopup-ico b-xpopup-ico_copy'),
						make('paste', 'Вставить', 'b-xpopup-ico b-xpopup-ico_file'),
						{ type: 'separator' },
						{ type: 'header', title: 'Вид' },
						make('normal', 'Обычный режим', 'b-xpopup-ico b-xpopup-ico_file'),
						make('wide', 'Широкий экран', 'b-xpopup-ico b-xpopup-ico_eye'),
						make('full', 'Полноэкранный режим', 'b-xpopup-ico b-xpopup-ico_eye'),
						{ type: 'separator' },
						{ type: 'header', title: 'Экспорт' },
						make('pdf', 'В PDF', 'b-xpopup-ico b-xpopup-ico_file'),
						make('docx', 'В DOCX', 'b-xpopup-ico b-xpopup-ico_file'),
						make('html', 'В HTML', 'b-xpopup-ico b-xpopup-ico_link'),
						make('print', 'Отправить на печать', 'b-xpopup-ico b-xpopup-ico_file')
					];
				}

				$(document).ready(function() {
					$('.b-xpopup-trigger-ha-4').click(function() {
						XPopup.open({
							type: 'inline',
							content: '#ha-content-4',
							headerCaption: 'Документ «Квартальный отчёт»',
							width: 640,
							boxAnimation: false,
							bgAnimation: false,
							headerActions: createDocumentActions()
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Большое меню с группами и разделителями', `
function createDocumentActions() {
    const make = (id, title, iconClass) => ({
        id,
        title,
        iconClass,
        url: '#',
        action(ctx) {
            ctx.$box.find('.ha4-status').text(title);
            ctx.closeMenu();
            return false;
        }
    });

    return [
        { type: 'header', title: 'Файл' },
        make('new', 'Создать документ', 'b-xpopup-ico b-xpopup-ico_plus'),
        make('open', 'Открыть…', 'b-xpopup-ico b-xpopup-ico_folder'),
        make('save', 'Сохранить', 'b-xpopup-ico b-xpopup-ico_download'),
        make('save-as', 'Сохранить как…', 'b-xpopup-ico b-xpopup-ico_copy'),
        { type: 'separator' },
        { type: 'header', title: 'Правка' },
        make('undo', 'Отменить', 'b-xpopup-ico b-xpopup-ico_arrow-left'),
        make('redo', 'Повторить', 'b-xpopup-ico b-xpopup-ico_refresh'),
        make('cut', 'Вырезать', 'b-xpopup-ico b-xpopup-ico_edit'),
        make('copy', 'Копировать', 'b-xpopup-ico b-xpopup-ico_copy'),
        make('paste', 'Вставить', 'b-xpopup-ico b-xpopup-ico_file'),
        { type: 'separator' },
        { type: 'header', title: 'Вид' },
        make('normal', 'Обычный режим', 'b-xpopup-ico b-xpopup-ico_file'),
        make('wide', 'Широкий экран', 'b-xpopup-ico b-xpopup-ico_eye'),
        make('full', 'Полноэкранный режим', 'b-xpopup-ico b-xpopup-ico_eye'),
        { type: 'separator' },
        { type: 'header', title: 'Экспорт' },
        make('pdf', 'В PDF', 'b-xpopup-ico b-xpopup-ico_file'),
        make('docx', 'В DOCX', 'b-xpopup-ico b-xpopup-ico_file'),
        make('html', 'В HTML', 'b-xpopup-ico b-xpopup-ico_link'),
        make('print', 'Отправить на печать', 'b-xpopup-ico b-xpopup-ico_file')
    ];
}

XPopup.open({
    type: 'inline',
    content: '#ha-content-4',
    headerCaption: 'Документ «Квартальный отчёт»',
    headerActions: createDocumentActions()
}, this);
					`);
				</script>
			</div>
		</div>

		<!-- Пример 5: длинные подписи и профиль -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Пример 5. Меню профиля: длинные подписи, подсказки и disabled <a
						class="anchor-link" href="#example-5">#</a></h3>
				<p class="card-text">
					Задача: длинные названия пунктов и пояснения не должны ломать меню или выталкивать его
					за пределы экрана. Подписи переносятся по строкам, ширина ограничена (до 360px и не шире
					viewport), а меню сдвигается по горизонтали. Недоступный пункт с <code>disabled: true</code>
					не реагирует на клики и показывает подсказку.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-ha-5">Открыть профиль</button>
				</div>
			</div>
			<script>
				function createProfileActions() {
					const make = (id, title, iconClass) => ({
						id,
						title,
						iconClass,
						url: '#',
						action(ctx) {
							ctx.$box.find('.ha5-status').text(title);
							ctx.closeMenu();
							return false;
						}
					});

					return [
						{ type: 'header', title: 'Аккаунт' },
						make('profile', 'Открыть публичный профиль и портфолио', 'b-xpopup-ico b-xpopup-ico_user'),
						{
							id: 'notify',
							title: 'Настроить уведомления и способы связи',
							hint: 'Email, push-уведомления и SMS',
							iconClass: 'b-xpopup-ico b-xpopup-ico_bell',
							url: '#',
							action(ctx) {
								ctx.$box.find('.ha5-status').text('Настройка уведомлений');
								ctx.closeMenu();
								return false;
							}
						},
						make('archive', 'Скачать архив персональных данных', 'b-xpopup-ico b-xpopup-ico_download'),
						{ type: 'separator' },
						{ type: 'header', title: 'Безопасность' },
						make('password', 'Сменить пароль и завершить активные сеансы на других устройствах', 'b-xpopup-ico b-xpopup-ico_lock'),
						{
							id: '2fa',
							title: 'Двухфакторная аутентификация недоступна в демо-режиме',
							hint: 'disabled: true',
							iconClass: 'b-xpopup-ico b-xpopup-ico_lock',
							url: '#',
							disabled: true,
							action() {
								return false;
							}
						},
						{ type: 'separator' },
						make('logout', 'Выйти из аккаунта на всех устройствах', 'b-xpopup-ico b-xpopup-ico_arrow-right')
					];
				}

				$(document).ready(function() {
					$('.b-xpopup-trigger-ha-5').click(function() {
						XPopup.open({
							type: 'inline',
							content: '#ha-content-5',
							headerCaption: 'Профиль пользователя',
							width: 540,
							boxAnimation: false,
							bgAnimation: false,
							headerActions: createProfileActions()
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Длинные пункты и disabled', `
const actions = [
    { type: 'header', title: 'Аккаунт' },
    {
        id: 'profile',
        title: 'Открыть публичный профиль и портфолио',
        iconClass: 'b-xpopup-ico b-xpopup-ico_user',
        url: '#',
        action(ctx) {
            ctx.closeMenu();
            return false;
        }
    },
    {
        id: 'notify',
        title: 'Настроить уведомления и способы связи',
        hint: 'Email, push-уведомления и SMS',
        iconClass: 'b-xpopup-ico b-xpopup-ico_bell',
        url: '#',
        action(ctx) { return false; }
    },
    { type: 'separator' },
    {
        id: '2fa',
        title: 'Двухфакторная аутентификация недоступна в демо-режиме',
        hint: 'disabled: true',
        iconClass: 'b-xpopup-ico b-xpopup-ico_lock',
        url: '#',
        disabled: true
    }
];

XPopup.open({
    type: 'inline',
    content: '#ha-content-5',
    headerCaption: 'Профиль пользователя',
    headerActions: actions
}, this);
					`);
				</script>
			</div>
		</div>

		<!-- Пример 6: длинный список выбора -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Пример 6. Длинный список выбора: 22 города <a class="anchor-link"
						href="#example-6">#</a></h3>
				<p class="card-text">
					Задача: часто выбирать значение из длинного списка. Пункты строятся из массива, а
					выбранный город отмечается галочкой. После выбора обновляются подпись в окне и иконка
					пункта через <code>ctx.updateAction()</code> (и сбрасывается галочка у предыдущего
					пункта). Список из 22 пунктов автоматически получает ограничение высоты и внутреннюю
					прокрутку.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-ha-6">Выбрать город</button>
				</div>
			</div>
			<script>
				const ha6City = (id, title) => ({ id, title });
				const ha6Cities = [
					ha6City('moscow', 'Москва'),
					ha6City('spb', 'Санкт-Петербург'),
					ha6City('novosibirsk', 'Новосибирск'),
					ha6City('ekaterinburg', 'Екатеринбург'),
					ha6City('kazan', 'Казань'),
					ha6City('nnovgorod', 'Нижний Новгород'),
					ha6City('chelyabinsk', 'Челябинск'),
					ha6City('samara', 'Самара'),
					ha6City('omsk', 'Омск'),
					ha6City('rostov', 'Ростов-на-Дону'),
					ha6City('ufa', 'Уфа'),
					ha6City('krasnoyarsk', 'Красноярск'),
					ha6City('voronezh', 'Воронеж'),
					ha6City('perm', 'Пермь'),
					ha6City('volgograd', 'Волгоград'),
					ha6City('krasnodar', 'Краснодар'),
					ha6City('saratov', 'Саратов'),
					ha6City('tyumen', 'Тюмень'),
					ha6City('tolyatti', 'Тольятти'),
					ha6City('izhevsk', 'Ижевск'),
					ha6City('barnaul', 'Барнаул'),
					ha6City('ulyanovsk', 'Ульяновск')
				];
				let ha6Selected = 'moscow';

				function createCityActions() {
					return ha6Cities.map(function(city) {
						const selected = city.id === ha6Selected;
						return {
							id: city.id,
							title: city.title,
							iconClass: selected ? 'b-xpopup-ico b-xpopup-ico_check' : 'b-xpopup-ico b-xpopup-ico_circle',
							url: '#',
							action(ctx) {
								const previous = ha6Selected;
								ha6Selected = city.id;
								ctx.$box.find('.ha6-current').text(city.title);
								ctx.closeMenu();
								if (previous && previous !== city.id) {
									XPopup.updateHeaderAction(previous, {
										iconClass: 'b-xpopup-ico b-xpopup-ico_circle'
									});
								}
								ctx.updateAction({ iconClass: 'b-xpopup-ico b-xpopup-ico_check' });
								return false;
							}
						};
					});
				}

				$(document).ready(function() {
					$('.b-xpopup-trigger-ha-6').click(function() {
						XPopup.open({
							type: 'inline',
							content: '#ha-content-6',
							headerCaption: 'Выбор города доставки',
							width: 500,
							boxAnimation: false,
							bgAnimation: false,
							headerActions: createCityActions()
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Длинный список выбора', `
const cities = [
    { id: 'moscow', title: 'Москва' },
    { id: 'spb', title: 'Санкт-Петербург' },
    // ... всего 22 города
];
let selected = 'moscow';

function createCityActions() {
    return cities.map(function(city) {
        return {
            id: city.id,
            title: city.title,
            iconClass: city.id === selected
                ? 'b-xpopup-ico b-xpopup-ico_check'
                : 'b-xpopup-ico b-xpopup-ico_circle',
            url: '#',
            action(ctx) {
                const previous = selected;
                selected = city.id;
                ctx.$box.find('.ha6-current').text(city.title);
                ctx.closeMenu();
                if (previous && previous !== city.id) {
                    XPopup.updateHeaderAction(previous, {
                        iconClass: 'b-xpopup-ico b-xpopup-ico_circle'
                    });
                }
                ctx.updateAction({ iconClass: 'b-xpopup-ico b-xpopup-ico_check' });
                return false;
            }
        };
    });
}

XPopup.open({
    type: 'inline',
    content: '#ha-content-6',
    headerCaption: 'Выбор города доставки',
    headerActions: createCityActions()
}, this);
					`);
				</script>
			</div>
		</div>

		<!-- Пример 7: меню статусов задачи -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Пример 7. Меню статусов задачи: переключение из шапки <a
						class="anchor-link" href="#example-7">#</a></h3>
				<p class="card-text">
					Задача: меню в шапке работает как компактный переключатель состояния. Текущие статус и
					приоритет отмечены галочкой; выбор обновляет текст в окне и иконку пункта через
					<code>ctx.updateAction()</code>. Меню при этом остаётся открытым, чтобы можно было сразу
					поменять и статус, и приоритет.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-ha-7">Открыть задачу</button>
				</div>
			</div>
			<script>
				const ha7Statuses = [
					{ id: 'status-todo', value: 'todo', title: 'В работу', iconClass: 'b-xpopup-ico b-xpopup-ico_circle' },
					{ id: 'status-progress', value: 'progress', title: 'Выполняется', iconClass: 'b-xpopup-ico b-xpopup-ico_circle' },
					{ id: 'status-review', value: 'review', title: 'На проверке', iconClass: 'b-xpopup-ico b-xpopup-ico_circle' },
					{ id: 'status-done', value: 'done', title: 'Выполнено', iconClass: 'b-xpopup-ico b-xpopup-ico_circle' }
				];
				const ha7Priorities = [
					{ id: 'priority-low', value: 'low', title: 'Низкий', iconClass: 'b-xpopup-ico b-xpopup-ico_circle' },
					{ id: 'priority-normal', value: 'normal', title: 'Обычный', iconClass: 'b-xpopup-ico b-xpopup-ico_circle' },
					{ id: 'priority-high', value: 'high', title: 'Высокий', iconClass: 'b-xpopup-ico b-xpopup-ico_circle' }
				];
				let ha7Status = 'progress';
				let ha7Priority = 'normal';

				function createTaskActions() {
					const make = (item, selected, kind) => ({
						id: item.id,
						title: item.title,
						iconClass: selected ? 'b-xpopup-ico b-xpopup-ico_check' : item.iconClass,
						url: '#',
						action(ctx) {
							if (!selected) {
								const list = kind === 'status' ? ha7Statuses : ha7Priorities;
								const currentValue = kind === 'status' ? ha7Status : ha7Priority;
								const previous = list.find(function(entry) {
									return entry.value === currentValue;
								});
								if (kind === 'status') {
									ha7Status = item.value;
								} else {
									ha7Priority = item.value;
								}
								ctx.$box
									.find(kind === 'status' ? '.ha7-status' : '.ha7-priority')
									.text(item.title);
								if (previous && previous.id !== item.id) {
									XPopup.updateHeaderAction(previous.id, {
										iconClass: previous.iconClass
									});
								}
								ctx.updateAction({ iconClass: 'b-xpopup-ico b-xpopup-ico_check' });
							}
							return false;
						}
					});

					return [
						{ type: 'header', title: 'Статус' },
						...ha7Statuses.map(function(item) {
							return make(item, item.value === ha7Status, 'status');
						}),
						{ type: 'separator' },
						{ type: 'header', title: 'Приоритет' },
						...ha7Priorities.map(function(item) {
							return make(item, item.value === ha7Priority, 'priority');
						})
					];
				}

				$(document).ready(function() {
					$('.b-xpopup-trigger-ha-7').click(function() {
						XPopup.open({
							type: 'inline',
							content: '#ha-content-7',
							headerCaption: 'Задача №142 «Подготовить релиз 2.4»',
							width: 540,
							boxAnimation: false,
							bgAnimation: false,
							headerActions: createTaskActions()
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Переключение статуса и приоритета', `
const statuses = [
    { id: 'status-todo', value: 'todo', title: 'В работу', iconClass: 'b-xpopup-ico b-xpopup-ico_circle' },
    { id: 'status-progress', value: 'progress', title: 'Выполняется', iconClass: 'b-xpopup-ico b-xpopup-ico_circle' },
    { id: 'status-done', value: 'done', title: 'Выполнено', iconClass: 'b-xpopup-ico b-xpopup-ico_circle' }
];
let currentStatus = 'progress';

function createTaskActions() {
    return [
        { type: 'header', title: 'Статус' },
        ...statuses.map(function(item) {
            const selected = item.value === currentStatus;
            return {
                id: item.id,
                title: item.title,
                iconClass: selected ? 'b-xpopup-ico b-xpopup-ico_check' : item.iconClass,
                url: '#',
                action(ctx) {
                    if (!selected) {
                        const previous = statuses.find(function(entry) {
                            return entry.value === currentStatus;
                        });
                        currentStatus = item.value;
                        ctx.$box.find('.ha7-status').text(item.title);
                        if (previous && previous.id !== item.id) {
                            XPopup.updateHeaderAction(previous.id, {
                                iconClass: previous.iconClass
                            });
                        }
                        // Меню остаётся открытым, фокус — на обновлённом пункте
                        ctx.updateAction({ iconClass: 'b-xpopup-ico b-xpopup-ico_check' });
                    }
                    return false;
                }
            };
        })
    ];
}
					`);
				</script>
			</div>
		</div>

		<!-- API-справка -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Как это работает под капотом <a class="anchor-link" href="#how-it-works">#</a></h3>
				<ul>
					<li>Меню рендерится в шапке окна и обновляется через существующий механизм
						<code>update()</code> без перерисовки контента: введённые в формы данные и состояние
						DOM сохраняются.</li>
					<li>Если меню было открыто перед обновлением, оно остаётся открытым, а фокус
						возвращается на тот же пункт (по <code>id</code> или индексу).</li>
					<li>Во время AJAX-запроса пункт нельзя запустить повторно; после завершения (успех или
						ошибка) класс <code>_loading</code> и <code>aria-busy</code> снимаются.</li>
					<li>Пункты с <code>action</code> или <code>ajax</code> получают <code>role="button"</code>;
						переключатель меню и пункты доступны с клавиатуры (Enter/Space), меню закрывается
						кликом вне него, но клики внутри меню окно не закрывают.</li>
					<li>Меню само позиционируется в пределах экрана: при нехватке места снизу
						переворачивается вверх, по горизонтали сдвигается с отступом 8px от краёв viewport,
						по ширине ограничивается 360px (и шириной экрана), а при нехватке высоты список
						получает <code>max-height</code> и внутреннюю прокрутку. Стрелка остаётся напротив
						переключателя и не выходит за края меню. Позиция пересчитывается при открытии,
						изменении размеров окна, прокрутке и <code>update()</code> с открытым меню.</li>
					<li>Пока меню открыто, контейнеру окна снимается <code>overflow: hidden</code> (класс
						<code>b-xpopup_has-header-actions-open</code>), поэтому меню не обрезается по нижней
						или боковой границе окна, а остаётся в пределах экрана.</li>
					<li>Внешний блок <code>.b-xpopup__header-actions-items</code> держит фон, тень и стрелку,
						а внутренний <code>ul.b-xpopup__header-actions-list</code> прокручивается — так
						<code>overflow</code> не обрезает стрелку. Поэтому <code>ctx.$menu</code> указывает на
						внешний контейнер меню.</li>
					<li>Если хотя бы у одного пункта меню есть иконка, колонка иконки резервируется у всех
						пунктов (список получает класс <code>_has-icons</code>): пункты без иконки остаются
						с пустым слотом, и их подписи выравниваются по тексту пунктов с иконками, а не
						съезжают «лесенкой».</li>
					<li>Для <code>data-xpopup-header-actions</code> и <code>headerActionsSelector</code>
						поддерживаются те же поля (без функций, так как это JSON/HTML-атрибуты).</li>
				</ul>
				<p class="card-text">
					См. также <a href="<?= pageUrl('examples/headers-footers-actions') ?>">шапки, подвалы и
					действия</a>, <a href="<?= pageUrl('examples/api') ?>">API справочник</a> и
					<a href="<?= pageUrl('examples/data-container') ?>">управление из контента</a>.
				</p>
			</div>
		</div>

		<!-- Скрытый контент примеров -->
		<div id="ha-content-1" style="display:none;">
			<div>
				<p>
					Откройте меню действий в правом верхнем углу и нажмите «Нажать (0)» несколько раз.
					Заголовок пункта обновляется через <code>ctx.updateAction()</code>, а счётчик в этом
					тексте — через <code>ctx.$box</code>: контент окна при этом не перерисовывается.
				</p>
				<p>Нажатий: <strong class="ha1-clicks">0</strong></p>
				<p>
					Пункт «Недоступный пункт» имеет <code>disabled: true</code> и не реагирует на клики.
				</p>
			</div>
		</div>
		<div id="ha-content-2" style="display:none;">
			<div>
				<p>
					Это окно демонстрирует AJAX-действие в шапке. Нажмите на меню (⋮) и выберите
					«Заблокировать»: пункт отправит POST-запрос на <code>data/header-action.php</code>,
					покажет спиннер и после ответа превратится в «Разблокировать».
				</p>
				<p>Статус модерации: <strong class="ha2-status">Пользователь demo активен</strong></p>
				<p class="text-muted">
					Повторный клик во время запроса игнорируется, а меню остаётся открытым после обновления
					пункта.
				</p>
			</div>
		</div>
		<div id="ha-content-3" style="display:none;">
			<div>
				<p>
					Меняйте меню шапки кнопками ниже. Пункт «Запросить сервер» при нажатии выполняет
					AJAX-запрос к эндпоинту, который отвечает ошибкой 503, — сработает <code>onError</code>,
					и пункт станет «Повторить запрос».
				</p>
				<div class="mb-2">
					<button type="button" class="btn btn-xs btn-outline-primary js-ha3-add">Добавить пункт</button>
					<button type="button" class="btn btn-xs btn-outline-primary js-ha3-rename">Переименовать по id</button>
					<button type="button" class="btn btn-xs btn-outline-primary js-ha3-remove">Удалить по id</button>
					<button type="button" class="btn btn-xs btn-outline-secondary js-ha3-hide">Скрыть меню</button>
					<button type="button" class="btn btn-xs btn-outline-secondary js-ha3-show">Показать меню</button>
				</div>
				<p>Статус: <strong class="ha3-status">меню содержит один пункт</strong></p>
			</div>
		</div>
		<div id="ha-content-4" style="display:none;">
			<div>
				<p>
					Это демонстрационный документ. Откройте меню (⋮) в шапке: 16 пунктов разбиты на группы
					«Файл», «Правка», «Вид» и «Экспорт».
				</p>
				<p>Последнее действие: <strong class="ha4-status">не выбрано</strong></p>
				<p class="text-muted">
					На невысоком экране список прокручивается внутри меню, а стрелка остаётся у
					переключателя.
				</p>
			</div>
		</div>
		<div id="ha-content-5" style="display:none;">
			<div>
				<p>
					Настройки профиля пользователя <strong>demo</strong>. Откройте меню действий в шапке:
					длинные подписи переносятся на несколько строк, а пункт «Двухфакторная
					аутентификация…» недоступен.
				</p>
				<p>Последнее действие: <strong class="ha5-status">не выбрано</strong></p>
				<p class="text-muted">
					Сузьте окно браузера до 360px: меню сдвигается по горизонтали и не выходит за
					левый или правый край экрана.
				</p>
			</div>
		</div>
		<div id="ha-content-6" style="display:none;">
			<div>
				<p>
					Выберите город доставки. Сейчас выбран: <strong class="ha6-current">Москва</strong>.
				</p>
				<p>
					В меню шапки 22 пункта — длинный список автоматически ограничивается по высоте и
					прокручивается внутри меню.
				</p>
			</div>
		</div>
		<div id="ha-content-7" style="display:none;">
			<div>
				<p>
					Задача №142 «Подготовить релиз 2.4». Меняйте статус и приоритет через меню в шапке —
					оно остаётся открытым, а выбранные пункты отмечаются галочкой.
				</p>
				<p>
					Статус: <strong class="ha7-status">Выполняется</strong><br>
					Приоритет: <strong class="ha7-priority">Обычный</strong>
				</p>
			</div>
		</div>

	</div>
</div>
<?php
$pageBody = ob_get_clean();
