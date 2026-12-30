$(document).ready(function() {
	let ha1Clicks = 0;

	$(".b-xpopup-trigger-ha-1").click(function() {
		ha1Clicks = 0;
		XPopup.open({
			type: 'inline',
			content: '#ha-content-1',
			headerCaption: 'Действия с обработчиком',
			width: 560,
			boxAnimation: false,
			bgAnimation: false,
			headerActions: [
				{
					id: 'counter',
					title: 'Нажать (0)',
					iconClass: 'b-xpopup-ico b-xpopup-ico_star',
					url: '#counter',
					action(ctx, event) {
						ha1Clicks++;
						ctx.updateAction({
							title: 'Нажать (' + ha1Clicks + ')'
						});
						ctx.$box.find('.ha1-clicks').text(ha1Clicks);
						return false;
					}
				},
				{ type: 'separator' },
				{
					id: 'wiki',
					title: 'Перейти на Wikipedia',
					iconClass: 'b-xpopup-ico b-xpopup-ico_share',
					url: 'https://ru.wikipedia.org/'
				},
				{
					id: 'disabled',
					title: 'Недоступный пункт',
					hint: 'disabled: true',
					iconClass: 'b-xpopup-ico b-xpopup-ico_lock',
					url: '#disabled',
					disabled: true,
					action() {
						return false;
					}
				}
			]
		}, this);
	});
});

function createModerationHeaderAction(blocked) {
	return {
		id: 'moderation',
		title: blocked ? 'Разблокировать' : 'Заблокировать',
		iconClass: blocked ? 'b-xpopup-ico b-xpopup-ico_unlock' : 'b-xpopup-ico b-xpopup-ico_lock',
		url: '/data/header-action.php',
		ajax: {
			method: 'POST',
			dataType: 'json',
			data: {
				user: 'demo',
				action: blocked ? 'unblock' : 'block'
			}
		},
		onSuccess(response, status, xhr, ctx) {
			// Заменяем пункт на противоположное действие.
			// Патч содержит новые title, iconClass, ajax и onSuccess.
			ctx.updateAction(createModerationHeaderAction(!!response.blocked));
			ctx.$box.find('.ha2-status').text(response.message);
		},
		onError(xhr, status, error, ctx) {
			let message = error || status || 'Ошибка запроса';
			if (xhr && xhr.responseText) {
				try {
					const data = JSON.parse(xhr.responseText);
					if (data.error) message = data.error;
				} catch (e) {}
			}
			ctx.$box.find('.ha2-status').text('Ошибка: ' + message);
		}
	};
}

$(document).ready(function() {
	$(".b-xpopup-trigger-ha-2").click(function() {
		XPopup.open({
			type: 'inline',
			content: '#ha-content-2',
			headerCaption: 'Модерация пользователя',
			width: 540,
			boxAnimation: false,
			bgAnimation: false,
			headerActions: [
				createModerationHeaderAction(false),
				{ type: 'separator' },
				{
					id: 'profile',
					title: 'Открыть профиль',
					iconClass: 'b-xpopup-ico b-xpopup-ico_user',
					url: 'https://example.com/'
				}
			]
		}, this);
	});
});

function createRetryHeaderAction() {
	return {
		id: 'retry',
		title: 'Запросить сервер',
		iconClass: 'b-xpopup-ico b-xpopup-ico_refresh',
		url: '/data/header-action.php',
		ajax: {
			method: 'POST',
			dataType: 'json',
			data: {
				action: 'fail'
			}
		},
		onError(xhr, status, error, ctx) {
			let message = error || status || 'Ошибка запроса';
			if (xhr && xhr.responseText) {
				try {
					const data = JSON.parse(xhr.responseText);
					if (data.error) message = data.error;
				} catch (e) {}
			}
			ctx.updateAction({
				title: 'Повторить запрос',
				iconClass: 'b-xpopup-ico b-xpopup-ico_refresh'
			});
			ctx.$box.find('.ha3-status').text('Ошибка 503: ' + message);
		}
	};
}

function createExtraHeaderAction() {
	return {
		id: 'extra',
		title: 'Добавленный пункт',
		iconClass: 'b-xpopup-ico b-xpopup-ico_plus',
		url: '#extra',
		action(ctx) {
			ctx.$box.find('.ha3-status').text('Нажат добавленный пункт');
			return false;
		}
	};
}

