$(document).ready(function() {
    $(".js-api-open").click(function() {
        const id = XPopup.open({
            id: 'api-demo-open',
            type: 'inline',
            headerCaption: 'Открыто через API',
            content: '#api-content-basic',
            width: 520
        }, this);
        $(".js-api-open-result").text('open() вернул id: ' + id);
    });
});

$(document).ready(function() {
    let apiLiveStep = 0;

    // --- Демо 1: обновление опций без потери состояния DOM ---
    $(".js-api-update-live").click(function() {
        apiLiveStep = 0;
        XPopup.open({
            id: 'api-live-window',
            type: 'inline',
            headerCaption: 'Живое окно',
            content: '#api-content-update-live',
            width: 560,
            boxAnimation: false,
            bgAnimation: false
        }, this);
    });

    $(document).on('click', '.js-api-live-caption', function() {
        apiLiveStep++;
        XPopup.update({
            headerCaption: 'Заголовок обновлён — раз ' + apiLiveStep
        });
    });

    $(document).on('click', '.js-api-live-skin', function() {
        const win = XPopup.getCurrentWindow();
        const nextSkin = win && win.opts.skin === 'vk' ? 'default' : 'vk';
        XPopup.update({ skin: nextSkin });
    });

    $(document).on('click', '.js-api-live-size', function() {
        const win = XPopup.getCurrentWindow();
        const nextWidth = win && Number(win.opts.width) === 640 ? 560 : 640;
        XPopup.update({ width: nextWidth });
    });

    $(document).on('click', '.js-api-live-footer', function() {
        XPopup.update({
            footerActions: [
                { xtype: 'close', text: 'Закрыть', classes: 'btn btn-secondary', position: 'right' }
            ]
        });
    });

    $(document).on('click', '.js-api-live-reset', function() {
        XPopup.update({
            headerCaption: 'Живое окно',
            skin: 'default',
            width: 560,
            footerActions: null
        });
    });

    // --- Демо 2: замена контента (inline / html) ---
    $(".js-api-update-content").click(function() {
        XPopup.open({
            id: 'api-content-window',
            type: 'inline',
            headerCaption: 'Замена контента',
            content: '#api-content-update-content-1',
            width: 560,
            boxAnimation: false,
            bgAnimation: false
        }, this);
    });

    $(document).on('click', '.js-api-content-inline', function() {
        XPopup.update({
            content: '#api-content-update-content-2',
            headerCaption: 'Второй inline-блок'
        });
    });

    $(document).on('click', '.js-api-content-html', function() {
        XPopup.update({
            html: '<div style="padding:10px;">' +
                '<p>Этот контент сформирован как HTML-строка и передан в <code>update({ html })</code>.</p>' +
                '<button type="button" class="btn btn-xs btn-primary js-api-content-reset">Вернуть исходный inline-блок</button>' +
                '</div>',
            headerCaption: 'HTML из JavaScript'
        });
    });

    $(document).on('click', '.js-api-content-reset', function() {
        XPopup.update({
            content: '#api-content-update-content-1',
            headerCaption: 'Замена контента'
        });
    });

    // --- Демо 3: обновление фонового окна по id ---
    $(".js-api-update-parent").click(function() {
        XPopup.open({
            id: 'api-parent-window',
            type: 'inline',
            headerCaption: 'Родитель (исходный)',
            content: '#api-content-parent',
            width: 540,
            boxAnimation: false,
            bgAnimation: false
        });
        setTimeout(function() {
            const current = XPopup.getCurrentWindow();
            if (current && current.id === 'api-parent-window') {
                XPopup.open({
                    type: 'inline',
                    headerCaption: 'Дочернее окно',
                    content: '#api-content-child',
                    backBtn: true,
                    width: 540,
                    boxAnimation: false,
                    bgAnimation: false
                });
            }
        }, 300);
    });

    $(document).on('click', '.js-api-child-update-parent', function() {
        const updated = XPopup.update({
            headerCaption: 'Родитель обновлён по id',
            content: '#api-content-parent-updated'
        }, 'api-parent-window');
        $('.js-api-child-status')
            .show()
            .text(updated
                ? 'Фоновое окно обновлено: ' + updated.id + '. Нажмите «Назад», чтобы увидеть изменения.'
                : 'Родительское окно не найдено.');
    });

    $(document).on('click', '.js-api-child-back', function() {
        XPopup.back();
    });
});

