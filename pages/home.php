<?php
$pageTitle = "Xpopup — The lightbox library for displaying any content";

ob_start();
?>
<div class="container">

	<h1 class="header"><?php print buildLink("", "XPOPUP"); ?> &mdash; the lightbox library.</h1>

	<p class="lead">
		<strong>XPOPUP</strong> &mdash; это JavaScript-библиотека лайтбоксов для показа любого контента сайта
		в лёгких всплывающих окнах: изображения, видео, формы, AJAX-контент, inline-контент, iframe и&nbsp;др.
	</p>

	<div class="row">
		<div class="col-md-8">
			<h2>Особенности</h2>
			<ul>
				<li>Быстрый, лёгкий, простой в использовании</li>
				<li>Полностью конфигурируется через <code>data-</code> атрибуты элемента-триггера</li>
				<li>Полностью конфигурируется через <code>data-</code> атрибуты содержимого окна</li>
				<li>Поддержка History API и уникальных URL для любого popup-окна</li>
				<li>Поддержка скинов с возможностью наследования</li>
				<li>Плагинная архитектура для расширения</li>
				<li>Настройка заголовка, иконки, подвала</li>
				<li>Адаптивный дизайн</li>
				<li>Навигация по стеку открытых окон, кнопка «Назад»</li>
				<li>Поддержка типов: inline, iframe, image, ajax, gallery</li>
				<li>Автоопределение типа контента по URL</li>
				<li>Автоматический подбор оптимальных размеров и координат окна</li>
				<li>CSS-анимации открытия/закрытия (fade, slide, zoom)</li>
				<li>Раздельная анимация окна и фона</li>
				<li>API для программного управления</li>
				<li>Два режима загрузчика: спиннер на весь экран и оверлей</li>
				<li>Кэширование окон</li>
				<li>Галерея изображений со счётчиком, стрелками, свайпами, предзагрузкой</li>
			</ul>
		</div>

		<div class="col-md-4">
			<h2>Примеры</h2>

			<h5>Типы контента</h5>
			<ul>
				<li><?php print buildLink("examples/inline-content", "Inline, формы"); ?></li>
				<li><?php print buildLink("examples/ajax", "AJAX (базовый)"); ?></li>
				<li><?php print buildLink("examples/ajax-advanced", "AJAX (продвинутый)"); ?></li>
				<li><?php print buildLink("examples/ajax-placeholder", "AJAX со скелетоном (placeholder)"); ?></li>
				<li><?php print buildLink("examples/iframe", "Iframe"); ?></li>
				<li><?php print buildLink("examples/media", "Фото и галереи"); ?></li>
				<li><?php print buildLink("examples/image-gallery-advanced", "Галерея: Zoom, Свайпы"); ?></li>
				<li><?php print buildLink("examples/left-right", "Left-Right навигация"); ?></li>
			</ul>

			<h5>Интерфейс</h5>
			<ul>
				<li><?php print buildLink("examples/headers-footers-actions", "Шапки, подвалы, действия"); ?></li>
				<li><?php print buildLink("examples/icons", "Система иконок"); ?></li>
				<li><?php print buildLink("examples/close-button", "Кнопка закрытия"); ?></li>
			</ul>

			<h5>Поведение</h5>
			<ul>
				<li><?php print buildLink("examples/animations", "Анимации"); ?></li>
				<li><?php print buildLink("examples/skins", "Скины"); ?></li>
				<li><?php print buildLink("examples/loading", "Индикаторы загрузки (Loading)"); ?></li>
				<li><?php print buildLink("examples/multiple-windows", "Несколько окон"); ?></li>
				<li><?php print buildLink("examples/forms-modal-chains", "Формы и модальные цепочки"); ?></li>
			</ul>

			<h5>Продвинутые возможности</h5>
			<ul>
				<li><?php print buildLink("examples/options", "Конструктор опций"); ?></li>
				<li><?php print buildLink("examples/customization", "Кастомизация"); ?></li>
				<li><?php print buildLink("examples/responsive", "Адаптивный режим"); ?></li>
				<li><?php print buildLink("examples/history-api", "History API"); ?></li>
				<li><?php print buildLink("examples/data-container", "Управление из контента"); ?></li>
			</ul>

			<h5>API и события</h5>
			<ul>
				<li><?php print buildLink("examples/api", "API справочник"); ?></li>
				<li><?php print buildLink("examples/events", "События"); ?></li>
			</ul>
		</div>
	</div>

	<!-- ============================================================ -->
	<h2>Как использовать</h2>
	<!-- ============================================================ -->

	<h3>Общие замечания</h3>
	<ul>
		<li>
			<p>API для программного управления:</p>
			<script>
				printCodeSnippet('javascript', 'Открыть окно', `$.xpopup.open({ type: 'ajax', content: '/url' })`);
				printCodeSnippet('javascript', 'Через jQuery', `$('.xpopup-link').xpopup({ skin: 'vk' })`);
				printCodeSnippet('javascript', 'Закрыть окно', `$.xpopup.close()`);
			</script>
		</li>
		<li>
			Элемент с классами <code>b-xpopup-action b-xpopup-action_type_open</code> открывает xpopup-окно.
			<script>
				printCodeSnippet('html', 'Пример', `<a href="https://youtube.com/video-id" class="b-xpopup-action b-xpopup-action_type_open">Show Video</a>`);
			</script>
		</li>
		<li>
			Чтобы открыть бокс с содержимым, которое уже на странице, используйте
			<code>data-xpopup-content</code>.
			<script>
				printCodeSnippet('html', 'Пример', `<a href="#" class="b-xpopup-action b-xpopup-action_type_open" data-xpopup-content=".b-contacts-form">Contacts</a>`);
			</script>
		</li>
		<li>
			Элемент с классами <code>b-xpopup-action b-xpopup-action_type_close</code> закрывает xpopup-окно.
			<script>
				printCodeSnippet('html', 'Пример', `<a href="#" class="b-xpopup-action b-xpopup-action_type_close">Close</a>`);
			</script>
		</li>
		<li>
			Если внутри загружаемого контента есть <code>.b-xpopup-data-container</code>, его <code>data-</code>
			атрибуты
			будут использованы как настройки окна.
			<script>
				printCodeSnippet('html', 'Пример', `<div class="b-xpopup-data-container"
data-xpopup-skin="default"
data-xpopup-width="50%"
data-xpopup-header-caption="Заголовок"
data-xpopup-modal="true">
<!-- контент -->
</div>`);
			</script>
		</li>
	</ul>

	<!-- ============================================================ -->
	<h3>Основные опции</h3>
	<!-- ============================================================ -->
	<div class="table-responsive">
		<table class="table table-striped table-bordered table-hover">
			<thead class="thead-light">
				<tr>
					<th>Опция</th>
					<th>По умолчанию</th>
					<th>Описание</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><strong>type</strong></td>
					<td><code>'auto'</code></td>
					<td>Тип контента: <code>inline</code>, <code>ajax</code>, <code>image</code>,
						<code>iframe</code>
					</td>
				</tr>
				<tr>
					<td><strong>content</strong></td>
					<td>—</td>
					<td>URL, CSS-селектор или HTML-строка</td>
				</tr>

				<tr>
					<td colspan="3" class="table-info"><strong>Внешний вид</strong></td>
				</tr>
				<tr>
					<td>skin</td>
					<td><code>'default'</code></td>
					<td>Скин: <code>default</code>, <code>vk</code>, <code>strong</code>, <code>lite</code></td>
				</tr>
				<tr>
					<td>skinMod</td>
					<td><code>''</code></td>
					<td>Модификаторы через точку: <code>no-border.header-center</code></td>
				</tr>
				<tr>
					<td>width</td>
					<td>—</td>
					<td>Ширина: <code>'800'</code>, <code>'80%'</code>, <code>'50em'</code></td>
				</tr>
				<tr>
					<td>maxWidth</td>
					<td>—</td>
					<td>Максимальная ширина</td>
				</tr>
				<tr>
					<td>minWidth</td>
					<td>—</td>
					<td>Минимальная ширина</td>
				</tr>
				<tr>
					<td>height</td>
					<td>—</td>
					<td>Высота: <code>'600'</code>, <code>'80%'</code></td>
				</tr>
				<tr>
					<td>maxHeight</td>
					<td>—</td>
					<td>Максимальная высота</td>
				</tr>
				<tr>
					<td>minHeight</td>
					<td>—</td>
					<td>Минимальная высота</td>
				</tr>
				<tr>
					<td>sizeMode</td>
					<td><code>'auto'</code></td>
					<td>Режим размеров: <code>auto</code>, <code>strict</code>, <code>screen</code></td>
				</tr>
				<tr>
					<td>maxSize</td>
					<td><code>null</code></td>
					<td>Ограничение максимального размера: <code>'screen'</code> — окно не может быть больше
						viewport'а. Автоматически включается, если <code>maxHeight='100%'</code> и
						<code>maxWidth='100%'</code>.
					</td>
				</tr>
				<tr>
					<td>responsive</td>
					<td><code>false</code></td>
					<td>Адаптивный режим для смартфонов</td>
				</tr>

				<tr>
					<td colspan="3" class="table-info"><strong>Шапка</strong></td>
				</tr>
				<tr>
					<td>headerCaption</td>
					<td><code>null</code></td>
					<td>Заголовок окна</td>
				</tr>
				<tr>
					<td>headerSubcaption</td>
					<td><code>null</code></td>
					<td>Подзаголовок</td>
				</tr>
				<tr>
					<td>headerHide</td>
					<td><code>false</code></td>
					<td>Скрыть шапку</td>
				</tr>
				<tr>
					<td>headerSticked</td>
					<td><code>false</code></td>
					<td>Залипающая шапка при скролле</td>
				</tr>
				<tr>
					<td>headerIconClass</td>
					<td><code>null</code></td>
					<td>CSS-класс иконки (Font Awesome)</td>
				</tr>
				<tr>
					<td>headerIconUrl</td>
					<td><code>null</code></td>
					<td>URL изображения иконки</td>
				</tr>
				<tr>
					<td>headerIconLink</td>
					<td><code>null</code></td>
					<td>Ссылка с иконки</td>
				</tr>
				<tr>
					<td>headerActions</td>
					<td><code>null</code></td>
					<td>Массив действий в меню шапки</td>
				</tr>
				<tr>
					<td>headerActionsHide</td>
					<td><code>false</code></td>
					<td>Скрыть меню действий</td>
				</tr>
				<tr>
					<td>headerActionsSelector</td>
					<td><code>null</code></td>
					<td>CSS-селектор для поиска действий в контенте</td>
				</tr>

				<tr>
					<td colspan="3" class="table-info"><strong>Поведение</strong></td>
				</tr>
				<tr>
					<td>closeBtnType</td>
					<td><code>'auto'</code></td>
					<td>Режим кнопки закрытия: <code>auto</code>, <code>inside</code>, <code>outside</code>,
						<code>screen</code>, <code>none</code>. <code>outside</code> адаптивно меняет позицию в
						зависимости от доступного места.
					</td>
				</tr>
				<tr>
					<td>closeOnContentClick</td>
					<td><code>false</code></td>
					<td>Закрывать по клику на контент</td>
				</tr>
				<tr>
					<td>closeOnBgClick</td>
					<td><code>true</code></td>
					<td>Закрывать по клику на фон</td>
				</tr>
				<tr>
					<td>closeOnEsc</td>
					<td><code>true</code></td>
					<td>Закрывать по клавише Escape</td>
				</tr>
				<tr>
					<td>modal</td>
					<td><code>false</code></td>
					<td>Модальный режим (нельзя закрыть кликом на фон или Escape)</td>
				</tr>
				<tr>
					<td>bodyScrollable</td>
					<td><code>false</code></td>
					<td>Разрешить скролл страницы при открытом окне</td>
				</tr>
				<tr>
					<td>preloader</td>
					<td><code>true</code></td>
					<td>Показывать индикатор загрузки</td>
				</tr>
				<tr>
					<td>backBtn</td>
					<td><code>false</code></td>
					<td>Показывать кнопку «Назад»</td>
				</tr>
				<tr>
					<td>canBeParent</td>
					<td><code>true</code></td>
					<td>Может быть родительским окном для дочерних</td>
				</tr>

				<tr>
					<td colspan="3" class="table-info"><strong>Анимация</strong></td>
				</tr>
				<tr>
					<td>boxAnimation</td>
					<td><code>false</code></td>
					<td>Анимация открытия/закрытия окна</td>
				</tr>
				<tr>
					<td>boxAnimationOpen</td>
					<td><code>'zoom-in'</code></td>
					<td>Эффект открытия: <code>fade-in</code>, <code>slide-down</code>, <code>zoom-in</code>,
						<code>zoom-out</code>
					</td>
				</tr>
				<tr>
					<td>boxAnimationClose</td>
					<td><code>'zoom-out'</code></td>
					<td>Эффект закрытия: <code>fade-out</code>, <code>slide-up</code>, <code>zoom-out</code>
					</td>
				</tr>
				<tr>
					<td>bgAnimation</td>
					<td><code>true</code></td>
					<td>Анимация фона (плавное затемнение)</td>
				</tr>

				<tr>
					<td colspan="3" class="table-info"><strong>Галерея</strong></td>
				</tr>
				<tr>
					<td>galleryLoop</td>
					<td><code>true</code></td>
					<td>Зациклить галерею (последнее → первое)</td>
				</tr>
				<tr>
					<td>imageShareAction</td>
					<td><code>'auto'</code></td>
					<td>Кнопка «Поделиться»: <code>auto</code>, <code>always</code>, <code>none</code></td>
				</tr>
				<tr>
					<td>imageDownloadAction</td>
					<td><code>'auto'</code></td>
					<td>Кнопка «Скачать»: <code>auto</code>, <code>always</code>, <code>none</code>. Использует
						атрибут <code>download</code> для скачивания.</td>
				</tr>

				<tr>
					<td colspan="3" class="table-info"><strong>History API</strong></td>
				</tr>
				<tr>
					<td>changeUrl</td>
					<td><code>false</code></td>
					<td>Менять URL при открытии окна</td>
				</tr>
				<tr>
					<td>changeUrlHistory</td>
					<td><code>false</code></td>
					<td>Сохранять изменения URL в истории браузера</td>
				</tr>

				<tr>
					<td colspan="3" class="table-info"><strong>Подвал</strong></td>
				</tr>
				<tr>
					<td>footerActions</td>
					<td><code>null</code></td>
					<td>Массив действий в подвале окна. Поддерживает <code>xtype: 'close'</code> для кнопки
						закрытия.</td>
				</tr>
				<tr>
					<td>footerActionsHide</td>
					<td><code>null</code></td>
					<td>Скрыть подвал</td>
				</tr>

				<tr>
					<td colspan="3" class="table-info"><strong>События</strong></td>
				</tr>
				<tr>
					<td>eventsCommands</td>
					<td><code>null</code></td>
					<td>Команды, выполняемые при событиях окна</td>
				</tr>

				<tr>
					<td colspan="3" class="table-info"><strong>Прочее</strong></td>
				</tr>
				<tr>
					<td>prependTo</td>
					<td><code>'body'</code></td>
					<td>CSS-селектор, куда вставлять попап</td>
				</tr>
				<tr>
					<td>tClose</td>
					<td><code>'Close'</code></td>
					<td>Текст кнопки закрытия</td>
				</tr>
				<tr>
					<td>tError</td>
					<td><code>'Не удалось загрузить: %url%'</code></td>
					<td>Шаблон сообщения об ошибке</td>
				</tr>
			</tbody>
		</table>
	</div>

	<p>Любые опции можно передать через <code>data-xpopup-*</code> атрибуты на элементе-триггере или внутри
		контента через <code>.b-xpopup-data-container</code>.</p>

	<!-- ============================================================ -->
	<h3>Настройка размера окна</h3>
	<!-- ============================================================ -->
	<ol>
		<li>Если размеры не заданы — xpopup вычислит их автоматически.</li>
		<li>Размеры можно задать явно: <code>width</code>, <code>height</code>, <code>maxWidth</code>,
			<code>maxHeight</code>, <code>minWidth</code>, <code>minHeight</code>.
		</li>
		<li>Чтобы помочь xpopup с автовычислением, добавьте класс <code>b-xpopup-size</code> на оборачивающий
			элемент контента с заданными CSS-размерами.</li>
	</ol>

	<!-- ============================================================ -->
	<h3>Поддержка History API</h3>
	<!-- ============================================================ -->
	<p>При <code>changeUrl: true</code> каждый popup получает уникальный URL вида:</p>
	<p><code>#xpopup=type:ajax,content:/url,skin:vk</code></p>
	<p>При <code>changeUrlHistory: true</code> изменения сохраняются в истории браузера — работают кнопки
		«Вперёд»/«Назад».</p>
	<p>Формат хэша: <code>#xpopup=опция1:значение1,опция2:значение2</code></p>

	<!-- ============================================================ -->
	<h3>Настройка анимации</h3>
	<!-- ============================================================ -->
	<p>Анимация бокса и фона настраиваются раздельно:</p>
	<ul>
		<li><code>boxAnimation: true</code> — включить анимацию окна</li>
		<li><code>boxAnimationOpen: 'zoom-in'</code> — эффект открытия</li>
		<li><code>boxAnimationClose: 'zoom-out'</code> — эффект закрытия</li>
		<li><code>bgAnimation: true</code> — плавное затемнение фона</li>
	</ul>
	<p>Доступные эффекты: <code>fade-in/out</code>, <code>slide-down/up</code>, <code>zoom-in/out</code>.</p>
	<p>Для создания своих эффектов используйте CSS-классы <code>.b-xpopup_box-animation_open-{name}</code> и
		<code>.b-xpopup_box-animation_close-{name}</code> с соответствующими <code>@keyframes</code>.
	</p>

	<!-- ============================================================ -->
	<h3>Система иконок</h3>
	<!-- ============================================================ -->
	<p>XPopup использует встроенную систему иконок на основе CSS <code>mask-image</code>. Все иконки
		не зависят от внешних шрифтов и автоматически наследуют цвет через CSS-переменные.</p>

	<p><strong>Встроенные классы иконок:</strong></p>
	<ul>
		<li><code>.b-xpopup-ico_close</code> — крестик закрытия</li>
		<li><code>.b-xpopup-ico_back</code> — стрелка «Назад»</li>
		<li><code>.b-xpopup-ico_actions</code> — три точки (меню действий)</li>
		<li><code>.b-xpopup-ico_question</code> — знак вопроса (подсказка)</li>
	</ul>

	<p><strong>CSS-переменные для управления цветом иконок:</strong></p>
	<ul>
		<li><code>--xpopup__ico_close_color</code> — цвет крестика закрытия (inside)</li>
		<li><code>--xpopup__ico_close_color_outside</code> — цвет крестика закрытия (outside)</li>
		<li><code>--xpopup__ico_back_color</code> — цвет стрелки «Назад»</li>
		<li><code>--xpopup__ico_actions_color</code> — цвет иконки меню действий</li>
		<li><code>--xpopup__ico_question_color</code> — цвет иконки подсказки</li>
	</ul>
	<p>Каждый скин переопределяет эти переменные. Вы можете изменить цвет иконок, переопределив переменные в
		своём CSS.</p>
	<script>
		printCodeSnippet('css', 'Пример переопределения цвета иконок', `
.b-xpopup_skin_default {
--xpopup__ico_close_color: #ff0000;
--xpopup__ico_back_color: #00ff00;
}
	`);
	</script>

	<!-- ============================================================ -->
	<h3>Как добавить меню «Действия» в шапку</h3>
	<!-- ============================================================ -->
	<p>Передайте массив действий через <code>headerActions</code>:</p>
	<script>
		printCodeSnippet('javascript', 'Пример', `$.xpopup.open({
headerActions: [
{ url: '/share', title: 'Поделиться', iconClass: 'b-xpopup-ico b-xpopup-ico_share' },
{ type: 'separator' },
{ url: '/report', title: 'Пожаловаться', classes: 'ctools-use-modal' }
]
})`);
	</script>
	<p>Или укажите селектор для поиска действий в контенте:
		<code>data-xpopup-actions-selector=".actions a"</code>.
	</p>

	<!-- ============================================================ -->
	<h3>Как сделать залипающую шапку</h3>
	<!-- ============================================================ -->
	<p>Установите <code>headerSticked: true</code> — шапка будет прилипать к верху при скролле.</p>

	<!-- ============================================================ -->
	<h3>Как добавить подвал с действиями</h3>
	<!-- ============================================================ -->
	<script>
		printCodeSnippet('javascript', 'Пример', `$.xpopup.open({
footerActions: [
{ xtype: 'close', text: 'Закрыть', classes: 'btn btn-default' },
{ text: 'На сайт', href: '/', classes: 'btn btn-primary' }
]
})`);
	</script>

	<!-- ============================================================ -->
	<h3>API</h3>
	<!-- ============================================================ -->
	<script>
		printCodeSnippet('javascript', 'Открыть', `$.xpopup.open({ type: 'image', content: '/photo.jpg' })`);
		printCodeSnippet('javascript', 'Закрыть', `$.xpopup.close()`);
		printCodeSnippet('javascript', 'Закрыть текущее окно', `$.xpopup.close('win')`);
		printCodeSnippet('javascript', 'Закрыть текущий бокс', `$.xpopup.close('box')`);
		printCodeSnippet('javascript', 'Проверить, открыто ли', `$.xpopup.isOpen()`);
		printCodeSnippet('javascript', 'Глобальные настройки', `$.xpopup.setGlobalSettings({ common: { skin: 'lite' } })`);
		printCodeSnippet('javascript', 'jQuery-плагин', `$('.my-links').xpopup({ skin: 'default' })`);
		printCodeSnippet('javascript', 'Сокращение для фото', `$('.photos').xbox()`);
	</script>

	<!-- ============================================================ -->
	<h2>Авторы</h2>
	<ul>
		<li>Разработка: <a href="mailto:denis.anokhin@xlogicsoft.ru">Денис Анохин</a> и <a
				href="mailto:maxim.anokhin@xlogicsoft.ru">Максим Анохин</a></li>
		<li><a href="http://www.xlogicsoft.ru" target="_blank">XLogicSoft</a></li>
	</ul>

	<h2>Лицензия</h2>
	<p>XPopup — открытое ПО под лицензией <a href="http://opensource.org/licenses/MIT" target="_blank">MIT</a>.
	</p>

</div>
<?php
$pageBody = ob_get_clean();
