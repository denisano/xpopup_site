<?php
$pageTitle = "XPopup / Примеры / Несколько окон и кнопка Назад";

ob_start();
?>
<div class="container">
	<?php print buildContentHeader(); ?>
	<?php print buildContentBreadcrumb(); ?>

	<h1>Несколько окон, кнопка «Назад» и цепочки окон</h1>
	<p class="lead">
		XPopup поддерживает открытие нескольких окон в одном боксе. Можно создавать цепочки
		окон, где каждое следующее открывается поверх предыдущего. Кнопка «Назад» позволяет
		вернуться к родительскому окну.
	</p>

	<div class="cards">

		<!-- Пример 1: Цепочка из двух окон -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Цепочка из двух окон <a class="anchor-link" href="#example-1">#</a></h3>
				<p class="card-text">
					Откройте первое окно. Внутри него нажмите кнопку, чтобы открыть второе окно
					поверх первого. Во втором окне появится кнопка «Назад» для возврата.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-1">Открыть первое окно</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-multi-1").click(function() {
						$.xpopup.open({
							type: 'ajax',
							headerCaption: 'Окно 1: Выбор действия',
							content: 'data/ajax-content-multiwin-1.php'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Открытие первого окна', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Окно 1: Выбор действия',
    content: '#multi-content-1'
});
					`);
					printCodeSnippet('html', 'Содержимое первого окна', `
<div id="multi-content-1" style="display:none;">
    <p>Вы в первом окне. Выберите действие:</p>
    <button class="btn btn-primary" onclick="$.xpopup.open({
        type:'inline',
        headerCaption:'Окно 2: Детали',
        backBtn:true,
        content:'#multi-content-2'
    }, this)">Показать детали</button>
