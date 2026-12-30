$(document).ready(function() {
    $(".b-xpopup-trigger-ajax-1").click(function() {
        XPopup.open({
            type: 'ajax',
            headerCaption: 'GET-параметры',
            content: '/data/ajax-content-1.php?section=1&lang=ru'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-ajax-2").click(function() {
        XPopup.open({
            type: 'ajax',
            headerCaption: 'POST-параметры',
            content: '/data/ajax-content-1.php'
        }, this);
    });
    // Устанавливаем data-post на кнопку
    $(".b-xpopup-trigger-ajax-2").data('post', 'action=view&id=123&mode=full');
});

$(document).ready(function() {
    $(".b-xpopup-trigger-ajax-3").click(function() {
        XPopup.open({
            type: 'ajax',
            headerCaption: 'reqParams',
            content: '/data/ajax-content-1.php',
            reqParams: {
                action: 'search',
                query: 'астрономия',
                page: 1
            }
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-ajax-4").click(function() {
        XPopup.open({
            type: 'ajax',
            headerCaption: 'GET + POST',
            content: '/data/ajax-content-1.php?format=html',
            reqParams: {
                userId: 42,
                token: 'abc123'
            }
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-ajax-5").click(function() {
        // Эмулируем JSON-ответ через событие
        $(document).one('xpopup_window_ajax_success', function(e, api, data) {
            data.ajaxResponseOptions = {
                html: '<div style="padding:10px;"><h3>JSON-ответ получен!</h3><p>Этот контент пришёл в формате JSON.</p><p>Сервер может передавать любые опции попапа: <code>skin</code>, <code>width</code>, <code>footerActions</code> и т.д.</p></div>',
                headerCaption: 'JSON-ответ',
                headerSubcaption: 'Обработан через xpopup_window_ajax_success',
                width: 500
            };
        });
        XPopup.open({
            type: 'ajax',
            headerCaption: 'Загрузка...',
            content: '/data/ajax-content-1.php'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-ajax-6a").click(function() {
        XPopup.open({
            type: 'ajax',
            headerCaption: 'С прелоадером',
            preloader: true,
            content: '/data/ajax-content-1.php'
        }, this);
    });
    $(".b-xpopup-trigger-ajax-6b").click(function() {
        XPopup.open({
            type: 'ajax',
            headerCaption: 'Без прелоадера',
            preloader: false,
            content: '/data/ajax-content-1.php'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-ajax-7").click(function() {
        // Перехватываем запрос ДО отправки
        $(document).one('xpopup_window_ajax_request_before', function(e, api, ajaxOpts) {
            console.log('Перехвачен запрос:', ajaxOpts.url, ajaxOpts.data);
            // Можно модифицировать URL, данные, заголовки
            ajaxOpts.url = ajaxOpts.url + '?intercepted=true';
        });
        XPopup.open({
            type: 'ajax',
            headerCaption: 'События AJAX',
            content: '/data/ajax-content-1.php'
        }, this);
    });
});
