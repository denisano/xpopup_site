		$(document).ready(function() {
			$(".b-xpopup-trigger-skin-default").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'default',
					headerCaption: 'Default скин',
					headerSubcaption: 'Базовый скин по умолчанию',
					content: '#skins-content'
				}, this);
			});
		});

		$(document).ready(function() {
			$(".b-xpopup-trigger-skin-default-dark").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'default-dark',
					headerCaption: 'Default Dark скин',
					headerSubcaption: 'Тёмная версия',
					content: '#skins-content'
				}, this);
			});
		});

		$(document).ready(function() {
			$(".b-xpopup-trigger-skin-strong").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'strong',
					headerCaption: 'Strong скин',
					headerSubcaption: 'Строгий стиль',
					content: '#skins-content'
				}, this);
			});
		});

		$(document).ready(function() {
			$(".b-xpopup-trigger-skin-vk").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'vk',
					headerCaption: 'VK скин',
					headerSubcaption: 'Стиль ВКонтакте',
					content: '#skins-content'
				}, this);
			});
		});

		$(document).ready(function() {
			$(".b-xpopup-trigger-skin-lite").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'lite',
					headerCaption: 'Lite скин',
					headerSubcaption: 'Лёгкий стиль',
					content: '#skins-content'
				}, this);
			});
		});

		$(document).ready(function() {
			$(".b-xpopup-trigger-skin-ios").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'ios',
					headerCaption: 'iOS скин',
					headerSubcaption: 'Размытый фон и скругления',
					content: '#skins-content'
				}, this);
			});
		});

		$(document).ready(function() {
			$(".b-xpopup-trigger-skin-material3").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'material3',
					headerCaption: 'Material 3 скин',
					headerSubcaption: 'Material Design 3',
					content: '#skins-content'
				}, this);
			});
		});

		$(document).ready(function() {
			$(".b-xpopup-trigger-skin-ya").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'ya',
					headerCaption: 'Яндекс скин',
					headerSubcaption: 'Стиль Яндекс',
					content: '#skins-content'
				}, this);
			});
		});

		$(document).ready(function() {
			$(".b-xpopup-trigger-skin-gos").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'gos',
					headerCaption: 'ГосУслуги скин',
					headerSubcaption: 'Стиль ГосУслуги',
					content: '#skins-content'
				}, this);
			});
		});

