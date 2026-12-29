<?php
$pageTitle = "XPopup / Примеры / Фото, галереи и действия";

ob_start();
?>
<div>
	<h1>Фото, галереи и действия с изображениями</h1>
	<p class="lead">
		В этом разделе собраны все возможности XPopup для просмотра изображений:
		одиночный просмотр, галерея с навигацией, зум и панорамирование,
		кнопки «Поделиться» и «Скачать», свайпы и клавиатура, обработка ошибок
		загрузки, кэширование и группировка кадров.
	</p>

	<div class="alert alert-info">
		<strong>Коротко о возможностях:</strong>
		<ul class="mb-0">
			<li>одиночное изображение или галерея с группировкой через <code>rel="xbox[...]"</code>,
				<code>.b-xpopup-gallery</code> + <code>data-xpopup-gallery-id</code> или опцию
				<code>galleryId</code>;</li>
			<li>зум кликом/тапом, кнопкой-лупой, колесом мыши или pinch-жестом и панорамирование
				увеличенного изображения;</li>
			<li>панель действий изображения: «Поделиться» (Web Share API), «Скачать» и кнопка-лупа.
				Действия можно задать как для всего окна, так и для каждого кадра галереи отдельно;</li>
			<li>листание стрелками, свайпами, колесом/жестами трекпада и клавишами
				<kbd>←</kbd>/<kbd>→</kbd>, закрытие вертикальным свайпом и <kbd>Esc</kbd>;</li>
			<li>карточка ошибки для незагрузившегося изображения, предзагрузка и кэш соседних кадров.</li>
		</ul>
	</div>

	<div class="cards">

		<!-- Пример 1: одиночное изображение -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Показать одно изображение <a class="anchor-link" href="#example-1">#</a></h3>
				<p class="card-text">
					Задача: при клике по превью-изображению показать полноценное изображение в xpopup-окне.
					Без группировки каждый такой триггер открывает отдельное одиночное изображение:
					без счётчика и стрелок навигации. Заголовок берётся из атрибута <code>title</code>
					и показывается поверх изображения внизу.
				</p>
				<p>
					<a class="b-xpopup-trigger-photos1" href="assets/images/example1/1.jpg" title="Image title 1"><img src="assets/images/example1/1_thumb.jpg" alt="image 1" /></a>
					<a class="b-xpopup-trigger-photos1" href="assets/images/example1/2.jpg" title="Image title 2"><img src="assets/images/example1/2_thumb.jpg" alt="image 2" /></a>
					<a class="b-xpopup-trigger-photos1" href="assets/images/example1/3.jpg" title="Image title 3"><img src="assets/images/example1/3_thumb.jpg" alt="image 3" /></a>
					<a class="b-xpopup-trigger-photos1" href="assets/images/example1/4.jpg" title="Image title 4"><img src="assets/images/example1/4_thumb.jpg" alt="image 4" /></a>
					<a class="b-xpopup-trigger-photos1" href="assets/images/example1/5.jpg" title="Пример показа изображения, для которого указан некорректный адрес"><img src="assets/images/example1/5_thumb.png" alt="image 5" /></a>
					<a class="b-xpopup-trigger-photos1" href="assets/images/example1/6.jpg" title="Image title 6"><img src="assets/images/example1/6_thumb.jpg" alt="image 6" /></a>
				</p>
				<p class="card-text mb-0">
					<small>
						Кнопки «Поделиться» и «Скачать» для одиночного изображения включаются
						data-атрибутами или опциями — см. <a href="#example-3">пример 3</a>.
					</small>
				</p>
			</div>


			<div class='card-code' id="example1_code">
				<script>
					printCodeSnippet('html', 'Код триггеров', `
						<a class="b-xpopup-trigger-photos1" href="assets/images/example1/1.jpg" title="Image title 1"><img src="assets/images/example1/1_thumb.jpg" alt="image 1" /></a>
						<a class="b-xpopup-trigger-photos1" href="assets/images/example1/2.jpg" title="Image title 2"><img src="assets/images/example1/2_thumb.jpg" alt="image 2" /></a>
						<a class="b-xpopup-trigger-photos1" href="assets/images/example1/3.jpg" title="Image title 3"><img src="assets/images/example1/3_thumb.jpg" alt="image 3" /></a>
						<a class="b-xpopup-trigger-photos1" href="assets/images/example1/4.jpg" title="Image title 4"><img src="assets/images/example1/4_thumb.jpg" alt="image 4" /></a>
						<a class="b-xpopup-trigger-photos1" href="assets/images/example1/5.jpg" title="Пример показа изображения, для которого указан некорректный адрес"><img src="assets/images/example1/5_thumb.png" alt="image 5" /></a>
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

		<!-- Пример 2: галерея -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Показать изображение в галерее <a class="anchor-link" href="#example-2">#</a></h3>
				<p class="card-text">
					Задача: при клике по превью-изображению показать полноценное изображение в xpopup-окне в режиме галереи. Это значит, что в
					xpopup-окне должны отображаться счетчик и элементы навигации по всем фотографиям данной группы.
				</p>
				<p class="card-text">
					В этом примере кадры сгруппированы атрибутом <code>rel="xbox[2]"</code> (самый простой
					способ). Альтернативные способы группировки — через класс <code>.b-xpopup-gallery</code>
					с <code>data-xpopup-gallery-id</code> или опцию <code>galleryId</code> — описаны
					в <a href="#example-10">примере 10</a>.
				</p>
				<p>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/1.jpg" title="Image title 1"><img src="assets/images/example1/1_thumb.jpg" alt="image 1" /></a>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/2.jpg" title="Image title 2"><img src="assets/images/example1/2_thumb.jpg" alt="image 2" /></a>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/3.jpg" title="Image title 3"><img src="assets/images/example1/3_thumb.jpg" alt="image 3" /></a>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/4.jpg" title="Image title 4"><img src="assets/images/example1/4_thumb.jpg" alt="image 4" /></a>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/5.jpg" title="Пример показа изображения, для которого указан некорректный адрес"><img src="assets/images/example1/5_thumb.png" alt="image 5" /></a>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/6.jpg" title="Image title 6"><img src="assets/images/example1/6_thumb.jpg" alt="image 6" /></a>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/7.jpg" title="Image title 7"><img src="assets/images/example1/7_thumb.jpg" alt="image 7" /></a>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/a1.gif" title="Image title 8"><img src="assets/images/example1/a1_thumb.gif" alt="image 8" /></a>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/a2.gif" title="Image title 9"><img src="assets/images/example1/a2_thumb.gif" alt="image 9" /></a>
					<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/a3.gif" title="Image title 10"><img src="assets/images/example1/a3_thumb.gif" alt="image 10" /></a>
				</p>
				<p class="card-text mb-0">
					<small>
						Счётчик кадров находится внизу слева, стрелки — по бокам окна. По умолчанию
						галерея зациклена; как отключить зацикливание, см. в
						<a href="#example-9">примере 9</a>.
					</small>
				</p>
			</div>


			<div class='card-code' id="example2_code">
				<script>
					printCodeSnippet('html', 'Код триггеров', `
						<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/1.jpg" title="Image title 1"><img src="assets/images/example1/1_thumb.jpg" alt="image 1" /></a>
						<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/2.jpg" title="Image title 2"><img src="assets/images/example1/2_thumb.jpg" alt="image 2" /></a>
						<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/3.jpg" title="Image title 3"><img src="assets/images/example1/3_thumb.jpg" alt="image 3" /></a>
						<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/4.jpg" title="Image title 4"><img src="assets/images/example1/4_thumb.jpg" alt="image 4" /></a>
						<a rel="xbox[2]" class="b-xpopup-trigger-photos2" href="assets/images/example1/5.jpg" title="Пример показа изображения, для которого указан некорректный адрес"><img src="assets/images/example1/5_thumb.png" alt="image 5" /></a>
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

		<!-- Пример 3: действия изображения (share/download) -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Действия изображения: «Скачать» и «Поделиться» <a class="anchor-link" href="#example-3">#</a></h3>
				<p class="card-text">
					В правом верхнем углу окна с изображением (рядом с кнопкой закрытия) находится панель
					действий. В ней могут быть кнопка-лупа для зума, «Поделиться» и «Скачать».
				</p>
				<ul>
					<li>
						<strong>«Скачать»</strong> появляется, если задан URL для скачивания:
						<code>data-xpopup-download-url="..."</code> на триггере или опция
						<code>downloadUrl: '...'</code>. Ссылка строится с атрибутом <code>download</code>.
						Для файлов того же origin браузер сохранит файл сразу; для сторонних доменов
						поведение зависит от браузера и CORS — изображение может открыться в новой вкладке.
					</li>
					<li>
						<strong>«Поделиться»</strong> включается через <code>data-xpopup-share="true"</code>
						или опцию <code>share: true</code>. Клик вызывает Web Share API
						(<code>navigator.share</code>) и передаёт URL текущего изображения и его заголовок.
						Системное меню доступно в поддерживающих браузерах и в безопасном контексте
						(HTTPS или <code>localhost</code>). Если Web Share API не нужен или недоступен,
						кнопку можно скрыть через <code>imageShareAction: 'none'</code>.
					</li>
					<li>
						В галерее действия можно задать <strong>для каждого кадра отдельно</strong>.
						При перелистывании панель действий обновляется под текущее изображение: например,
						у одного кадра могут быть обе кнопки, у другого — только «Скачать».
					</li>
				</ul>
				<p class="card-text">
					Одиночное изображение с обеими кнопками:
				</p>
				<p>
					<a class="b-xpopup-trigger-actions-single" href="assets/images/example1/4.jpg"
						data-xpopup-share="true" data-xpopup-download-url="assets/images/example1/4.jpg"
						title="Одиночное изображение с действиями"><img src="assets/images/example1/4_thumb.jpg"
							alt="image 4" /></a>
				</p>
				<p class="card-text">
					Галерея, где у кадров разные наборы действий: 1-й — «Поделиться» и «Скачать»,
					2-й — только «Скачать», 3-й — только «Поделиться», 4-й — без действий.
				</p>
				<p>
					<a class="b-xpopup-trigger-actions-gallery b-xpopup-gallery" data-xpopup-gallery-id="actions-demo"
						href="assets/images/example1/1.jpg" data-xpopup-download-url="assets/images/example1/1.jpg"
						data-xpopup-share="true" title="1. Поделиться и скачать"><img
							src="assets/images/example1/1_thumb.jpg" alt="image 1" /></a>
					<a class="b-xpopup-trigger-actions-gallery b-xpopup-gallery" data-xpopup-gallery-id="actions-demo"
						href="assets/images/example1/2.jpg" data-xpopup-download-url="assets/images/example1/2.jpg"
						title="2. Только скачать"><img src="assets/images/example1/2_thumb.jpg" alt="image 2" /></a>
					<a class="b-xpopup-trigger-actions-gallery b-xpopup-gallery" data-xpopup-gallery-id="actions-demo"
						href="assets/images/example1/3.jpg" data-xpopup-share="true"
						title="3. Только поделиться"><img src="assets/images/example1/3_thumb.jpg" alt="image 3" /></a>
					<a class="b-xpopup-trigger-actions-gallery b-xpopup-gallery" data-xpopup-gallery-id="actions-demo"
						href="assets/images/example1/4.jpg" title="4. Без действий"><img
							src="assets/images/example1/4_thumb.jpg" alt="image 4" /></a>
				</p>

				<div class="table-responsive">
					<table class="table table-sm table-bordered">
						<thead class="thead-light">
							<tr>
								<th>Опция</th>
								<th>Значения</th>
								<th>Поведение</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td><code>share</code></td>
								<td><code>false</code> (по умолчанию), <code>true</code></td>
								<td>Показывать кнопку «Поделиться» при <code>imageShareAction: 'auto'</code>.
									В разметке — <code>data-xpopup-share="true"</code>.</td>
							</tr>
							<tr>
								<td><code>imageShareAction</code></td>
								<td><code>'auto'</code> (по умолчанию), <code>'always'</code>, <code>'none'</code></td>
								<td><code>auto</code> — кнопка при <code>share: true</code>;
									<code>always</code> — всегда; <code>none</code> — никогда.
									Клик вызывает <code>navigator.share()</code>.</td>
							</tr>
							<tr>
								<td><code>downloadUrl</code></td>
								<td>строка URL</td>
								<td>URL файла для скачивания. В разметке —
									<code>data-xpopup-download-url="..."</code>. Может отличаться от URL
									показанного изображения (например, вести на оригинал).</td>
							</tr>
							<tr>
								<td><code>imageDownloadAction</code></td>
								<td><code>'auto'</code> (по умолчанию), <code>'always'</code>, <code>'none'</code></td>
								<td><code>auto</code> — кнопка при заданном <code>downloadUrl</code>;
									<code>always</code> — всегда, без URL используется текущее изображение
									<code>content</code>; <code>none</code> — никогда.</td>
							</tr>
						</tbody>
					</table>
				</div>
				<p class="card-text mb-0">
					<small>
						Подписи кнопок (<code>title</code>/<code>aria-label</code>) берутся из i18n:
						<code>Label__Share</code>, <code>Label__Download</code>, <code>Label__ZoomIn</code>.
						Подробнее — в разделе <a href="<?= pageUrl('examples/i18n') ?>">Интернационализация</a>.
					</small>
				</p>
			</div>


			<div class="card-code" id="example3_code">
				<script>
					printCodeSnippet('html', 'Атрибуты триггеров', `
<!-- Одиночное изображение: обе кнопки -->
<a href="assets/images/photo.jpg"
   data-xpopup-share="true"
   data-xpopup-download-url="assets/images/photo.jpg"
   title="Фото">
    <img src="assets/images/photo_thumb.jpg" alt="Фото">
</a>

<!-- Галерея: у каждого кадра свои действия -->
<a class="b-xpopup-gallery" data-xpopup-gallery-id="product"
   href="assets/images/photo-1.jpg"
   data-xpopup-download-url="assets/images/photo-1.jpg"
   data-xpopup-share="true" title="Кадр 1">
    <img src="assets/images/photo-1_thumb.jpg" alt="Кадр 1">
</a>
<a class="b-xpopup-gallery" data-xpopup-gallery-id="product"
   href="assets/images/photo-2.jpg"
   data-xpopup-download-url="assets/images/photo-2.jpg"
   title="Кадр 2">
    <img src="assets/images/photo-2_thumb.jpg" alt="Кадр 2">
</a>
					`);
					printCodeSnippet('javascript', 'Активация', `
$(document).ready(function () {
    $(".my-image, .my-gallery .b-xpopup-gallery").xpopup();
});
					`);
					printCodeSnippet('javascript', 'Те же опции в XPopup.open()', `
XPopup.open({
    type: 'image',
    content: 'assets/images/photo.jpg',
    headerCaption: 'Фото',
    share: true,
    downloadUrl: 'assets/images/photo.jpg'
}, this);
					`);
				</script>
			</div>
		</div><!-- /.card -->

		<!-- Пример 4: режимы действий через XPopup.open -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Режимы действий при программном открытии <a class="anchor-link" href="#example-4">#</a></h3>
				<p class="card-text">
					Опции <code>imageShareAction</code> и <code>imageDownloadAction</code> позволяют управлять
					кнопками независимо от метаданных кадра. Нажмите кнопку, чтобы открыть одно и то же
					изображение с разными настройками панели действий:
				</p>
				<p>
					<button class="btn btn-sm btn-primary js-action-download-only">Только «Скачать» (downloadUrl)</button>
					<button class="btn btn-sm btn-primary js-action-share-only">Только «Поделиться» (share: true)</button>
					<button class="btn btn-sm btn-primary js-action-always">Обе кнопки (always)</button>
					<button class="btn btn-sm btn-primary js-action-none">Без кнопок действий (none)</button>
				</p>
				<div class="alert alert-info">
					<strong>Обратите внимание:</strong> в режиме <code>'always'</code> для скачивания без
					<code>downloadUrl</code> используется URL показанного изображения
					(<code>content</code>), а «Поделиться» по-прежнему опирается на Web Share API браузера.
					Режим <code>'none'</code> скрывает кнопки панели, но не меняет остальные возможности
					просмотра.
				</div>
			</div>


			<div class="card-code" id="example4_code">
				<script>
					printCodeSnippet('javascript', 'Разные наборы действий', `
var img = 'assets/images/photo.jpg';

// Только «Скачать»: downloadUrl есть, share не задан
XPopup.open({
    type: 'image',
    content: img,
    headerCaption: 'Только скачать',
    downloadUrl: img
}, this);

// Только «Поделиться»: share: true, downloadUrl не задан
XPopup.open({
    type: 'image',
    content: img,
    headerCaption: 'Только поделиться',
    share: true
}, this);

// Обе кнопки всегда, даже без share и downloadUrl
XPopup.open({
    type: 'image',
    content: img,
    headerCaption: 'Кнопки всегда',
    imageShareAction: 'always',
    imageDownloadAction: 'always'
}, this);

// Скрыть все кнопки действий и отключить зум
XPopup.open({
    type: 'image',
    content: img,
    headerCaption: 'Без действий',
    imageShareAction: 'none',
    imageDownloadAction: 'none',
    imageZoomAction: 'none',
    imageZoomTrigger: 'none'
}, this);
					`);
				</script>
			</div>
		</div><!-- /.card -->

		<!-- Пример 5: зум и панорамирование -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Зум и панорамирование <a class="anchor-link" href="#example-5">#</a></h3>
				<p class="card-text">
					По умолчанию одиночный клик (или тап) по изображению и кнопка-лупа увеличивают его
					в 2 раза. Увеличенное изображение можно перетаскивать мышью или пальцем; при движении
					курсора оно плавно следует за ним. Колесо мыши или жест pinch на трекпаде/экране плавно
					меняет масштаб. Повторный клик, кнопка-лупа или <kbd>Esc</kbd> возвращают обычный масштаб.
					В примере ниже кратность зума задана опцией <code>imageZoomScale: 3</code>.
				</p>
				<p>
					<a class="b-xpopup-trigger-zoom b-xpopup-gallery" data-xpopup-gallery-id="zoom-demo"
						href="assets/images/example1/1.jpg" title="Первое изображение"><img
							src="assets/images/example1/1_thumb.jpg" alt="image 1" /></a>
					<a class="b-xpopup-trigger-zoom b-xpopup-gallery" data-xpopup-gallery-id="zoom-demo"
						href="assets/images/example1/2.jpg" title="Второе изображение"><img
							src="assets/images/example1/2_thumb.jpg" alt="image 2" /></a>
					<a class="b-xpopup-trigger-zoom b-xpopup-gallery" data-xpopup-gallery-id="zoom-demo"
						href="assets/images/example1/3.jpg" title="Третье изображение"><img
							src="assets/images/example1/3_thumb.jpg" alt="image 3" /></a>
				</p>
				<div class="table-responsive">
					<table class="table table-sm table-bordered">
						<thead class="thead-light">
							<tr>
								<th>Опция</th>
								<th>Значения</th>
								<th>Поведение</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td><code>imageZoomScale</code></td>
								<td>число (по умолчанию <code>2</code>), <code>false</code> / <code>&lt;= 1</code></td>
								<td>Кратность увеличения; <code>false</code> или <code>&lt;= 1</code> — зум отключён.</td>
							</tr>
							<tr>
								<td><code>imageZoomTrigger</code></td>
								<td><code>'click'</code> (по умолчанию), <code>'dblclick'</code>, <code>'none'</code></td>
								<td>Как запускать зум: одиночный клик/тап, двойной клик/тап или полностью
									отключить (кнопка-лупа тоже скрывается).</td>
							</tr>
							<tr>
								<td><code>imageZoomAction</code></td>
								<td><code>'auto'</code> (по умолчанию), <code>'none'</code></td>
								<td><code>none</code> скрывает кнопку-лупу, но не отключает сам зум
									жестами/кликом, если <code>imageZoomTrigger</code> не <code>'none'</code>.</td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="alert alert-info mb-0">
					<strong>Подсказка:</strong> сочетание <code>imageZoomTrigger: 'dblclick'</code>
					удобно для галерей, где одиночный клик используется для других целей (например, для
					переключения интерфейса). Кнопка-лупа при этом продолжает работать.
				</div>
			</div>


			<div class="card-code" id="example5_code">
				<script>
					printCodeSnippet('html', 'Код триггеров', `
<a class="b-xpopup-gallery" data-xpopup-gallery-id="gallery"
   href="assets/images/example1/1.jpg" title="Первое изображение">
    <img src="assets/images/example1/1_thumb.jpg" alt="image 1" />
</a>
<a class="b-xpopup-gallery" data-xpopup-gallery-id="gallery"
   href="assets/images/example1/2.jpg" title="Второе изображение">
    <img src="assets/images/example1/2_thumb.jpg" alt="image 2" />
</a>
					`);
					printCodeSnippet('javascript', 'Активация', `
$(document).ready(function () {
    $(".b-xpopup-gallery").xpopup({
        imageZoomScale: 3,        // кратность зума; по умолчанию 2, false — отключить
        imageZoomTrigger: 'click' // 'click' (по умолчанию) | 'dblclick' | 'none'
        // imageZoomAction: 'none' // скрыть кнопку-лупу, оставив зум жестами
    });
});
					`);
				</script>
			</div>
		</div><!-- /.card -->

		<!-- Пример 6: свайпы и жесты -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Свайпы и жесты листания <a class="anchor-link" href="#example-6">#</a>
				</h3>
				<p class="card-text">
					Галерея полностью поддерживает горизонтальные свайпы для листания изображений на сенсорных
					устройствах. Также работают жесты на трекпадах ноутбуков (например, свайп двумя пальцами).
					Свайп работает и при увеличенном изображении: сначала он панорамирует картинку до края,
					а затем продолжает листание к соседнему кадру. Горизонтальный жест трекпадом листает кадры
					сразу и сбрасывает зум.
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
					пальцами. Увеличьте изображение и повторите жест: у края панорамы свайп переключит кадр.
				</div>
			</div>


			<div class="card-code" id="example6_code">
				<script>
					printCodeSnippet('html', 'Код триггеров', `
<a class="b-xpopup-gallery" data-xpopup-gallery-id="swipe" href="assets/images/example1/1.jpg" title="Image 1"><img src="assets/images/example1/1_thumb.jpg" alt="image 1" /></a>
<a class="b-xpopup-gallery" data-xpopup-gallery-id="swipe" href="assets/images/example1/2.jpg" title="Image 2"><img src="assets/images/example1/2_thumb.jpg" alt="image 2" /></a>
<a class="b-xpopup-gallery" data-xpopup-gallery-id="swipe" href="assets/images/example1/3.jpg" title="Image 3"><img src="assets/images/example1/3_thumb.jpg" alt="image 3" /></a>
					`);
					printCodeSnippet('javascript', 'Активация', `
$(document).ready(function () {
    $(".b-xpopup-gallery").xpopup();
});
					`);
				</script>
			</div>
		</div><!-- /.card -->

		<!-- Пример 7: битые изображения и error-слайды -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Битые изображения и error-слайды <a class="anchor-link" href="#example-7">#</a></h3>
				<p class="card-text">
					Если изображение не загрузилось, вместо «сломанной» картинки показывается
					карточка ошибки со слайдом <code>.b-xpopup-image__slide_error</code> и текстом
					<code>.b-xpopup-image__error</code>. Для одиночного изображения окно получает
					статус <code>error</code>, для галереи error-кадр остаётся частью ленты — его можно
					листать дальше.
				</p>
				<p class="card-text">
					Текст ошибки берётся из словаря по ключу
					<code>Msg__The_image_Xurl_is_not_available</code> (переменная <code>%url</code>
					экранируется и выделяется <code>&lt;em&gt;</code>), поэтому его можно перевести
					через <code>i18n</code>/<code>lang</code>.
				</p>
				<p>
					<a class="b-xpopup-trigger-gallery-errors b-xpopup-gallery" data-xpopup-gallery-id="errors"
						href="assets/images/example1/1.jpg" title="Кадр 1"><img src="assets/images/example1/1_thumb.jpg"
							alt="image 1" /></a>
					<a class="b-xpopup-trigger-gallery-errors b-xpopup-gallery" data-xpopup-gallery-id="errors"
						href="assets/images/example1/missing.jpg" title="Битый кадр"><img
							src="assets/images/example1/2_thumb.jpg" alt="error slide" /></a>
					<a class="b-xpopup-trigger-gallery-errors b-xpopup-gallery" data-xpopup-gallery-id="errors"
						href="assets/images/example1/2.jpg" title="Кадр 3"><img src="assets/images/example1/3_thumb.jpg"
							alt="image 3" /></a>
				</p>
				<div>
					<button class="btn btn-xs btn-primary js-gallery-error-single">Одиночное битое изображение</button>
				</div>
				<div class="alert alert-info mt-2">
					<strong>Как попробовать:</strong> откройте любой кадр галереи и пролистайте до второго
					(битого) кадра — появится карточка ошибки. Для error-кадра кнопка зума скрывается,
					остальные действия и листание работают.
				</div>
			</div>


			<div class="card-code" id="example7_code">
				<script>
					printCodeSnippet('javascript', 'Битый кадр в галерее', `
// Галерея: один из href ведёт на несуществующий файл.
// Плагин image вызывает errorCallback, а gallery помечает кадр как error
// и показывает .b-xpopup-image__slide_error / .b-xpopup-image__error.
$(".my-gallery .b-xpopup-gallery").xpopup();

// Одиночное битое изображение (без галереи)
XPopup.open({
    type: 'image',
    content: '/images/does-not-exist.jpg',
    headerCaption: 'Недоступное изображение'
});
					`);
					printCodeSnippet('css', 'Стилизация карточки ошибки', `
.b-xpopup-image__slide_error {
    display: flex;
    align-items: center;
    justify-content: center;
}

.b-xpopup-image__error {
    padding: 24px;
    color: #fff;
    text-align: center;
    font-size: 16px;
}

.b-xpopup-image__error em {
    font-style: normal;
    color: #ffb4b4;
}
					`);
				</script>
			</div>
		</div><!-- /.card -->

		<!-- Пример 8: клавиатура, свайп закрытия и reduced motion -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Клавиатура, вертикальный свайп и reduced-motion <a class="anchor-link" href="#example-8">#</a></h3>
				<p class="card-text">
					При просмотре изображений и в галерее работают клавиши и жесты:
				</p>
				<ul>
					<li><strong>← / →</strong> — предыдущее/следующее изображение (если фокус не в
						<code>input</code>/<code>textarea</code>/<code>select</code>/<code>contenteditable</code>);</li>
					<li><strong>Стрелки-кнопки</strong> — <code>role="button"</code>,
						<code>tabindex="0"</code> и <code>aria-label</code>
						(<code>Label__Previous</code>/<code>Label__Next</code>); активируются
						<code>Enter</code>/<code>Space</code> с клавиатуры;</li>
					<li><strong>Esc</strong> — если изображение увеличено, сначала сбрасывает зум;
						иначе закрывает окно, если включено <code>closeOnEsc</code> (по умолчанию
						<code>true</code>);</li>
					<li><strong>Вертикальный свайп</strong> на изображении/галерее (вниз или вверх)
						закрывает окно, если жест достаточно длинный (&gt; 50px и по вертикали заметно
						больше, чем по горизонтали), окно не увеличено и включено
						<code>closeOnBgClick</code>;</li>
					<li><strong>Горизонтальный свайп</strong> (палец или два пальца на трекпаде)
						листает кадры, в том числе при активном зуме: на сенсорном экране сначала
						панорамирует увеличенное изображение до края, затем продолжает жест к соседнему
						кадру, а горизонтальный жест трекпадом листает сразу и сбрасывает зум;</li>
					<li><strong>prefers-reduced-motion: reduce</strong> — плавные переходы слайдов
						отключаются (кадры меняются без анимации), системная настройка учитывается
						автоматически.</li>
				</ul>
				<div>
					<button class="btn btn-xs btn-primary js-gallery-close-bg-off">Открыть с closeOnBgClick: false</button>
					<button class="btn btn-xs btn-primary js-gallery-close-bg-on">Открыть с closeOnBgClick: true</button>
				</div>
			</div>


			<div class="card-code" id="example8_code">
				<script>
					printCodeSnippet('javascript', 'Закрытие свайпом и клавиатура', `
XPopup.open({
    type: 'image',
    content: '/images/photo.jpg',
    closeOnBgClick: true,   // разрешает закрытие вертикальным свайпом и кликом по фону
    closeOnEsc: true        // Esc: сброс зума, затем закрытие окна
});

// Клавиатура галереи обрабатывается автоматически:
// ArrowLeft / ArrowRight — листание (кроме фокуса в полях ввода),
// Esc — снять зум или закрыть окно.
// Сами стрелки создаются и обрабатываются в плагине xpopup_gallery.js,
// контроллер окна только делегирует им синхронизацию и клавиши.
					`);
				</script>
			</div>
		</div><!-- /.card -->

		<!-- Пример 9: зацикливание и края галереи -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Зацикливание и края галереи (galleryLoop: false) <a class="anchor-link" href="#example-9">#</a></h3>
				<p class="card-text">
					По умолчанию галерея зациклена: с последнего изображения можно перейти к первому,
					и наоборот. Опция <code>galleryLoop: false</code> отключает это поведение.
					На крайних кадрах стрелка в соответствующую сторону скрывается, свайп за край не
					переключает кадр (слайд возвращается на место), а листание останавливается на границе.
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


			<div class="card-code" id="example9_code">
				<script>
					printCodeSnippet('javascript', 'Активация с galleryLoop: false', `
$(".b-xpopup-gallery").xpopup({
    galleryLoop: false
});
					`);
				</script>
			</div>
		</div><!-- /.card -->

		<!-- Пример 10: предзагрузка, кэш и группировка -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Кэш, предзагрузка и группировка галереи <a class="anchor-link" href="#example-10">#</a></h3>
				<p class="card-text">
					<strong>Предзагрузка и кэш.</strong> При <code>preloader: true</code> (по умолчанию)
					при открытии кадра галерея заранее загружает до 5 изображений вперёд и до 2 назад,
					а остальные — отложенно (через ~500 мс). Загруженные кадры кэшируются по
					<code>src</code> и переиспользуются при листании без повторной загрузки и декодирования.
					<code>preloader: false</code> отключает фоновую предзагрузку (текущий кадр всё равно
					загружается). Кэш и таймеры освобождаются при закрытии окна/замене контента.
				</p>
				<p class="card-text">
					<strong>Группировка.</strong> Галерея собирается тремя способами:
				</p>
				<ol>
					<li>атрибут <code>rel="xbox[...]"</code> — группирует элементы с одинаковым
						значением <code>rel</code> (имеет приоритет) — <a href="#example-2">пример 2</a>;</li>
					<li>класс <code>.b-xpopup-gallery</code> + <code>data-xpopup-gallery-id="..."</code> —
						группирует по id (без id используется <code>"default"</code>) — <a href="#example-3">примеры 3</a>,
						<a href="#example-5">5</a> и <a href="#example-6">6</a>;</li>
					<li>опция <code>galleryId</code> — группирует элементы <code>.b-xpopup-gallery</code>
						по указанному id, если у триггера нет своего <code>data-xpopup-gallery-id</code>.</li>
				</ol>
			</div>

			<div class="card-code" id="example10_code">
				<script>
					printCodeSnippet('html', 'Группировка через rel="xbox"', `
<a class="photo" rel="xbox[summer]" href="/images/1.jpg"><img src="/thumbs/1.jpg" alt="1"></a>
<a class="photo" rel="xbox[summer]" href="/images/2.jpg"><img src="/thumbs/2.jpg" alt="2"></a>
<a class="photo" rel="xbox[summer]" href="/images/3.jpg"><img src="/thumbs/3.jpg" alt="3"></a>

<script>
    $(".photo").xpopup();
<\/script>
					`);
					printCodeSnippet('html', 'Группировка через .b-xpopup-gallery и data-xpopup-gallery-id', `
<a class="b-xpopup-gallery" data-xpopup-gallery-id="product-42"
   href="/images/a.jpg"><img src="/thumbs/a.jpg" alt="a"></a>
<a class="b-xpopup-gallery" data-xpopup-gallery-id="product-42"
   href="/images/b.jpg"><img src="/thumbs/b.jpg" alt="b"></a>
					`);
					printCodeSnippet('javascript', 'Настройки галереи', `
$(".b-xpopup-gallery").xpopup({
    galleryLoop: false,      // без зацикливания на краях
    preloader: false,        // отключить фоновую предзагрузку
    galleryId: 'product-42'  // если у триггеров нет data-xpopup-gallery-id
});
					`);
				</script>
			</div>
		</div><!-- /.card -->

		<!-- Пример 11: бокс 30 → галерея 20 → закрытие галереи -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Бокс 30 → галерея 20 → закрытие галереи <a class="anchor-link" href="#example-11">#</a></h3>
				<p class="card-text">
					<strong>Суть сценария — синхронизация z-index между независимыми боксами.</strong>
					Когда тип контента не указан явно, изображение определяется автоматически по
					расширению и открывается в зарезервированном боксе <code>boxId: 20</code>
					(константа <code>IMAGE_BOX_ID</code>), чтобы полноэкранная галерея была поверх
					обычных окон. При этом пользовательские окна могут занимать любые другие боксы —
					например, <code>boxId: 30</code>, который больше 20.
				</p>
				<p class="card-text">
					Z-index бокса вычисляется по формуле <code>1000 + 10 * boxId</code>, а активный бокс
					дополнительно получает <code>+1000</code>. Раньше z-index задавался один раз при
					создании бокса и не пересчитывался: если сначала открыть бокс 30 (он активен и
					получает <code>2300</code>), а затем открыть галерею в боксе 20
					(<code>1200 + 1000 = 2200</code>), галерея оказывалась <strong>под</strong>
					боксом 30. Теперь <code>XpopupStorage.syncBoxZIndexes()</code> пересчитывает
					z-index всех боксов при каждой смене активного бокса — активный бокс всегда сверху,
					независимо от его номера.
				</p>
				<ol>
					<li><strong>Бокс 30</strong> активен: <code>z-index = 1000 + 10×30 + 1000 = 2300</code>.</li>
					<li><strong>Галерея 20</strong> открывается из него автоопределением типа (ссылка на
						<code>.jpg</code> без явного <code>type: 'image'</code>): она становится активной,
						получает <code>1000 + 10×20 + 1000 = 2200</code>, а бокс 30 теряет бонус
						активности и опускается до <code>1300</code>. Галерея видна поверх бокса 30.</li>
					<li><strong>Закрытие галереи</strong> (<kbd>Esc</kbd>, крестик или
						<code>XPopup.close('box')</code>): бокс 20 удаляется, активным снова становится
						бокс 30 с <code>z-index = 2300</code>; его окно и состояние сохраняются.</li>
				</ol>
				<p>
					<button class="btn btn-sm btn-primary js-open-box30">Открыть бокс 30</button>
				</p>
				<p class="card-text">
					Группа изображений для галереи в боксе 20 (клик по превью открывает галерею напрямую;
					кнопка внутри бокса 30 открывает её же из окна):
				</p>
				<p>
					<a class="b-xpopup-trigger-box20-gallery b-xpopup-gallery" data-xpopup-gallery-id="box20-demo"
						href="assets/images/example1/1.jpg" title="Кадр 1"><img src="assets/images/example1/1_thumb.jpg" alt="image 1" /></a>
					<a class="b-xpopup-trigger-box20-gallery b-xpopup-gallery" data-xpopup-gallery-id="box20-demo"
						href="assets/images/example1/2.jpg" title="Кадр 2"><img src="assets/images/example1/2_thumb.jpg" alt="image 2" /></a>
					<a class="b-xpopup-trigger-box20-gallery b-xpopup-gallery" data-xpopup-gallery-id="box20-demo"
						href="assets/images/example1/3.jpg" title="Кадр 3"><img src="assets/images/example1/3_thumb.jpg" alt="image 3" /></a>
				</p>
				<div class="alert alert-info mb-0">
					<strong>Как проверить:</strong> нажмите «Открыть бокс 30», затем внутри него —
					«Открыть галерею (бокс 20)». Галерея откроется поверх окна. Закройте её любым
					способом — окно «Бокс 30» останется на месте и снова станет активным (его z-index
					снова 2300). Значения z-index можно посмотреть в DevTools или во втором сниппете.
				</div>
			</div>

			<div class="card-code" id="example11_code">
				<script>
					printCodeSnippet('javascript', 'Бокс 30 → галерея 20 → закрытие', `
// 1. Обычное окно в боксе 30
XPopup.open({
    type: 'inline',
    boxId: 30,
    headerCaption: 'Бокс 30',
    html: '<div>...кнопка открытия галереи...</div>'
});

// 2. Из него открываем галерею без явного type:
//    тип станет 'image' по расширению .jpg, а boxId = 20 (IMAGE_BOX_ID).
XPopup.open({}, galleryTriggerEl); // href="photo.jpg"

// При открытии box 20 становится активным:
//   box 20: 1000 + 10*20 + 1000 = 2200 (сверху)
//   box 30: 1000 + 10*30        = 1300 (без бонуса активности)
// Поэтому галерея рисуется поверх окна с boxId: 30.

// 3. Закрытие галереи — активным снова становится box 30
XPopup.close('box'); // или Esc / крестик
// box 20 удалён, box 30 получает z-index 2300 и возвращается наверх
					`);
					printCodeSnippet('javascript', 'Проверка z-index при открытой галерее', `
const box20 = document.querySelector('.b-xpopup__box_box-id_20');
const box30 = document.querySelector('.b-xpopup__box_box-id_30');
console.log('box 20 (активный):', box20 && box20.style.zIndex); // 2200
console.log('box 30 (фоновый): ', box30 && box30.style.zIndex); // 1300
					`);
				</script>
			</div>
		</div><!-- /.card -->

	</div><!-- /.cards -->

</div>
<script src="assets/js/pages/media.js"></script>

<?php
$pageBody = ob_get_clean();
