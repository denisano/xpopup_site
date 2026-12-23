<?php
$pageTitle = "XPopup / Примеры / События";

ob_start();
?>
<div>
    <h1>События XPopup</h1>
    <p class="lead">
        XPopup предоставляет богатую систему событий, которые позволяют отслеживать
        жизненный цикл попапа: открытие, закрытие, загрузку контента, изменение статуса.
        На этой странице описаны все доступные события с живыми примерами.
    </p>

    <!-- ============================================================ -->
    <h2>Общая информация</h2>
    <!-- ============================================================ -->
    <p>
        Все события XPopup используют префикс <code>xpopup_</code> и генерируются
        на объекте <code>document</code>. Подписаться на событие можно через jQuery:
    </p>
    <script>
        printCodeSnippet('javascript', 'Базовая подписка на событие', `
$(document).on('xpopup_box_open_after', function (e, api, data) {
    console.log('Попап открыт!', data);
});
            `);
    </script>
    <p>
        Большинство событий передают два аргумента в обработчик:
    </p>
    <ul>
        <li><code>api</code> — ссылка на объект <code>$.xpopup</code> (XpopupApi)</li>
        <li><code>data</code> — объект с дополнительными данными события (опционально)</li>
    </ul>

    <!-- ============================================================ -->
    <h2>События жизненного цикла бокса (Box)</h2>
    <!-- ============================================================ -->
    <p>Эти события относятся к жизненному циклу всего бокса (совокупности окон в одном стеке).</p>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Событие</th>
                    <th>Момент</th>
                    <th>data</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>xpopup_box_open_before</code></td>
                    <td>Перед открытием бокса (до создания DOM-элементов)</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td><code>xpopup_box_open_after</code></td>
                    <td>После открытия бокса: контент вставлен в DOM, анимация открытия запущена
                        (сразу перед <code>xpopup_window_ready</code>)</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td><code>xpopup_box_close_before</code></td>
                    <td>Перед закрытием бокса</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td><code>xpopup_box_closing</code></td>
                    <td>В процессе закрытия (анимация запущена)</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td><code>xpopup_box_close_after</code></td>
                    <td>После завершения анимации закрытия</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td><code>xpopup_box_closed</code></td>
                    <td>Бокс полностью закрыт и удалён из DOM</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td><code>xpopup_box_new_status</code></td>
                    <td>Изменение статуса бокса (opening/opened/closing/closed)</td>
                    <td><code>{ newStatus, oldStatus }</code></td>
                </tr>
                <tr>
                    <td><code>xpopup_popup_closed</code></td>
                    <td>Все боксы закрыты (полное завершение работы)</td>
                    <td>—</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- ============================================================ -->
    <h2>События жизненного цикла окна (Window)</h2>
    <!-- ============================================================ -->
    <p>Эти события относятся к жизненному циклу отдельного окна внутри бокса.</p>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Событие</th>
                    <th>Момент</th>
                    <th>data</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>xpopup_window_settings_alter</code></td>
                    <td>Изменение настроек окна плагинами. <strong>Только хук плагинов</strong>
                        (<code>pluginInvokeAll("window_settings_alter", opts)</code>); DOM-событие
                        ядром не генерируется, константа <code>EVENT_WINDOW_SETTINGS_ALTER</code>
                        объявлена, но <code>emit()</code> для неё не вызывается</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td><code>xpopup_window_render_content_before</code></td>
                    <td>Перед рендером контента окна (после загрузки/обновления, до вставки в DOM)</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td><code>xpopup_window_change_before</code></td>
                    <td>Перед изменением контента окна</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td><code>xpopup_window_change_after</code></td>
                    <td>После изменения контента окна</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td><code>xpopup_window_new_status</code></td>
                    <td>Изменение статуса окна (fetching/loading/updating/ready/error/closed)</td>
                    <td><code>{ newStatus, oldStatus }</code></td>
                </tr>
                <tr>
                    <td><code>xpopup_window_loading</code></td>
                    <td>Начало загрузки контента окна</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td><code>xpopup_window_ready</code></td>
                    <td>Контент окна загружен и отображён</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td><code>xpopup_window_dispose_before</code></td>
                    <td>Перед уничтожением окна</td>
                    <td>—</td>
                </tr>
                <tr>
                    <td><code>xpopup_window_dispose_after</code></td>
                    <td>После уничтожения окна</td>
                    <td>—</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="alert alert-warning">
        <strong>Важно про <code>xpopup_window_settings_alter</code>:</strong>
        константа <code>EVENT_WINDOW_SETTINGS_ALTER</code> есть в API, но
        <code>$(document).on('xpopup_window_settings_alter', ...)</code> не сработает —
        ядро вызывает плагины напрямую через
        <code>pluginInvokeAll("window_settings_alter", opts)</code> (хук
        <code>onWindowSettingsAlter(ctx)</code>, изменяемые опции — в <code>ctx.options</code>).
        Подробнее — в разделе
        <a href="<?= pageUrl('examples/plugins') ?>">Плагины</a>.
    </div>

    <!-- ============================================================ -->
    <h2>События AJAX</h2>
    <!-- ============================================================ -->
    <p>События, специфичные для загрузки контента через AJAX.</p>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Событие</th>
                    <th>Момент</th>
                    <th>data</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>xpopup_window_ajax_request_before</code></td>
                    <td>Перед отправкой AJAX-запроса</td>
                    <td><code>{ url, data, ... }</code> — объект настроек $.ajax</td>
                </tr>
                <tr>
                    <td><code>xpopup_window_ajax_success</code></td>
                    <td>После успешного получения AJAX-ответа</td>
                    <td><code>{ response, xhr }</code></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- ============================================================ -->
    <h2>Живые примеры</h2>
    <!-- ============================================================ -->

    <div class="cards">

        <!-- Пример 1: отслеживание открытия/закрытия -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Отслеживание открытия и закрытия <a class="anchor-link" href="#example-1">#</a></h3>
                <p class="card-text">
                    Подписка на <code>xpopup_box_open_after</code> и <code>xpopup_box_closed</code>.
                    Откройте попап — в консоли появится сообщение. Закройте — ещё одно.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-events-1">Открыть попап</button>
                </div>
                <div class="alert alert-info mt-2" id="events-log-1" style="display:none;">
                    <strong>Лог событий:</strong>
                    <pre id="events-log-1-content" style="margin:5px 0; font-size:12px;"></pre>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    // Подписка на события
                    $(document).on('xpopup_box_open_after', function(e, api) {
                        logEvent('events-log-1', '✅ box_open_after — попап открыт');
                    });
                    $(document).on('xpopup_box_closed', function(e, api) {
                        logEvent('events-log-1', '❌ box_closed — попап закрыт');
                    });

                    $(".b-xpopup-trigger-events-1").click(function() {
                        $.xpopup.open({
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
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Подписка на открытие/закрытие', `
$(document).on('xpopup_box_open_after', function (e, api) {
    console.log('Попап открыт!');
});

$(document).on('xpopup_box_closed', function (e, api) {
    console.log('Попап закрыт!');
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 2: отслеживание статусов окна -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Отслеживание статусов окна <a class="anchor-link" href="#example-2">#</a></h3>
                <p class="card-text">
                    Подписка на <code>xpopup_window_new_status</code>.
                    Показывает все изменения статуса: fetching → loading → updating → ready.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-events-2">Открыть попап</button>
                </div>
                <div class="alert alert-info mt-2" id="events-log-2" style="display:none;">
                    <strong>Лог статусов:</strong>
                    <pre id="events-log-2-content" style="margin:5px 0; font-size:12px;"></pre>
                </div>
            </div>
            <script>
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
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'Статусы окна',
                            content: '#events-content-2'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Отслеживание статусов', `
$(document).on('xpopup_window_new_status', function (e, api, data) {
    console.log('Статус изменился:', data.oldStatus, '→', data.newStatus);
    // Возможные статусы: fetching, loading, updating, ready, error, closed
});

$(document).on('xpopup_window_ready', function (e, api) {
    console.log('Окно готово к показу!');
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 3: перехват AJAX-запроса -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Перехват AJAX-запроса <a class="anchor-link" href="#example-3">#</a></h3>
                <p class="card-text">
                    Подписка на <code>xpopup_window_ajax_request_before</code> и
                    <code>xpopup_window_ajax_success</code>. Позволяет модифицировать
                    запрос перед отправкой и ответ перед отображением.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-events-3">Загрузить AJAX</button>
                </div>
                <div class="alert alert-info mt-2" id="events-log-3" style="display:none;">
                    <strong>Лог AJAX:</strong>
                    <pre id="events-log-3-content" style="margin:5px 0; font-size:12px;"></pre>
                </div>
            </div>
            <script>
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
                        $.xpopup.open({
                            type: 'ajax',
                            headerCaption: 'AJAX события',
                            content: 'data/ajax-content-1.php'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Перехват AJAX', `
// Перед отправкой запроса — можно модифицировать
$(document).on('xpopup_window_ajax_request_before', function (e, api, ajaxOpts) {
    console.log('URL:', ajaxOpts.url);
    ajaxOpts.headers = { 'X-Custom': 'value' }; // добавить заголовок
});

// После получения ответа — можно модифицировать
$(document).on('xpopup_window_ajax_success', function (e, api, data) {
    console.log('Ответ:', data.response);
    // Можно подменить контент:
    data.ajaxResponseOptions = {
        html: '<p>Перехваченный контент</p>',
        headerCaption: 'Новый заголовок'
    };
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 4: полный жизненный цикл -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Полный жизненный цикл попапа <a class="anchor-link" href="#example-4">#</a></h3>
                <p class="card-text">
                    Подписка на все ключевые события. Нажмите кнопку, чтобы увидеть
                    полную последовательность событий при открытии и закрытии попапа.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-events-4">Показать полный цикл</button>
                </div>
                <div class="alert alert-info mt-2" id="events-log-4" style="display:none;">
                    <strong>Полный лог:</strong>
                    <pre id="events-log-4-content" style="margin:5px 0; font-size:12px; max-height:300px; overflow-y:auto;"></pre>
                </div>
            </div>
            <script>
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
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'Полный цикл',
                            content: '#events-content-4'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Подписка на все события', `
const events = [
    'xpopup_box_open_before',
    'xpopup_box_open_after',
    'xpopup_box_close_before',
    'xpopup_box_closing',
    'xpopup_box_close_after',
    'xpopup_box_closed',
    'xpopup_popup_closed',
    'xpopup_window_new_status',
    'xpopup_window_loading',
    'xpopup_window_render_content_before',
    'xpopup_window_ready',
    'xpopup_window_change_before',
    'xpopup_window_change_after'
];

events.forEach(function (eventName) {
    $(document).on(eventName, function (e, api, data) {
        console.log(eventName, data || '');
    });
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 5: выполнение команд при событиях -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Команды при событиях (eventsCommands) <a class="anchor-link" href="#example-5">#</a></h3>
                <p class="card-text">
                    Опция <code>eventsCommands</code> позволяет назначить команды, которые выполнятся
                    при наступлении определённых событий (например, перезагрузка страницы после закрытия).
                </p>
                <p class="card-text">
                    <strong>Внимание:</strong> для работы требуется XSyst. В данном примере
                    показан формат передачи команд.
                </p>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'eventsCommands — вариант 1 (строка)', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'С командой',
    eventsCommands: {
        box_closed: 'reload'   // после закрытия — перезагрузить страницу
    },
    content: '#my-content'
});
                    `);
                    printCodeSnippet('javascript', 'eventsCommands — вариант 2 (объект)', `
$.xpopup.open({
    type: 'inline',
    eventsCommands: {
        box_closed: {
            command: 'FlashMessage',
            text: 'Окно закрыто!'
        }
    },
    content: '#my-content'
});
                    `);
                    printCodeSnippet('javascript', 'eventsCommands — вариант 3 (массив)', `
$.xpopup.open({
    type: 'inline',
    eventsCommands: {
        box_closed: [
            { command: 'FlashMessage', text: 'Перезагрузка...' },
            { command: 'reload' }
        ]
    },
    content: '#my-content'
});
                    `);
                    printCodeSnippet('html', 'data-атрибут (JSON)', `
<a data-xpopup-type="inline"
   data-xpopup-events-commands='{"box_closed":"reload"}'
   href="#my-content">Открыть</a>
                    `);
                </script>
            </div>
        </div>

    </div><!-- /.cards -->

    <!-- ============================================================ -->
    <h2>Сводная таблица всех событий</h2>
    <!-- ============================================================ -->

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Константа в API</th>
                    <th>Строковое имя события</th>
                    <th>Группа</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>EVENT_BOX_NEW_STATUS</code></td>
                    <td><code>xpopup_box_new_status</code></td>
                    <td>Box</td>
                </tr>
                <tr>
                    <td><code>EVENT_BOX_OPEN_BEFORE</code></td>
                    <td><code>xpopup_box_open_before</code></td>
                    <td>Box</td>
                </tr>
                <tr>
                    <td><code>EVENT_BOX_OPEN_AFTER</code></td>
                    <td><code>xpopup_box_open_after</code></td>
                    <td>Box</td>
                </tr>
                <tr>
                    <td><code>EVENT_BOX_CLOSE_BEFORE</code></td>
                    <td><code>xpopup_box_close_before</code></td>
                    <td>Box</td>
                </tr>
                <tr>
                    <td><code>EVENT_BOX_CLOSING</code></td>
                    <td><code>xpopup_box_closing</code></td>
                    <td>Box</td>
                </tr>
                <tr>
                    <td><code>EVENT_BOX_CLOSE_AFTER</code></td>
                    <td><code>xpopup_box_close_after</code></td>
                    <td>Box</td>
                </tr>
                <tr>
                    <td><code>EVENT_BOX_CLOSED</code></td>
                    <td><code>xpopup_box_closed</code></td>
                    <td>Box</td>
                </tr>
                <tr>
                    <td><code>EVENT_POPUP_CLOSED</code></td>
                    <td><code>xpopup_popup_closed</code></td>
                    <td>Box</td>
                </tr>
                <tr>
                    <td><code>EVENT_WINDOW_SETTINGS_ALTER</code></td>
                    <td><code>xpopup_window_settings_alter</code></td>
                    <td>Window</td>
                </tr>
                <tr>
                    <td><code>EVENT_WINDOW_CHANGE_BEFORE</code></td>
                    <td><code>xpopup_window_change_before</code></td>
                    <td>Window</td>
                </tr>
                <tr>
                    <td><code>EVENT_WINDOW_RENDER_CONTENT_BEFORE</code></td>
                    <td><code>xpopup_window_render_content_before</code></td>
                    <td>Window</td>
                </tr>
                <tr>
                    <td><code>EVENT_WINDOW_NEW_STATUS</code></td>
                    <td><code>xpopup_window_new_status</code></td>
                    <td>Window</td>
                </tr>
                <tr>
                    <td><code>EVENT_WINDOW_DISPOSE_BEFORE</code></td>
                    <td><code>xpopup_window_dispose_before</code></td>
                    <td>Window</td>
                </tr>
                <tr>
                    <td><code>EVENT_WINDOW_DISPOSE_AFTER</code></td>
                    <td><code>xpopup_window_dispose_after</code></td>
                    <td>Window</td>
                </tr>
                <tr>
                    <td><code>EVENT_WINDOW_CHANGE_AFTER</code></td>
                    <td><code>xpopup_window_change_after</code></td>
                    <td>Window</td>
                </tr>
                <tr>
                    <td><code>EVENT_WINDOW_LOADING</code></td>
                    <td><code>xpopup_window_loading</code></td>
                    <td>Window</td>
                </tr>
                <tr>
                    <td><code>EVENT_WINDOW_READY</code></td>
                    <td><code>xpopup_window_ready</code></td>
                    <td>Window</td>
                </tr>
                <tr>
                    <td><code>EVENT_WINDOW_AJAX_SUCCESS</code></td>
                    <td><code>xpopup_window_ajax_success</code></td>
                    <td>AJAX</td>
                </tr>
                <tr>
                    <td><code>EVENT_WINDOW_AJAX_REQUEST_BEFORE</code></td>
                    <td><code>xpopup_window_ajax_request_before</code></td>
                    <td>AJAX</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Скрытый контент для примеров -->
    <div id="events-content-1" style="display:none;">
        <div style="padding:10px;">
            <p>Откройте консоль браузера — там появляются сообщения о событиях.</p>
            <p>Закройте попап — появится сообщение о закрытии.</p>
        </div>
    </div>

    <div id="events-content-2" style="display:none;">
        <div style="padding:10px;">
            <p>В логе на странице отображаются все изменения статуса окна.</p>
        </div>
    </div>

    <div id="events-content-4" style="display:none;">
        <div style="padding:10px;">
            <p>В логе отображается полная последовательность событий.</p>
            <p>Обратите внимание на порядок: box_open_before → window_new_status →
                window_loading → render_content_before → change_before → change_after →
                box_open_after → window_ready.</p>
            <p>При закрытии: close_before → closing → dispose → closed → popup_closed.</p>
        </div>
    </div>

</div>
<?php
$pageBody = ob_get_clean();