$(document).ready(function() {
    function apiDescribeWindows() {
        const current = XPopup.getCurrentWindow();
        const windows = XPopup.getWindows();
        const byId = current ? XPopup.getWindow(current.id) : null;
        const list = windows.map(function(w) {
            return {
                id: w.id,
                type: w.opts.type,
                caption: w.opts.headerCaption,
                parentId: w.parentId || null
            };
        });
        return 'getCurrentWindow(): ' +
            (current ? current.id + ' (type: ' + current.opts.type + ')' : 'null') +
            '\n' +
            'getWindows() — окон в боксе: ' + windows.length + '\n' +
            JSON.stringify(list, null, 2) + '\n' +
            'getWindow(current.id): ' + (byId ? byId.id : 'null');
    }

    $(".js-api-inspect-open").click(function() {
        XPopup.open({
            id: 'api-inspect-window',
            type: 'inline',
            headerCaption: 'Инспектор окон',
            content: '#api-content-inspect',
            width: 580,
            boxAnimation: false,
            bgAnimation: false
        }, this);
    });

    $(document).on('click', '.js-api-inspect-refresh', function() {
        const $out = $(this).closest('.b-xpopup__content').find('.js-api-inspect-output');
        $out.text(apiDescribeWindows());
    });

    $(document).on('click', '.js-api-inspect-child', function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Дочернее окно',
            content: '#api-content-inspect-child',
            backBtn: true,
            width: 580,
            boxAnimation: false,
            bgAnimation: false
        });
    });

    $(document).on('click', '.js-api-inspect-back', function() {
        XPopup.back();
    });
});

$(document).ready(function() {
    let apiAjaxTimer = null;

    $(".js-api-ajax-auto").click(function() {
        clearTimeout(apiAjaxTimer);
        const id = XPopup.open({
            id: 'api-ajax-window',
            type: 'ajax',
            headerCaption: 'AJAX №1 — откроется и обновится',
            content: '/data/ajax-content-1.php',
            width: 640,
            boxAnimation: false,
            bgAnimation: false
        }, this);

        apiAjaxTimer = setTimeout(function() {
            if (!XPopup.getWindow(id)) return;
            XPopup.update({
                headerCaption: 'AJAX №2 — обновлено через update()',
                content: '/data/ajax-content-3.php',
                minLoadingTimeout: 400
            }, id);
        }, 2000);
    });

    $(".js-api-ajax-switch").click(function() {
        XPopup.open({
            id: 'api-ajax-switch-window',
            type: 'inline',
            headerCaption: 'Inline → AJAX',
            content: '#api-content-ajax-launcher',
            width: 580,
            boxAnimation: false,
            bgAnimation: false
        }, this);
    });

    $(document).on('click', '.js-api-load-ajax-1', function() {
        XPopup.update({
            type: 'ajax',
            content: '/data/ajax-content-1.php',
            headerCaption: 'AJAX №1 из inline',
            minLoadingTimeout: 300
        });
    });

    $(document).on('click', '.js-api-load-ajax-3', function() {
        XPopup.update({
            type: 'ajax',
            content: '/data/ajax-content-3.php',
            headerCaption: 'AJAX №3 из inline',
            minLoadingTimeout: 300
        });
    });
});

$(document).ready(function() {
    let apiEventLines = [];

    function apiRenderEvents() {
        const text = apiEventLines.join('\n');
        $('.b-xpopup__content .api-events-sink').each(function() {
            this.textContent = text;
            this.scrollTop = this.scrollHeight;
        });
    }

    $(".js-api-events-open").click(function() {
        apiEventLines = [];
        XPopup.open({
            id: 'api-events-window',
            type: 'inline',
            headerCaption: 'События update()',
            content: '#api-content-events-1',
            width: 580,
            boxAnimation: false,
            bgAnimation: false
        }, this);
    });

    $(document).on('click', '.js-api-events-options', function() {
        XPopup.update({
            headerCaption: 'События update() — ' + new Date().toLocaleTimeString()
        });
    });

    $(document).on('click', '.js-api-events-content', function() {
        XPopup.update({
            content: '#api-content-events-2'
        });
    });

    $(document).on('click', '.js-api-events-reset', function() {
        XPopup.update({
            content: '#api-content-events-1'
        });
    });

    $(document).on(
        [
            'xpopup_window_change_before.apiPage',
            'xpopup_window_change_after.apiPage',
            'xpopup_window_loading.apiPage',
            'xpopup_window_ready.apiPage',
            'xpopup_window_new_status.apiPage'
        ].join(' '),
        function(e, api, data) {
            if (!XPopup.getWindow('api-events-window')) return;

            let line = new Date().toLocaleTimeString() + ' — ' +
                e.type.replace(/^xpopup_/, '');
            if (data && data.newStatus) {
                line += ' (' + data.oldStatus + ' → ' + data.newStatus + ')';
            }

            apiEventLines.push(line);
            if (apiEventLines.length > 12) {
                apiEventLines.shift();
            }
            apiRenderEvents();
        }
    );
});

