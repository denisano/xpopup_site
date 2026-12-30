$(document).ready(function() {
	// Регистрируем тип контента. Плагин доступен как XPopup.pluginGet('content_type.hello').
	XPopup.registerPlugin('content_type.hello', {
		defaults: {
			headerCaption: 'Привет от плагина',
			width: 520,
			helloDelay: 0,
			helloMarkup:
				'<div style="padding:20px;">' +
					'<p style="font-size:16px; margin-bottom:8px;"><strong>{text}</strong></p>' +
					'<p style="color:#888; margin-bottom:0;">Заголовок окна: {caption}</p>' +
				'</div>'
		},

		// Вызывается, когда нужно получить и собрать контент окна.
		fetchAndBuildContent(successCallback, errorCallback) {
			const plugin = this;
			const winData = plugin.getStorage().getBoxNewWindow();
			const text = winData.opts.content == null ? '' : String(winData.opts.content);

			function finish() {
				winData._helloTimer = null;

				// Демонстрация ветки ошибки: content начинается с "error" или пустой.
				if (!text.trim() || text.indexOf('error') === 0) {
					const msg = text.trim()
						? text.slice(6).trim() || 'Ошибка из плагина hello'
						: 'Плагин hello: не передан content';
					winData.opts.html =
						'<div class="b-xpopup-error">' + XPopup.escapeHtml(msg) + '</div>';
					errorCallback(winData, msg);
					return;
				}

				const $html = $(XPopup.getUtils().renderTemplate(winData.opts.helloMarkup, {
					text: XPopup.escapeHtml(text),
					caption: XPopup.escapeHtml(winData.opts.headerCaption || '')
				}));
				winData.opts.html = $html;
				successCallback(winData);
			}

			// Отменяем предыдущий таймер при повторной загрузке/обновлении.
			if (winData._helloTimer) {
				clearTimeout(winData._helloTimer);
				winData._helloTimer = null;
			}

			const delay = Math.max(0, Number(winData.opts.helloDelay) || 0);
			if (delay > 0) {
				winData._helloTimer = setTimeout(finish, delay);
			} else {
				finish();
			}
		},

		// Вызывается при закрытии окна или замене контента.
		disposeContent(activeWinData, elements) {
			if (activeWinData && activeWinData._helloTimer) {
				clearTimeout(activeWinData._helloTimer);
				activeWinData._helloTimer = null;
			}
			if (elements.$content) {
				elements.$content.remove();
				elements.$content = null;
			}
		}
	});

	$('.js-plugin-hello').click(function() {
		XPopup.open({
			type: 'hello',
			content: 'Этот текст передан в опции content и отрисован плагином.',
			headerCaption: 'Свой тип контента',
			boxAnimation: false,
			bgAnimation: false
		}, this);
	});

	$('.js-plugin-hello-delay').click(function() {
		XPopup.open({
			type: 'hello',
			content: 'Контент «загрузился» через 900 мс.',
			headerCaption: 'Асинхронный плагин',
			helloDelay: 900,
			preloader: true,
			loader: 'circle',
			boxAnimation: false,
			bgAnimation: false
		}, this);
	});

	$('.js-plugin-hello-error').click(function() {
		XPopup.open({
			type: 'hello',
			content: 'error: Сервер вернул ошибку 503',
			headerCaption: 'Ошибка плагина',
			boxAnimation: false,
			bgAnimation: false
		}, this);
	});

	$('.js-plugin-hello-update').click(function() {
		XPopup.open({
			id: 'plugin-hello-switch',
			type: 'inline',
			headerCaption: 'Сначала inline',
			content: '#plugin-content-inline',
			width: 520,
			boxAnimation: false,
			bgAnimation: false
		}, this);
	});

	$(document).on('click', '.js-plugin-hello-switch', function() {
		XPopup.update({
			type: 'hello',
			content: 'Тип изменён через update({ type: "hello", content: ... })',
			headerCaption: 'Теперь это плагин hello'
		});
	});
});

$(document).ready(function() {
	let readyCount = 0;
	let closedCount = 0;

	XPopup.registerPlugin('custom.observer', {
		// Хук для xpopup_window_ready (any type)
		onWindowReady() {
			readyCount++;
			$('.js-plugin-observer-ready').text(readyCount);
		},
		// Хук для xpopup_box_closed
		onBoxClosed() {
			closedCount++;
			$('.js-plugin-observer-closed').text(closedCount);
		},
		// Собственный метод плагина
		ping(message) {
			return 'pong' + (message ? ': ' + message : '');
		}
	});

	$('.js-plugin-observer-open').click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'Наблюдатель: onWindowReady',
			content: '#plugin-content-observer',
			width: 460,
			boxAnimation: false,
			bgAnimation: false
		}, this);
	});

	$('.js-plugin-observer-ping').click(function() {
		const result = XPopup.pluginInvoke('custom.observer', 'ping', 'из API');
		$('.js-plugin-observer-ping-result').text(
			result === null ? 'плагин или метод не найдены' : String(result)
		);
	});

	$('.js-plugin-observer-info').click(function() {
		const names = ['content_type.ajax', 'content_type.inline',
			'content_type.image', 'content_type.iframe', 'gallery',
			'window_ctrl', 'custom.observer', 'content_type.hello'];
		const found = names.map(function(name) {
			const p = XPopup.pluginGet(name);
			return name + ': ' + (p ? 'да' : 'нет');
		});
		$('.js-plugin-observer-info-result').text(found.join(' · '));
	});
});

$(document).ready(function() {
	XPopup.registerPlugin('custom.demo_footer', {
		onWindowSettingsAlter(ctx) {
			const o = ctx.options;
			if (!o || !o.demoFooter) return;
			o.headerSubcaption = o.headerSubcaption || 'Подзаголовок добавлен плагином';
			if (!o.footerActions) {
				o.footerActions = [
					{
						xtype: 'close',
						text: 'Закрыть (кнопка из плагина)',
						classes: 'btn btn-secondary',
						position: 'right'
					}
				];
			}
		}
	});

	$('.js-plugin-settings-open').click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'Хук onWindowSettingsAlter',
			demoFooter: true,
			content: '#plugin-content-settings',
			width: 500,
			boxAnimation: false,
			bgAnimation: false
		}, this);
	});

	$('.js-plugin-settings-plain').click(function() {
		XPopup.open({
			type: 'inline',
			headerCaption: 'Без demoFooter',
			content: '#plugin-content-settings',
			width: 500,
			boxAnimation: false,
			bgAnimation: false
		}, this);
	});
});
