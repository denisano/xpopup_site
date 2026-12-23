<?php
$pageTitle = "XPopup / Примеры / Анимации, размытие фона";

ob_start();
?>
<div>
	<h1>Анимации открытия и закрытия, размытие фона</h1>
	<p class="lead">
		XPopup поддерживает анимацию бокса (окна) и фона (подложки) при открытии и закрытии.
		Анимации настраиваются раздельно, можно комбинировать эффекты или отключать их полностью.
	</p>
	<div class="alert alert-info">
		<strong>Как это устроено:</strong> анимации открытия/закрытия бокса и фона вынесены в
		mixin-модуль <code>xpopup_window_anim.js</code> и работают через Web Animations API;
		resize-анимации находятся в <code>xpopup_window_size.js</code>.
		При системной настройке <code>prefers-reduced-motion: reduce</code> анимации открытия,
		закрытия, фона и изменения размеров окна автоматически отключаются.
	</div>

	<div class="cards">

		<!-- Пример 1: Анимация фона -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Анимация фона (затемнение) <a class="anchor-link" href="#example-1">#</a></h3>
				<p class="card-text">
					Плавное затемнение фона при открытии и закрытии. Управляется опцией <code>bgAnimation</code>.
					По умолчанию включено (<code>true</code>).
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-anim-1a">С анимацией фона, с размытием фона</button>
					<button class="btn btn-xs btn-secondary b-xpopup-trigger-anim-1b">Без анимации фона, с размытием фона</button>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-anim-1c">С анимацией фона, без размытия фона</button>
					<button class="btn btn-xs btn-secondary b-xpopup-trigger-anim-1d">Без анимации фона, без размытия фона</button>
				</div>
				<div class="alert alert-info mt-2">
					<strong>Сравните:</strong> первая кнопка — плавное затемнение, вторая — мгновенное появление фона.
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-anim-1a").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'С анимацией фона, с размытием фона',
							bgAnimation: true,
							bgBlur: true,
							content: '#anim-content-1'
						}, this);
					});
					$(".b-xpopup-trigger-anim-1b").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'Без анимации фона, с размытием фона',
							bgAnimation: false,
							bgBlur: true,
							content: '#anim-content-1'
						}, this);
					});
					$(".b-xpopup-trigger-anim-1c").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'С анимацией фона, без размытия фона',
							bgAnimation: true,
							bgBlur: false,
							content: '#anim-content-1'
						}, this);
					});
					$(".b-xpopup-trigger-anim-1d").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'Без анимации фона, без размытия фона',
							bgAnimation: false,
							bgBlur: false,
							content: '#anim-content-1'
						}, this);
					});					
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Анимация фона включена, размытие фона включено', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'С анимацией фона, с размытием фона',
    bgAnimation: true,
	bgBlur: true,
    content: '#anim-content-1'
});
					`);
					printCodeSnippet('javascript', 'Анимация фона отключена, размытие фона включено', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Без анимации фона, с размытием фона',
    bgAnimation: false,
	bgBlur: true,
    content: '#anim-content-1'
});
					`);
					printCodeSnippet('javascript', 'Анимация фона включена, размытие фона отключено', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'С анимацией фона, без размытия фона',
    bgAnimation: true,
    bgBlur: false,
    content: '#anim-content-1'
});
					`);
					printCodeSnippet('javascript', 'Анимация фона отключена, размытие фона отключено', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Без анимации фона, без размытия фона',
    bgAnimation: false,
    bgBlur: false,
    content: '#anim-content-1'
});
					`);					
				</script>
			</div>
		</div>

		<!-- Пример 2: Анимации открытия -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Анимации открытия бокса <a class="anchor-link" href="#example-2">#</a></h3>
				<p class="card-text">
					Различные эффекты появления окна: <code>fade-in</code>, <code>slide-down</code>,
					<code>zoom-in</code>, <code>none</code>.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-anim-2a">fade-in</button>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-anim-2b">slide-down</button>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-anim-2c">zoom-in</button>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-anim-2d">none</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-anim-2a").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'fade-in',
							boxAnimation: true,
							boxAnimationOpen: 'fade-in',
							content: '#anim-content-2'
						}, this);
					});
					$(".b-xpopup-trigger-anim-2b").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'slide-down',
							boxAnimation: true,
							boxAnimationOpen: 'slide-down',
							content: '#anim-content-2'
						}, this);
					});
					$(".b-xpopup-trigger-anim-2c").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'zoom-in',
							boxAnimation: true,
							boxAnimationOpen: 'zoom-in',
							content: '#anim-content-2'
						}, this);
					});
					$(".b-xpopup-trigger-anim-2d").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'none',
							boxAnimation: true,
							boxAnimationOpen: 'none',
							content: '#anim-content-2'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'fade-in', `
$.xpopup.open({
    type: 'inline',
    boxAnimation: true,
    boxAnimationOpen: 'fade-in',
    content: '#anim-content-2'
});
					`);
					printCodeSnippet('javascript', 'slide-down', `
$.xpopup.open({
    type: 'inline',
    boxAnimation: true,
    boxAnimationOpen: 'slide-down',
    content: '#anim-content-2'
});
					`);
					printCodeSnippet('javascript', 'zoom-in', `
$.xpopup.open({
    type: 'inline',
    boxAnimation: true,
    boxAnimationOpen: 'zoom-in',
    content: '#anim-content-2'
});
					`);
					printCodeSnippet('javascript', 'none', `
$.xpopup.open({
    type: 'inline',
    boxAnimation: true,
    boxAnimationOpen: 'none',
    content: '#anim-content-2'
});
					`);
				</script>
			</div>
		</div>

		<!-- Пример 3: Анимации закрытия -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Анимации закрытия бокса <a class="anchor-link" href="#example-3">#</a></h3>
				<p class="card-text">
					Эффекты при закрытии окна: <code>fade-out</code>, <code>slide-up</code>,
					<code>zoom-out</code>, <code>none</code>. Обратите внимание на разницу при нажатии на крестик.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-anim-3a">fade-out</button>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-anim-3b">slide-up</button>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-anim-3c">zoom-out</button>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-anim-3d">none</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-anim-3a").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'fade-out',
							boxAnimation: true,
							boxAnimationClose: 'fade-out',
							content: '#anim-content-3'
						}, this);
					});
					$(".b-xpopup-trigger-anim-3b").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'slide-up',
							boxAnimation: true,
							boxAnimationClose: 'slide-up',
							content: '#anim-content-3'
						}, this);
					});
					$(".b-xpopup-trigger-anim-3c").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'zoom-out',
							boxAnimation: true,
							boxAnimationClose: 'zoom-out',
							content: '#anim-content-3'
						}, this);
					});
					$(".b-xpopup-trigger-anim-3d").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'none',
							boxAnimation: true,
							boxAnimationClose: 'none',
							content: '#anim-content-3'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'fade-out', `
$.xpopup.open({
    type: 'inline',
    boxAnimation: true,
    boxAnimationClose: 'fade-out',
    content: '#anim-content-3'
});
					`);
					printCodeSnippet('javascript', 'slide-up', `
$.xpopup.open({
    type: 'inline',
    boxAnimation: true,
    boxAnimationClose: 'slide-up',
    content: '#anim-content-3'
});
					`);
					printCodeSnippet('javascript', 'zoom-out', `
$.xpopup.open({
    type: 'inline',
    boxAnimation: true,
    boxAnimationClose: 'zoom-out',
    content: '#anim-content-3'
});
					`);
					printCodeSnippet('javascript', 'none', `
$.xpopup.open({
    type: 'inline',
    boxAnimation: true,
    boxAnimationClose: 'none',
    content: '#anim-content-3'
});
					`);
				</script>
			</div>
		</div>

		<!-- Пример 4: Комбинации открытия и закрытия -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Комбинации открытия/закрытия <a class="anchor-link" href="#example-4">#</a></h3>
				<p class="card-text">
					Можно комбинировать разные анимации открытия и закрытия. Например:
					появление <code>slide-down</code>, исчезновение <code>fade-out</code>.
				</p>
				<div>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-anim-4a">slide-down + fade-out</button>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-anim-4b">zoom-in + slide-up</button>
					<button class="btn btn-xs btn-primary b-xpopup-trigger-anim-4c">Без анимации бокса + анимация фона</button>
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-anim-4a").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'slide-down + fade-out',
							boxAnimation: true,
							boxAnimationOpen: 'slide-down',
							boxAnimationClose: 'fade-out',
							content: '#anim-content-4'
						}, this);
					});
					$(".b-xpopup-trigger-anim-4b").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'zoom-in + slide-up',
							boxAnimation: true,
							boxAnimationOpen: 'zoom-in',
							boxAnimationClose: 'slide-up',
							content: '#anim-content-4'
						}, this);
					});
					$(".b-xpopup-trigger-anim-4c").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'Только анимация фона',
							boxAnimation: false,
							bgAnimation: true,
							content: '#anim-content-4'
						}, this);
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Комбинация 1', `
$.xpopup.open({
    type: 'inline',
    boxAnimation: true,
    boxAnimationOpen: 'slide-down',
    boxAnimationClose: 'fade-out',
    content: '#anim-content-4'
});
					`);
					printCodeSnippet('javascript', 'Только анимация фона', `
