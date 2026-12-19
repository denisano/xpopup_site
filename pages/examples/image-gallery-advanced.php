<?php
$pageTitle = "XPopup / Примеры / Галерея: Zoom, Share, Свайпы";

ob_start();
?>
<div>
	<h1>Продвинутая галерея — Zoom, Share, Download, Свайпы</h1>
	<p class="lead">
		Эти примеры демонстрируют расширенные возможности XPopup для просмотра изображений: зум по
		клику, кнопки действий и управление жестами
	</p>

	<div class="cards">

		<!-- Пример 1: Zoom, Share и Download -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Zoom, «Поделиться» и «Скачать» <a class="anchor-link"
						href="#example-1">#</a></h3>
				<p class="card-text">
					При просмотре изображений в галерее доступны: зум одиночным кликом/тапом (по умолчанию)
					и кнопкой-лупой, панорамирование увеличенного изображения, кнопка «Поделиться» (share)
					и кнопка «Скачать» (download).
					<br>
					<small>Кнопка «Скачать» появляется благодаря атрибуту
						<code>data-xpopup-download-url</code>. В примере кратность зума задана опцией
						<code>imageZoomScale: 3</code>.</small>
				</p>
				<p>
					<!-- Группируем в галерею xbox-gallery -->
					<a class="b-xpopup-trigger-gallery-1 b-xpopup-gallery" data-xpopup-gallery-id="advanced"
						href="assets/images/example1/1.jpg" data-xpopup-download-url="assets/images/example1/1.jpg"
						data-xpopup-share="true" title="Первое изображение"><img
							src="assets/images/example1/1_thumb.jpg" alt="image 1" /></a>
					<a class="b-xpopup-trigger-gallery-1 b-xpopup-gallery" data-xpopup-gallery-id="advanced"
						href="assets/images/example1/2.jpg" data-xpopup-download-url="assets/images/example1/2.jpg"
						data-xpopup-share="true" title="Второе изображение"><img
							src="assets/images/example1/2_thumb.jpg" alt="image 2" /></a>
				</p>
				<p>
				<div class="alert alert-info">
					<strong>Подсказка:</strong> Одиночный клик (или тап) по изображению, а также кнопка-лупа
					увеличивают изображение в 3 раза. Увеличенное изображение можно перетаскивать мышью или пальцем,
					а при движении курсора оно плавно следует за ним. Колесо мыши (или жест pinch на
					трекпаде/экране) плавно меняет масштаб. Повторный клик, кнопка-лупа или Esc
					возвращают обычный масштаб.
					<br>
					Режим запуска зума настраивается опцией <code>imageZoomTrigger</code>:
					<code>'click'</code> (по умолчанию), <code>'dblclick'</code> — двойной клик/тап или
					<code>'none'</code> — зум полностью отключён (кнопка-лупа скрыта).
					<br>
					Кнопка «Поделиться» использует Web Share API, если оно доступно в вашем браузере.
					Кнопка «Скачать» использует атрибут <code>download</code>.
				</div>
				</p>
			</div>

			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-gallery-1").xpopup({
						imageZoomScale: 3, // кратность зума; по умолчанию 2, false — отключить
						imageZoomTrigger: "click" // 'click' (по умолчанию) | 'dblclick' | 'none'
					});
				});
			</script>

			<div class="card-code" id="example1_code">
				<script>
					printCodeSnippet('html', 'Код триггеров', `
<a class="b-xpopup-trigger-gallery-1 b-xpopup-gallery" data-xpopup-gallery-id="advanced" 
   href="assets/images/example1/1.jpg" data-xpopup-download-url="assets/images/example1/1.jpg" title="Image 1">
   <img src="assets/images/example1/1_thumb.jpg" alt="image 1" />
</a>
<a class="b-xpopup-trigger-gallery-1 b-xpopup-gallery" data-xpopup-gallery-id="advanced" 
   href="assets/images/example1/2.jpg" data-xpopup-download-url="assets/images/example1/2.jpg" title="Image 2">
   <img src="assets/images/example1/2_thumb.jpg" alt="image 2" />
</a>
					`);
					printCodeSnippet('javascript', 'Активация', `
$(document).ready(function () {
	$(".b-xpopup-trigger-gallery-1").xpopup({
		imageZoomScale: 3, // кратность зума; по умолчанию 2, false — отключить
		imageZoomTrigger: 'click' // 'click' (по умолчанию) | 'dblclick' | 'none'
		// imageZoomAction: 'none' // скрыть кнопку-лупу, оставив зум жестами
	});
});
					`);
				</script>
			</div>
		</div><!-- /.card -->

		<!-- Пример 2: Демонстрация свайпов в галерее -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Свайпы и жесты листания <a class="anchor-link" href="#example-2">#</a>
				</h3>
				<p class="card-text">
					Галерея полностью поддерживает горизонтальные свайпы для листания изображений на сенсорных
					устройствах. Также работают жесты на трекпадах ноутбуков (например, свайп двумя пальцами).
				</p>
				<p>
					<a class="b-xpopup-trigger-gallery-2 b-xpopup-gallery" data-xpopup-gallery-id="swipe"
						href="assets/images/example1/1.jpg" title="Свайп вправо"><img src="assets/images/example1/1_thumb.jpg"
							alt="image 1" /></a>
					<a class="b-xpopup-trigger-gallery-2 b-xpopup-gallery" data-xpopup-gallery-id="swipe"
						href="assets/images/example1/2.jpg" title="Свайп влево"><img src="assets/images/example1/2_thumb.jpg"
							alt="image 2" /></a>
					<a class="b-xpopup-trigger-gallery-2 b-xpopup-gallery" data-xpopup-gallery-id="swipe"
						href="assets/images/example1/3.jpg" title="Изображение 3"><img
							src="assets/images/example1/3_thumb.jpg" alt="image 3" /></a>
				</p>
				<div class="alert alert-info">
					<strong>Как попробовать:</strong> Откройте любое изображение. На сенсорном экране проведите
					пальцем влево или вправо. На ноутбуке с трекпадом используйте жест смахивания двумя
					пальцами.
				</div>
			</div>

			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-gallery-2").xpopup();
				});
			</script>

			<div class="card-code" id="example2_code">
				<script>
					printCodeSnippet('html', 'Код триггеров', `
<a class="b-xpopup-trigger-gallery-2 b-xpopup-gallery" data-xpopup-gallery-id="swipe" href="assets/images/example1/1.jpg" title="Image 1"><img src="assets/images/example1/1_thumb.jpg" alt="image 1" /></a>
<a class="b-xpopup-trigger-gallery-2 b-xpopup-gallery" data-xpopup-gallery-id="swipe" href="assets/images/example1/2.jpg" title="Image 2"><img src="assets/images/example1/2_thumb.jpg" alt="image 2" /></a>
<a class="b-xpopup-trigger-gallery-2 b-xpopup-gallery" data-xpopup-gallery-id="swipe" href="assets/images/example1/3.jpg" title="Image 3"><img src="assets/images/example1/3_thumb.jpg" alt="image 3" /></a>
					`);
					printCodeSnippet('javascript', 'Активация', `
$(document).ready(function () {
	$(".b-xpopup-trigger-gallery-2").xpopup();
});
					`);
				</script>
			</div>
		</div><!-- /.card -->

		<!-- Пример 3: Отключение зацикливания галереи -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Галерея без зацикливания (galleryLoop: false) <a class="anchor-link"
						href="#example-3">#</a></h3>
				<p class="card-text">
					По умолчанию галерея зациклена: с последнего изображения можно перейти к первому, и
					наоборот.
					Опция <code>galleryLoop: false</code> отключает это поведение. Стрелки навигации на крайних
					изображениях исчезают.
				</p>
				<p>
					<a class="b-xpopup-trigger-gallery-3 b-xpopup-gallery" data-xpopup-gallery-id="no-loop"
						href="assets/images/example1/1.jpg" title="Начало"><img src="assets/images/example1/1_thumb.jpg"
							alt="image 1" /></a>
					<a class="b-xpopup-trigger-gallery-3 b-xpopup-gallery" data-xpopup-gallery-id="no-loop"
						href="assets/images/example1/2.jpg" title="Середина"><img src="assets/images/example1/2_thumb.jpg"
							alt="image 2" /></a>
					<a class="b-xpopup-trigger-gallery-3 b-xpopup-gallery" data-xpopup-gallery-id="no-loop"
						href="assets/images/example1/3.jpg" title="Конец"><img src="assets/images/example1/3_thumb.jpg"
							alt="image 3" /></a>
				</p>
			</div>

			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-gallery-3").xpopup({
						galleryLoop: false
					});
				});
			</script>

			<div class="card-code" id="example3_code">
				<script>
					printCodeSnippet('javascript', 'Активация с galleryLoop: false', `
$(".b-xpopup-trigger-gallery-3").xpopup({
    galleryLoop: false
});
					`);
				</script>
			</div>
		</div><!-- /.card -->

	</div><!-- /.cards -->

</div>
<?php

$pageBody = ob_get_clean();
