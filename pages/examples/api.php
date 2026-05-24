<?php
$pageTitle = "XPopup / Примеры / API";

ob_start();
?>
<div class="container">
    <?php print buildContentHeader(); ?>
    <?php print buildContentBreadcrumb(); ?>

    <h1>API — программное управление</h1>
    <p class="lead">
        XPopup предоставляет богатый API для программного управления попапами.
        Все методы доступны через объект <code>$.xpopup</code>.
    </p>

    <!-- ============================================================ -->
    <h2>Основные методы</h2>
    <!-- ============================================================ -->

    <div class="cards">

        <!-- open() -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">$.xpopup.open(options, triggerEl) <a class="anchor-link" href="#api-open">#</a></h3>
                <p class="card-text">
                    Открывает новое окно или активирует существующее по ID.
                </p>
                <p><strong>Параметры:</strong></p>
                <ul>
                    <li><code>options</code> — объект настроек попапа (или <code>{ id: '...' }</code> для активации существующего)</li>
                    <li><code>triggerEl</code> — элемент-триггер (опционально, для извлечения data-атрибутов)</li>
                </ul>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-api-open">$.xpopup.open()</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-api-open").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'Открыто через API',
                            content: '#api-content-1'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'open()', `
// Открыть новое окно
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Заголовок',
    content: '#my-content'
});

// Открыть с триггером (извлекаются data-атрибуты)
$.xpopup.open({
    type: 'ajax',
    skin: 'vk'
}, document.querySelector('.my-trigger'));

// Активировать существующее окно по ID (для кнопки «Назад»)
$.xpopup.open({ id: 'some-window-id' });
                    `);
                </script>
            </div>
        </div>

        <!-- close() -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">$.xpopup.close(options) <a class="anchor-link" href="#api-close">#</a></h3>
                <p class="card-text">
                    Закрывает окна или боксы. Без параметров закрывает все открытые боксы.
                </p>
                <p><strong>Параметры:</strong></p>
                <ul>
                    <li><code>'win'</code> или <code>{ objType: 'win' }</code> — закрыть текущее окно</li>
                    <li><code>'box'</code> или <code>{ objType: 'box' }</code> — закрыть текущий бокс</li>
                    <li><code>{ objType: 'win', objCount: 2 }</code> — закрыть 2 окна</li>
                    <li>Без параметров — закрыть всё</li>
                </ul>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-api-close">Открыть и закрыть через 2 сек</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-api-close").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'Автозакрытие',
                            content: '#api-content-2'
                        }, this);
                        setTimeout(function() {
                            $.xpopup.close('win');
                        }, 2000);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'close()', `
// Закрыть текущее окно
$.xpopup.close('win');
// или
$.xpopup.closeWindow();

// Закрыть текущий бокс (все окна в нём)
$.xpopup.close('box');
// или
$.xpopup.closeBox();

// Закрыть всё
$.xpopup.close();

// Закрыть 2 окна последовательно
$.xpopup.close({ objType: 'win', objCount: 2 });
                    `);
                </script>
            </div>
        </div>

        <!-- back() -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">$.xpopup.back(options, triggerEl) <a class="anchor-link" href="#api-back">#</a></h3>
                <p class="card-text">
                    Возвращает к родительскому окну. Используется кнопкой «Назад» в шапке.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-api-back">Цепочка с back()</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-api-back").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'Родитель',
                            content: '#api-content-3-parent'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'back()', `
// Программный возврат к родительскому окну
$.xpopup.back();

// Используется в кнопке «Назад»:
// <span class="b-xpopup-action b-xpopup-action_type_back">Назад</span>
                    `);
                </script>
            </div>
        </div>

        <!-- isOpen() -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">$.xpopup.isOpen() <a class="anchor-link" href="#api-isopen">#</a></h3>
                <p class="card-text">
                    Проверяет, открыт ли хотя бы один попап.
                    Возвращает <code>true</code> или <code>false</code>.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-api-isopen">Проверить isOpen()</button>
                    <span id="api-isopen-result" style="margin-left:10px; font-weight:bold;"></span>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-api-isopen").click(function() {
                        const isOpen = $.xpopup.isOpen();
                        $('#api-isopen-result').text('isOpen() = ' + isOpen);
                        if (!isOpen) {
                            $.xpopup.open({
                                type: 'inline',
                                headerCaption: 'isOpen() demo',
                                content: '#api-content-4'
                            }, this);
                        }
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'isOpen()', `
if ($.xpopup.isOpen()) {
    console.log('Какой-то попап уже открыт');
} else {
    $.xpopup.open({ ... });
}
                    `);
                </script>
            </div>
        </div>

        <!-- setGlobalSettings() -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">$.xpopup.setGlobalSettings(settings) <a class="anchor-link" href="#api-settings">#</a></h3>
                <p class="card-text">
                    Устанавливает глобальные настройки для всех попапов или для определённого типа контента.
                </p>
                <p><strong>Параметры:</strong></p>
                <ul>
                    <li><code>'common'</code> — общие настройки для всех попапов</li>
                    <li><code>'content_type.ajax'</code> — настройки для AJAX-попапов</li>
                    <li><code>'content_type.image'</code> — настройки для изображений</li>
                </ul>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-api-settings">После глобальных настроек</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    // Устанавливаем глобальные настройки
                    $.xpopup.setGlobalSettings({
                        'common': {
                            skin: 'vk',
                            headerCaption: 'Глобальный заголовок'
                        }
                    });

                    $(".b-xpopup-trigger-api-settings").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            content: '#api-content-5'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'setGlobalSettings()', `
// Глобальные настройки для всех попапов
$.xpopup.setGlobalSettings({
    'common': {
        skin: 'vk',
        closeOnBgClick: false
    }
});

// Настройки для конкретного типа
$.xpopup.setGlobalSettings({
    'content_type.image': {
        boxAnimation: true,
        boxAnimationOpen: 'zoom-in'
    },
    'content_type.ajax': {
        preloader: false
    }
});
                    `);
                </script>
            </div>
        </div>

        <!-- emit() -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">$.xpopup.emit(eventName, data) <a class="anchor-link" href="#api-emit">#</a></h3>
                <p class="card-text">
                    Генерирует кастомное событие XPopup. Плагины могут подписываться
                    на эти события и реагировать на них.
                </p>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'emit()', `
// Генерация события
$.xpopup.emit('xpopup_my_custom_event', { key: 'value' });

// Подписка на событие
$(document).on('xpopup_my_custom_event', function (e, api, data) {
    console.log('Событие получено:', data.key);
});
                    `);
                </script>
            </div>
        </div>

        <!-- jQuery плагин -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">jQuery плагин: $.fn.xpopup(options) <a class="anchor-link" href="#api-jquery">#</a></h3>
                <p class="card-text">
                    Активирует элементы как триггеры попапов. При клике открывается окно
                    с настройками из data-атрибутов и переданных опций.
                </p>
                <div>
                    <a class="btn btn-xs btn-primary b-xpopup-trigger-api-jquery" data-xpopup-header-caption="jQuery плагин" href="#api-content-6">Кликни меня</a>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-api-jquery").xpopup();
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'jQuery плагин', `
// Активация триггеров
$('.my-triggers').xpopup();

// С дополнительными опциями
$('.my-triggers').xpopup({
    skin: 'vk',
    boxAnimation: true
});

// Сокращение для изображений
$('.photos').xbox();
// эквивалентно: $('.photos').xpopup();
                    `);
                    printCodeSnippet('html', 'Разметка триггера', `
<a class="my-trigger"
   data-xpopup-type="ajax"
   data-xpopup-header-caption="Заголовок"
   href="/content.html">Открыть</a>
                    `);
                </script>
            </div>
        </div>

        <!-- Комбинированный пример -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Полный пример: программное управление <a class="anchor-link" href="#api-full">#</a></h3>
                <p class="card-text">
                    Демонстрация последовательного использования API: проверка статуса,
                    открытие, программное закрытие, подписка на события.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-api-full">Запустить демо</button>
                </div>
                <div class="alert alert-info mt-2" id="api-full-log" style="display:none;">
                    <strong>Лог:</strong>
                    <pre id="api-full-log-content" style="margin:5px 0; font-size:12px;"></pre>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-api-full").click(function() {
                        const $log = $('#api-full-log-content');
                        $log.text('');
                        $('#api-full-log').show();

                        // 1. Проверяем статус
                        $log.append('1. isOpen() = ' + $.xpopup.isOpen() + '\n');

                        // 2. Устанавливаем глобальные настройки
                        $.xpopup.setGlobalSettings({
                            'common': {
                                skin: 'default'
                            }
                        });
                        $log.append('2. setGlobalSettings() выполнено\n');

                        // 3. Подписываемся на события
                        $(document).one('xpopup_window_ready', function() {
                            $log.append('4. window_ready — окно готово\n');
                            // 5. Закрываем через 1.5 секунды
                            setTimeout(function() {
                                $log.append('5. close("win") через 1.5 сек\n');
                                $.xpopup.close('win');
                            }, 1500);
                        });
                        $(document).one('xpopup_box_closed', function() {
                            $log.append('6. box_closed — попап закрыт\n');
                            $log.append('7. isOpen() = ' + $.xpopup.isOpen() + '\n');
                        });
                        $log.append('3. Подписки на события установлены\n');

                        // 4. Открываем попап
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'Программное demo',
                            content: '#api-content-full'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Полный пример', `
