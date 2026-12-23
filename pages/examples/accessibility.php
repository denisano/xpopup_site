<?php
$pageTitle = "XPopup / Доступность, ARIA и управление фокусом";

ob_start();
?>
<div>
	<h1>Доступность: ARIA-атрибуты диалога и управление фокусом</h1>
	<p class="lead">
		Каждое окно XPopup оформлено как модальный диалог с полным набором ARIA-атрибутов,
		управляемой клавиатурой и предсказуемым перемещением фокуса. Видимое кольцо фокуса
		показывается только при навигации с клавиатуры (<code>:focus-visible</code>).
	</p>

	<!-- ============================================================ -->
	<h2>ARIA-разметка диалога</h2>
	<!-- ============================================================ -->

	<div class="table-responsive">
		<table class="table table-striped table-bordered">
			<thead class="thead-light">
				<tr>
					<th>Элемент</th>
					<th>Атрибуты</th>
					<th>Назначение</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><code>.b-xpopup__box</code></td>
					<td><code>role="dialog"</code>, <code>aria-modal="true"</code>, <code>tabindex="-1"</code>,
						<code>aria-labelledby</code> или <code>aria-label</code></td>
					<td>Контейнер окна — сам диалог. Получает фокус при открытии (без прокрутки страницы) и
						содержит доступное имя.</td>
				</tr>
				<tr>
					<td><code>.b-xpopup__bg</code></td>
					<td><code>aria-hidden="true"</code></td>
					<td>Фоновая подложка исключена из дерева доступности.</td>
				</tr>
				<tr>
					<td><code>.b-xpopup__close</code></td>
					<td><code>role="button"</code>, <code>tabindex="0"</code>,
						<code>aria-label="Label__Close"</code></td>
					<td>Кнопка закрытия в любом режиме (<code>inside</code>, <code>outside</code>,
						<code>screen</code>).</td>
				</tr>
				<tr>
					<td><code>.b-xpopup__back</code></td>
					<td><code>role="button"</code>, <code>tabindex="0"</code>,
						<code>aria-label="Label__Back"</code></td>
					<td>Кнопка «Назад» в цепочке окон.</td>
				</tr>
				<tr>
					<td><code>.b-xpopup__header-actions-toggler</code></td>
					<td><code>role="button"</code>, <code>tabindex="0"</code>,
						<code>aria-haspopup="true"</code>, <code>aria-expanded="false|true"</code>,
						<code>aria-label="Label__Actions"</code></td>
					<td>Переключатель выпадающего меню действий в шапке. <code>aria-expanded</code>
						обновляется при открытии/закрытии меню и при клике вне его.</td>
				</tr>
				<tr>
					<td><code>.b-xpopup__arrow</code></td>
					<td><code>role="button"</code>, <code>tabindex="0"</code>,
						<code>aria-label="Label__Previous"</code> / <code>"Label__Next"</code></td>
					<td>Стрелки навигации галереи и явные стрелки цепочки окон.</td>
				</tr>
				<tr>
					<td><code>.b-xpopup__image-action_zoom</code></td>
					<td><code>role="button"</code>, <code>aria-pressed="false|true"</code>,
						<code>aria-label</code></td>
					<td>Кнопка-лупа: <code>aria-pressed</code> и подпись меняются между
						<code>Label__ZoomIn</code> и <code>Label__ZoomOut</code>.</td>
				</tr>
				<tr>
					<td><code>.b-xpopup__image-action_share</code>, <code>_download</code></td>
					<td><code>aria-label="Label__Share"</code> / <code>"Label__Download"</code></td>
					<td>Кнопки «Поделиться» и «Скачать» в панели действий изображения.</td>
				</tr>
			</tbody>
		</table>
	</div>

	<h3>Как формируется доступное имя окна</h3>
	<p>
		Имя диалога обновляется при рендере, смене кадра галереи, обновлении опций через
		<code>$.xpopup.update()</code> и изменении <code>headerCaption</code>. Приоритет источников:
	</p>
	<ol>
		<li>Видимый заголовок <code>.b-xpopup__header-caption</code> с непустым текстом — ему
			назначается уникальный <code>id</code>, а окно получает <code>aria-labelledby</code>.</li>
		<li>Заголовок текущего изображения <code>.b-xpopup__image-title</code>.</li>
		<li>Текст опции <code>headerCaption</code> (HTML извлекается как текст), если шапка скрыта
			(<code>headerHide: true</code>).</li>
		<li><code>aria-label</code> или <code>title</code> элемента-триггера.</li>
		<li>Локализованная подпись <code>Label__Window</code> («Окно» / «Window»).</li>
	</ol>

	<script>
		printCodeSnippet('html', 'Итоговая разметка окна с заголовком', `
<div class="b-xpopup b-xpopup__bg ..." aria-hidden="true"></div>
<div class="b-xpopup b-xpopup__box ..."
     role="dialog"
     aria-modal="true"
     tabindex="-1"
     aria-labelledby="b-xpopup-dialog-title-1">
    <div class="b-xpopup__header">
        <div class="b-xpopup__header-caption" id="b-xpopup-dialog-title-1">
            Доступное окно
        </div>
        <span role="button" tabindex="0" aria-label="Закрыть"
              class="b-xpopup__close ..."></span>
    </div>
    ...
</div>
		`);
		printCodeSnippet('html', 'Окно без видимого заголовка', `
<div class="b-xpopup b-xpopup__box ..."
     role="dialog"
     aria-modal="true"
     tabindex="-1"
     aria-label="Заголовок из атрибута title триггера">
    ...
</div>
		`);
	</script>

	<!-- ============================================================ -->
	<h2>Управление фокусом</h2>
	<!-- ============================================================ -->

	<ul>
		<li><strong>Вход в окно.</strong> После рендера фокус переносится на
			<code>.b-xpopup__box</code> через <code>focus({ preventScroll: true })</code>, чтобы
			страница под окном не прокручивалась. Если фокус уже находится внутри окна (например,
			при <code>update()</code> во время ввода в форме), он не перехватывается.</li>
		<li><strong>Возврат фокуса.</strong> Бокс запоминает элемент, активный при открытии, и при
			закрытии возвращает фокус на него — также без прокрутки.</li>
		<li><strong>Фокус не крадётся.</strong> Если пользователь сам перевёл фокус на элемент вне
			попапа, закрытие не перетянет фокус обратно на триггер.</li>
		<li><strong>Независимые боксы.</strong> У каждого <code>boxId</code> собственные
			<code>_returnFocus</code>, обработчики событий и геометрия: закрытие одного бокса
			возвращает фокус своему триггеру и не затрагивает другой открытый бокс.</li>
	</ul>

	<!-- ============================================================ -->
	<h2>Клавиатура</h2>
	<!-- ============================================================ -->

	<div class="table-responsive">
		<table class="table table-striped table-bordered">
			<thead class="thead-light">
				<tr>
					<th>Клавиши</th>
					<th>Действие</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><code>Esc</code></td>
					<td>Закрыть окно (если <code>closeOnEsc</code> не отключён). Для увеличенного
						изображения сначала сбрасывается зум.</td>
				</tr>
				<tr>
					<td><code>Tab</code> / <code>Shift+Tab</code></td>
					<td>Переход по интерактивным элементам окна.</td>
				</tr>
				<tr>
					<td><code>Enter</code> / <code>Space</code></td>
					<td>Активация кастомных кнопок <code>role="button"</code> (закрытие, «Назад»,
						меню действий, стрелки, ссылки с <code>role="button"</code>).</td>
				</tr>
				<tr>
					<td><code>←</code> / <code>→</code></td>
					<td>Предыдущий/следующий кадр галереи. Не срабатывает, когда фокус в
						<code>input</code>, <code>textarea</code>, <code>select</code> или
						<code>contenteditable</code>.</td>
				</tr>
			</tbody>
		</table>
	</div>

	<!-- ============================================================ -->
	<h2>Видимый фокус и уменьшенное движение</h2>
	<!-- ============================================================ -->

	<p>
		Стили <code>:focus-visible</code> добавляют кольцо фокуса кнопкам закрытия, стрелкам,
		кнопке «Назад», переключателю меню, кнопкам действий, полям ввода и другим интерактивным
		элементам. Цвет кольца задаётся CSS-переменной:
	</p>

	<script>
		printCodeSnippet('css', 'Настройка кольца фокуса', `
:root {
    --xpopup_focus_ring: #2563eb; /* можно переопределить под свой бренд */
}
		`);
	</script>

	<p>
		Программный фокус на <code>.b-xpopup__box</code> намеренно не рисует кольцо
		(<code>outline: none</code>), а у элементов управления кольцо появляется только при
		клавиатурной навигации.
	</p>

	<p>
		При системной настройке <code>prefers-reduced-motion: reduce</code> анимации
		открытия/закрытия бокса, фона и изменения размеров окна автоматически отключаются.
		Анимации бокса и фона вынесены в mixin-модуль <code>xpopup_window_anim.js</code>,
		resize-анимации — в <code>xpopup_window_size.js</code>, а логика стрелок навигации —
		в плагин галереи <code>xpopup_gallery.js</code>.
	</p>

	<!-- ============================================================ -->
	<h2>Живой пример</h2>
	<!-- ============================================================ -->

	<div class="card">
		<div class="card-body">
			<h3 class="card-title">Проверьте с клавиатуры <a class="anchor-link" href="#example-1">#</a></h3>
			<p class="card-text">
				Откройте окно кнопкой, пройдите по элементам клавишей <code>Tab</code>, откройте меню
				действий клавишами <code>Enter</code>/<code>Space</code>, закройте окно клавишей
				<code>Esc</code> — фокус вернётся на нажатый триггер.
			</p>
			<div>
				<button class="btn btn-sm btn-primary b-xpopup-a11y-demo-1" title="Открыть диалог">
					Открыть доступное окно
				</button>
				<button class="btn btn-sm btn-secondary b-xpopup-a11y-demo-2" title="Окно без видимого заголовка">
					Без видимого заголовка
				</button>
			</div>
		</div>
		<script>
			$(document).ready(function() {
				$(".b-xpopup-a11y-demo-1").xpopup({
					type: 'inline',
					headerCaption: 'Доступное окно',
					headerActions: [
						{ title: 'Пункт меню', url: 'javascript:void(0);' }
					],
					footerActions: [
						{ xtype: 'close', text: 'Закрыть', position: 'right' }
					],
					content: '#a11y-demo-content'
				});
				$(".b-xpopup-a11y-demo-2").xpopup({
					type: 'inline',
					headerHide: true,
					closeBtnType: 'outside',
					content: '#a11y-demo-content'
				});
			});
		</script>
		<div class="card-code">
			<script>
				printCodeSnippet('html', 'Кнопка-триггер', `
<button class="btn btn-primary b-xpopup-a11y-demo-1" title="Открыть диалог">
    Открыть доступное окно
</button>
				`);
				printCodeSnippet('javascript', 'Открытие окна с меню и кнопкой в подвале', `
$(".b-xpopup-a11y-demo-1").xpopup({
    type: 'inline',
    headerCaption: 'Доступное окно',
    headerActions: [
        { title: 'Пункт меню', url: 'javascript:void(0);' }
    ],
    footerActions: [
        { xtype: 'close', text: 'Закрыть', position: 'right' }
    ],
    content: '#a11y-demo-content'
});
				`);
			</script>
		</div>
	</div>

	<div id="a11y-demo-content" style="display:none;">
		<div style="padding: 20px;">
			<p>
				Внутри этого окна фокус переходит на диалог, а элементы управления доступны
				с клавиатуры. Нажмите <code>Tab</code>, чтобы перейти к полю и кнопкам.
			</p>
			<label for="a11y-demo-input">Ваше имя</label>
			<input id="a11y-demo-input" class="form-control" type="text" placeholder="Введите имя">
			<div style="margin-top: 15px;">
				<button class="btn btn-sm btn-success" onclick="$.xpopup.close('win')">Готово</button>
			</div>
		</div>
	</div>
</div>
<?php
$pageBody = ob_get_clean();
