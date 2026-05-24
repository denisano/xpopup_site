<?php
$pageTitle = "XPopup / Примеры / IFrames, YouTube";

ob_start();
?>
<div class="container">
	<?php print buildContentHeader(); ?>
	<?php print buildContentBreadcrumb(); ?>

	<h1>Отображение IFrames</h1>
	<p class="lead">
		Примеры в этом разделе демонстрируют, как показать в xpopup-окне IFrame.
		Как правило, IFrame используются при показе карт (Google.Maps, Yandex.Maps), видео-роликов (YouTube, Vimeo).
	</p>

	<div class="cards">

		<!-- Example 1 card-->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Показать простой iframe <a class="anchor-link" href="#example-1">#</a></h3>
				<p class="card-text">
					Задача: при клике по кнопке показать в xpopup-окне iframe с <code>src="data/iframe-content.php"</code>.
				</p>
				<div>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-1" data-xpopup-type="iframe" href="data/iframe-content.php" title="Пример 1: Заголовок для окна с Iframe">Показать xpopup-окно</a>
				</div>
			</div>

			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-1").xpopup();
				});
			</script>

			<div class="card-code" id="example1_code">
				<script>
					printCodeSnippet('html', 'Код триггера', `
						<a class="btn btn-xs btn-primary b-xpopup-trigger-1" data-xpopup-type="iframe" href="data/iframe-content.php" title="Пример 1: Заголовок для окна с Iframe">Показать xpopup-окно</a>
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
				<h3 class="card-title">Показать iframe с доп. настройками отображения <a class="anchor-link" href="#example-2">#</a></h3>
				<p class="card-text">
					Задача: при клике по кнопке показать в модальном xpopup-окне iframe с <code>src="data/iframe-content.php"</code>.
					При этом необходимо использовать <code>skin="vk"</code> и установить размеры <code>width=500px, height=80%</code>.
				</p>
				<div>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-2"
						data-xpopup-type="iframe"
						data-xpopup-skin="vk"
						data-xpopup-modal="true"
						data-xpopup-width="500"
						data-xpopup-height="80%"
						href="data/iframe-content.php">Показать xpopup-окно</a>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-2"
						data-xpopup-type="iframe"
						data-xpopup-skin="vk"
						data-xpopup-modal="true"
						data-xpopup-width="500"
						data-xpopup-height="80%"
						href="data/iframe-content.php" title="Iframe с заголовком">Показать xpopup-окно (с заголовком)</a>
				</div>
			</div>

			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-2").xpopup();
				});
			</script>

			<div class="card-code" id="example2_code">
				<script>
					printCodeSnippet('html', 'Код триггера', `
					<a class="btn btn-xs btn-primary b-xpopup-trigger-2" 
							data-xpopup-type="iframe" 
							data-xpopup-skin="vk" 
							data-xpopup-modal="true"
							data-xpopup-width="500"
							data-xpopup-height="80%"
							href="data/iframe-content.php" >Показать xpopup-окно</a>
						<a class="btn btn-xs btn-primary b-xpopup-trigger-2" 
							data-xpopup-type="iframe" 
							data-xpopup-skin="vk" 
							data-xpopup-modal="true"
							data-xpopup-width="500"
							data-xpopup-height="80%"
							href="data/iframe-content.php" title="Iframe с заголовком" >Показать xpopup-окно (с заголовком)</a>

					`);

					printCodeSnippet('javascript', 'Активация триггера', `
						$(document).ready(function () {
							$(".b-xpopup-trigger-2").xpopup();
						});
					`);
				</script>
			</div>

		</div><!-- /.card -->


		<!-- Example 3 card-->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Показать YouTube-плеер <a class="anchor-link" href="#example-3">#</a></h3>
				<p class="card-text">
					Задача: при клике по кнопке показать в xpopup-окне YouTube плеер с видео-роликом <code>src="https://www.youtube.com/embed/DMoloSUjDkk"</code>.
					При этом необходимо и установить размеры <code>width=640px</code> для первого примера и <code>width=100%, height=100%</code> для второго.
				</p>
				<div>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-3"
						data-xpopup-type="iframe"
						data-xpopup-width="640"
						href="https://www.youtube.com/embed/DMoloSUjDkk">Показать xpopup-окно</a>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-3"
						data-xpopup-type="iframe"
						data-xpopup-width="100%"
						data-xpopup-height="100%"
						data-xpopup-skin="lite"
						href="https://www.youtube.com/embed/DMoloSUjDkk">Показать xpopup-окно (width=100%)</a>
				</div>
			</div>

			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-3").xpopup();
				});
			</script>

			<div class="card-code" id="example3_code">
				<script>
					printCodeSnippet('html', 'Код триггера', `
					<a class="btn btn-xs btn-primary b-xpopup-trigger-2" 
							data-xpopup-type="iframe" 
							data-xpopup-skin="vk" 
							data-xpopup-modal="true"
							data-xpopup-width="500"
							data-xpopup-height="80%"
							href="data/iframe-content.php" >Показать xpopup-окно</a>
					`);

					printCodeSnippet('javascript', 'Активация триггера', `
						$(document).ready(function () {
							$(".b-xpopup-trigger-3").xpopup();
						});
					`);
				</script>
			</div>

		</div><!-- /.card -->

	</div><!-- /.cards -->

</div>
<?php

$pageBody = ob_get_clean();