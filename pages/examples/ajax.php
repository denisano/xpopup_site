<?php
$pageTitle = "XPopup / Примеры / AJAX";

ob_start();
?>
<div class="container">
	<?php print buildContentHeader(); ?>
	<?php print buildContentBreadcrumb(); ?>

	<h1>Отображение контента, загруженного с помощью AJAX</h1>
	<p class="lead">
		Примеры в этом разделе демонстрируют, как показать в xpopup-окне контент, загруженный с помощью AJAX/AHAH.
	</p>

	<div class="cards">

		<!-- Example 1 card-->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Показать простой AJAX <a class="anchor-link" href="#example-1">#</a></h3>
				<p class="card-text">
					Задача: при клике по кнопке показать в xpopup-окне контент, доступный по адресу <code>href="data/ajax-content-1.php"</code>.
				</p>
				<div>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-1" data-xpopup-type="ajax" href="data/ajax-content-1.php" title="Пример 1: Заголовок для окна с AJAX">Показать xpopup-окно</a>
				</div>
			</div>

			<script>
				$.xpopup.setGlobalSettings({
					common: {
						skin: 'vk',
						headerCaption: 'Hello!'
					}
				})
				$(".b-xpopup-trigger-1").xpopup();
			</script>

			<div class="card-code" id="example1_code">
				<script>
					printCodeSnippet('html', 'Код триггера', `
						<a class="btn btn-xs btn-primary b-xpopup-trigger-1" data-xpopup-type="ajax" href="data/ajax-content-1.php" title="Пример 1: Заголовок для окна с AJAX">Показать xpopup-окно</a>
					`);

					printCodeSnippet('javascript', 'Активация триггера', `
						$(document).ready(function () {
							$(".b-xpopup-trigger-1").xpopup();
						});
					`);
				</script>
			</div>

		</div><!-- /.card -->


		<!-- Example 3 card-->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Показать AJAX с доп. настройками отображения <a class="anchor-link" href="#example-3">#</a></h3>
				<p class="card-text">
					Задача: при клике по кнопке показать в модальном xpopup-окне конент, доступный по адресу <code>src="data/ajax-content-2.php"</code>.
					При этом необходимо использовать <code>skin="vk"</code> и установить размеры <code>width=500px, height=80%</code>.
					Настройки необходимо передать в виде data-параметров внутри загружаемого контента.
				</p>
				<div>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-3"
						data-xpopup-type="ajax"
						href="data/ajax-content-2.php">Показать xpopup-окно</a>
					<a class="btn btn-xs btn-primary b-xpopup-trigger-3"
						data-xpopup-type="ajax"
						data-xpopup-skin="default"
						data-xpopup-modal="true"
						data-xpopup-width="90%"
						data-xpopup-height="90%"
						href="data/ajax-content-2.php" title="AJAX с заголовком (example 3)">Показать xpopup-окно (переопределение в триггере)</a>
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
						<a class="btn btn-xs btn-primary b-xpopup-trigger-3" 
							data-xpopup-type="ajax" 
							href="data/ajax-content-2.php" >Показать xpopup-окно</a>
						<a class="btn btn-xs btn-primary b-xpopup-trigger-3" 
							data-xpopup-type="ajax" 
							data-xpopup-skin="default" 
							data-xpopup-modal="true"
							data-xpopup-width="90%"
							data-xpopup-height="90%"
							href="data/ajax-content-2.php" data-xpopup-header-caption="AJAX с заголовком" >Показать xpopup-окно (переопределение в триггере)</a>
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