</div>
					`);
				</script>
			</div>
		</div>

		<!-- Пример 2: Цепочка из трёх окон -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Цепочка из трёх окон <a class="anchor-link" href="#example-2">#</a></h3>
				<p class="card-text">
					Три окна последовательно. Кнопка «Назад» позволяет вернуться на шаг назад.
					Кнопка «Закрыть» в любом окне закроет всю цепочку.
				</p>
				<p class="card-text">
					<strong>Попробуйте:</strong> откройте все три окна и нажимайте «Назад» для пошагового возврата.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-2">Начать (шаг 1 из 3)</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-multi-2").click(function() {
						$.xpopup.open({
							type: 'inline',
							skin: 'default',
							headerCaption: 'Шаг 1: Приветствие',
							content: '#multi-content-2-step1'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Шаг 1', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Шаг 1: Приветствие',
    content: '#multi-content-2-step1'
});
					`);
					printCodeSnippet('html', 'Шаг 1 (кнопка в контенте)', `
<button onclick="$.xpopup.open({
    type:'inline',
    headerCaption:'Шаг 2: Подтверждение',
    backBtn:true,
    content:'#multi-content-2-step2'
}, this)">Далее</button>
					`);
					printCodeSnippet('html', 'Шаг 2 (кнопка в контенте)', `
<button onclick="$.xpopup.open({
    type:'inline',
    headerCaption:'Шаг 3: Завершение',
    backBtn:true,
    content:'#multi-content-2-step3'
}, this)">Завершить</button>
					`);
				</script>
			</div>
		</div>

		<!-- Пример 3: Модальная цепочка -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Модальная цепочка (нельзя закрыть кликом на фон) <a class="anchor-link" href="#example-3">#</a></h3>
				<p class="card-text">
					Все окна в цепочке модальные (<code>modal: true</code>).
					Их нельзя закрыть кликом на фон или клавишей Esc — только через кнопки.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-3">Открыть модальное окно</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-multi-3").click(function() {
						$.xpopup.open({
							type: 'inline',
							modal: true,
							headerCaption: 'Подтверждение действия',
							content: '#multi-content-3-step1'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Модальное окно', `
$.xpopup.open({
    type: 'inline',
    modal: true,           // модальное — нельзя закрыть кликом на фон
    headerCaption: 'Подтверждение действия',
    content: '#multi-content-3-step1'
});
					`);
					printCodeSnippet('html', 'С подтверждением', `
<p>Вы уверены?</p>
<button class="btn btn-danger" onclick="$.xpopup.open({
    type:'inline',
    modal:true,
    headerCaption:'Действие выполнено',
    backBtn:true,
    footerActions:[{xtype:'close', text:'OK', classes:'btn btn-success'}],
    content:'#multi-content-3-step2'
}, this)">Да, удалить</button>
<button class="btn btn-secondary" onclick="$.xpopup.close('win')">Отмена</button>
					`);
				</script>
			</div>
		</div>

		<!-- Пример 4: Кнопка Назад в разных скинах -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Кнопка «Назад» в разных скинах <a class="anchor-link" href="#example-4">#</a></h3>
				<p class="card-text">
					Кнопка «Назад» автоматически подстраивается под цветовую схему скина.
					Сравните, как она выглядит в разных скинах.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-4a">VK скин</button>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-4b">Strong скин</button>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-4c">Default скин</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					function openSkinChain(skin) {
						$.xpopup.open({
							type: 'inline',
							skin: skin,
							headerCaption: skin + ' — Окно 1',
							content: '#multi-content-4'
						});
					}
					$(".b-xpopup-trigger-multi-4a").click(function() {
						openSkinChain('vk');
					});
					$(".b-xpopup-trigger-multi-4b").click(function() {
						openSkinChain('strong');
					});
					$(".b-xpopup-trigger-multi-4c").click(function() {
						openSkinChain('default');
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('html', 'Кнопка в контенте', `
<button class="btn btn-primary" onclick="$.xpopup.open({
    type:'inline',
    headerCaption:'Окно 2',
    backBtn:true,
    content:'#multi-content-4-back'
}, this)">Открыть окно с кнопкой Назад</button>
					`);
				</script>
			</div>
		</div>

		<!-- Пример 5: canBeParent = false -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Запрет родительства: canBeParent <a class="anchor-link" href="#example-5">#</a></h3>
				<p class="card-text">
					Опция <code>canBeParent: false</code> запрещает окну становиться родителем.
					Окно, открытое из такого окна, не будет иметь кнопки «Назад».
				</p>
				<p class="card-text">
					<strong>Сравните:</strong> первая кнопка — обычная цепочка, вторая — родительство запрещено.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-5a">Обычная цепочка</button>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-multi-5b">canBeParent: false</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					// Обычная цепочка
					$(".b-xpopup-trigger-multi-5a").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'Обычное родительское окно',
							canBeParent: true,
							content: '#multi-content-5a'
						}, this);
					});
					// Запрет родительства
					$(".b-xpopup-trigger-multi-5b").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'Окно без родительства',
							canBeParent: false,
							content: '#multi-content-5b'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'canBeParent: true (по умолчанию)', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Обычное родительское окно',
    canBeParent: true,
    content: '#multi-content-5a'
});
					`);
					printCodeSnippet('javascript', 'canBeParent: false', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Окно без родительства',
    canBeParent: false,
    content: '#multi-content-5b'
});
					`);
				</script>
			</div>
		</div>

	</div><!-- /.cards -->

	<!-- ============================================================ -->
	<!-- Скрытый контент для примеров -->
	<!-- ============================================================ -->

	<!-- Пример 1 -->
	<div id="multi-content-1" style="display:none;">
		<div>
			<p>Вы в первом окне. Выберите действие:</p>
			<button class="btn btn-primary" onclick="$.xpopup.open({
					type:'inline',
					headerCaption:'Окно 2: Детали',
					backBtn:true,
					content:'#multi-content-2'
				}, this)">Показать детали</button>
		</div>
	</div>

	<div id="multi-content-2" style="display:none;">
		<div>
			<p>Это второе окно. В шапке есть кнопка «Назад» для возврата к первому окну.</p>
			<p>Нажмите «Назад» или крестик, чтобы закрыть.</p>
		</div>
	</div>

	<!-- Пример 2 -->
	<div id="multi-content-2-step1" style="display:none;">
		<div>
			<p><strong>Шаг 1 из 3.</strong> Добро пожаловать в пошаговый мастер.</p>
			<button class="btn btn-primary" onclick="$.xpopup.open({
					type:'inline',
					headerCaption:'Шаг 2: Подтверждение',
					backBtn:true,
					content:'#multi-content-2-step2'
				}, this)">Далее →</button>
		</div>
	</div>

	<div id="multi-content-2-step2" style="display:none;">
		<div>
			<p><strong>Шаг 2 из 3.</strong> Подтвердите продолжение.</p>
			<button class="btn btn-success" onclick="$.xpopup.open({
					type:'inline',
					headerCaption:'Шаг 3: Завершение',
					backBtn:true,
					content:'#multi-content-2-step3'
				}, this)">Подтвердить и продолжить</button>
			<button class="btn btn-secondary" onclick="$.xpopup.close('win')">Отмена</button>
		</div>
	</div>

	<div id="multi-content-2-step3" style="display:none;">
		<div>
			<p><strong>Шаг 3 из 3.</strong> Всё готово! Нажмите «Назад» чтобы вернуться.</p>
		</div>
	</div>

	<!-- Пример 3 -->
	<div id="multi-content-3-step1" style="display:none;">
		<div>
			<p>Вы уверены, что хотите удалить запись?</p>
			<p>Это действие нельзя отменить.</p>
			<button class="btn btn-danger" onclick="$.xpopup.open({
					type:'inline',
					modal:true,
					headerCaption:'Действие выполнено',
					backBtn:true,
					footerActions:[{xtype:'close', text:'OK', classes:'btn btn-success'}],
					content:'#multi-content-3-step2'
				}, this)">Да, удалить</button>
			<button class="btn btn-secondary" onclick="$.xpopup.close('win')">Отмена</button>
		</div>
	</div>

	<div id="multi-content-3-step2" style="display:none;">
		<div>
			<p>Запись успешно удалена.</p>
			<p>Нажмите кнопку «Назад» или «OK» для выхода.</p>
		</div>
	</div>

	<!-- Пример 4 -->
	<div id="multi-content-4" style="display:none;">
		<div>
			<p>Это первое окно. Откройте второе с кнопкой «Назад»:</p>
			<button class="btn btn-primary" onclick="$.xpopup.open({
					type:'inline',
					headerCaption:'Окно 2',
					backBtn:true,
					content:'#multi-content-4-back'
				}, this)">Открыть окно с кнопкой Назад</button>
		</div>
	</div>

	<div id="multi-content-4-back" style="display:none;">
		<div>
			<p>Это второе окно с кнопкой «Назад» в шапке.</p>
		</div>
	</div>

	<!-- Пример 5 -->
	<div id="multi-content-5a" style="display:none;">
		<div>
			<p>Это родительское окно (canBeParent: true).</p>
			<button class="btn btn-primary" onclick="$.xpopup.open({
					type:'inline',
					headerCaption:'Дочернее окно',
					backBtn:true,
					content:'#multi-content-5-child'
				}, this)">Открыть дочернее окно</button>
		</div>
	</div>

	<div id="multi-content-5b" style="display:none;">
		<div>
			<p>Это окно с <code>canBeParent: false</code>.</p>
			<p>Окно, открытое отсюда, <strong>не будет</strong> иметь кнопки «Назад».</p>
			<button class="btn btn-primary" onclick="$.xpopup.open({
					type:'inline',
					headerCaption:'Окно без родителя',
					backBtn:true,
					content:'#multi-content-5-orphan'
				}, this)">Открыть окно</button>
		</div>
	</div>

	<div id="multi-content-5-child" style="display:none;">
		<div>
			<p>Это дочернее окно. Кнопка «Назад» в шапке вернёт к родителю.</p>
		</div>
	</div>

	<div id="multi-content-5-orphan" style="display:none;">
		<div>
			<p>Это окно без родителя. Кнопки «Назад» нет, потому что <code>canBeParent: false</code>.</p>
		</div>
	</div>

</div>
<?php

$pageBody = ob_get_clean();
