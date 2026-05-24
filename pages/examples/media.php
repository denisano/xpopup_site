<?php
$pageTitle = "XPopup / Примеры / Фото и видео, галереи";

ob_start();
?>
<div class="container">
	<?php print buildContentHeader(); ?>
	<?php print buildContentBreadcrumb(); ?>

	<h1>Фото и видео, галереи</h1>
	<p class="lead">
		Примеры в этом разделе демонстрируют, как показать в xpopup-окне фото и видео коненте.
	</p>

	<div class="cards">

		<!-- Example 1 card-->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Показать одно изображение <a class="anchor-link" href="#example-1">#</a></h3>
				<p class="card-text">
					Задача: при клике по превью-изображению показать полноценное изображение в xpopup-окне.
				</p>
				<p>
					<a class="b-xpopup-trigger-photos1" href="assets/images/example1/1.jpg" title="Image title 1"><img src="assets/images/example1/1_thumb.jpg" alt="image 1" /></a>
					<a class="b-xpopup-trigger-photos1" href="assets/images/example1/2.jpg" title="Image title 2"><img src="assets/images/example1/2_thumb.jpg" alt="image 2" /></a>
					<a class="b-xpopup-trigger-photos1" href="assets/images/example1/3.jpg" title="Image title 3"><img src="assets/images/example1/3_thumb.jpg" alt="image 3" /></a>
					<a class="b-xpopup-trigger-photos1" href="assets/images/example1/4.jpg" title="Image title 4"><img src="assets/images/example1/4_thumb.jpg" alt="image 4" /></a>
					<a class="b-xpopup-trigger-photos1" href="assets/images/example1/5.jpg" title="Пример показа изображения, для которого указан некорректный адрес"><img src="assets/images/example1/5_thumb.jpg" alt="image 5" /></a>
					<a class="b-xpopup-trigger-photos1" href="assets/images/example1/6.jpg" title="Image title 6"><img src="assets/images/example1/6_thumb.jpg" alt="image 6" /></a>
				</p>
			</div>

			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-photos1").xpopup();
				});
			</script>

			<div class='card-code' id="example1_code">
				<script>
					printCodeSnippet('html', 'Код триггеров', `
						<a class="b-xpopup-trigger-photos1" href="assets/images/example1/1.jpg" title="Image title 1"><img src="assets/images/example1/1_thumb.jpg" alt="image 1" /></a>
						<a class="b-xpopup-trigger-photos1" href="assets/images/example1/2.jpg" title="Image title 2"><img src="assets/images/example1/2_thumb.jpg" alt="image 2" /></a>
						<a class="b-xpopup-trigger-photos1" href="assets/images/example1/3.jpg" title="Image title 3"><img src="assets/images/example1/3_thumb.jpg" alt="image 3" /></a>
						<a class="b-xpopup-trigger-photos1" href="assets/images/example1/4.jpg" title="Image title 4"><img src="assets/images/example1/4_thumb.jpg" alt="image 4" /></a>
						<a class="b-xpopup-trigger-photos1" href="assets/images/example1/5.jpg" title="Пример показа изображения, для которого указан некорректный адрес"><img src="assets/images/example1/5_thumb.jpg" alt="image 5" /></a>
						<a class="b-xpopup-trigger-photos1" href="assets/images/example1/6.jpg" title="Image title 6"><img src="assets/images/example1/6_thumb.jpg" alt="image 6" /></a>
					`);

					printCodeSnippet('javascript', 'Активация триггеров', `
						$(document).ready(function () {
							$(".b-xpopup-trigger-photos1").xpopup();
						});
					`);
				</script>
			</div>

		</div><!-- /.card -->

		<!-- Example 2 card-->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Показать изображение в галерее <a class="anchor-link" href="#example-2">#</a></h3>
				<p class="card-text">
					Задача: при клике по превью-изображению показать полноценное изображение в xpopup-окне в режиме галереи. Это значит, что в
					xpopup-окне должны отображаться счетчик и элементы навигации по всем фотографиям данной группы.
				</p>
				<p>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/1.jpg" title="Image title 1"><img src="assets/images/example1/1_thumb.jpg" alt="image 1" /></a>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/2.jpg" title="Image title 2"><img src="assets/images/example1/2_thumb.jpg" alt="image 2" /></a>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/3.jpg" title="Image title 3"><img src="assets/images/example1/3_thumb.jpg" alt="image 3" /></a>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/4.jpg" title="Image title 4"><img src="assets/images/example1/4_thumb.jpg" alt="image 4" /></a>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/5.jpg" title="Пример показа изображения, для которого указан некорректный адрес"><img src="assets/images/example1/5_thumb.jpg" alt="image 5" /></a>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/6.jpg" title="Image title 6"><img src="assets/images/example1/6_thumb.jpg" alt="image 6" /></a>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/7.jpg" title="Image title 7"><img src="assets/images/example1/7_thumb.jpg" alt="image 7" /></a>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/a1.gif" title="Image title 8"><img src="assets/images/example1/a1_thumb.gif" alt="image 8" /></a>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/a2.gif" title="Image title 9"><img src="assets/images/example1/a2_thumb.gif" alt="image 9" /></a>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/a3.gif" title="Image title 10"><img src="assets/images/example1/a3_thumb.gif" alt="image 10" /></a>
				</p>
			</div>

			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-photos2").xpopup();
				});
			</script>

			<div class='card-code' id="example2_code">
				<script>
					printCodeSnippet('html', 'Код триггеров', `
						<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/1.jpg" title="Image title 1"><img src="assets/images/example1/1_thumb.jpg" alt="image 1" /></a>
						<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/2.jpg" title="Image title 2"><img src="assets/images/example1/2_thumb.jpg" alt="image 2" /></a>
						<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/3.jpg" title="Image title 3"><img src="assets/images/example1/3_thumb.jpg" alt="image 3" /></a>
						<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/4.jpg" title="Image title 4"><img src="assets/images/example1/4_thumb.jpg" alt="image 4" /></a>
						<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/5.jpg" title="Пример показа изображения, для которого указан некорректный адрес"><img src="assets/images/example1/5_thumb.jpg" alt="image 5" /></a>
						<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/6.jpg" title="Image title 6"><img src="assets/images/example1/6_thumb.jpg" alt="image 6" /></a>
						<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/7.jpg" title="Image title 7"><img src="assets/images/example1/7_thumb.jpg" alt="image 7" /></a>
						<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/a1.gif" title="Image title 8"><img src="assets/images/example1/a1_thumb.gif" alt="image 8" /></a>
						<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/a2.gif" title="Image title 9"><img src="assets/images/example1/a2_thumb.gif" alt="image 9" /></a>
						<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/a3.gif" title="Image title 10"><img src="assets/images/example1/a3_thumb.gif" alt="image 10" /></a>
					`);

					printCodeSnippet('javascript', 'Активация триггеров', `
						$(document).ready(function () {
							$(".b-xpopup-trigger-photos2").xpopup();
						});
					`);
				</script>
			</div>

		</div><!-- /.card -->


	</div><!-- /.cards -->


</div>
<?php

$pageBody = ob_get_clean();
