$(document).ready(function() {
	$(".b-xpopup-trigger-multi-0").click(function() {
		XPopup.open({
			headerCaption: 'Окно 0: Выбор действия',
			content: '#multi-content-0-1'
		}, this);
	});
});

$(document).ready(function() {
	$(".b-xpopup-trigger-multi-box1").click(function() {
		XPopup.open({
			type: 'inline',
			boxId: 1,
			headerCaption: 'Бокс 1 — Default',
			content: '#multi-content-box1'
		}, this);
	});
	$(".b-xpopup-trigger-multi-box2").click(function() {
		XPopup.open({
			type: 'inline',
			boxId: 2,
			skin: 'vk',
			headerCaption: 'Бокс 2 — VK',
			content: '#multi-content-box2'
		}, this);
	});
	$(".b-xpopup-trigger-multi-box3").click(function() {
		XPopup.open({
			type: 'inline',
			boxId: 3,
			skin: 'ios',
			darkMode: 'dark',
			headerCaption: 'Бокс 3 — iOS Dark',
			content: '#multi-content-box3'
		}, this);
	});
});

$(document).ready(function() {
	$(".b-xpopup-trigger-multi-box-chain").click(function() {
		XPopup.open({
			type: 'inline',
			// boxId: 10,
			skin: 'material3',
			headerCaption: 'Мастер настройки (1/3)',
			content: '#multi-content-box-chain-1'
		}, this);
	});
});

$(document).ready(function() {
	// Копируем HTML, чтобы у каждого нового бокса был свой контент:
	// один и тот же inline-селектор нельзя показывать в двух окнах сразу.
	const nextBoxHtml = $('#multi-content-next').html();
	const nextChildHtml = $('#multi-content-next-child').html();

	$(".b-xpopup-trigger-multi-next").click(function() {
		XPopup.open({
			type: 'inline',
			boxId: 'next',
			headerCaption: 'Новый бокс поверх текущего',
			html: nextBoxHtml
		}, this);
	});

	$(document).on('click', '.js-multi-next-child', function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'Вложенное окно в том же боксе',
			backBtn: true,
			html: nextChildHtml
		}, this);
	});
});

$(document).ready(function() {
	$(".b-xpopup-trigger-multi-1").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'Окно 1: Выбор действия',
			content: '#multi-content-1'
		}, this);
	});
});

$(document).ready(function() {
	$(".b-xpopup-trigger-multi-2").click(function() {
		XPopup.open({
			type: 'inline',
			skin: 'default',
			headerCaption: 'Шаг 1: Приветствие',
			content: '#multi-content-2-step1'
		}, this);
	});
});

$(document).ready(function() {
	$(".b-xpopup-trigger-multi-3").click(function() {
		XPopup.open({
			type: 'inline',
			modal: true,
			headerCaption: 'Подтверждение действия',
			content: '#multi-content-3-step1'
		}, this);
	});
});

$(document).ready(function() {
	function openSkinChain(skin) {
		XPopup.open({
			type: 'inline',
			skin: skin,
			headerCaption: skin + ' — Окно 1',
			content: '#multi-content-4'
		});
	}
	$(".b-xpopup-trigger-multi-4a").click(function() {
		openSkinChain('vk');
	});
	$(".b-xpopup-trigger-multi-4b").click(function() {
		openSkinChain('strong');
	});
	$(".b-xpopup-trigger-multi-4c").click(function() {
		openSkinChain('default');
	});
});

$(document).ready(function() {
	// Обычная цепочка
	$(".b-xpopup-trigger-multi-5a").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'Обычное родительское окно',
			canBeParent: true,
			content: '#multi-content-5a'
		}, this);
	});
	// Запрет родительства
	$(".b-xpopup-trigger-multi-5b").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'Окно без родительства',
			canBeParent: false,
			content: '#multi-content-5b'
		}, this);
	});
});

$(document).ready(function() {
	$(".b-xpopup-trigger-multi-6").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'Управление окнами',
			content: '#multi-content-6'
		}, this);
	});
});

// Обновление статуса (демонстрация isOpen)
setInterval(function() {
	var statusEl = document.getElementById('xpopup-status');
	if (statusEl) {
		statusEl.textContent = XPopup.isOpen() ? 'открыт' : 'закрыт';
	}
}, 500);