$(document).ready(function() {
	$(".b-xpopup-trigger-ha-3").click(function() {
		XPopup.open({
			type: 'inline',
			content: '#ha-content-3',
			headerCaption: 'Программное управление меню',
			width: 580,
			boxAnimation: false,
			bgAnimation: false,
			headerActions: [createRetryHeaderAction()]
		}, this);
	});

	$(document).on('click', '.js-ha3-add', function() {
		const $status = $(this).closest('.b-xpopup__box').find('.ha3-status');
		const win = XPopup.getCurrentWindow();
		const actions = win && Array.isArray(win.opts.headerActions)
			? win.opts.headerActions.slice()
			: [];
		if (!actions.some(function(item) { return item.id === 'extra'; })) {
			actions.push(createExtraHeaderAction());
		}
		XPopup.updateHeaderActions(actions);
		$status.text('Добавлен пункт «extra» через updateHeaderActions()');
	});

	$(document).on('click', '.js-ha3-rename', function() {
		const $status = $(this).closest('.b-xpopup__box').find('.ha3-status');
		const updated = XPopup.updateHeaderAction('retry', function(item) {
			return {
				title: item.title + ' (проверено)',
				iconClass: 'b-xpopup-ico b-xpopup-ico_check'
			};
		});
		$status.text(updated
			? 'Пункт «retry» переименован через updateHeaderAction(id, function)'
			: 'Пункт «retry» не найден');
	});

	$(document).on('click', '.js-ha3-remove', function() {
		const $status = $(this).closest('.b-xpopup__box').find('.ha3-status');
		const updated = XPopup.updateHeaderAction('extra', function() {
			return null; // вернуть null — удалить пункт
		});
		$status.text(updated
			? 'Пункт «extra» удалён (патч вернул null)'
			: 'Пункта «extra» уже нет');
	});

	$(document).on('click', '.js-ha3-hide', function() {
		const $status = $(this).closest('.b-xpopup__box').find('.ha3-status');
		XPopup.updateHeaderActions(null);
		$status.text('Меню скрыто: updateHeaderActions(null)');
	});

	$(document).on('click', '.js-ha3-show', function() {
		const $status = $(this).closest('.b-xpopup__box').find('.ha3-status');
		XPopup.updateHeaderActions([
			createRetryHeaderAction(),
			createExtraHeaderAction()
		]);
		$status.text('Меню восстановлено: updateHeaderActions([...])');
	});
});

function createDocumentActions() {
	const make = (id, title, iconClass) => ({
		id,
		title,
		iconClass,
		url: '#',
		action(ctx) {
			ctx.$box.find('.ha4-status').text(title);
			ctx.closeMenu();
			return false;
		}
	});

	return [
		{ type: 'header', title: 'Файл' },
		make('new', 'Создать документ', 'b-xpopup-ico b-xpopup-ico_plus'),
		make('open', 'Открыть…', 'b-xpopup-ico b-xpopup-ico_folder'),
		make('save', 'Сохранить', 'b-xpopup-ico b-xpopup-ico_download'),
		make('save-as', 'Сохранить как…', 'b-xpopup-ico b-xpopup-ico_copy'),
		{ type: 'separator' },
		{ type: 'header', title: 'Правка' },
		make('undo', 'Отменить', 'b-xpopup-ico b-xpopup-ico_arrow-left'),
		make('redo', 'Повторить', 'b-xpopup-ico b-xpopup-ico_refresh'),
		make('cut', 'Вырезать', 'b-xpopup-ico b-xpopup-ico_edit'),
		make('copy', 'Копировать', 'b-xpopup-ico b-xpopup-ico_copy'),
		make('paste', 'Вставить', 'b-xpopup-ico b-xpopup-ico_file'),
		{ type: 'separator' },
		{ type: 'header', title: 'Вид' },
		make('normal', 'Обычный режим', 'b-xpopup-ico b-xpopup-ico_file'),
		make('wide', 'Широкий экран', 'b-xpopup-ico b-xpopup-ico_eye'),
		make('full', 'Полноэкранный режим', 'b-xpopup-ico b-xpopup-ico_eye'),
		{ type: 'separator' },
		{ type: 'header', title: 'Экспорт' },
		make('pdf', 'В PDF', 'b-xpopup-ico b-xpopup-ico_file'),
		make('docx', 'В DOCX', 'b-xpopup-ico b-xpopup-ico_file'),
		make('html', 'В HTML', 'b-xpopup-ico b-xpopup-ico_link'),
		make('print', 'Отправить на печать', 'b-xpopup-ico b-xpopup-ico_file')
	];
}