$(document).ready(function() {
    $(".js-api-close").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Автозакрытие',
            content: '#api-content-close',
            width: 480,
            boxAnimation: false,
            bgAnimation: false
        }, this);
        setTimeout(function() {
            XPopup.close('win');
        }, 2000);
    });
});

$(document).ready(function() {
    $(".js-api-back").click(function() {
        XPopup.open({
            id: 'api-back-parent',
            type: 'inline',
            headerCaption: 'Родитель',
            content: '#api-content-back-parent',
            width: 520,
            boxAnimation: false,
            bgAnimation: false
        }, this);
    });

    $(document).on('click', '.js-api-open-back-child', function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Дочернее',
            backBtn: true,
            content: '#api-content-back-child',
            width: 520,
            boxAnimation: false,
            bgAnimation: false
        });
    });

    $(document).on('click', '.js-api-back-programmatic', function() {
        XPopup.back();
    });
});

$(document).ready(function() {
    $(".js-api-isopen").click(function() {
        const isOpen = XPopup.isOpen();
        $('.js-api-isopen-result').text('isOpen() = ' + isOpen);
        if (!isOpen) {
            XPopup.open({
                type: 'inline',
                headerCaption: 'isOpen() demo',
                content: '#api-content-isopen',
                width: 460,
                boxAnimation: false,
                bgAnimation: false
            }, this);
        }
    });
});

$(document).ready(function() {
    $(".js-api-settings").click(function() {
        XPopup.setGlobalSettings({
            'common': {
                skin: 'vk',
                headerCaption: 'Глобальный заголовок'
            }
        });
        XPopup.open({
            type: 'inline',
            content: '#api-content-settings',
            width: 480,
            boxAnimation: false,
            bgAnimation: false
        }, this);
    });
});

$(document).ready(function() {
    $(document).on('xpopup_my_custom_event.apiPage', function(e, api, data) {
        $('.js-api-emit-result').text(
            'Получено событие: ' + JSON.stringify(data)
        );
    });

    $(".js-api-emit").click(function() {
        XPopup.emit('xpopup_my_custom_event', {
            source: 'api-page',
            time: new Date().toLocaleTimeString()
        });
    });
});

$(document).ready(function() {
    $('.js-api-plugin-register').click(function() {
        if (XPopup.pluginGet('custom.api_demo')) {
            $('.js-api-plugin-result').text('custom.api_demo уже зарегистрирован');
            return;
        }
        XPopup.registerPlugin('custom.api_demo', {
            echo(text) {
                return 'echo: ' + text;
            }
        });
        $('.js-api-plugin-result').text('custom.api_demo зарегистрирован');
    });

    $('.js-api-plugin-invoke').click(function() {
        const res = XPopup.pluginInvoke('custom.api_demo', 'echo', 'привет');
        $('.js-api-plugin-result').text(
            res === null
                ? 'pluginInvoke() вернул null (сначала зарегистрируйте плагин)'
                : String(res)
        );
    });
});

$(document).ready(function() {
    $(".js-api-jquery").xpopup({
        boxAnimation: false,
        bgAnimation: false
    });
});

$(document).ready(function() {
    $(".js-api-full").click(function() {
        const $log = $('.js-api-full-log-content');
        const $wrap = $('.js-api-full-log');
        $log.text('');
        $wrap.show();

        function log(message) {
            $log.append(message + '\n');
        }

        log('0. isOpen() до открытия = ' + XPopup.isOpen());

        const fullId = XPopup.open({
            id: 'api-full-window',
            type: 'inline',
            headerCaption: 'Полный сценарий: шаг 1',
            content: '#api-content-full',
            width: 540,
            boxAnimation: false,
            bgAnimation: false
        });
        log('1. open() вернул id: ' + fullId);

        const current = XPopup.getCurrentWindow();
        log('2. getCurrentWindow(): ' + (current ? current.id + ', type=' + current.opts.type : 'null'));

        $(document).off('xpopup_box_closed.apiFull').one('xpopup_box_closed.apiFull', function() {
            log('6. box_closed, isOpen() = ' + XPopup.isOpen());
        });

        setTimeout(function() {
            if (!XPopup.getWindow(fullId)) return;
            XPopup.update({
                headerCaption: 'Полный сценарий: шаг 2',
                html: '<div style="padding:10px;">' +
                    'Контент заменён через <code>update({ html })</code>.' +
                    '</div>'
            }, fullId);
            const win = XPopup.getWindow(fullId);
            log('3. update() выполнен для id: ' + fullId);
            log('4. getWindow(id).opts.headerCaption = ' + win.opts.headerCaption);
        }, 700);

        setTimeout(function() {
            if (!XPopup.getWindow(fullId)) return;
            XPopup.close('win');
            log('5. close("win") вызван');
        }, 1700);
    });
});
