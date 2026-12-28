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
	var img = "assets/images/example1/1.jpg";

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
			content: 'assets/images/example1/missing.jpg',
			headerCaption: 'Недоступное изображение'
		}, this);
	});
});

$(document).ready(function() {
	$(".js-gallery-close-bg-off").click(function() {
		XPopup.open({
			type: 'image',
			content: 'assets/images/example1/1.jpg',
			headerCaption: 'Вертикальный свайп не закроет',
			closeOnBgClick: false
		}, this);
	});

	$(".js-gallery-close-bg-on").click(function() {
		XPopup.open({
			type: 'image',
			content: 'assets/images/example1/1.jpg',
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
