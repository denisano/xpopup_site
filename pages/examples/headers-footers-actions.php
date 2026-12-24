<?php
$pageTitle = "XPopup / Примеры / Шапки, подвалы и действия";

ob_start();
?>
<div>
	<h1>Шапки, подвалы, действия и навигация</h1>
	<p class="lead">
		Примеры демонстрируют, как настроить заголовок, подвал, кнопки действий, иконку и кнопку «Назад» в
		XPopup-окне.
	</p>

	<div class="cards">

		<!-- Пример 1: Заголовок и иконка -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Настройка заголовка и иконки <a class="anchor-link"
						href="#example-1">#</a></h3>
				<p class="card-text">
					Задача: показать окно с кастомным заголовком, подзаголовком и иконкой (из Font Awesome).
				</p>
				<div>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-header-1" data-xpopup-type="ajax"
						data-xpopup-header-caption="Гладиатор"
						data-xpopup-header-subcaption="Материал из Википедии"
						data-xpopup-header-icon-class="fa fa-user-circle-o" href="data/ajax-content-2.php">Показать с
						заголовком</a>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-header-1").xpopup();
				});
			</script>
			<div class="card-code" id="example1_code">
				<script>
					printCodeSnippet('html', 'Код триггера', `
<a class="btn btn-xs btn-primary b-xpopup-trigger-header-1" 
   data-xpopup-type="ajax" 
   data-xpopup-header-caption="Гладиатор"
   data-xpopup-header-subcaption="Материал из Википедии"
   data-xpopup-header-icon-class="fa fa-user-circle-o"
   href="ajax-content-2.html" >Показать с заголовком</a>
					`);
					printCodeSnippet('javascript', 'Активация триггера', `
$(document).ready(function () {
	$(".b-xpopup-trigger-header-1").xpopup();
});
					`);
				</script>
			</div>
		</div>

		<!-- Пример 2: Кнопка "Назад" и цепочка окон -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Кнопка «Назад» и цепочка окон <a class="anchor-link"
						href="#example-2">#</a></h3>
				<p class="card-text">
					Задача: открыть первое окно, из которого можно открыть второе. Во втором окне появится
					кнопка «Назад» для возврата к предыдущему.
				</p>
				<div>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-header-2" data-xpopup-type="inline"
						data-xpopup-header-caption="Первое окно" data-xpopup-content="#example2-level1-content"
						href="javascript:void(0);">Открыть первое окно</a>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-header-2").xpopup();
				});
			</script>
			<div class="card-code" id="example2_code">
				<script>
					printCodeSnippet('html', 'Код триггера', `
<a class="btn btn-xs btn-primary b-xpopup-trigger-header-2" 
   data-xpopup-type="inline" 
   data-xpopup-header-caption="Первое окно"
   href="#example2-level1-content" >Открыть первое окно</a>
					`);
					printCodeSnippet('html', 'Содержимое для первого окна (скрыто)', `
<div id="example2-level1-content" style="display:none;">
	<div>
		<p>Вы в первом окне. Нажмите кнопку ниже, чтобы открыть второе окно с включенной опцией <code>backBtn: true</code>.</p>
		<a class="btn btn-primary b-xpopup-trigger-header-2-level2"
		   data-xpopup-type="inline" 
		   data-xpopup-header-caption="Второе окно"
		   data-xpopup-back-btn="true"
		   href="#example2-level2-content" >Открыть второе окно</a>
	</div>
</div>
<div id="example2-level2-content" style="display:none;">
	<div>
		<p>Это второе окно. В его шапке автоматически появилась кнопка «Назад», так как установлена опция <code>data-xpopup-back-btn="true"</code> и у окна есть родитель.</p>
	</div>
</div>
					`);
					printCodeSnippet('javascript', 'Активация триггеров', `
$(document).ready(function () {
	$(".b-xpopup-trigger-header-2").xpopup();
	// Для кнопок внутри контента активация произойдёт автоматически после открытия окна
});
					`);
				</script>
			</div>
		</div>

		<!-- Пример 3: Меню действий в шапке -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Меню действий в шапке <a class="anchor-link" href="#example-3">#</a></h3>
				<p class="card-text">
					Задача: добавить выпадающее меню с действиями в шапку окна. Действия переданы через
					<code>data-</code> атрибут в формате JSON.
				</p>
				<p class="card-text">
					Пункт меню может не только переходить по <code>url</code>, но и вызывать обработчик
					<code>action</code>, выполнять AJAX-запрос через <code>ajax</code>, а также
					обновляться программно. Меню автоматически переворачивается вверх при нехватке места
					снизу, сдвигается в пределах экрана и ограничивает высоту с внутренней прокруткой для
					длинного списка. Подробное описание формата и примеры —
					на странице <a href="<?= pageUrl('examples/header-actions') ?>">«Действия в шапке:
					action, AJAX»</a>.
				</p>
				<div>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-header-3" data-xpopup-type="inline"
						data-xpopup-header-caption="Окно с действиями"
						data-xpopup-header-actions='[{"url":"https://ru.wikipedia.org","title":"Перейти на Wikipedia","icon":"b-xpopup-ico b-xpopup-ico_share"},{"type":"separator"},{"url":"https://google.com","title":"Открыть Google","hint":"Поиск в интернете","icon":"b-xpopup-ico b-xpopup-ico_search"}]'
						href="#example3-content">Показать окно</a>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-header-3").xpopup();
				});
			</script>
			<div class="card-code" id="example3_code">
				<script>
					printCodeSnippet('html', 'Код триггера', `
<a class="btn btn-xs btn-primary b-xpopup-trigger-header-3" 
   data-xpopup-type="inline" 
   data-xpopup-header-caption="Окно с действиями"
   data-xpopup-header-actions='[{"url":"https://ru.wikipedia.org","title":"Перейти на Wikipedia","icon":"b-xpopup-ico b-xpopup-ico_share"},{"type":"separator"},{"url":"https://google.com","title":"Открыть Google","hint":"Поиск в интернете","icon":"b-xpopup-ico b-xpopup-ico_search"}]'
   href="#example3-content" >Показать окно</a>
					`);
					printCodeSnippet('html', 'Содержимое окна', `
<div id="example3-content" style="display:none;">
	<p>Обратите внимание на кнопку «⋮» в правом верхнем углу шапки. Нажмите на неё, чтобы увидеть выпадающее меню действий.</p>
</div>
					`);
				</script>
			</div>
		</div>

		<!-- Пример 4: Подвал с кнопками -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Подвал с кнопками действий <a class="anchor-link" href="#example-4">#</a>
				</h3>
				<p class="card-text">
					Задача: добавить в нижнюю часть окна подвал с кастомными кнопками. Кнопки можно группировать
					по позициям: <code>left</code>, <code>center</code>, <code>right</code>.
				</p>
				<div>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-header-4" data-xpopup-type="inline"
						data-xpopup-header-caption="Окно с футером"
						data-xpopup-footer-actions='[{"href":"https://getbootstrap.com","text":"Помощь","classes":"btn btn-link","position":"left"},{"href":"https://github.com","text":"GitHub","classes":"btn btn-outline-secondary","position":"left"},{"xtype":"close","text":"Закрыть окно","classes":"btn btn-secondary","position":"right"},{"href":"https://example.com","text":"Применить","classes":"btn btn-primary","position":"right"}]'
						href="#example4-content">Показать окно</a>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-header-4").xpopup();
				});
			</script>
			<div class="card-code" id="example4_code">
				<script>
					printCodeSnippet('html', 'Код триггера', `
<a class="btn btn-xs btn-primary b-xpopup-trigger-header-4" 
   data-xpopup-type="inline" 
   data-xpopup-header-caption="Окно с футером"
   data-xpopup-footer-actions='[
     {"href":"https://getbootstrap.com","text":"Помощь","classes":"btn btn-link","position":"left"},
     {"href":"https://github.com","text":"GitHub","classes":"btn btn-outline-secondary","position":"left"},
     {"xtype":"close","text":"Закрыть окно","classes":"btn btn-secondary","position":"right"},
     {"href":"https://example.com","text":"Применить","classes":"btn btn-primary","position":"right"}
   ]'
   href="#example4-content" >Показать окно</a>
        `);
					printCodeSnippet('html', 'Содержимое окна', `
<div id="example4-content" style="display:none;">
    <p>Внизу этого окна есть футер с четырьмя кнопками, сгруппированными по позициям:</p>
    <ul>
        <li><strong>Слева:</strong> «Помощь» и «GitHub»</li>
        <li><strong>Справа:</strong> «Закрыть окно» и «Применить»</li>
    </ul>
    <p>За это отвечает опция <code>footerActions</code>, которая принимает JSON-массив объектов кнопок. Каждая кнопка может иметь параметр <code>position</code> со значениями <code>left</code>, <code>center</code> или <code>right</code> (по умолчанию).</p>
</div>
        `);
					printCodeSnippet('javascript', 'Активация триггера', `
$(document).ready(function () {
    $(".b-xpopup-trigger-header-4").xpopup();
});
        `);
				</script>
			</div>
		</div>

		<!-- Скрытый контент для примеров -->
		<div id="example2-level1-content" style="display:none;">
			<div>
				<p>Вы в первом окне. Нажмите кнопку ниже, чтобы открыть второе окно с включенной опцией
					<code>backBtn: true</code>.
				</p>
				<a class="btn btn-primary b-xpopup-action b-xpopup-action_type_open" data-xpopup-type="inline"
					data-xpopup-header-caption="Второе окно" data-xpopup-back-btn="true"
					data-xpopup-content="#example2-level2-content" href="javascript:void(0);">Открыть второе
					окно</a>
			</div>
		</div>
		<div id="example2-level2-content" style="display:none;">
			<div>
				<p>Это второе окно. В его шапке автоматически появилась кнопка «Назад», так как установлена
					опция <code>data-xpopup-back-btn="true"</code> и у окна есть родитель.</p>
			</div>
		</div>
		<div id="example3-content" style="display:none;">
			<p>Обратите внимание на кнопку «⋮» в правом верхнем углу шапки. Нажмите на неё, чтобы увидеть
				выпадающее меню действий.</p>
		</div>
		<div id="example4-content" style="display:none;">
			<p>Внизу этого окна есть футер с четырьмя кнопками, сгруппированными по позициям:</p>
			<ul>
				<li><strong>Слева:</strong> «Помощь» и «GitHub»</li>
				<li><strong>Справа:</strong> «Закрыть окно» и «Применить»</li>
			</ul>
			<p>За это отвечает опция <code>footerActions</code>, которая принимает JSON-массив объектов кнопок.
				Каждая кнопка может иметь параметр <code>position</code> со значениями <code>left</code>,
				<code>center</code> или <code>right</code> (по умолчанию).
			</p>
		</div>

	</div>
</div>
<?php
$pageBody = ob_get_clean();
