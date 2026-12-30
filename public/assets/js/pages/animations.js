$(document).ready(function() {
	$(".b-xpopup-trigger-anim-1a").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'С анимацией фона, с размытием фона',
			bgAnimation: true,
			bgBlur: true,
			content: '#anim-content-1'
		}, this);
	});
	$(".b-xpopup-trigger-anim-1b").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'Без анимации фона, с размытием фона',
			bgAnimation: false,
			bgBlur: true,
			content: '#anim-content-1'
		}, this);
	});
	$(".b-xpopup-trigger-anim-1c").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'С анимацией фона, без размытия фона',
			bgAnimation: true,
			bgBlur: false,
			content: '#anim-content-1'
		}, this);
	});
	$(".b-xpopup-trigger-anim-1d").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'Без анимации фона, без размытия фона',
			bgAnimation: false,
			bgBlur: false,
			content: '#anim-content-1'
		}, this);
	});					
});

$(document).ready(function() {
	$(".b-xpopup-trigger-anim-2a").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'fade-in',
			boxAnimation: true,
			boxAnimationOpen: 'fade-in',
			content: '#anim-content-2'
		}, this);
	});
	$(".b-xpopup-trigger-anim-2b").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'slide-down',
			boxAnimation: true,
			boxAnimationOpen: 'slide-down',
			content: '#anim-content-2'
		}, this);
	});
	$(".b-xpopup-trigger-anim-2c").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'zoom-in',
			boxAnimation: true,
			boxAnimationOpen: 'zoom-in',
			content: '#anim-content-2'
		}, this);
	});
	$(".b-xpopup-trigger-anim-2d").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'none',
			boxAnimation: true,
			boxAnimationOpen: 'none',
			content: '#anim-content-2'
		}, this);
	});
});

$(document).ready(function() {
	$(".b-xpopup-trigger-anim-3a").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'fade-out',
			boxAnimation: true,
			boxAnimationClose: 'fade-out',
			content: '#anim-content-3'
		}, this);
	});
	$(".b-xpopup-trigger-anim-3b").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'slide-up',
			boxAnimation: true,
			boxAnimationClose: 'slide-up',
			content: '#anim-content-3'
		}, this);
	});
	$(".b-xpopup-trigger-anim-3c").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'zoom-out',
			boxAnimation: true,
			boxAnimationClose: 'zoom-out',
			content: '#anim-content-3'
		}, this);
	});
	$(".b-xpopup-trigger-anim-3d").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'none',
			boxAnimation: true,
			boxAnimationClose: 'none',
			content: '#anim-content-3'
		}, this);
	});
});

$(document).ready(function() {
	$(".b-xpopup-trigger-anim-4a").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'slide-down + fade-out',
			boxAnimation: true,
			boxAnimationOpen: 'slide-down',
			boxAnimationClose: 'fade-out',
			content: '#anim-content-4'
		}, this);
	});
	$(".b-xpopup-trigger-anim-4b").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'zoom-in + slide-up',
			boxAnimation: true,
			boxAnimationOpen: 'zoom-in',
			boxAnimationClose: 'slide-up',
			content: '#anim-content-4'
		}, this);
	});
	$(".b-xpopup-trigger-anim-4c").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'Только анимация фона',
			boxAnimation: false,
			bgAnimation: true,
			content: '#anim-content-4'
		}, this);
	});
});

$(document).ready(function() {
	$(".b-xpopup-trigger-anim-5").xpopup({
		boxAnimation: true,
		boxAnimationOpen: 'zoom-in',
		boxAnimationClose: 'fade-out'
	});
});

$(document).ready(function() {
	$(".js-anim-resize-on").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'resizeAnimation: true',
			content: '#anim-content-resize',
			width: 360,
			resizeAnimation: true
		}, this);
	});
	$(".js-anim-resize-off").click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'resizeAnimation: false',
			content: '#anim-content-resize',
			width: 360,
			resizeAnimation: false
		}, this);
	});
});

// Вызываются кнопками внутри открытого окна.
function animResizeToggleWidth() {
	var winData = XPopup.getCurrentWindow();
	if (!winData) return;
	var nextWidth = Number(winData.opts.width) === 520 ? 360 : 520;
	XPopup.update({ width: nextWidth });
}

function animResizeToggleSkin() {
	var winData = XPopup.getCurrentWindow();
	if (!winData) return;
	var nextSkin = winData.opts.skin === 'vk' ? 'default' : 'vk';
	XPopup.update({ skin: nextSkin });
}