$.xpopup.open({
    type: 'inline',
    boxAnimation: false,       // без анимации бокса
    bgAnimation: true,         // с плавным фоном
    content: '#anim-content-4'
});
					`);
				</script>
			</div>
		</div>

		<!-- Пример 5: Анимации в галерее изображений -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Анимации в галерее <a class="anchor-link" href="#example-5">#</a></h3>
				<p class="card-text">
					Для изображений анимации работают особенно эффектно. Попробуйте разные эффекты
					с галереей из нескольких фото.
				</p>
				<p>
					<a class="b-xpopup-trigger-anim-5" href="assets/images/example1/1.jpg" title="Цветок 1"><img src="assets/images/example1/1_thumb.jpg" alt="image 1" /></a>
					<a class="b-xpopup-trigger-anim-5" href="assets/images/example1/2.jpg" title="Цветок 2"><img src="assets/images/example1/2_thumb.jpg" alt="image 2" /></a>
					<a class="b-xpopup-trigger-anim-5" href="assets/images/example1/3.jpg" title="Цветок 3"><img src="assets/images/example1/3_thumb.jpg" alt="image 3" /></a>
				</p>
			</div>
			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-anim-5").xpopup({
						boxAnimation: true,
						boxAnimationOpen: 'zoom-in',
						boxAnimationClose: 'fade-out'
					});
				});
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'Галерея с анимациями', `
$(".b-xpopup-trigger-anim-5").xpopup({
    boxAnimation: true,
    boxAnimationOpen: 'zoom-in',
    boxAnimationClose: 'fade-out'
});
					`);
					printCodeSnippet('html', 'Триггеры галереи', `
