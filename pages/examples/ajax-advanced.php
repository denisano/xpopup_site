<?php
$pageTitle = "XPopup / Примеры / AJAX — Продвинутый";

ob_start();
?>
	<div class="container">
		<?php print buildContentHeader(); ?>
		<?php print buildContentBreadcrumb(); ?>

        <h1>AJAX — продвинутые возможности</h1>
        <p class="lead">
            В этом разделе демонстрируются продвинутые возможности загрузки контента через AJAX:
            передача параметров, обработка ошибок, индикатор загрузки и работа с JSON-ответами.
        </p>

        <div class="cards">

            <!-- Пример 1: GET-параметры в URL -->
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">GET-параметры в URL <a class="anchor-link" href="#example-1">#</a></h3>
                    <p class="card-text">
                        Самый простой способ передать параметры — добавить их в URL.
                        XPopup выполнит GET-запрос по указанному адресу.
                    </p>
                    <div>
                        <button class="btn btn-xs btn-primary b-xpopup-trigger-ajax-1">Загрузить с параметрами</button>
                    </div>
                </div>
                <script>
                    $(document).ready(function () {
                        $(".b-xpopup-trigger-ajax-1").click(function () {
                            $.xpopup.open({
                                type: 'ajax',
                                headerCaption: 'GET-параметры',
                                content: 'data/ajax-content-1.php?section=1&lang=ru'
                            }, this);
                        });
                    });
                </script>
                <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'GET-параметры в URL', `
$.xpopup.open({
    type: 'ajax',
    headerCaption: 'GET-параметры',
    content: 'data/ajax-content-1.php?section=1&lang=ru'
});
                    `);
                    printCodeSnippet('html', 'data-атрибут', `
<a data-xpopup-type="ajax" href="data/ajax-content-1.php?section=1&lang=ru">Открыть</a>
                    `);
                </script>
                </div>
            </div>

            <!-- Пример 2: POST-параметры через data-post -->
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">POST-параметры через data-post <a class="anchor-link" href="#example-2">#</a></h3>
                    <p class="card-text">
                        Используйте атрибут <code>data-post</code> для передачи POST-параметров.
                        Формат: <code>data-post="param1=value1&amp;param2=value2"</code>.
                        Значения автоматически декодируются.
                    </p>
                    <div>
                        <button class="btn btn-xs btn-primary b-xpopup-trigger-ajax-2">Отправить POST-запрос</button>
                    </div>
                </div>
                <script>
                    $(document).ready(function () {
                        $(".b-xpopup-trigger-ajax-2").click(function () {
                            $.xpopup.open({
                                type: 'ajax',
                                headerCaption: 'POST-параметры',
                                content: 'data/ajax-content-1.php'
                            }, this);
                        });
                        // Устанавливаем data-post на кнопку
                        $(".b-xpopup-trigger-ajax-2").data('post', 'action=view&id=123&mode=full');
                    });
                </script>
                <div class="card-code">
                <script>
                    printCodeSnippet('html', 'data-post атрибут', `
<a data-xpopup-type="ajax"
   href="data/ajax-content-1.php"
   data-post="action=view&id=123&mode=full">Открыть</a>
                    `);
                    printCodeSnippet('javascript', 'Программная установка', `
$(".my-trigger").data('post', 'action=view&id=123');
$(".my-trigger").xpopup();
                    `);
                </script>
                </div>
            </div>

            <!-- Пример 3: POST-параметры через reqParams -->
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">POST-параметры через reqParams <a class="anchor-link" href="#example-3">#</a></h3>
                    <p class="card-text">
                        Опция <code>reqParams</code> позволяет передать объект с параметрами запроса.
                        Удобно при программном вызове <code>$.xpopup.open()</code>.
                    </p>
                    <div>
                        <button class="btn btn-xs btn-primary b-xpopup-trigger-ajax-3">Отправить с reqParams</button>
                    </div>
                </div>
                <script>
                    $(document).ready(function () {
                        $(".b-xpopup-trigger-ajax-3").click(function () {
                            $.xpopup.open({
                                type: 'ajax',
                                headerCaption: 'reqParams',
                                content: 'data/ajax-content-1.php',
                                reqParams: {
                                    action: 'search',
                                    query: 'астрономия',
                                    page: 1
                                }
                            }, this);
                        });
                    });
                </script>
                <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'reqParams', `
$.xpopup.open({
    type: 'ajax',
    headerCaption: 'reqParams',
    content: 'data/ajax-content-1.php',
    reqParams: {
        action: 'search',
        query: 'астрономия',
        page: 1
    }
});
                    `);
                </script>
                </div>
            </div>

            <!-- Пример 4: Комбинирование GET и POST параметров -->
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Комбинирование GET и POST <a class="anchor-link" href="#example-4">#</a></h3>
                    <p class="card-text">
                        Можно комбинировать GET-параметры в URL и POST-параметры через <code>reqParams</code>.
                        GET-параметры добавляются к URL, POST — отправляются в теле запроса.
                    </p>
                    <div>
                        <button class="btn btn-xs btn-primary b-xpopup-trigger-ajax-4">Комбинированный запрос</button>
                    </div>
                </div>
                <script>
                    $(document).ready(function () {
                        $(".b-xpopup-trigger-ajax-4").click(function () {
                            $.xpopup.open({
                                type: 'ajax',
                                headerCaption: 'GET + POST',
                                content: 'data/ajax-content-1.php?format=html',
                                reqParams: {
                                    userId: 42,
                                    token: 'abc123'
                                }
                            }, this);
                        });
                    });
                </script>
                <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'GET + POST', `
$.xpopup.open({
    type: 'ajax',
    headerCaption: 'GET + POST',
    content: 'data/ajax-content-1.php?format=html',  // GET-параметры
    reqParams: {                                   // POST-параметры
        userId: 42,
        token: 'abc123'
    }
});
                    `);
                </script>
                </div>
            </div>

            <!-- Пример 5: Обработка JSON-ответа -->
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Обработка JSON-ответа <a class="anchor-link" href="#example-5">#</a></h3>
                    <p class="card-text">
                        Если сервер возвращает JSON, XPopup автоматически распознаёт его.
                        JSON должен содержать ключи, соответствующие опциям попапа
                        (например, <code>{"html": "&lt;p&gt;Контент&lt;/p&gt;", "headerCaption": "Заголовок"}</code>).
                    </p>
                    <p class="card-text">
                        <strong>Примечание:</strong> для демонстрации используется эмуляция JSON-ответа
                        через событие <code>WINDOW_AJAX_SUCCESS</code>.
                    </p>
                    <div>
                        <button class="btn btn-xs btn-primary b-xpopup-trigger-ajax-5">Загрузить JSON-ответ</button>
                    </div>
                </div>
                <script>
                    $(document).ready(function () {
                        $(".b-xpopup-trigger-ajax-5").click(function () {
                            // Эмулируем JSON-ответ через событие
                            $(document).one('xpopup_window_ajax_success', function (e, api, data) {
                                data.ajaxResponseOptions = {
                                    html: '<div style="padding:10px;"><h3>JSON-ответ получен!</h3><p>Этот контент пришёл в формате JSON.</p><p>Сервер может передавать любые опции попапа: <code>skin</code>, <code>width</code>, <code>footerActions</code> и т.д.</p></div>',
                                    headerCaption: 'JSON-ответ',
                                    headerSubcaption: 'Обработан через xpopup_window_ajax_success',
                                    width: 500
                                };
                            });
                            $.xpopup.open({
                                type: 'ajax',
                                headerCaption: 'Загрузка...',
                                content: 'data/ajax-content-1.php'
                            }, this);
                        });
                    });
                </script>
                <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Обработка JSON-ответа', `