// 1. Проверка статуса
if (!$.xpopup.isOpen()) {

    // 2. Глобальные настройки
    $.xpopup.setGlobalSettings({ 'common': { skin: 'vk' } });

    // 3. Подписка на готовность окна
    $(document).one('xpopup_window_ready', function () {
        // 4. Программное закрытие через 2 секунды
        setTimeout(function () {
            $.xpopup.close('win');
        }, 2000);
    });

    // 5. Открытие
    $.xpopup.open({
        type: 'inline',
        headerCaption: 'Заголовок',
        content: '#my-content'
    });
}
                    `);
                </script>
            </div>
        </div>

    </div><!-- /.cards -->

    <!-- ============================================================ -->
    <h2>Сводка API</h2>
    <!-- ============================================================ -->

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Метод</th>
                    <th>Описание</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>$.xpopup.open(options, triggerEl)</code></td>
                    <td>Открыть попап</td>
                </tr>
                <tr>
                    <td><code>$.xpopup.close(options)</code></td>
                    <td>Закрыть окно/бокс/всё</td>
                </tr>
                <tr>
                    <td><code>$.xpopup.closeWindow()</code></td>
                    <td>Закрыть текущее окно (алиас)</td>
                </tr>
                <tr>
                    <td><code>$.xpopup.closeBox()</code></td>
                    <td>Закрыть текущий бокс (алиас)</td>
                </tr>
                <tr>
                    <td><code>$.xpopup.back(options, triggerEl)</code></td>
                    <td>Вернуться к родительскому окну</td>
                </tr>
                <tr>
                    <td><code>$.xpopup.isOpen()</code></td>
                    <td>Проверить, открыт ли попап</td>
                </tr>
                <tr>
                    <td><code>$.xpopup.setGlobalSettings(settings)</code></td>
                    <td>Установить глобальные настройки</td>
                </tr>
                <tr>
                    <td><code>$.xpopup.emit(eventName, data)</code></td>
                    <td>Сгенерировать событие</td>
                </tr>
                <tr>
                    <td><code>$.xpopup.addEventCommands(eventName, commands)</code></td>
                    <td>Добавить команды на событие</td>
                </tr>
                <tr>
                    <td><code>$.xpopup.setBoxStatus(newStatus)</code></td>
                    <td>Установить статус бокса</td>
                </tr>
                <tr>
                    <td><code>$.xpopup.getStorage()</code></td>
                    <td>Получить хранилище</td>
                </tr>
                <tr>
                    <td><code>$.xpopup.getBoxCtrl()</code></td>
                    <td>Получить контроллер бокса</td>
                </tr>
                <tr>
                    <td><code>$.xpopup.getWindowCtrl()</code></td>
                    <td>Получить контроллер окна</td>
                </tr>
                <tr>
                    <td><code>$.xpopup.getUtils()</code></td>
                    <td>Получить утилиты</td>
                </tr>
                <tr>
                    <td><code>$.xpopup.registerPlugin(name, plugin)</code></td>
                    <td>Зарегистрировать плагин</td>
                </tr>
                <tr>
                    <td><code>$.xpopup.pluginGet(name)</code></td>
                    <td>Получить плагин по имени</td>
                </tr>
                <tr>
                    <td><code>$('.selector').xpopup(options)</code></td>
                    <td>jQuery плагин для активации триггеров</td>
                </tr>
                <tr>
                    <td><code>$('.selector').xbox()</code></td>
                    <td>Сокращение для изображений</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Скрытый контент для примеров -->
    <div id="api-content-1" style="display:none;">
        <div style="padding:10px;">
            <p>Этот попап открыт через <code>$.xpopup.open()</code>.</p>
        </div>
    </div>

    <div id="api-content-2" style="display:none;">
        <div style="padding:10px;">
            <p>Этот попап закроется автоматически через 2 секунды.</p>
            <p>Используется <code>$.xpopup.close('win')</code> в setTimeout.</p>
        </div>
    </div>

    <div id="api-content-3-parent" style="display:none;">
        <div>
            <p>Родительское окно.</p>
            <button class="btn btn-primary" onclick="$.xpopup.open({
                    type:'inline',
                    headerCaption:'Дочернее',
                    backBtn:true,
                    content:'#api-content-3-child'
                }, this)">Открыть дочернее</button>
        </div>
    </div>

    <div id="api-content-3-child" style="display:none;">
        <div style="padding:10px;">
            <p>Дочернее окно. Нажмите «Назад» для возврата.</p>
        </div>
    </div>

    <div id="api-content-4" style="display:none;">
        <div style="padding:10px;">
            <p>Попап для демонстрации <code>isOpen()</code>.</p>
        </div>
    </div>

    <div id="api-content-5" style="display:none;">
        <div style="padding:10px;">
            <p>Этот попап использует глобальные настройки:</p>
            <ul>
                <li><code>skin: 'vk'</code></li>
                <li><code>headerCaption: 'Глобальный заголовок'</code></li>
            </ul>
        </div>
    </div>

    <div id="api-content-6" style="display:none;">
        <div style="padding:10px;">
            <p>Этот попап открыт через jQuery плагин <code>$.fn.xpopup()</code>.</p>
        </div>
    </div>

    <div id="api-content-full" style="display:none;">
        <div style="padding:10px;">
            <p>Программное demo. Окно закроется автоматически.</p>
        </div>
    </div>

</div>
<?php
$pageBody = ob_get_clean();