<a class="b-xpopup-trigger-anim-5" href="assets/images/example1/1.jpg" title="Цветок 1">
    <img src="assets/images/example1/1_thumb.jpg" alt="image 1" />
</a>
<a class="b-xpopup-trigger-anim-5" href="assets/images/example1/2.jpg" title="Цветок 2">
    <img src="assets/images/example1/2_thumb.jpg" alt="image 2" />
</a>
<a class="b-xpopup-trigger-anim-5" href="assets/images/example1/3.jpg" title="Цветок 3">
    <img src="assets/images/example1/3_thumb.jpg" alt="image 3" />
</a>
					`);
				</script>
			</div>
		</div>


		<!-- Пример 6: Плавное изменение размеров (resizeAnimation) -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Плавное изменение размеров (<code>resizeAnimation</code>) <a class="anchor-link" href="#example-6">#</a></h3>
				<p class="card-text">
					Когда окно уже открыто, его размеры при <code>update()</code>, смене опций (ширина, скин,
					шапка/подвал), переходах по цепочке и «Назад» меняются плавно через Web Animations API.
					Отключите <code>resizeAnimation: false</code>, чтобы изменения применялись мгновенно.
				</p>
				<div>
					<button class="btn btn-xs btn-primary js-anim-resize-on">Открыть с resizeAnimation: true</button>
					<button class="btn btn-xs btn-secondary js-anim-resize-off">Открыть с resizeAnimation: false</button>
				</div>
				<div class="alert alert-info mt-2 mb-0">
					<strong>Примечания:</strong> анимация не запускается при первом открытии и закрытии окна,
					для типа <code>image</code>, при <code>resizeAnimation: false</code>, при системной настройке
					<code>prefers-reduced-motion: reduce</code> и в браузерах без <code>Element.animate</code>.
					Также см. <a href="<?= pageUrl('examples/api') ?>">update()</a> в API.
				</div>
			</div>
			<script>
				$(document).ready(function() {
					$(".js-anim-resize-on").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'resizeAnimation: true',
							content: '#anim-content-resize',
							width: 360,
							resizeAnimation: true
						}, this);
					});
					$(".js-anim-resize-off").click(function() {
						$.xpopup.open({
							type: 'inline',
							headerCaption: 'resizeAnimation: false',
							content: '#anim-content-resize',
							width: 360,
							resizeAnimation: false
						}, this);
					});
				});

				// Вызываются кнопками внутри открытого окна.
				function animResizeToggleWidth() {
					var winData = $.xpopup.getCurrentWindow();
					if (!winData) return;
					var nextWidth = Number(winData.opts.width) === 520 ? 360 : 520;
					$.xpopup.update({ width: nextWidth });
				}

				function animResizeToggleSkin() {
					var winData = $.xpopup.getCurrentWindow();
					if (!winData) return;
					var nextSkin = winData.opts.skin === 'vk' ? 'default' : 'vk';
					$.xpopup.update({ skin: nextSkin });
				}
			</script>
			<div class="card-code">
				<script>
					printCodeSnippet('javascript', 'update() с resizeAnimation', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Плавное изменение размеров',
    content: '#my-content',
    width: 360,
    resizeAnimation: true        // по умолчанию true
});

// Позже: ширина и скин меняются плавно
$.xpopup.update({ width: 520 });
$.xpopup.update({ skin: 'vk' });

// Мгновенные изменения без анимации размеров
$.xpopup.open({
    type: 'inline',
    content: '#my-content',
    width: 360,
    resizeAnimation: false
});
					`);
				</script>
			</div>
		</div>

	</div><!-- /.cards -->

	<!-- Скрытый контент для примеров -->
	<div id="anim-content-1" style="display:none;">
		<div style="padding:10px;">
			<p>Этот попап демонстрирует анимацию фона.</p>
			<p>Обратите внимание на плавность появления подложки при открытии и её исчезновения при закрытии.</p>
		</div>
	</div>

	<div id="anim-content-2" style="display:none;">
		<div style="padding:10px;">
			<p>Этот попап демонстрирует анимацию открытия бокса.</p>
			<p>Закройте окно и откройте снова, чтобы увидеть эффект.</p>
		</div>
	</div>

	<div id="anim-content-3" style="display:none;">
		<div style="padding:10px;">
			<p>Этот попап демонстрирует анимацию закрытия бокса.</p>
			<p>Нажмите на крестик или на фон, чтобы увидеть эффект закрытия.</p>
		</div>
	</div>


	<div id="anim-content-resize" style="display:none;">
		<div style="padding:15px;">
			<p>Нажмите кнопки ниже — окно изменит ширину или скин через <code>$.xpopup.update()</code>.</p>
			<button class="btn btn-sm btn-primary" onclick="animResizeToggleWidth()">Ширина 360 ↔ 520 px</button>
			<button class="btn btn-sm btn-secondary" onclick="animResizeToggleSkin()">Скин default ↔ vk</button>
		</div>
	</div>

	<div id="anim-content-4" style="display:none;">
		<div style="padding:10px;">
			<p>Этот попап демонстрирует комбинацию анимаций.</p>
			<p>Эффект открытия и закрытия могут быть разными.</p>
		</div>
	</div>

</div>
<?php
$pageBody = ob_get_clean();
