$(document).ready(function() {
	$(".b-xpopup-trigger-photos1").xpopup();
});

$(document).ready(function() {
	$(".b-xpopup-trigger-photos2").xpopup();
});

$(document).ready(function() {
	$(".b-xpopup-trigger-actions-single, .b-xpopup-trigger-actions-gallery").xpopup();
});

$(document).ready(function() {
	var img = "/assets/images/example1/1.jpg";

	$(".js-action-download-only").click(function() {
		XPopup.open({
			type: 'image',
			content: img,
			headerCaption: 'Только «Скачать»',
			downloadUrl: img
		}, this);
	});

	$(".js-action-share-only").click(function() {
		XPopup.open({
			type: 'image',
			content: img,
			headerCaption: 'Только «Поделиться»',
			share: true
		}, this);
	});

	$(".js-action-always").click(function() {
		XPopup.open({
			type: 'image',
			content: img,
			headerCaption: 'Кнопки всегда (always)',
			imageShareAction: 'always',
			imageDownloadAction: 'always'
		}, this);
	});

	$(".js-action-none").click(function() {
		XPopup.open({
			type: 'image',
			content: img,
			headerCaption: 'Без кнопок действий (none)',
			share: true,
			downloadUrl: img,
			imageShareAction: 'none',
			imageDownloadAction: 'none',
			imageZoomAction: 'none',
			imageZoomTrigger: 'none'
		}, this);
	});
});

$(document).ready(function() {
	$(".b-xpopup-trigger-zoom").xpopup({
		imageZoomScale: 3, // кратность зума; по умолчанию 2, false — отключить
		imageZoomTrigger: "click" // 'click' (по умолчанию) | 'dblclick' | 'none'
	});
});

$(document).ready(function() {
	$(".b-xpopup-trigger-gallery-2").xpopup();
});

$(document).ready(function() {
	$(".b-xpopup-trigger-gallery-errors").xpopup({
		imageZoomScale: 2
	});

	$(".js-gallery-error-single").click(function() {
		XPopup.open({
			type: 'image',
			content: '/assets/images/example1/missing.jpg',
			headerCaption: 'Недоступное изображение'
		}, this);
	});
});

$(document).ready(function() {
	$(".js-gallery-close-bg-off").click(function() {
		XPopup.open({
			type: 'image',
			content: '/assets/images/example1/1.jpg',
			headerCaption: 'Вертикальный свайп не закроет',
			closeOnBgClick: false
		}, this);
	});

	$(".js-gallery-close-bg-on").click(function() {
		XPopup.open({
			type: 'image',
			content: '/assets/images/example1/1.jpg',
			headerCaption: 'Вертикальный свайп закроет',
			closeOnBgClick: true
		}, this);
	});
});

$(document).ready(function() {
	$(".b-xpopup-trigger-gallery-3").xpopup({
		galleryLoop: false
	});
});

$(document).ready(function() {
	// Демо «бокс 30 → галерея 20 → закрытие галереи»
	$(".b-xpopup-trigger-box20-gallery").xpopup();

	$(".js-open-box30").click(function() {
		XPopup.open({
			type: 'inline',
			boxId: 30,
			headerCaption: 'Бокс 30 (z-index 2300)',
			width: 460,
			html: '<div>' +
				'<p>Это окно открыто в <code>boxId: 30</code> и сейчас активно — его z-index равен <code>2300</code>.</p>' +
				'<p>Нажмите кнопку ниже: откроется галерея в зарезервированном боксе <code>20</code> (тип <code>image</code> определится автоматически по расширению <code>.jpg</code>).</p>' +
				'<button type="button" class="btn btn-sm btn-primary js-open-gallery-box20">Открыть галерею (бокс 20)</button>' +
				'</div>'
		}, this);
	});

	$(document).on("click", ".js-open-gallery-box20", function() {
		var trigger = document.querySelector(".b-xpopup-trigger-box20-gallery");
		if (trigger) {
			XPopup.open({}, trigger);
		}
	});
});

$(document).ready(function() {
	$(".b-xpopup-trigger-thumbs").xpopup({
		imageThumbnails: true
	});
});
