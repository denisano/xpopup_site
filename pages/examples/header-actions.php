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
		<code>$.xpopup.updateHeaderAction()</code> / <code>$.xpopup.updateHeaderActions()</code>.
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
								<td>CSS-класс иконки, например <code>fas fa-ban</code> или
									<code>b-xpopup-ico b-xpopup-ico_question</code>.</td>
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
						$.xpopup.open({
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
									iconClass: 'fas fa-bolt',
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
									iconClass: 'fas fa-external-link-alt',
									url: 'https://ru.wikipedia.org/'
								},
								{
									id: 'disabled',
									title: 'Недоступный пункт',
									hint: 'disabled: true',
									iconClass: 'fas fa-lock',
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
$.xpopup.open({
    type: 'inline',
    content: '#ha-content-1',
    headerCaption: 'Действия с обработчиком',
    headerActions: [
        {
            id: 'counter',
            title: 'Нажать (0)',
            iconClass: 'fas fa-bolt',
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
            iconClass: 'fas fa-external-link-alt',
            url: 'https://ru.wikipedia.org/'
        },
        {
            id: 'disabled',
            title: 'Недоступный пункт',
            hint: 'disabled: true',
            iconClass: 'fas fa-lock',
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
						iconClass: blocked ? 'fas fa-unlock' : 'fas fa-ban',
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
						$.xpopup.open({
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
									iconClass: 'fas fa-user',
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
        iconClass: blocked ? 'fas fa-unlock' : 'fas fa-ban',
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

$.xpopup.open({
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
						iconClass: 'fas fa-cloud',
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
								iconClass: 'fas fa-redo'
							});
							ctx.$box.find('.ha3-status').text('Ошибка 503: ' + message);
						}
					};
				}

				function createExtraHeaderAction() {
					return {
						id: 'extra',
						title: 'Добавленный пункт',
						iconClass: 'fas fa-plus',
						url: '#extra',
						action(ctx) {
							ctx.$box.find('.ha3-status').text('Нажат добавленный пункт');
							return false;
						}
					};
				}

				$(document).ready(function() {
					$(".b-xpopup-trigger-ha-3").click(function() {
						$.xpopup.open({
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
						const win = $.xpopup.getCurrentWindow();
						const actions = win && Array.isArray(win.opts.headerActions)
							? win.opts.headerActions.slice()
							: [];
						if (!actions.some(function(item) { return item.id === 'extra'; })) {
							actions.push(createExtraHeaderAction());
						}
						$.xpopup.updateHeaderActions(actions);
						$status.text('Добавлен пункт «extra» через updateHeaderActions()');
					});

					$(document).on('click', '.js-ha3-rename', function() {
						const $status = $(this).closest('.b-xpopup__box').find('.ha3-status');
						const updated = $.xpopup.updateHeaderAction('retry', function(item) {
							return {
								title: item.title + ' (проверено)',
								iconClass: 'fas fa-check'
							};
						});
						$status.text(updated
							? 'Пункт «retry» переименован через updateHeaderAction(id, function)'
							: 'Пункт «retry» не найден');
					});

					$(document).on('click', '.js-ha3-remove', function() {
						const $status = $(this).closest('.b-xpopup__box').find('.ha3-status');
						const updated = $.xpopup.updateHeaderAction('extra', function() {
							return null; // вернуть null — удалить пункт
						});
						$status.text(updated
							? 'Пункт «extra» удалён (патч вернул null)'
							: 'Пункта «extra» уже нет');
					});

					$(document).on('click', '.js-ha3-hide', function() {
						const $status = $(this).closest('.b-xpopup__box').find('.ha3-status');
						$.xpopup.updateHeaderActions(null);
						$status.text('Меню скрыто: updateHeaderActions(null)');
					});

					$(document).on('click', '.js-ha3-show', function() {
						const $status = $(this).closest('.b-xpopup__box').find('.ha3-status');
						$.xpopup.updateHeaderActions([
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
$.xpopup.updateHeaderActions([
    { id: 'retry', title: 'Запросить сервер', url: 'data/header-action.php', ajax: true },
    { id: 'extra', title: 'Добавленный пункт', url: '#extra' }
]);

// 2. Обновить один пункт по id (или индексу в массиве).
//    Патч-объект объединяется с текущим пунктом.
$.xpopup.updateHeaderAction('retry', {
    title: 'Повторить запрос',
    iconClass: 'fas fa-redo'
});

// 3. Патч-функция получает копию текущего пункта и его индекс.
//    Возврат null удаляет пункт.
$.xpopup.updateHeaderAction('extra', function(item, index) {
    return { title: item.title + ' (' + index + ')' };
});
$.xpopup.updateHeaderAction('extra', function() { return null; });

// 4. Обновить меню фонового окна по его id
$.xpopup.updateHeaderActions(newActions, 'window-id');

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
ctx.$menu         // jQuery-ul выпадающего меню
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

	</div>
</div>
<?php
$pageBody = ob_get_clean();
