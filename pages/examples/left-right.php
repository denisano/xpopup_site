<?php
$pageTitle = "XPopup / Примеры / Навигация Left-Right";

ob_start();
?>
<div class="container">
	<?php print buildContentHeader(); ?>
	<?php print buildContentBreadcrumb(); ?>

	<h1>Left-Right навигация между popup-окнами</h1>
	<p class="lead">
		Примеры в этом разделе демонстрируют, как настроить left-right навигацию между popup-окнами (разные типы окон, а не только фотогалереи)
	</p>

	<div class="cards">

		<!-- Example 1 card-->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Простая left-right навигация для popup-окон <a class="anchor-link" href="#example-1">#</a></h3>
				<p class="card-text">
					Все 3 кнопки-триггеры объединены в галерею 'default'. <br />
					При клике по любой из этих кнопок откроется popup-окно со стрелками навигации Left-Right.
				</p>
				<div>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-1 b-xpopup-gallery" data-xpopup-type="ajax" href="data/ajax-content-1.php" title="Пример 1: История астрономии">История астрономии</a>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-1 b-xpopup-gallery" data-xpopup-type="ajax" href="data/ajax-content-2.php" title="Пример 2: Гладиатор">Гладиатор</a>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-1 b-xpopup-gallery" data-xpopup-type="ajax" href="data/ajax-content-3.php" title="Пример 3: Ludus Magnus">Ludus Magnus</a>
				</div>
			</div>

			<script>
				$(".b-xpopup-trigger-1").xpopup();
			</script>

			<div class="card-code" id="example1_code">
				<script>
					printCodeSnippet('html', 'Код триггеров', `
						<a class="btn btn-xs btn-primary b-xpopup-trigger-1 b-xpopup-gallery" data-xpopup-type="ajax" href="data/ajax-content-1.php" title="Пример 1: История астрономии">История астрономии</a>
						<a class="btn btn-xs btn-primary b-xpopup-trigger-1 b-xpopup-gallery" data-xpopup-type="ajax" href="data/ajax-content-2.php" title="Пример 2: Гладиатор">Гладиатор</a>
						<a class="btn btn-xs btn-primary b-xpopup-trigger-1 b-xpopup-gallery" data-xpopup-type="ajax" href="data/ajax-content-3.php" title="Пример 3: Ludus Magnus">Ludus Magnus</a>
					`);

					printCodeSnippet('javascript', 'Активация триггера', `
						$(document).ready(function () {
							$(".b-xpopup-trigger-1").xpopup();
						});
					`);
				</script>
			</div>

		</div><!-- /.card -->

		<!-- Example 2 card-->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Объединение popup-окон в разные галереи <a class="anchor-link" href="#example-2">#</a></h3>
				<p class="card-text">
					Первые 3 кнопки объединены в галерею 'wiki2'. <br />
					Оставшиеся 2 кнопки объединены в галерею 'photos'. <br />
				</p>
				<div>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-2 b-xpopup-gallery" data-xpopup-gallery-id="wiki2" data-xpopup-type="ajax" href="data/ajax-content-1.php" title="Пример 1: История астрономии">История астрономии</a>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-2 b-xpopup-gallery" data-xpopup-gallery-id="wiki2" data-xpopup-type="ajax" href="data/ajax-content-2.php" title="Пример 2: Гладиатор">Гладиатор</a>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-2 b-xpopup-gallery" data-xpopup-gallery-id="wiki2" data-xpopup-type="ajax" href="data/ajax-content-3.php" title="Пример 3: Ludus Magnus">Ludus Magnus</a>
					<hr />
					<a class="btn btn-xs btn-primary b-xpopup-trigger-2 b-xpopup-gallery" data-xpopup-gallery-id="book" data-xpopup-type="image" href="assets/images/example1/1.jpg" title="Пример 4: Изображение 1">Изображение 1</a>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-2 b-xpopup-gallery" data-xpopup-gallery-id="book" data-xpopup-type="image" href="assets/images/example1/2.jpg" title="Пример 5: Изображение 2">Изображение 2</a>
				</div>
			</div>

			<script>
				$(".b-xpopup-trigger-2").xpopup();
			</script>

			<div class="card-code" id="example2_code">
				<script>
					printCodeSnippet('html', 'Код триггеров', `
					<a class="btn btn-xs btn-primary b-xpopup-trigger-2 b-xpopup-gallery" data-xpopup-gallery-id="wiki2" data-xpopup-type="ajax" href="data/ajax-content-1.php" title="Пример 1: История астрономии">История астрономии</a>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-2 b-xpopup-gallery" data-xpopup-gallery-id="wiki2" data-xpopup-type="ajax" href="data/ajax-content-2.php" title="Пример 2: Гладиатор">Гладиатор</a>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-2 b-xpopup-gallery" data-xpopup-gallery-id="wiki2" data-xpopup-type="ajax" href="data/ajax-content-3.php" title="Пример 3: Ludus Magnus">Ludus Magnus</a>
					<hr />
					<a class="btn btn-xs btn-primary b-xpopup-trigger-2 b-xpopup-gallery" data-xpopup-gallery-id="book" data-xpopup-type="image" href="assets/images/example1/1.jpg" title="Пример 4: Изображение 1">Изображение 1</a>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-2 b-xpopup-gallery" data-xpopup-gallery-id="book" data-xpopup-type="image" href="assets/images/example1/2.jpg" title="Пример 5: Изображение 2">Изображение 2</a>
				`);

					printCodeSnippet('javascript', 'Активация триггера', `
					$(document).ready(function () {
						$(".b-xpopup-trigger-2").xpopup();
					});
				`);
				</script>
			</div>

		</div><!-- /.card -->


	</div><!-- /.cards -->

</div>
<?php

$pageBody = ob_get_clean();