// Подписываемся на событие успешной загрузки
$(document).on('xpopup_window_ajax_success', function (e, api, data) {
    // Модифицируем ответ перед отображением
    data.ajaxResponseOptions = {
        html: '<p>Мой контент</p>',
        headerCaption: 'Новый заголовок'
    };
});

$.xpopup.open({
    type: 'ajax',
    content: '/api/endpoint'
});
                    `);
                    printCodeSnippet('json', 'Формат JSON-ответа от сервера', `
{
    "html": "<p>Контент попапа</p>",
    "headerCaption": "Заголовок из JSON",
    "skin": "default",
    "width": 600,
    "footerActions": [
        { "xtype": "close", "text": "Закрыть", "classes": "btn btn-secondary" }
    ]
}
                    `);
                </script>
                </div>
            </div>

            <!-- Пример 6: Индикатор загрузки -->
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Индикатор загрузки (preloader) <a class="anchor-link" href="#example-6">#</a></h3>
                    <p class="card-text">
                        Опция <code>preloader: true</code> (по умолчанию) показывает спиннер при загрузке контента.
                        Для медленных соединений это важный индикатор обратной связи.
                    </p>
                    <div>
                        <button class="btn btn-xs btn-primary b-xpopup-trigger-ajax-6a">С прелоадером (true)</button>
                        <button class="btn btn-xs btn-secondary b-xpopup-trigger-ajax-6b">Без прелоадера (false)</button>
                    </div>
                </div>
                <script>
                    $(document).ready(function () {
                        $(".b-xpopup-trigger-ajax-6a").click(function () {
                            $.xpopup.open({
                                type: 'ajax',
                                headerCaption: 'С прелоадером',
                                preloader: true,
                                content: 'data/ajax-content-1.php'
                            }, this);
                        });
                        $(".b-xpopup-trigger-ajax-6b").click(function () {
                            $.xpopup.open({
                                type: 'ajax',
                                headerCaption: 'Без прелоадера',
                                preloader: false,
                                content: 'data/ajax-content-1.php'
                            }, this);
                        });
                    });
                </script>
                <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'preloader', `
