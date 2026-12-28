$(document).ready(function() {
	$(".b-xpopup-a11y-demo-1").xpopup({
		type: 'inline',
		headerCaption: 'Доступное окно',
		headerActions: [
			{ title: 'Пункт меню', url: 'javascript:void(0);' }
		],
		footerActions: [
			{ xtype: 'close', text: 'Закрыть', position: 'right' }
		],
		content: '#a11y-demo-content'
	});
	$(".b-xpopup-a11y-demo-2").xpopup({
		type: 'inline',
		headerHide: true,
		closeBtnType: 'outside',
		content: '#a11y-demo-content'
	});
});
