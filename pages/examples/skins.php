<?php
$pageTitle = "XPopup / Примеры / Скины";

ob_start();
?>
<div class="container">
	<?php print buildContentHeader(); ?>
	<?php print buildContentBreadcrumb(); ?>

	<h1>Скины и модификаторы</h1>
	<p class="lead">
		XPopup поставляется с набором готовых скинов и модификаторов, которые можно комбинировать
		для создания нужного внешнего вида. Скины управляются через опцию <code>skin</code>,
		модификаторы — через <code>skinMod</code>.
	</p>

	<h2>Встроенные скины</h2>

	<div class="cards">

		<!-- Скин: default -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Default (базовый) <a class="anchor-link" href="#skin-default">#</a></h3>
				<p class="card-text">
					Базовый скин со светлой шапкой, скруглёнными углами и тенью.
					Подходит для большинства случаев. Включён по умолчанию.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-skin-default">Показать</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-skin-default").click(function() {
						$.xpopup.open({
							type: 'inline',
							skin: 'default',
							headerCaption: 'Default скин',
							headerSubcaption: 'Базовый скин по умолчанию',
							content: '#skins-content'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'default', `
$.xpopup.open({
    skin: 'default',
    headerCaption: 'Default скин',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>

		<!-- Скин: default-dark -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Default Dark (тёмный) <a class="anchor-link" href="#skin-default-dark">#</a></h3>
				<p class="card-text">
					Тёмная версия базового скина. Тёмный фон, светлый текст.
					Подходит для тёмных интерфейсов.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-skin-default-dark">Показать</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-skin-default-dark").click(function() {
						$.xpopup.open({
							type: 'inline',
							skin: 'default-dark',
							headerCaption: 'Default Dark скин',
							headerSubcaption: 'Тёмная версия',
							content: '#skins-content'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'default-dark', `
$.xpopup.open({
    skin: 'default-dark',
    headerCaption: 'Default Dark скин',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>

		<!-- Скин: strong -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Strong (строгий) <a class="anchor-link" href="#skin-strong">#</a></h3>
				<p class="card-text">
					Светлый строгий скин. Заголовок uppercase, без скруглений.
					Подходит для корпоративных интерфейсов.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-skin-strong">Показать</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-skin-strong").click(function() {
						$.xpopup.open({
							type: 'inline',
							skin: 'strong',
							headerCaption: 'Strong скин',
							headerSubcaption: 'Строгий стиль',
							content: '#skins-content'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'strong', `
$.xpopup.open({
    skin: 'strong',
    headerCaption: 'Strong скин',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>

		<!-- Скин: vk -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">VK (ВКонтакте) <a class="anchor-link" href="#skin-vk">#</a></h3>
				<p class="card-text">
					Стиль ВКонтакте: синяя шапка с белым текстом, светлый контент.
					Узнаваемый стиль для пользователей VK.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-skin-vk">Показать</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-skin-vk").click(function() {
						$.xpopup.open({
							type: 'inline',
							skin: 'vk',
							headerCaption: 'VK скин',
							headerSubcaption: 'Стиль ВКонтакте',
							content: '#skins-content'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'vk', `
$.xpopup.open({
    skin: 'vk',
    headerCaption: 'VK скин',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>

		<!-- Скин: lite -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Lite (лёгкий) <a class="anchor-link" href="#skin-lite">#</a></h3>
				<p class="card-text">
					Лёгкий скин без фона и отступов. Используется по умолчанию для
					изображений и iframe. Минималистичный дизайн.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-skin-lite">Показать</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-skin-lite").click(function() {
						$.xpopup.open({
							type: 'inline',
							skin: 'lite',
							headerCaption: 'Lite скин',
							headerSubcaption: 'Лёгкий стиль',
							content: '#skins-content'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'lite', `
$.xpopup.open({
    skin: 'lite',
    headerCaption: 'Lite скин',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>

		<!-- Скин: ios -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">iOS <a class="anchor-link" href="#skin-ios">#</a></h3>
				<p class="card-text">
					Стиль современных iOS-попапов: размытый фон (backdrop-filter), большие скругления,
					системный шрифт San Francisco.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-skin-ios">Показать</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-skin-ios").click(function() {
						$.xpopup.open({
							type: 'inline',
							skin: 'ios',
							headerCaption: 'iOS скин',
							headerSubcaption: 'Размытый фон и скругления',
							content: '#skins-content'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'ios', `
$.xpopup.open({
    skin: 'ios',
    headerCaption: 'iOS скин',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>

		<!-- Скин: material3 -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Material 3 <a class="anchor-link" href="#skin-material3">#</a></h3>
				<p class="card-text">
					Стиль Material Design 3: крупные скругления, тени с elevation,
					цветовая схема M3 (фиолетовый акцент).
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-skin-material3">Показать</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-skin-material3").click(function() {
						$.xpopup.open({
							type: 'inline',
							skin: 'material3',
							headerCaption: 'Material 3 скин',
							headerSubcaption: 'Material Design 3',
							content: '#skins-content'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'material3', `
$.xpopup.open({
    skin: 'material3',
    headerCaption: 'Material 3 скин',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>

		<!-- Скин: ya -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Яндекс (YA) <a class="anchor-link" href="#skin-ya">#</a></h3>
				<p class="card-text">
					Стиль Яндекс попапов: белый фон, заметная тень, минималистичная шапка,
					акцентный красный (#fc3f1d).
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-skin-ya">Показать</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-skin-ya").click(function() {
						$.xpopup.open({
							type: 'inline',
							skin: 'ya',
							headerCaption: 'Яндекс скин',
							headerSubcaption: 'Стиль Яндекс',
							content: '#skins-content'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'ya', `
$.xpopup.open({
    skin: 'ya',
    headerCaption: 'Яндекс скин',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>


		<!-- Скин: gos -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">GosUslugi (GosUslugi) <a class="anchor-link" href="#skin-gos">#</a></h3>
				<p class="card-text">
					Стиль GosUslugi.ru попапов: белый фон, тонкая тень, минималистичная шапка, кнопка закрытия — тонкий крестик
					акцентный синий (#2567b3).
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-skin-gos">Показать</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-skin-gos").click(function() {
						$.xpopup.open({
							type: 'inline',
							skin: 'gos',
							headerCaption: 'ГосУслуги скин',
							headerSubcaption: 'Стиль ГосУслуги',
							content: '#skins-content'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'gos', `
$.xpopup.open({
    skin: 'gos',
    headerCaption: 'ГосУслуги скин',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>		

	</div><!-- /.cards -->

	<!-- ============================================================ -->
	<h2>Модификаторы скинов (skinMod)</h2>
	<p>Модификаторы можно комбинировать с любым скином через точку: <code>skinMod: 'no-border.header-center'</code></p>
	<!-- ============================================================ -->

	<div class="cards">

		<!-- Модификатор: no-border -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">no-border <a class="anchor-link" href="#skinmod-no-border">#</a></h3>
				<p class="card-text">
					Убирает внутренние отступы у контента. Полезно для изображений или кастомной вёрстки.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-skinmod-no-border">Показать</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-skinmod-no-border").click(function() {
						$.xpopup.open({
							type: 'inline',
							skin: 'default',
							skinMod: 'no-border',
							headerCaption: 'no-border',
							content: '#skins-content-no-padding'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'no-border', `
$.xpopup.open({
    skin: 'default',
    skinMod: 'no-border',
    headerCaption: 'Без отступов',
    content: '#skins-content-no-padding'
});
					`);
				</script>
			</div>
		</div>

		<!-- Модификатор: header-center -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">header-center <a class="anchor-link" href="#skinmod-header-center">#</a></h3>
				<p class="card-text">
					Центрирует заголовок в шапке.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-skinmod-header-center">Показать</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-skinmod-header-center").click(function() {
						$.xpopup.open({
							type: 'inline',
							skin: 'default',
							skinMod: 'header-center',
							headerCaption: 'По центру',
							content: '#skins-content'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'header-center', `
$.xpopup.open({
    skin: 'default',
    skinMod: 'header-center',
    headerCaption: 'Заголовок по центру',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>

		<!-- Модификатор: header-uppercase -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">header-uppercase <a class="anchor-link" href="#skinmod-header-uppercase">#</a></h3>
				<p class="card-text">
					Делает заголовок заглавными буквами.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-skinmod-header-uppercase">Показать</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-skinmod-header-uppercase").click(function() {
						$.xpopup.open({
							type: 'inline',
							skin: 'default',
							skinMod: 'header-uppercase',
							headerCaption: 'Uppercase заголовок',
							content: '#skins-content'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'header-uppercase', `
$.xpopup.open({
    skin: 'default',
    skinMod: 'header-uppercase',
    headerCaption: 'Uppercase',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>

		<!-- Модификатор: header-bold -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">header-bold <a class="anchor-link" href="#skinmod-header-bold">#</a></h3>
				<p class="card-text">
					Делает заголовок жирным.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-skinmod-header-bold">Показать</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-skinmod-header-bold").click(function() {
						$.xpopup.open({
							type: 'inline',
							skin: 'default',
							skinMod: 'header-bold',
							headerCaption: 'Жирный заголовок',
							content: '#skins-content'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'header-bold', `
$.xpopup.open({
    skin: 'default',
    skinMod: 'header-bold',
    headerCaption: 'Жирный заголовок',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>

		<!-- Комбинация модификаторов -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Комбинация модификаторов <a class="anchor-link" href="#skinmod-combo">#</a></h3>
				<p class="card-text">
					Модификаторы можно комбинировать через точку: <code>skinMod: 'header-center.header-uppercase.header-bold'</code>.
				</p>
				<p class="card-text">
					А также комбинировать с любым скином, например <code>skin: 'vk', skinMod: 'header-center'</code>.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-skinmod-combo">Default + 3 модификатора</button>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-skinmod-combo-vk">VK + header-center</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-skinmod-combo").click(function() {
						$.xpopup.open({
							type: 'inline',
							skin: 'default',
							skinMod: 'header-center.header-uppercase.header-bold',
							headerCaption: 'Все модификаторы',
							content: '#skins-content'
						}, this);
					});
					$(".b-xpopup-trigger-skinmod-combo-vk").click(function() {
						$.xpopup.open({
							type: 'inline',
							skin: 'vk',
							skinMod: 'header-center',
							headerCaption: 'VK + центр',
							content: '#skins-content'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Комбинация модификаторов', `
$.xpopup.open({
    skin: 'default',
    skinMod: 'header-center.header-uppercase.header-bold',
    headerCaption: 'Все модификаторы',
    content: '#skins-content'
});
					`);
					printCodeSnippet('javascript', 'VK + модификатор', `
$.xpopup.open({
    skin: 'vk',
    skinMod: 'header-center',
    headerCaption: 'VK с центрированным заголовком',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>

	</div><!-- /.cards -->

	<!-- ============================================================ -->
	<h2>Сравнение всех скинов</h2>
	<p>Ниже таблица сравнения ключевых особенностей каждого скина.</p>
	<!-- ============================================================ -->

	<div class="table-responsive">
		<table class="table table-striped table-bordered">
			<thead class="thead-light">
				<tr>
					<th>Скин</th>
					<th>Шапка</th>
					<th>Скругления</th>
					<th>Тень</th>
					<th>Отступы</th>
					<th>Особенности</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><code>default</code></td>
					<td>Светлая (#fafafa), чёрный текст</td>
					<td>5px</td>
					<td>Есть</td>
					<td>20px</td>
					<td>Базовый светлый скин</td>
				</tr>
				<tr>
					<td><code>default-dark</code></td>
					<td>Тёмная (#2d2d2d), серый текст</td>
					<td>5px</td>
					<td>Есть</td>
					<td>20px</td>
					<td>Тёмная версия default</td>
				</tr>
				<tr>
					<td><code>strong</code></td>
					<td>Белая (#fff), uppercase, чёрный текст</td>
					<td>Нет</td>
					<td>Есть</td>
					<td>20px</td>
					<td>Корпоративный стиль</td>
				</tr>
				<tr>
					<td><code>vk</code></td>
					<td>Синяя (#5a88bd), белый текст</td>
					<td>Нет</td>
					<td>Есть</td>
					<td>20px</td>
					<td>Стиль ВКонтакте</td>
				</tr>
				<tr>
					<td><code>lite</code></td>
					<td>Прозрачная, белый текст</td>
					<td>Нет</td>
					<td>Нет</td>
					<td>0</td>
					<td>Для изображений и iframe</td>
				</tr>
				<tr>
					<td><code>ios</code></td>
					<td>Прозрачная, чёрный текст</td>
					<td>14px</td>
					<td>Лёгкая + blur</td>
					<td>20px</td>
					<td>Размытый фон, San Francisco</td>
				</tr>
				<tr>
					<td><code>material3</code></td>
					<td>Светлая (#f7f2fa), чёрный текст</td>
					<td>16px</td>
					<td>Elevation M3</td>
					<td>24px</td>
					<td>Material Design 3, Roboto</td>
				</tr>
				<tr>
					<td><code>ya</code></td>
					<td>Белая (#fff), чёрный текст</td>
					<td>8px</td>
					<td>Заметная</td>
					<td>20px</td>
					<td>Стиль Яндекс, акцент #fc3f1d</td>
				</tr>
				<tr>
					<td><code>gos</code></td>
					<td>Белая (#fff), чёрный текст</td>
					<td>48px</td>
					<td>Тонкая</td>
					<td>24px</td>
					<td>Стиль ГосУслуги, акцент #2567b3</td>
				</tr>
			</tbody>
		</table>
	</div>

	<!-- Скрытый контент для примеров -->
	<div id="skins-content" style="display:none;">
		<div style="padding:10px;">
			<p>Это демонстрационный контент для просмотра скина.</p>
			<p>Обратите внимание на оформление шапки, цвет фона, скругления углов и тень окна.</p>
			<p>Каждый скин имеет свои уникальные особенности.</p>
		</div>
	</div>

	<div id="skins-content-no-padding" style="display:none;">
		<div style="background:#f0f0f0; padding:0;">
			<p style="margin:0; padding:15px;">Контент без внутренних отступов (no-border).</p>
		</div>
	</div>

</div>
<?php

$pageBody = ob_get_clean();
