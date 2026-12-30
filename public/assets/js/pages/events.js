$(document).ready(function() {
    // Подписка на события
    $(document).on('xpopup_box_open_after', function(e, api) {
        logEvent('events-log-1', '✅ box_open_after — попап открыт');
    });
    $(document).on('xpopup_box_closed', function(e, api) {
        logEvent('events-log-1', '❌ box_closed — попап закрыт');
    });

    $(".b-xpopup-trigger-events-1").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'События открытия/закрытия',
            content: '#events-content-1'
        }, this);
    });
});

function logEvent(containerId, message) {
    const $container = $('#' + containerId);
    const $content = $('#' + containerId + '-content');
    $container.show();
    const time = new Date().toLocaleTimeString();
    $content.append('[' + time + '] ' + message + '\n');
}

$(document).ready(function() {
    $(document).on('xpopup_window_new_status', function(e, api, data) {
        logEvent('events-log-2', '🔄 Статус: ' + data.oldStatus + ' → ' + data.newStatus);
    });
    $(document).on('xpopup_window_ready', function(e, api) {
        logEvent('events-log-2', '✅ window_ready — контент загружен');
    });

    $(".b-xpopup-trigger-events-2").click(function() {
        // Очищаем лог
        $('#events-log-2-content').text('');
        $('#events-log-2').show();
        XPopup.open({
            type: 'inline',
            headerCaption: 'Статусы окна',
            content: '#events-content-2'
        }, this);
    });
});

$(document).ready(function() {
    $(document).on('xpopup_window_ajax_request_before', function(e, api, ajaxOpts) {
        logEvent('events-log-3', '📤 Запрос: ' + ajaxOpts.url);
    });
    $(document).on('xpopup_window_ajax_success', function(e, api, data) {
        logEvent('events-log-3', '📥 Ответ получен, статус: ' + data.xhr.status);
    });

    $(".b-xpopup-trigger-events-3").click(function() {
        $('#events-log-3-content').text('');
        $('#events-log-3').show();
        XPopup.open({
            type: 'ajax',
            headerCaption: 'AJAX события',
            content: '/data/ajax-content-1.php'
        }, this);
    });
});

$(document).ready(function() {
    const events = [
        'xpopup_box_open_before',
        'xpopup_box_new_status',
        'xpopup_window_new_status',
        'xpopup_window_loading',
        'xpopup_window_render_content_before',
        'xpopup_window_change_before',
        'xpopup_window_change_after',
        'xpopup_box_open_after',
        'xpopup_window_ready',
        'xpopup_box_close_before',
        'xpopup_box_closing',
        'xpopup_window_dispose_before',
        'xpopup_window_dispose_after',
        'xpopup_box_close_after',
        'xpopup_box_closed',
        'xpopup_popup_closed'
    ];

    events.forEach(function(eventName) {
        $(document).on(eventName, function(e, api, data) {
            const shortName = eventName.replace('xpopup_', '');
            let extra = '';
            if (data && data.newStatus) {
                extra = ' (' + data.oldStatus + ' → ' + data.newStatus + ')';
            }
            logEvent('events-log-4', '📌 ' + shortName + extra);
        });
    });

    $(".b-xpopup-trigger-events-4").click(function() {
        $('#events-log-4-content').text('');
        $('#events-log-4').show();
        XPopup.open({
            type: 'inline',
            headerCaption: 'Полный цикл',
            content: '#events-content-4'
        }, this);
    });
});