$(document).ready(function() {
	$('.b-xpopup-trigger-ha-4').click(function() {
		XPopup.open({
			type: 'inline',
			content: '#ha-content-4',
			headerCaption: 'Документ «Квартальный отчёт»',
			width: 640,
			boxAnimation: false,
			bgAnimation: false,
			headerActions: createDocumentActions()
		}, this);
	});
});

function createProfileActions() {
	const make = (id, title, iconClass) => ({
		id,
		title,
		iconClass,
		url: '#',
		action(ctx) {
			ctx.$box.find('.ha5-status').text(title);
			ctx.closeMenu();
			return false;
		}
	});

	return [
		{ type: 'header', title: 'Аккаунт' },
		make('profile', 'Открыть публичный профиль и портфолио', 'b-xpopup-ico b-xpopup-ico_user'),
		{
			id: 'notify',
			title: 'Настроить уведомления и способы связи',
			hint: 'Email, push-уведомления и SMS',
			iconClass: 'b-xpopup-ico b-xpopup-ico_bell',
			url: '#',
			action(ctx) {
				ctx.$box.find('.ha5-status').text('Настройка уведомлений');
				ctx.closeMenu();
				return false;
			}
		},
		make('archive', 'Скачать архив персональных данных', 'b-xpopup-ico b-xpopup-ico_download'),
		{ type: 'separator' },
		{ type: 'header', title: 'Безопасность' },
		make('password', 'Сменить пароль и завершить активные сеансы на других устройствах', 'b-xpopup-ico b-xpopup-ico_lock'),
		{
			id: '2fa',
			title: 'Двухфакторная аутентификация недоступна в демо-режиме',
			hint: 'disabled: true',
			iconClass: 'b-xpopup-ico b-xpopup-ico_lock',
			url: '#',
			disabled: true,
			action() {
				return false;
			}
		},
		{ type: 'separator' },
		make('logout', 'Выйти из аккаунта на всех устройствах', 'b-xpopup-ico b-xpopup-ico_arrow-right')
	];
}

$(document).ready(function() {
	$('.b-xpopup-trigger-ha-5').click(function() {
		XPopup.open({
			type: 'inline',
			content: '#ha-content-5',
			headerCaption: 'Профиль пользователя',
			width: 540,
			boxAnimation: false,
			bgAnimation: false,
			headerActions: createProfileActions()
		}, this);
	});
});

const ha6City = (id, title) => ({ id, title });
const ha6Cities = [
	ha6City('moscow', 'Москва'),
	ha6City('spb', 'Санкт-Петербург'),
	ha6City('novosibirsk', 'Новосибирск'),
	ha6City('ekaterinburg', 'Екатеринбург'),
	ha6City('kazan', 'Казань'),
	ha6City('nnovgorod', 'Нижний Новгород'),
	ha6City('chelyabinsk', 'Челябинск'),
	ha6City('samara', 'Самара'),
	ha6City('omsk', 'Омск'),
	ha6City('rostov', 'Ростов-на-Дону'),
	ha6City('ufa', 'Уфа'),
	ha6City('krasnoyarsk', 'Красноярск'),
	ha6City('voronezh', 'Воронеж'),
	ha6City('perm', 'Пермь'),
	ha6City('volgograd', 'Волгоград'),
	ha6City('krasnodar', 'Краснодар'),
	ha6City('saratov', 'Саратов'),
	ha6City('tyumen', 'Тюмень'),
	ha6City('tolyatti', 'Тольятти'),
	ha6City('izhevsk', 'Ижевск'),
	ha6City('barnaul', 'Барнаул'),
	ha6City('ulyanovsk', 'Ульяновск')
];
let ha6Selected = 'moscow';

