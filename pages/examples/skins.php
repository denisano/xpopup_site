<?php
$pageTitle = "XPopup / Примеры / Скины";

ob_start();
?>
<style>
	/* Демо: тема шапки через CSS-переменные для окна с extraClass: 'xpopup-header-theme'.
	   Селектор с двумя классами перекрывает переменные скина .b-xpopup_skin_* */
	.b-xpopup.xpopup-header-theme {
		--xpopup__header_background: #eef2ff;
		--xpopup__header_color: #1e1b4b;
		--xpopup__header_border-bottom: 1px solid #c7d2fe;
		--xpopup__header_icon_color: #4338ca;
		--xpopup__header_subcaption_color: rgba(30, 27, 75, 0.72);
		--xpopup__header_link_hover_color: #4338ca;
		--xpopup__header_text_shadow: none;
		--xpopup__header_sticked_background: #eef2ff;
	}
	.b-xpopup.xpopup-header-theme.b-xpopup_dark-mode_true {
		--xpopup__header_background: #1e1b4b;
		--xpopup__header_color: #e0e7ff;
		--xpopup__header_border-bottom: 1px solid #3730a3;
		--xpopup__header_icon_color: #c7d2fe;
		--xpopup__header_subcaption_color: rgba(224, 231, 255, 0.72);
		--xpopup__header_link_hover_color: #c7d2fe;
		--xpopup__header_sticked_background: #1e1b4b;
	}

	/* Демо 1: шапка в цвет контента (скин default), без разделительной линии */
	.b-xpopup.xpopup-flat-header {
		--xpopup__header_background: var(--xpopup_background);
		--xpopup__header_border-bottom: none;
	}

	/* Демо 2: градиентная шапка */
	.b-xpopup.xpopup-gradient-header {
		--xpopup__header_background: linear-gradient(
			90deg,
			#ed2a8a 0%,
			#a12a9d 52%,
			#4c2b98 100%
		);
		--xpopup__header_color: #fff;
		--xpopup__header_icon_color: #fff;
		--xpopup__header_subcaption_color: rgba(255, 255, 255, 0.8);
		--xpopup__header_border-bottom: none;
		--xpopup__header_text_shadow: none;
	}