$.xpopup.open({
    type: 'ajax',
    preloader: true,   // показывать спиннер при загрузке
    // preloader: false,  // не показывать спиннер
    content: '/api/slow-endpoint'
});
                    `);
                </script>
                </div>
            </div>

            <!-- Пример 7: События AJAX-запроса -->
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">События AJAX-запроса <a class="anchor-link" href="#example-7">#</a></h3>
                    <p class="card-text">
                        XPopup предоставляет события для перехвата AJAX-запросов на разных этапах:
                        до отправки, после успешного получения, при ошибке.
                    </p>
                    <div>
                        <button class="btn btn-xs btn-primary b-xpopup-trigger-ajax-7">Показать с перехватом запроса</button>
                    </div>
                </div>
                <script>
                    $(document).ready(function () {
                        $(".b-xpopup-trigger-ajax-7").click(function () {
                            // Перехватываем запрос ДО отправки
                            $(document).one('xpopup_window_ajax_request_before', function (e, api, ajaxOpts) {
                                console.log('Перехвачен запрос:', ajaxOpts.url, ajaxOpts.data);
                                // Можно модифицировать URL, данные, заголовки
                                ajaxOpts.url = ajaxOpts.url + '?intercepted=true';
                            });
                            $.xpopup.open({
                                type: 'ajax',
                                headerCaption: 'События AJAX',
                                content: 'data/ajax-content-1.php'
                            }, this);
                        });
                    });
                </script>
                <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'События AJAX', `
// Перед отправкой запроса
$(document).on('xpopup_window_ajax_request_before', function (e, api, ajaxOpts) {
    console.log('URL:', ajaxOpts.url);
    console.log('Данные:', ajaxOpts.data);
    // Можно модифицировать запрос
    ajaxOpts.headers = { 'X-Custom-Header': 'value' };
});

// После успешной загрузки
$(document).on('xpopup_window_ajax_success', function (e, api, data) {
    console.log('Ответ:', data.response);
    // Можно модифицировать ответ
    data.ajaxResponseOptions = { html: '<p>Модифицированный ответ</p>' };
});
                    `);
                    printCodeSnippet('text', 'Доступные события', `
xpopup_window_ajax_request_before — перед отправкой AJAX-запроса
xpopup_window_ajax_success       — после успешного получения ответа
xpopup_window_loading            — начало загрузки контента
xpopup_window_ready              — контент загружен и отображён
xpopup_window_new_status         — изменение статуса окна
                    `);
                </script>
                </div>
            </div>

        </div><!-- /.cards -->

    </div>
<?php 
$pageBody = ob_get_clean();