function createCityActions() {
	return ha6Cities.map(function(city) {
		const selected = city.id === ha6Selected;
		return {
			id: city.id,
			title: city.title,
			iconClass: selected ? 'b-xpopup-ico b-xpopup-ico_check' : 'b-xpopup-ico b-xpopup-ico_circle',
			url: '#',
			action(ctx) {
				const previous = ha6Selected;
				ha6Selected = city.id;
				ctx.$box.find('.ha6-current').text(city.title);
				ctx.closeMenu();
				if (previous && previous !== city.id) {
					XPopup.updateHeaderAction(previous, {
						iconClass: 'b-xpopup-ico b-xpopup-ico_circle'
					});
				}
				ctx.updateAction({ iconClass: 'b-xpopup-ico b-xpopup-ico_check' });
				return false;
			}
		};
	});
}

$(document).ready(function() {
	$('.b-xpopup-trigger-ha-6').click(function() {
		XPopup.open({
			type: 'inline',
			content: '#ha-content-6',
			headerCaption: 'Выбор города доставки',
			width: 500,
			boxAnimation: false,
			bgAnimation: false,
			headerActions: createCityActions()
		}, this);
	});
});

const ha7Statuses = [
	{ id: 'status-todo', value: 'todo', title: 'В работу', iconClass: 'b-xpopup-ico b-xpopup-ico_circle' },
	{ id: 'status-progress', value: 'progress', title: 'Выполняется', iconClass: 'b-xpopup-ico b-xpopup-ico_circle' },
	{ id: 'status-review', value: 'review', title: 'На проверке', iconClass: 'b-xpopup-ico b-xpopup-ico_circle' },
	{ id: 'status-done', value: 'done', title: 'Выполнено', iconClass: 'b-xpopup-ico b-xpopup-ico_circle' }
];
const ha7Priorities = [
	{ id: 'priority-low', value: 'low', title: 'Низкий', iconClass: 'b-xpopup-ico b-xpopup-ico_circle' },
	{ id: 'priority-normal', value: 'normal', title: 'Обычный', iconClass: 'b-xpopup-ico b-xpopup-ico_circle' },
	{ id: 'priority-high', value: 'high', title: 'Высокий', iconClass: 'b-xpopup-ico b-xpopup-ico_circle' }
];
let ha7Status = 'progress';
let ha7Priority = 'normal';

function createTaskActions() {
	const make = (item, selected, kind) => ({
		id: item.id,
		title: item.title,
		iconClass: selected ? 'b-xpopup-ico b-xpopup-ico_check' : item.iconClass,
		url: '#',
		action(ctx) {
			if (!selected) {
				const list = kind === 'status' ? ha7Statuses : ha7Priorities;
				const currentValue = kind === 'status' ? ha7Status : ha7Priority;
				const previous = list.find(function(entry) {
					return entry.value === currentValue;
				});
				if (kind === 'status') {
					ha7Status = item.value;
				} else {
					ha7Priority = item.value;
				}
				ctx.$box
					.find(kind === 'status' ? '.ha7-status' : '.ha7-priority')
					.text(item.title);
				if (previous && previous.id !== item.id) {
					XPopup.updateHeaderAction(previous.id, {
						iconClass: previous.iconClass
					});
				}
				ctx.updateAction({ iconClass: 'b-xpopup-ico b-xpopup-ico_check' });
			}
			return false;
		}
	});

	return [
		{ type: 'header', title: 'Статус' },
		...ha7Statuses.map(function(item) {
			return make(item, item.value === ha7Status, 'status');
		}),
		{ type: 'separator' },
		{ type: 'header', title: 'Приоритет' },
		...ha7Priorities.map(function(item) {
			return make(item, item.value === ha7Priority, 'priority');
		})
	];
}

$(document).ready(function() {
	$('.b-xpopup-trigger-ha-7').click(function() {
		XPopup.open({
			type: 'inline',
			content: '#ha-content-7',
			headerCaption: 'Задача №142 «Подготовить релиз 2.4»',
			width: 540,
			boxAnimation: false,
			bgAnimation: false,
			headerActions: createTaskActions()
		}, this);
	});
});
