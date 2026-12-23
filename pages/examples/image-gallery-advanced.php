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

		<!-- Пример 4: битые изображения и error-слайды -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Битые изображения и error-слайды <a class="anchor-link" href="#example-4">#</a></h3>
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

			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-gallery-errors").xpopup({
						imageZoomScale: 2
					});

					$(".js-gallery-error-single").click(function() {
						$.xpopup.open({
							type: 'image',
							content: 'assets/images/example1/missing.jpg',
							headerCaption: 'Недоступное изображение'
						}, this);
					});
				});
			</script>

			<div class="card-code" id="example4_code">
				<script>
					printCodeSnippet('javascript', 'Битый кадр в галерее', `
// Галерея: один из href ведёт на несуществующий файл.
// Плагин image вызывает errorCallback, а gallery помечает кадр как error
// и показывает .b-xpopup-image__slide_error / .b-xpopup-image__error.
$(".my-gallery .b-xpopup-gallery").xpopup();

// Одиночное битое изображение (без галереи)
$.xpopup.open({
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

		<!-- Пример 5: настройки действий изображения и зума -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Кнопки Share/Download и настройки зума <a class="anchor-link" href="#example-5">#</a></h3>
				<p class="card-text">
					Состав панели действий изображения управляется опциями
					<code>imageShareAction</code> и <code>imageDownloadAction</code>, а зум —
					<code>imageZoomScale</code>, <code>imageZoomTrigger</code> и
					<code>imageZoomAction</code>. В примере кнопки «Поделиться» и «Скачать» включены
					всегда, кнопка-лупа скрыта, а зум вызывается двойным кликом/тапом.
				</p>
				<p>
					<a class="b-xpopup-trigger-gallery-actions" href="assets/images/example1/3.jpg"
						title="Действия и зум по dblclick"><img src="assets/images/example1/3_thumb.jpg"
							alt="image 3" /></a>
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
								<td><code>imageShareAction</code></td>
								<td><code>'auto'</code> (по умолчанию), <code>'always'</code>, <code>'none'</code></td>
								<td><code>auto</code> — кнопка «Поделиться» при <code>share: true</code> или
									<code>data-xpopup-share="true"</code>; <code>always</code> — всегда;
									<code>none</code> — никогда. Клик вызывает <code>navigator.share()</code>
									(если Web Share API доступно).</td>
							</tr>
							<tr>
								<td><code>imageDownloadAction</code></td>
								<td><code>'auto'</code> (по умолчанию), <code>'always'</code>, <code>'none'</code></td>
								<td><code>auto</code> — кнопка «Скачать» при заданном <code>downloadUrl</code>
									(<code>data-xpopup-download-url</code>); <code>always</code> — всегда,
									без URL используется <code>content</code>; <code>none</code> — никогда.</td>
							</tr>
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
			</div>

			<script>
				$(document).ready(function() {
					$(".b-xpopup-trigger-gallery-actions").xpopup({
						imageShareAction: 'always',
						imageDownloadAction: 'always',
						imageZoomScale: 2,
						imageZoomTrigger: 'dblclick',
						imageZoomAction: 'none'
					});
				});
			</script>

			<div class="card-code" id="example5_code">
				<script>
					printCodeSnippet('javascript', 'Действия и зум', `
$(".my-image").xpopup({
    imageShareAction: 'always',      // 'auto' | 'always' | 'none'
    imageDownloadAction: 'always',   // 'auto' | 'always' | 'none'
    imageZoomScale: 2,               // false / <= 1 — отключить зум
    imageZoomTrigger: 'dblclick',    // 'click' (default) | 'dblclick' | 'none'
    imageZoomAction: 'none'          // скрыть кнопку-лупу
});
					`);
					printCodeSnippet('html', 'Атрибуты триггера', `
<a href="/images/photo.jpg"
   data-xpopup-share="true"
   data-xpopup-download-url="/images/photo.jpg"
   title="Фото">Фото</a>
					`);
				</script>
			</div>
		</div><!-- /.card -->

		<!-- Пример 6: клавиатура, свайп закрытия и reduced motion -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Клавиатура, вертикальный свайп и reduced-motion <a class="anchor-link" href="#example-6">#</a></h3>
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

			<script>
				$(document).ready(function() {
					$(".js-gallery-close-bg-off").click(function() {
						$.xpopup.open({
							type: 'image',
							content: 'assets/images/example1/1.jpg',
							headerCaption: 'Вертикальный свайп не закроет',
							closeOnBgClick: false
						}, this);
					});

					$(".js-gallery-close-bg-on").click(function() {
						$.xpopup.open({
							type: 'image',
							content: 'assets/images/example1/1.jpg',
							headerCaption: 'Вертикальный свайп закроет',
							closeOnBgClick: true
						}, this);
					});
				});
			</script>

			<div class="card-code" id="example6_code">
				<script>
					printCodeSnippet('javascript', 'Закрытие свайпом и клавиатура', `
$.xpopup.open({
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

		<!-- Пример 7: предзагрузка, кэш, края и группировка -->
		<div class="card">
			<div class="card-body">
				<h3 class="card-title">Кэш, предзагрузка, края и группировка галереи <a class="anchor-link" href="#example-7">#</a></h3>
				<p class="card-text">
					<strong>Предзагрузка и кэш.</strong> При <code>preloader: true</code> (по умолчанию)
					при открытии кадра галерея заранее загружает до 5 изображений вперёд и до 2 назад,
					а остальные — отложенно (через ~500 мс). Загруженные кадры кэшируются по
					<code>src</code> и переиспользуются при листании без повторной загрузки и декодирования.
					<code>preloader: false</code> отключает фоновую предзагрузку (текущий кадр всё равно
					загружается). Кэш и таймеры освобождаются при закрытии окна/замене контента.
				</p>
				<p class="card-text">
					<strong>Края галереи.</strong> При <code>galleryLoop: true</code> (по умолчанию)
					листание циклическое. При <code>galleryLoop: false</code> на крайних кадрах
					стрелка в соответствующую сторону скрывается, свайп за край не переключает кадр
					(слайд возвращается на место), а листание останавливается на границе.
				</p>
				<p class="card-text">
					<strong>Группировка.</strong> Галерея собирается тремя способами:
				</p>
				<ol>
					<li>атрибут <code>rel="xbox[...]"</code> — группирует элементы с одинаковым
						значением <code>rel</code> (имеет приоритет);</li>
					<li>класс <code>.b-xpopup-gallery</code> + <code>data-xpopup-gallery-id="..."</code> —
						группирует по id (без id используется <code>"default"</code>);</li>
					<li>опция <code>galleryId</code> — группирует элементы <code>.b-xpopup-gallery</code>
						по указанному id, если у триггера нет своего <code>data-xpopup-gallery-id</code>.</li>
				</ol>
			</div>

			<div class="card-code" id="example7_code">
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

	</div><!-- /.cards -->

</div>
<?php

$pageBody = ob_get_clean();