$(document).ready(function() {
	$(".js-skins-light").click(function() {
		var skin = $(this).attr("data-skin");
		XPopup.open({
			type: 'inline',
			skin: skin,
			headerCaption: 'Скин ' + skin,
			headerSubcaption: 'Системный скин',
			content: '#skins-content'
		}, this);
	});
});

		$(document).ready(function() {
			$(".js-skins-light-default").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'default',
					darkMode: 'light',
					headerCaption: 'default (светлый)',
					headerSubcaption: "darkMode: 'light'",
					content: '#skins-content'
				}, this);
			});
			$(".js-skins-darkmode-default").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'default',
					darkMode: 'dark',
					headerCaption: 'default-dark',
					headerSubcaption: "скин default + darkMode: 'dark'",
					content: '#skins-content'
				}, this);
			});
			$(".js-skins-darkmode-vk").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'vk',
					darkMode: 'dark',
					headerCaption: 'vk-dark',
					headerSubcaption: "скин vk + darkMode: 'dark'",
					content: '#skins-content'
				}, this);
			});
			$(".js-skins-darkmode-auto").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'vk',
					darkMode: 'auto',
					headerCaption: 'darkMode: auto',
					headerSubcaption: 'Тема следует системной настройке',
					content: '#skins-content'
				}, this);
			});
			$(".js-skins-explicit-vk-dark").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'vk-dark',
					headerCaption: 'vk-dark',
					headerSubcaption: "явный skin: 'vk-dark'",
					content: '#skins-content'
				}, this);
			});
			$(".js-skins-dark").click(function() {
				var skin = $(this).attr("data-skin");
				XPopup.open({
					type: 'inline',
					skin: skin,
					headerCaption: skin,
					headerSubcaption: 'Тёмная версия скина',
					content: '#skins-content'
				}, this);
			});
		});

		$(document).ready(function() {
			$(".js-skins-auto").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'auto',
					darkMode: 'auto',
					headerCaption: 'skin: auto',
					headerSubcaption: 'Системный скин и тема по системе',
					content: '#skins-content'
				}, this);
			});
			$(".js-skins-auto-light").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'auto',
					darkMode: 'light',
					headerCaption: 'skin: auto',
					headerSubcaption: 'Системный скин, светлая тема',
					content: '#skins-content'
				}, this);
			});
		});

		$(document).ready(function() {
			$(".b-xpopup-trigger-skinmod-no-border").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'default',
					skinMod: 'no-border',
					headerCaption: 'no-border',
					content: '#skins-content-no-padding'
				}, this);
			});
		});

		$(document).ready(function() {
			$(".b-xpopup-trigger-skinmod-header-center").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'default',
					skinMod: 'header-center',
					headerCaption: 'По центру',
					content: '#skins-content'
				}, this);
			});
		});

		$(document).ready(function() {
			$(".b-xpopup-trigger-skinmod-header-uppercase").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'default',
					skinMod: 'header-uppercase',
					headerCaption: 'Uppercase заголовок',
					content: '#skins-content'
				}, this);
			});
		});

		$(document).ready(function() {
			$(".b-xpopup-trigger-skinmod-header-bold").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'default',
					skinMod: 'header-bold',
					headerCaption: 'Жирный заголовок',
					content: '#skins-content'
				}, this);
			});
		});

		$(document).ready(function() {
			$(".js-skins-mod-with-border").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'lite',
					skinMod: 'with-border',
					headerCaption: 'with-border',
					headerSubcaption: 'lite + принудительные отступы 20px',
					content: '#skins-content'
				}, this);
			});
		});

		$(document).ready(function() {
			$(".js-skins-mod-big-padding").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'default',
					skinMod: 'big-padding',
					headerCaption: 'big-padding',
					headerSubcaption: 'Увеличенные отступы',
					content: '#skins-content'
				}, this);
			});
		});

		$(document).ready(function() {
			$(".js-skins-mod-content-bg-transparent").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'default',
					skinMod: 'content-background-transparent',
					headerCaption: 'content-background-transparent',
					headerSubcaption: 'Прозрачный фон контента',
					content: '#skins-content-transparent'
				}, this);
			});
		});

		$(document).ready(function() {
			$(".js-skins-mod-content-overflow").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'default',
					skinMod: 'content-container-overflow',
					headerCaption: 'content-container-overflow',
					headerSubcaption: 'overflow: hidden у контейнера',
					content: '#skins-content-overflow'
				}, this);
			});
		});

		$(document).ready(function() {
			$(".b-xpopup-trigger-skinmod-combo").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'default',
					skinMod: 'header-center.header-uppercase.header-bold',
					headerCaption: 'Все модификаторы',
					content: '#skins-content'
				}, this);
			});
			$(".b-xpopup-trigger-skinmod-combo-vk").click(function() {
				XPopup.open({
					type: 'inline',
					skin: 'vk',
					skinMod: 'header-center',
					headerCaption: 'VK + центр',
					content: '#skins-content'
				}, this);
			});
		});

$(document).ready(function() {
	$(".js-skins-header-theme").click(function() {
		XPopup.open({
			type: 'inline',
			skin: $(this).attr('data-skin'),
			darkMode: $(this).attr('data-dark'),
			extraClass: 'xpopup-header-theme',
			headerCaption: $(this).attr('data-caption'),
			headerSubcaption: 'Без создания нового скина',
			headerActions: [
				{
					title: 'Пункт меню',
					url: '#',
					action: function() { return false; }
				}
			],
			content: '#skins-content'
		}, this);
	});
});

$(document).ready(function() {
	$(".js-skins-header-example").click(function() {
		XPopup.open({
			type: 'inline',
			skin: $(this).attr('data-skin'),
			darkMode: $(this).attr('data-dark'),
			extraClass: $(this).attr('data-extra'),
			headerCaption: $(this).attr('data-caption'),
			headerSubcaption: $(this).attr('data-subcaption'),
			headerActions: [
				{
					title: 'Пункт меню',
					url: '#',
					action: function() { return false; }
				}
			],
			content: '#skins-content'
		}, this);
	});
});
