$(document).ready(function() {
	$(".js-i18n-open-ru").click(function() {
		XPopup.open({
			type: 'inline',
			lang: 'ru',
			headerCaption: 'Язык интерфейса: ru',
			content: '#i18n-content-ru',
			footerActions: [{ xtype: 'close' }],
			width: 460
		}, this);
	});

	$(".js-i18n-open-en").click(function() {
		XPopup.open({
			type: 'inline',
			lang: 'en',
			headerCaption: 'Interface language: en',
			content: '#i18n-content-en',
			footerActions: [{ xtype: 'close' }],
			width: 460
		}, this);
	});

	$(".js-i18n-image-ru").click(function() {
		XPopup.open({
			type: 'image',
			lang: 'ru',
			content: '/assets/images/example1/1.jpg',
			headerCaption: 'Подсказки на русском',
			imageShareAction: 'always',
			imageDownloadAction: 'always'
		}, this);
	});

	$(".js-i18n-image-en").click(function() {
		XPopup.open({
			type: 'image',
			lang: 'en',
			content: '/assets/images/example1/1.jpg',
			headerCaption: 'Tooltips in English',
			imageShareAction: 'always',
			imageDownloadAction: 'always'
		}, this);
	});

	$(".js-i18n-error-ru").click(function() {
		XPopup.open({
			type: 'inline',
			lang: 'ru',
			headerCaption: 'Ошибка (ru)',
			content: '#i18n-content-does-not-exist'
		}, this);
	});

	$(".js-i18n-error-en").click(function() {
		XPopup.open({
			type: 'inline',
			lang: 'en',
			headerCaption: 'Error (en)',
			content: '#i18n-content-does-not-exist'
		}, this);
	});
});

$(document).ready(function() {
	// Расширяем встроенный словарь, не теряя стандартные ключи.
	// i18n в опциях/настройках заменяет словарь целиком (shallow merge),
	// поэтому мержим глубоко с XPopup.defaults.i18n.
	const customI18n = $.extend(true, {}, XPopup.defaults.i18n, {
		ru: {
			Demo__Greeting: 'Привет, %name! Email: @email. Сырой HTML: !html'
		},
		en: {
			Demo__Greeting: 'Hello, %name! Email: @email. Raw HTML: !html'
		}
	});

	const demoArgs = {
		'%name': 'Иван <b>(%name — экранирован и в &lt;em&gt;)</b>',
		'@email': '<script>alert(1)<\/script>@mail.ru',
		'!html': '<u>подчёркнутый HTML (%html не экранируется)</u>'
	};

	function translateDemo(lang) {
		return XPopup.t('Demo__Greeting', demoArgs, {
			opts: { lang: lang, i18n: customI18n }
		});
	}

	function openCustomDemo(lang) {
		const greeting = translateDemo(lang);
		const html =
			'<div style="padding:15px;">' +
			'<p class="js-i18n-t-result" style="white-space:pre-wrap;">' + greeting + '</p>' +
			'<hr>' +
			'<p style="font-size:12px; color:#666; margin-bottom:0;">' +
			'В этом окне заданы <code>lang: "' + lang + '"</code> и собственный словарь ' +
			'<code>i18n</code>, расширенный через <code>$.extend(true, {}, XPopup.defaults.i18n, ...)</code>. ' +
			'Кнопка закрытия в подвале тоже переведена.' +
			'</p>' +
			'</div>';

		XPopup.open({
			type: 'inline',
			lang: lang,
			i18n: customI18n,
			headerCaption: lang === 'ru' ? 'Кастомный словарь (ru)' : 'Custom dictionary (en)',
			html: html,
			footerActions: [{ xtype: 'close' }],
			width: 520
		});
	}

	$(".js-i18n-t-result").html(translateDemo('ru'));

	$(".js-i18n-custom-ru").click(function() {
		openCustomDemo('ru');
	});
	$(".js-i18n-custom-en").click(function() {
		openCustomDemo('en');
	});
});