</style>
<div>
	<h1>Скины и модификаторы</h1>
	<p class="lead">
		XPopup поставляется с 11 светлыми скинами и их 11 тёмными версиями (всего 22), а также
		модификаторами, которые можно комбинировать. Скины управляются через опцию <code>skin</code>
		(включая <code>'auto'</code> — выбор под платформу), тема — через
		<code>darkMode: 'light'</code> / <code>darkMode: 'dark'</code> / <code>darkMode: 'auto'</code>
		(по системной теме с живым переключением) или суффикс <code>-dark</code> в имени скина,
		модификаторы — через <code>skinMod</code>.
	</p>
	<p>
		Хотите добавить собственный скин (светлую и тёмную версию) или свой модификатор?
		Смотрите отдельное руководство:
		<a href="<?= pageUrl('examples/custom-skins') ?>">Свои скины и модификаторы</a>.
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
						XPopup.open({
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
XPopup.open({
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
						XPopup.open({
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
XPopup.open({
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
						XPopup.open({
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
XPopup.open({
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
						XPopup.open({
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
XPopup.open({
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
						XPopup.open({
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
XPopup.open({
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
						XPopup.open({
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
XPopup.open({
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
						XPopup.open({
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
XPopup.open({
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
						XPopup.open({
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
XPopup.open({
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
						XPopup.open({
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
XPopup.open({
    skin: 'gos',
    headerCaption: 'ГосУслуги скин',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>		

		<!-- Скин: windows -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Windows 11 <a class="anchor-link" href="#skin-windows">#</a></h3>
				<p class="card-text">
					Стиль Windows 11 (Fluent Design): шрифт Segoe UI, скругления 8px,
					полупрозрачная шапка и системный синий акцент <code>#0067c0</code>.
				</p>
				<div>
					<button class="btn btn-xs btn-primary js-skins-light" data-skin="windows">Показать</button>
				</div>
			</div>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'windows', `
XPopup.open({
    skin: 'windows',
    headerCaption: 'Windows 11 скин',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>

		<!-- Скин: linux-gnome -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Linux GNOME <a class="anchor-link" href="#skin-linux-gnome">#</a></h3>
				<p class="card-text">
					Стиль GNOME / Adwaita: шрифт Cantarell, скругления 12px,
					синий акцент <code>#3584e4</code>.
				</p>
				<div>
					<button class="btn btn-xs btn-primary js-skins-light" data-skin="linux-gnome">Показать</button>
				</div>
			</div>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'linux-gnome', `
XPopup.open({
    skin: 'linux-gnome',
    headerCaption: 'Linux GNOME скин',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>

		<!-- Скин: macos -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">macOS <a class="anchor-link" href="#skin-macos">#</a></h3>
				<p class="card-text">
					Стиль macOS (Big Sur и новее): системный шрифт San Francisco,
					скругления 12px, синий акцент <code>#007aff</code>.
				</p>
				<div>
					<button class="btn btn-xs btn-primary js-skins-light" data-skin="macos">Показать</button>
				</div>
			</div>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'macos', `
XPopup.open({
    skin: 'macos',
    headerCaption: 'macOS скин',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>

	</div><!-- /.cards -->

	<script>
		$(document).ready(function() {
			$(".js-skins-light").click(function() {
				var skin = $(this).attr("data-skin");
				XPopup.open({
					type: 'inline',
					skin: skin,
					headerCaption: 'Скин ' + skin,
					headerSubcaption: 'Системный скин',
					content: '#skins-content'
				}, this);
			});
		});
	</script>


	<!-- ============================================================ -->
	<h2 id="dark-mode">Тёмные версии скинов и <code>darkMode</code></h2>
	<p>
		У каждого из 11 скинов есть тёмная версия: <code>default-dark</code>, <code>strong-dark</code>,
		<code>vk-dark</code>, <code>lite-dark</code>, <code>ios-dark</code>, <code>material3-dark</code>,
		<code>ya-dark</code>, <code>gos-dark</code>, <code>windows-dark</code>,
		<code>linux-gnome-dark</code>, <code>macos-dark</code>. Включить её можно явно (имя скина
		с суффиксом <code>-dark</code>), значением <code>darkMode: 'dark'</code> — плагин добавит
		<code>-dark</code> к имени скина, если он ещё не тёмный, — или режимом <code>darkMode: 'auto'</code>.
		Опция <code>darkMode</code> принимает строки <code>'light'</code> (по умолчанию), <code>'dark'</code>
		и <code>'auto'</code>.
	</p>
	<div class="alert alert-info">
		<strong><code>darkMode: 'auto'</code></strong> — плагин сам выбирает тему по системной настройке
		<code>prefers-color-scheme: dark</code> и переключает уже открытые окна в реальном времени
		при смене темы в ОС (без перезагрузки контента). Если <code>matchMedia</code> недоступен,
		используется светлая тема. Явные <code>'light'</code> / <code>'dark'</code>
		фиксируют режим.
	</div>

	<div class="cards">
		<div class="card">
			<div class="card-body">
				<h3 class="card-title" id="skinmod-darkmode"><code>darkMode: 'dark'</code> <a class="anchor-link" href="#skinmod-darkmode">#</a></h3>
				<p class="card-text">
					Один и тот же скин в светлом и тёмном варианте, а также явное указание тёмного скина.
				</p>
				<div>
					<button class="btn btn-xs btn-primary js-skins-light-default">default (светлый)</button>
					<button class="btn btn-xs btn-primary js-skins-darkmode-default">default + darkMode: 'dark'</button>
					<button class="btn btn-xs btn-primary js-skins-darkmode-vk">vk + darkMode: 'dark'</button>
					<button class="btn btn-xs btn-primary js-skins-darkmode-auto">darkMode: 'auto' (по системной теме)</button>
					<button class="btn btn-xs btn-primary js-skins-explicit-vk-dark">skin: 'vk-dark'</button>
				</div>
				<p class="card-text mt-2 mb-0">Все тёмные скины явно:</p>
				<div>
					<button class="btn btn-xs btn-outline-secondary js-skins-dark" data-skin="default-dark">default-dark</button>
					<button class="btn btn-xs btn-outline-secondary js-skins-dark" data-skin="strong-dark">strong-dark</button>
					<button class="btn btn-xs btn-outline-secondary js-skins-dark" data-skin="vk-dark">vk-dark</button>
					<button class="btn btn-xs btn-outline-secondary js-skins-dark" data-skin="lite-dark">lite-dark</button>
					<button class="btn btn-xs btn-outline-secondary js-skins-dark" data-skin="ios-dark">ios-dark</button>
					<button class="btn btn-xs btn-outline-secondary js-skins-dark" data-skin="material3-dark">material3-dark</button>
					<button class="btn btn-xs btn-outline-secondary js-skins-dark" data-skin="ya-dark">ya-dark</button>
					<button class="btn btn-xs btn-outline-secondary js-skins-dark" data-skin="gos-dark">gos-dark</button>
					<button class="btn btn-xs btn-outline-secondary js-skins-dark" data-skin="windows-dark">windows-dark</button>
					<button class="btn btn-xs btn-outline-secondary js-skins-dark" data-skin="linux-gnome-dark">linux-gnome-dark</button>
					<button class="btn btn-xs btn-outline-secondary js-skins-dark" data-skin="macos-dark">macos-dark</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".js-skins-light-default").click(function() {
						XPopup.open({
							type: 'inline',
							skin: 'default',
							darkMode: 'light',
							headerCaption: 'default (светлый)',
							headerSubcaption: "darkMode: 'light'",
							content: '#skins-content'
						}, this);
					});
					$(".js-skins-darkmode-default").click(function() {
						XPopup.open({
							type: 'inline',
							skin: 'default',
							darkMode: 'dark',
							headerCaption: 'default-dark',
							headerSubcaption: "скин default + darkMode: 'dark'",
							content: '#skins-content'
						}, this);
					});
					$(".js-skins-darkmode-vk").click(function() {
						XPopup.open({
							type: 'inline',
							skin: 'vk',
							darkMode: 'dark',
							headerCaption: 'vk-dark',
							headerSubcaption: "скин vk + darkMode: 'dark'",
							content: '#skins-content'
						}, this);
					});
					$(".js-skins-darkmode-auto").click(function() {
						XPopup.open({
							type: 'inline',
							skin: 'vk',
							darkMode: 'auto',
							headerCaption: 'darkMode: auto',
							headerSubcaption: 'Тема следует системной настройке',
							content: '#skins-content'
						}, this);
					});
					$(".js-skins-explicit-vk-dark").click(function() {
						XPopup.open({
							type: 'inline',
							skin: 'vk-dark',
							headerCaption: 'vk-dark',
							headerSubcaption: "явный skin: 'vk-dark'",
							content: '#skins-content'
						}, this);
					});
					$(".js-skins-dark").click(function() {
						var skin = $(this).attr("data-skin");
						XPopup.open({
							type: 'inline',
							skin: skin,
							headerCaption: skin,
							headerSubcaption: 'Тёмная версия скина',
							content: '#skins-content'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Тёмная тема: явно, флагом и по системе', `
// Явно тёмный скин
XPopup.open({
    skin: 'vk-dark',
    headerCaption: 'VK Dark',
    content: '#skins-content'
});

// Значение darkMode: 'dark' добавляет -dark к имени скина
XPopup.open({
    skin: 'vk',
    darkMode: 'dark',        // -> vk-dark
    headerCaption: 'VK Dark',
    content: '#skins-content'
});

// Авторежим: тема следует системной prefers-color-scheme: dark
// (уже открытые окна переключаются в реальном времени)
XPopup.open({
    skin: 'vk',
    darkMode: 'auto',        // 'light' | 'dark' | 'auto'
    headerCaption: 'VK Auto',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>
	</div>

	<!-- ============================================================ -->
	<h2 id="skin-auto">Автовыбор скина по платформе (<code>skin: 'auto'</code>)</h2>
	<p>
		Значение <code>skin: 'auto'</code> — специальная команда выбрать системный скин
		под платформу пользователя. Его можно комбинировать с <code>darkMode: 'auto'</code>,
		чтобы получить оформление, максимально близкое к системному.
	</p>
	<div class="table-responsive">
		<table class="table table-striped table-bordered">
			<thead class="thead-light">
				<tr>
					<th>Платформа</th>
					<th>Скин</th>
				</tr>
			</thead>
			<tbody>
				<tr><td>iOS / iPadOS</td><td><code>ios</code></td></tr>
				<tr><td>Android</td><td><code>material3</code></td></tr>
				<tr><td>Windows</td><td><code>windows</code></td></tr>
				<tr><td>Linux</td><td><code>linux-gnome</code></td></tr>
				<tr><td>macOS</td><td><code>macos</code></td></tr>
				<tr><td>Неизвестная платформа</td><td><code>default</code></td></tr>
			</tbody>
		</table>
	</div>
	<p class="text-muted">
		Платформа определяется по <code>navigator.userAgent</code> / <code>navigator.platform</code>
		(включая iPadOS, который может представляться как macOS при наличии touch-точек).
		Android проверяется раньше Linux, так как его User-Agent содержит слово Linux.
	</p>

	<div class="cards">
		<div class="card">
			<div class="card-body">
				<h3 class="card-title" id="skin-auto-demo"><code>skin: 'auto'</code> <a class="anchor-link" href="#skin-auto-demo">#</a></h3>
				<p class="card-text">
					Системный скин под текущую платформу. В связке с <code>darkMode: 'auto'</code>
					окно следует системной теме и переключается на лету.
				</p>
				<div>
					<button class="btn btn-xs btn-primary js-skins-auto">skin: 'auto' + darkMode: 'auto'</button>
					<button class="btn btn-xs btn-primary js-skins-auto-light">skin: 'auto' (светлый)</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".js-skins-auto").click(function() {
						XPopup.open({
							type: 'inline',
							skin: 'auto',
							darkMode: 'auto',
							headerCaption: 'skin: auto',
							headerSubcaption: 'Системный скин и тема по системе',
							content: '#skins-content'
						}, this);
					});
					$(".js-skins-auto-light").click(function() {
						XPopup.open({
							type: 'inline',
							skin: 'auto',
							darkMode: 'light',
							headerCaption: 'skin: auto',
							headerSubcaption: 'Системный скин, светлая тема',
							content: '#skins-content'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', "skin: 'auto' и darkMode: 'auto'", `
XPopup.open({
    skin: 'auto',          // ios | material3 | windows | linux-gnome | macos | default
    darkMode: 'auto',      // светлая/тёмная по prefers-color-scheme
    headerCaption: 'Системное окно',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>
	</div>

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
						XPopup.open({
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
XPopup.open({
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
						XPopup.open({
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
XPopup.open({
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
						XPopup.open({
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
XPopup.open({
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
						XPopup.open({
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
XPopup.open({
    skin: 'default',
    skinMod: 'header-bold',
    headerCaption: 'Жирный заголовок',
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>

		<!-- Модификатор: with-border -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">with-border <a class="anchor-link" href="#skinmod-with-border">#</a></h3>
				<p class="card-text">
					Принудительно задаёт внутренние отступы контента <code>20px</code> даже у скина/состояния,
					где они были убраны. Полезно вместе с <code>no-border</code> или <code>lite</code>, когда нужен
					контент с полями.
				</p>
				<div>
					<button class="btn btn-xs btn-primary js-skins-mod-with-border">Показать</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".js-skins-mod-with-border").click(function() {
						XPopup.open({
							type: 'inline',
							skin: 'lite',
							skinMod: 'with-border',
							headerCaption: 'with-border',
							headerSubcaption: 'lite + принудительные отступы 20px',
							content: '#skins-content'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'with-border', `
XPopup.open({
    skin: 'lite',
    skinMod: 'with-border',      // padding: 20px !important
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>

		<!-- Модификатор: big-padding -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">big-padding <a class="anchor-link" href="#skinmod-big-padding">#</a></h3>
				<p class="card-text">
					Увеличенные отступы на десктопе (<code>min-width: 768px</code>): контент <code>40px</code>,
					шапка и подвал просторнее. На мобильных остаются обычные отступы.
				</p>
				<div>
					<button class="btn btn-xs btn-primary js-skins-mod-big-padding">Показать</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".js-skins-mod-big-padding").click(function() {
						XPopup.open({
							type: 'inline',
							skin: 'default',
							skinMod: 'big-padding',
							headerCaption: 'big-padding',
							headerSubcaption: 'Увеличенные отступы',
							content: '#skins-content'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'big-padding', `
XPopup.open({
    skin: 'default',
    skinMod: 'big-padding',      // на >=768px контент 40px
    content: '#skins-content'
});
					`);
				</script>
			</div>
		</div>

		<!-- Модификатор: content-background-transparent -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">content-background-transparent <a class="anchor-link" href="#skinmod-content-background-transparent">#</a></h3>
				<p class="card-text">
					Делает прозрачным фон контейнера и контента (<code>background: unset</code>) —
					полезно, если фон хотите задать сами или использовать эффекты подложки.
				</p>
				<div>
					<button class="btn btn-xs btn-primary js-skins-mod-content-bg-transparent">Показать</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".js-skins-mod-content-bg-transparent").click(function() {
						XPopup.open({
							type: 'inline',
							skin: 'default',
							skinMod: 'content-background-transparent',
							headerCaption: 'content-background-transparent',
							headerSubcaption: 'Прозрачный фон контента',
							content: '#skins-content-transparent'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'content-background-transparent', `
XPopup.open({
    skin: 'default',
    skinMod: 'content-background-transparent',
    content: '#skins-content-transparent'
});
					`);
				</script>
			</div>
		</div>

		<!-- Модификатор: content-container-overflow -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">content-container-overflow <a class="anchor-link" href="#skinmod-content-container-overflow">#</a></h3>
				<p class="card-text">
					Принудительно включает <code>overflow: hidden</code> у контейнера контента
					(<code>!important</code>) — чтобы дочерние элементы не выходили за границы окна.
				</p>
				<div>
					<button class="btn btn-xs btn-primary js-skins-mod-content-overflow">Показать</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".js-skins-mod-content-overflow").click(function() {
						XPopup.open({
							type: 'inline',
							skin: 'default',
							skinMod: 'content-container-overflow',
							headerCaption: 'content-container-overflow',
							headerSubcaption: 'overflow: hidden у контейнера',
							content: '#skins-content-overflow'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'content-container-overflow', `
XPopup.open({
    skin: 'default',
    skinMod: 'content-container-overflow',   // overflow: hidden !important
    content: '#skins-content-overflow'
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
						XPopup.open({
							type: 'inline',
							skin: 'default',
							skinMod: 'header-center.header-uppercase.header-bold',
							headerCaption: 'Все модификаторы',
							content: '#skins-content'
						}, this);
					});
					$(".b-xpopup-trigger-skinmod-combo-vk").click(function() {
						XPopup.open({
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
XPopup.open({
    skin: 'default',
    skinMod: 'header-center.header-uppercase.header-bold',
    headerCaption: 'Все модификаторы',
    content: '#skins-content'
});
					`);
					printCodeSnippet('javascript', 'VK + модификатор', `
XPopup.open({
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
	<p>Таблица сравнения светлых скинов; тёмные версии повторяют их геометрию и меняют палитру на тёмную.</p>

	<div class="table-responsive">
		<table class="table table-striped table-bordered">
			<thead class="thead-light">
				<tr>
					<th>Скин</th>
					<th>Шапка</th>
					<th>Скругления</th>
					<th>Тень</th>
					<th>Базовый отступ</th>
					<th>Особенности</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><code>default</code></td>
					<td><code>#fafafa</code>, чёрный текст</td>
					<td>16px</td>
					<td>Есть</td>
					<td>20px</td>
					<td>Базовый светлый скин</td>
				</tr>
				<tr>
					<td><code>strong</code></td>
					<td><code>#fff</code>, uppercase, чёрный текст</td>
					<td>0px</td>
					<td>Есть</td>
					<td>20px</td>
					<td>Строгий корпоративный стиль</td>
				</tr>
				<tr>
					<td><code>vk</code></td>
					<td><code>#5a88bd</code>, белый текст</td>
					<td>12px</td>
					<td>Есть</td>
					<td>20px</td>
					<td>Стиль ВКонтакте</td>
				</tr>
				<tr>
					<td><code>lite</code></td>
					<td>Прозрачная, белый текст</td>
					<td>0px</td>
					<td>Нет</td>
					<td>15px</td>
					<td>Для изображений и iframe</td>
				</tr>
				<tr>
					<td><code>ios</code></td>
					<td>Прозрачная; при прилипании — <code>#f2f2f7</code>, чёрный текст</td>
					<td>14px</td>
					<td>Лёгкая + blur</td>
					<td>20px</td>
					<td>Размытый светлый фон, системный шрифт</td>
				</tr>
				<tr>
					<td><code>material3</code></td>
					<td><code>#f7f2fa</code>, чёрный текст</td>
					<td>16px</td>
					<td>Elevation M3</td>
					<td>24px</td>
					<td>Material Design 3</td>
				</tr>
				<tr>
					<td><code>ya</code></td>
					<td><code>#fff</code>, чёрный текст</td>
					<td>8px</td>
					<td>Заметная</td>
					<td>20px</td>
					<td>Стиль Яндекс, акцент <code>#fc3f1d</code></td>
				</tr>
				<tr>
					<td><code>gos</code></td>
					<td><code>#fff</code>, тёмный текст</td>
					<td>4px</td>
					<td>Тонкая</td>
					<td>24px</td>
					<td>Стиль Госуслуги, синий акцент</td>
				</tr>
				<tr>
					<td><code>windows</code></td>
					<td><code>#f3f3f3</code>, тёмный текст</td>
					<td>8px</td>
					<td>Мягкая + рамка</td>
					<td>20px</td>
					<td>Windows 11 Fluent, акцент <code>#0067c0</code></td>
				</tr>
				<tr>
					<td><code>linux-gnome</code></td>
					<td><code>#ebebeb</code>, тёмный текст</td>
					<td>12px</td>
					<td>Мягкая + рамка</td>
					<td>20px</td>
					<td>GNOME / Adwaita, акцент <code>#3584e4</code></td>
				</tr>
				<tr>
					<td><code>macos</code></td>
					<td><code>#f6f6f6</code>, тёмный текст</td>
					<td>12px</td>
					<td>Мягкая + рамка</td>
					<td>20px</td>
					<td>macOS, акцент <code>#007aff</code></td>
				</tr>
			</tbody>
		</table>
	</div>

	<h3>Тёмные версии</h3>
	<div class="table-responsive">
		<table class="table table-striped table-bordered">
			<thead class="thead-light">
				<tr>
					<th>Светлый скин</th>
					<th>Тёмный скин</th>
					<th>Фон контента</th>
					<th>Шапка</th>
					<th>Текст</th>
				</tr>
			</thead>
			<tbody>
				<tr><td><code>default</code></td><td><code>default-dark</code></td><td><code>#1e1e1e</code></td><td><code>#2d2d2d</code></td><td><code>#e0e0e0</code></td></tr>
				<tr><td><code>strong</code></td><td><code>strong-dark</code></td><td><code>#1e1e1e</code></td><td><code>#2d2d2d</code></td><td><code>#e0e0e0</code></td></tr>
				<tr><td><code>vk</code></td><td><code>vk-dark</code></td><td><code>#222</code></td><td><code>#263f5c</code></td><td><code>#e0e0e0</code></td></tr>
				<tr><td><code>lite</code></td><td><code>lite-dark</code></td><td>прозрачный</td><td>прозрачная</td><td>белый</td></tr>
				<tr><td><code>ios</code></td><td><code>ios-dark</code></td><td><code>rgba(28,28,30,.92)</code></td><td>прозрачная; при прилипании — <code>#1c1c1e</code></td><td>белый</td></tr>
				<tr><td><code>material3</code></td><td><code>material3-dark</code></td><td><code>#1d1b20</code></td><td><code>#2b2930</code></td><td><code>#e6e1e5</code></td></tr>
				<tr><td><code>ya</code></td><td><code>ya-dark</code></td><td><code>#1a1a1a</code></td><td><code>#1a1a1a</code></td><td><code>#e0e0e0</code></td></tr>
				<tr><td><code>gos</code></td><td><code>gos-dark</code></td><td><code>#1a1d23</code></td><td><code>#1a1d23</code></td><td><code>#e8edf2</code></td></tr>
				<tr><td><code>windows</code></td><td><code>windows-dark</code></td><td><code>#202020</code></td><td><code>#2b2b2b</code></td><td><code>#f0f0f0</code></td></tr>
				<tr><td><code>linux-gnome</code></td><td><code>linux-gnome-dark</code></td><td><code>#242424</code></td><td><code>#303030</code></td><td><code>#f6f5f4</code></td></tr>
				<tr><td><code>macos</code></td><td><code>macos-dark</code></td><td><code>#28282a</code></td><td><code>#323235</code></td><td><code>#f5f5f7</code></td></tr>
			</tbody>
		</table>
	</div>

	<h2 id="skin-css-variables">CSS-переменные скинов</h2>
	<p>
		Скины и модификаторы построены на CSS-переменных <code>--xpopup__*</code> и <code>--xpopup_*</code>.
		Каждый скин задаёт их прямо на корневом боксе окна
		(<code>.b-xpopup.b-xpopup__box.b-xpopup_skin_*</code>), поэтому переопределять их нужно
		<strong>на том же боксе</strong> (или на его потомке): в <code>:root</code> значения скина
		перекроют их. Подключите свой CSS после <code>xpopup-skins.css</code> и используйте селекторы:
	</p>
	<ul>
		<li><code>.b-xpopup.b-xpopup__box</code> — для всех окон;</li>
		<li><code>.b-xpopup.b-xpopup_name_my-theme</code> — для окон с опцией <code>name: 'my-theme'</code>;</li>
		<li><code>.b-xpopup.my-theme</code> — для окон с <code>extraClass: 'my-theme'</code>;</li>
		<li><code>.b-xpopup.b-xpopup_dark-mode_true</code> — тёмный режим
			(<code>darkMode: 'dark'</code> или <code>'auto'</code> при тёмной системной теме).</li>
	</ul>
	<div class="table-responsive">
		<table class="table table-striped table-bordered">
			<thead class="thead-light">
				<tr>
					<th>Переменная</th>
					<th>Назначение</th>
				</tr>
			</thead>
			<tbody>
				<tr><td><code>--xpopup_border-radius</code></td><td>Скругление углов контейнера</td></tr>
				<tr><td><code>--xpopup_background</code></td><td>Фон контента окна</td></tr>
				<tr><td><code>--xpopup_box-shadow</code></td><td>Тень контейнера</td></tr>
				<tr><td><code>--xpopup_padding_base</code></td><td>Базовый отступ скина</td></tr>
				<tr><td><code>--xpopup__box_padding</code></td><td>Отступ вокруг контейнера</td></tr>
				<tr><td><code>--xpopup__header_height</code></td><td>Высота шапки</td></tr>
				<tr><td><code>--xpopup__header_background</code></td><td>Фон шапки</td></tr>
				<tr><td><code>--xpopup__header_color</code></td><td>Цвет текста шапки (заголовок, ссылки)</td></tr>
				<tr><td><code>--xpopup__header_border-bottom</code></td><td>Нижняя граница шапки</td></tr>
				<tr><td><code>--xpopup__header_font-size</code></td><td>Размер шрифта шапки</td></tr>
				<tr><td><code>--xpopup__header_font-weight</code></td><td>Жирность шрифта шапки</td></tr>
				<tr><td><code>--xpopup__header_icon_color</code></td><td>Единый цвет иконок шапки: закрытие (inside), «Назад», меню действий, подсказка. Если не задан — используются цвета скина</td></tr>
				<tr><td><code>--xpopup__header_subcaption_color</code></td><td>Цвет подзаголовка шапки. Если не задан — значение скина</td></tr>
				<tr><td><code>--xpopup__header_link_hover_color</code></td><td>Цвет ссылок шапки при наведении (скины <code>gos</code> / <code>gos-dark</code>)</td></tr>
				<tr><td><code>--xpopup__header_text_shadow</code></td><td>Тень текста шапки (скины <code>lite</code> / <code>lite-dark</code>; <code>none</code> — отключить)</td></tr>
				<tr><td><code>--xpopup__header_sticked_background</code></td><td>Фон залипающей шапки (<code>headerSticked: true</code>, скины <code>ios</code> / <code>ios-dark</code>)</td></tr>
				<tr><td><code>--xpopup__content_padding</code></td><td>Отступы контента</td></tr>
				<tr><td><code>--xpopup__content_color</code></td><td>Цвет текста контента</td></tr>
				<tr><td><code>--xpopup__footer_background</code></td><td>Фон подвала</td></tr>
				<tr><td><code>--xpopup__footer_border-top</code></td><td>Верхняя граница подвала</td></tr>
				<tr><td><code>--xpopup__footer_color</code></td><td>Цвет текста подвала</td></tr>
				<tr><td><code>--xpopup__close_type_inside</code></td><td>Цвет кнопки закрытия внутри окна</td></tr>
				<tr><td><code>--xpopup__ico_close_color</code></td><td>Крестик закрытия (inside)</td></tr>
				<tr><td><code>--xpopup__ico_close_color_outside</code></td><td>Крестик закрытия (outside)</td></tr>
				<tr><td><code>--xpopup__ico_back_color</code></td><td>Стрелка «Назад»</td></tr>
				<tr><td><code>--xpopup__ico_actions_color</code></td><td>Иконка меню действий</td></tr>
				<tr><td><code>--xpopup__ico_question_color</code></td><td>Иконка подсказки</td></tr>
				<tr><td><code>--xpopup__ico_arrow_left_color</code></td><td>Стрелка влево в галерее</td></tr>
				<tr><td><code>--xpopup__ico_arrow_right_color</code></td><td>Стрелка вправо в галерее</td></tr>
				<tr><td><code>--xpopup__close_outside_top / _left</code></td><td>Позиция внешней кнопки закрытия</td></tr>
				<tr><td><code>--xpopup__bg_background</code></td><td>Цвет затемнения подложки</td></tr>
				<tr><td><code>--xpopup__bg_blur</code></td><td>Радиус размытия подложки</td></tr>
				<tr><td><code>--xpopup-content-bg / -text / -border</code></td><td>Цвета контента для вложенных форм/элементов</td></tr>
				<tr><td><code>--xpopup-input-bg / -text / -border</code></td><td>Цвета полей ввода внутри окна</td></tr>
			</tbody>
		</table>
	</div>

	<script>
		printCodeSnippet('css', 'Переопределение переменных скина', `
/* Файл подключайте после xpopup-skins.css.
   Переменные скина заданы на корневом боксе, поэтому :root их не перекроет. */

/* Для всех окон */
.b-xpopup.b-xpopup__box {
    --xpopup_border-radius: 12px;
    --xpopup__header_background: #24292f;
    --xpopup__header_color: #fff;
    --xpopup__header_icon_color: #fff;
    --xpopup__header_subcaption_color: rgba(255, 255, 255, .75);
}

/* Только для окон с опцией name: 'my-theme' */
.b-xpopup.b-xpopup_name_my-theme {
    --xpopup__content_padding: 28px;
    --xpopup__bg_background: rgba(10, 20, 40, 0.75);
}

/* Или через extraClass: 'my-theme' (классы попадают на корневой бокс) */
.b-xpopup.my-theme {
    --xpopup__content_padding: 28px;
}
		`);
	</script>

	<h2 id="skin-header-color">Как изменить цвет шапки без нового скина</h2>
	<p>
		Для частого сценария — «своя» шапка у всех или отдельных окон — новый скин не нужен:
		достаточно переопределить несколько CSS-переменных на корневом боксе. Задайте
		<code>extraClass</code> (или <code>name</code>) окну и опишите цвета для светлого
		и тёмного режимов. Тёмный режим включается через <code>darkMode: 'dark'</code>,
		<code>'auto'</code> или тёмный скин, при этом на боксе появляется класс
		<code>b-xpopup_dark-mode_true</code>. При <code>darkMode: 'auto'</code> цвета
		переключаются на лету вместе с системной темой.
	</p>
	<p>
		<code>--xpopup__header_icon_color</code> меняет сразу все иконки шапки (крестик, «Назад»,
		меню действий, подсказку), а <code>--xpopup__header_subcaption_color</code> — подзаголовок.
		Для скина <code>ios</code> с залипающей шапкой дополнительно задайте
		<code>--xpopup__header_sticked_background</code>; для <code>gos</code> —
		<code>--xpopup__header_link_hover_color</code>; для <code>lite</code> можно убрать
		текстовую тень через <code>--xpopup__header_text_shadow: none</code>.
	</p>
	<p>
		<strong>Попробуйте:</strong> кнопки ниже открывают обычные окна XPopup с одним и тем же
		<code>extraClass: 'xpopup-header-theme'</code>, разными скинами и режимами темы.
	</p>
	<script>
		printCodeSnippet('css', 'Тема шапки без нового скина (светлая и тёмная)', `
/* Подключайте после xpopup-skins.css */
.b-xpopup.xpopup-header-theme {
    --xpopup__header_background: #eef2ff;
    --xpopup__header_color: #1e1b4b;
    --xpopup__header_border-bottom: 1px solid #c7d2fe;
    --xpopup__header_icon_color: #4338ca;
    --xpopup__header_subcaption_color: rgba(30, 27, 75, 0.72);
    --xpopup__header_link_hover_color: #4338ca;
    --xpopup__header_text_shadow: none;
    --xpopup__header_sticked_background: #eef2ff;
}

/* Тёмная тема: darkMode: 'dark', 'auto' + тёмная система */
.b-xpopup.xpopup-header-theme.b-xpopup_dark-mode_true {
    --xpopup__header_background: #1e1b4b;
    --xpopup__header_color: #e0e7ff;
    --xpopup__header_border-bottom: 1px solid #3730a3;
    --xpopup__header_icon_color: #c7d2fe;
    --xpopup__header_subcaption_color: rgba(224, 231, 255, 0.72);
    --xpopup__header_link_hover_color: #c7d2fe;
    --xpopup__header_sticked_background: #1e1b4b;
}
		`);
		printCodeSnippet('javascript', 'Применение к окну', `
XPopup.open({
    type: 'inline',
    skin: 'default',          // тема шапки работает с любым скином
    darkMode: 'auto',         // 'light' | 'dark' | 'auto'
    extraClass: 'xpopup-header-theme',
    headerCaption: 'Шапка своего цвета',
    headerSubcaption: 'Без создания нового скина',
    content: '#skins-content'
});
		`);
	</script>
	<div class="card mb-4">
		<div class="card-body">
			<div>
				<button class="btn btn-xs btn-primary js-skins-header-theme" data-skin="default" data-dark="light" data-caption="Своя шапка: default, светлая">default + light</button>
				<button class="btn btn-xs btn-primary js-skins-header-theme" data-skin="vk" data-dark="dark" data-caption="Своя шапка: vk, тёмная">vk + dark</button>
				<button class="btn btn-xs btn-primary js-skins-header-theme" data-skin="ios" data-dark="auto" data-caption="Своя шапка: ios, авто">ios + auto</button>
				<button class="btn btn-xs btn-primary js-skins-header-theme" data-skin="lite" data-dark="dark" data-caption="Своя шапка: lite, тёмная">lite + dark</button>
				<button class="btn btn-xs btn-primary js-skins-header-theme" data-skin="gos" data-dark="light" data-caption="Своя шапка: gos, светлая">gos + light</button>
			</div>
		</div>
	</div>
	<script>
		$(document).ready(function() {
			$(".js-skins-header-theme").click(function() {
				XPopup.open({
					type: 'inline',
					skin: $(this).attr('data-skin'),
					darkMode: $(this).attr('data-dark'),
					extraClass: 'xpopup-header-theme',
					headerCaption: $(this).attr('data-caption'),
					headerSubcaption: 'Без создания нового скина',
					headerActions: [
						{
							title: 'Пункт меню',
							url: '#',
							action: function() { return false; }
						}
					],
					content: '#skins-content'
				}, this);
			});
		});
	</script>

	<h3 id="skin-header-flat">Пример 1. Шапка в цвет контента (скин default)</h3>
	<p>
		В скине <code>default</code> фон контента задаёт переменная <code>--xpopup_background</code>.
		Укажите её же для фона шапки и отключите нижнюю границу — шапка сольётся с контентом.
		В тёмной теме (<code>default-dark</code>) переменная уже равна тёмному цвету, поэтому
		правило работает для обеих тем без отдельного условия:
	</p>
	<script>
		printCodeSnippet('css', 'Шапка в цвет контента, без разделительной линии', `
/* Подключайте после xpopup-skins.css */
.b-xpopup.xpopup-flat-header {
    /* фон контента скина default: #fff в светлой теме, #1e1e1e в тёмной */
    --xpopup__header_background: var(--xpopup_background);
    --xpopup__header_border-bottom: none;
}
		`);
		printCodeSnippet('javascript', 'Применение к окну', `
XPopup.open({
    type: 'inline',
    skin: 'default',
    darkMode: 'auto',          // 'light' | 'dark' | 'auto'
    extraClass: 'xpopup-flat-header',
    headerCaption: 'Шапка в цвет контента',
    headerSubcaption: 'Без разделительной линии',
    content: '#skins-content'
});
		`);
	</script>
	<div class="card mb-4">
		<div class="card-body">
			<div>
				<button class="btn btn-xs btn-primary js-skins-header-example" data-extra="xpopup-flat-header" data-skin="default" data-dark="light" data-caption="Шапка в цвет контента" data-subcaption="default, светлая">default + light</button>
				<button class="btn btn-xs btn-primary js-skins-header-example" data-extra="xpopup-flat-header" data-skin="default" data-dark="dark" data-caption="Шапка в цвет контента" data-subcaption="default, тёмная">default + dark</button>
			</div>
		</div>
	</div>

	<h3 id="skin-header-gradient">Пример 2. Градиентная шапка</h3>
	<p>
		Переменная <code>--xpopup__header_background</code> принимает любое значение свойства
		<code>background</code>, в том числе <code>linear-gradient(...)</code>. Достаточно задать
		градиент и светлые цвета текста, иконок и подзаголовка:
	</p>
	<script>
		printCodeSnippet('css', 'Градиентная шапка', `
/* Подключайте после xpopup-skins.css */
.b-xpopup.xpopup-gradient-header {
    --xpopup__header_background: linear-gradient(
        90deg,
        #ed2a8a 0%,
        #a12a9d 52%,
        #4c2b98 100%
    );
    --xpopup__header_color: #fff;
    --xpopup__header_icon_color: #fff;
    --xpopup__header_subcaption_color: rgba(255, 255, 255, 0.8);
    --xpopup__header_border-bottom: none;
    --xpopup__header_text_shadow: none;
}
		`);
		printCodeSnippet('javascript', 'Применение к окну', `
XPopup.open({
    type: 'inline',
    skin: 'default',          // работает и с другими скинами
    darkMode: 'auto',
    extraClass: 'xpopup-gradient-header',
    headerCaption: 'Градиентная шапка',
    headerSubcaption: 'Linear-gradient в CSS-переменной',
    content: '#skins-content'
});
		`);
	</script>
	<div class="card mb-4">
		<div class="card-body">
			<div>
				<button class="btn btn-xs btn-primary js-skins-header-example" data-extra="xpopup-gradient-header" data-skin="default" data-dark="light" data-caption="Градиентная шапка" data-subcaption="default, светлая">default + light</button>
				<button class="btn btn-xs btn-primary js-skins-header-example" data-extra="xpopup-gradient-header" data-skin="default" data-dark="dark" data-caption="Градиентная шапка" data-subcaption="default, тёмная">default + dark</button>
				<button class="btn btn-xs btn-primary js-skins-header-example" data-extra="xpopup-gradient-header" data-skin="vk" data-dark="dark" data-caption="Градиентная шапка" data-subcaption="vk, тёмная">vk + dark</button>
			</div>
		</div>
	</div>
	<script>
		$(document).ready(function() {
			$(".js-skins-header-example").click(function() {
				XPopup.open({
					type: 'inline',
					skin: $(this).attr('data-skin'),
					darkMode: $(this).attr('data-dark'),
					extraClass: $(this).attr('data-extra'),
					headerCaption: $(this).attr('data-caption'),
					headerSubcaption: $(this).attr('data-subcaption'),
					headerActions: [
						{
							title: 'Пункт меню',
							url: '#',
							action: function() { return false; }
						}
					],
					content: '#skins-content'
				}, this);
			});
		});
	</script>

	<!-- Скрытый контент для примеров -->
	<div id="skins-content" style="display:none;">
		<div style="padding:10px;">
			<p>Это демонстрационный контент для просмотра скина.</p>
			<p>Обратите внимание на оформление шапки, цвет фона, скругления углов и тень окна.</p>
			<p>Каждый скин имеет свои уникальные особенности.</p>
		</div>
	</div>


	<div id="skins-content-transparent" style="display:none;">
		<div style="padding:15px; background:linear-gradient(135deg,#e0f2ff,#f3e8ff); border-radius:8px;">
			<p style="margin:0;">У контейнера и контента убран фон — видно собственный фон этого блока.</p>
		</div>
	</div>

	<div id="skins-content-overflow" style="display:none;">
		<div style="padding:15px; position:relative;">
			<p>У контейнера принудительный <code>overflow: hidden</code>.</p>
			<div style="height:10px; width:200%; background:#007bff; opacity:.3;"></div>
			<p class="mb-0">Широкий декоративный блок обрезан по границам окна.</p>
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
