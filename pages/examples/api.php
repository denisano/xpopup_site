<?php
$pageTitle = "XPopup / Примеры / API";

ob_start();
?>
<div>
    <h1>API — программное управление</h1>
    <p class="lead">
        XPopup предоставляет API для программного управления попапами: открытие,
        обновление контента и опций, чтение состояния окон, навигация и закрытие.
        Все методы доступны через объект <code>XPopup</code>.
    </p>

    <div class="alert alert-success">
        <strong>Глобальный объект <code>XPopup</code>.</strong>
        Публичный API доступен как <code>XPopup</code>, <code>window.XPopup</code>
        или <code>globalThis.XPopup</code>. Старый алиас <code>$.xpopup</code> оставлен
        для обратной совместимости как <strong>deprecated</strong>: он возвращает тот же
        объект и один раз выводит предупреждение в консоль при первом обращении.
        В новом коде используйте <code>XPopup</code>.
    </div>

    <div class="alert alert-info">
        <strong>Идентификатор окна (window id).</strong>
        <code>XPopup.open()</code> возвращает id созданного окна. Можно также
        задать свой id через опцию <code>id</code>. Зная id, окно можно найти
        (<code>getWindow(id)</code>) или обновить, даже если оно сейчас не является
        текущим (<code>update(options, id)</code>).
    </div>

    <h2>Быстрый старт</h2>
    <script>
        printCodeSnippet('javascript', 'Минимальный сценарий: open → update → close', `
// 1. Открываем окно и получаем его id (или задаём свой через id: 'my-window')
const windowId = XPopup.open({
    id: 'my-window',
    type: 'inline',
    headerCaption: 'Моё окно',
    content: '#my-content'
});

// 2. Обновляем заголовок/опции текущего окна (контент и DOM не перерисовываются)
XPopup.update({
    headerCaption: 'Моё окно — обновлено',
    skin: 'vk'
});

// 3. Заменяем контент текущего окна готовым HTML
XPopup.update({
    html: '<div>Новый контент</div>'
});

// 4. Или загружаем новый источник контента (inline-селектор, URL для ajax/iframe)
XPopup.update({
    content: '#another-content'
});

// 5. Обновляем любое окно по id (например, фоновое родительское окно)
XPopup.update({
    headerCaption: 'Родитель обновлён'
}, 'parent-window-id');

// 6. Читаем данные окон и закрываем
const current = XPopup.getCurrentWindow();
const allInActiveBox = XPopup.getWindows();
XPopup.close('win');
        `);
    </script>

    <script>
        printCodeSnippet('javascript', 'Переход со старого алиаса $.xpopup', `
// Было (deprecated: один console.warn при первом обращении)
$.xpopup.open({ ... });
$.xpopup.close();

// Стало
XPopup.open({ ... });
XPopup.close();

// Тот же объект доступен как свойство глобального объекта
window.XPopup.open({ ... });
        `);
    </script>

    <!-- ============================================================ -->
    <h2>Основные методы</h2>
    <!-- ============================================================ -->

    <div class="cards">

        <!-- open() -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">XPopup.open(options, triggerEl) <a class="anchor-link" href="#api-open">#</a></h3>
                <p class="card-text">
                    Открывает новое окно или активирует существующее по ID.
                    Возвращает <code>id</code> окна (или <code>null</code>, если контроллер окна недоступен).
                </p>
                <p><strong>Параметры:</strong></p>
                <ul>
                    <li><code>options</code> — объект настроек попапа; можно передать свой <code>id</code></li>
                    <li><code>options.boxId</code> — id бокса; специальное значение
                        <code>'next'</code> открывает новый независимый бокс поверх всех
                        существующих (числовой id знать не нужно)</li>
                    <li><code>options</code> = <code>{ id: '...' }</code> — активировать существующее окно по ID (для кнопки «Назад»)</li>
                    <li><code>triggerEl</code> — элемент-триггер (опционально, для извлечения data-атрибутов)</li>
                </ul>
                <div>
                    <button class="btn btn-xs btn-primary js-api-open">XPopup.open() с id</button>
                    <span class="js-api-open-result" style="margin-left:10px; font-weight:bold;"></span>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'open()', `
// Открыть новое окно (id сгенерируется автоматически) и получить его id
const id = XPopup.open({
    type: 'inline',
    headerCaption: 'Заголовок',
    content: '#my-content'
});

// Открыть окно с собственным id, чтобы потом обновлять его из других мест
XPopup.open({
    id: 'cart-popup',
    type: 'inline',
    headerCaption: 'Корзина',
    content: '#cart-content',
    width: 560
});

// Открыть с триггером (извлекаются data-атрибуты)
XPopup.open({
    type: 'ajax',
    skin: 'vk'
}, document.querySelector('.my-trigger'));

// Открыть новый независимый бокс поверх всех существующих
XPopup.open({
    type: 'inline',
    boxId: 'next',
    headerCaption: 'Новый бокс',
    content: '#my-content'
});

// Активировать уже существующее окно по ID (например, вернуться к корзине)
XPopup.open({ id: 'cart-popup' });
                    `);
                </script>
            </div>
        </div>

        <!-- update() -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">XPopup.update(options, windowId, boxId) <a class="anchor-link" href="#api-update">#</a></h3>
                <p class="card-text">
                    Обновляет опции и/или контент текущего окна либо любого окна по его id.
                    Для текущего окна активного бокса изменения применяются сразу; данные
                    фонового окна сохраняются и используются при следующем показе.
                </p>
                <p><strong>Параметры:</strong></p>
                <ul>
                    <li><code>options</code> — что изменить:
                        <ul>
                            <li><code>content</code> — новый источник контента: CSS-селектор для inline, URL для ajax/image/iframe</li>
                            <li><code>html</code> — готовый HTML-строка / DOM-элемент / jQuery-объект</li>
                            <li><code>type</code> — сменить тип контента (<code>inline</code>, <code>ajax</code>, <code>iframe</code>, <code>image</code>)</li>
                            <li>любые другие опции окна: <code>headerCaption</code>, <code>skin</code>, <code>width</code>, <code>headerActions</code>, <code>footerActions</code>, <code>bodyScrollable</code> и т.д.</li>
                        </ul>
                    </li>
                    <li><code>windowId</code> — id окна; если не указан, обновляется текущее окно</li>
                    <li><code>boxId</code> — необязательно: искать окно только в указанном боксе
                        (точный id; специальное значение <code>'next'</code> здесь не разрешается)</li>
                </ul>
                <p>
                    Также поддерживается вызов <code>update(windowId, options)</code>.
                    Метод возвращает обновлённый объект данных окна (<code>winData</code>) или <code>null</code>.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary js-api-update-live">Открыть живое окно (обновление опций)</button>
                    <button class="btn btn-xs btn-primary js-api-update-content">Открыть окно (замена контента)</button>
                    <button class="btn btn-xs btn-primary js-api-update-parent">Цепочка: обновить родителя по id</button>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'update(): опции без потери DOM', `
// Меняем заголовок, скин, ширину и подвал у текущего окна.
// Введённые пользователем данные в полях формы сохраняются.
XPopup.update({
    headerCaption: 'Новый заголовок',
    skin: 'vk',
    width: 640,
    footerActions: [
        { xtype: 'close', text: 'Закрыть', classes: 'btn btn-secondary' }
    ]
});
                    `);
                    printCodeSnippet('javascript', 'update(): замена контента', `
// Заменить контент другим inline-блоком
XPopup.update({
    content: '#another-inline-block',
    headerCaption: 'Другой блок'
});

// Заменить контент готовым HTML
XPopup.update({
    html: '<div class="ok">Заказ оформлен</div>'
});

// Сменить тип контента и загрузить URL через AJAX
XPopup.update({
    type: 'ajax',
    content: 'data/ajax-content-1.php',
    headerCaption: 'Данные с сервера'
});

// Обновить фоновое (не текущее) родительское окно по id
XPopup.update({
    headerCaption: 'Родитель обновлён',
    content: '#parent-updated'
}, 'api-parent-window');

// Вернуть обновлённые данные окна
const winData = XPopup.update({ headerCaption: 'Ещё раз' }, 'api-parent-window');
console.log(winData.id, winData.opts.headerCaption);
                    `);
                </script>
            </div>
        </div>

        <!-- updateHeaderAction / updateHeaderActions -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">XPopup.updateHeaderAction() и updateHeaderActions() <a class="anchor-link" href="#api-header-actions">#</a></h3>
                <p class="card-text">
                    Программное обновление выпадающего меню действий в шапке окна без перерисовки
                    контента. Если меню было открыто, оно остаётся открытым, а фокус возвращается на
                    обновлённый пункт.
                </p>
                <ul>
                    <li><code>updateHeaderActions(actions, windowId, boxId)</code> — заменить весь массив
                        действий. <code>null</code> или <code>[]</code> убирают меню; чтобы вернуть — передайте
                        новый массив.</li>
                    <li><code>updateHeaderAction(idOrIndex, patch, windowId, boxId)</code> — обновить один
                        пункт по его <code>id</code> (или индексу). <code>patch</code> — объект с новыми
                        полями или функция <code>(item, index) =&gt; изменения</code>; возврат <code>null</code>
                        из функции удаляет пункт.</li>
                </ul>
                <p class="card-text">
                    Внутри обработчика <code>action(ctx, event)</code> и AJAX-колбэков доступны
                    <code>ctx.updateAction(patch)</code> и <code>ctx.updateActions(array)</code>.
                    Пункты поддерживают <code>action</code> (onclick-обработчик) и AJAX-запросы через
                    <code>ajax</code> + <code>onSuccess</code>/<code>onError</code>/<code>onComplete</code>.
                    Подробные примеры — на странице
                    <a href="<?= pageUrl('examples/header-actions') ?>">«Действия в шапке: action, AJAX»</a>.
                </p>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Обновление действий в шапке', `
// Заменить меню целиком
XPopup.updateHeaderActions([
    { id: 'block', title: 'Заблокировать', url: 'data/header-action.php', ajax: { method: 'POST', data: { action: 'block' } } }
]);

// Обновить один пункт по id: заголовок, иконка, ajax-настройки...
XPopup.updateHeaderAction('block', {
    title: 'Разблокировать',
    iconClass: 'b-xpopup-ico b-xpopup-ico_unlock'
});

// Патч-функция получает копию текущего пункта; null удаляет пункт
XPopup.updateHeaderAction('block', function(item, index) {
    return { title: item.title + ' #' + index };
});
XPopup.updateHeaderAction('block', function() { return null; });

// Фоновое окно по id
XPopup.updateHeaderActions(null, 'my-window-id');
                    `);
                    printCodeSnippet('javascript', 'action и AJAX в пункте меню', `
headerActions: [
    {
        id: 'moderation',
        title: 'Заблокировать',
        iconClass: 'b-xpopup-ico b-xpopup-ico_lock',
        url: 'data/header-action.php',
        ajax: { method: 'POST', dataType: 'json', data: { user: 'demo', action: 'block' } },
        onSuccess(response, status, xhr, ctx) {
            ctx.updateAction({ title: 'Разблокировать', iconClass: 'b-xpopup-ico b-xpopup-ico_unlock' });
        },
        onError(xhr, status, error, ctx) {
            console.error('Ошибка действия:', error);
        }
    },
    {
        id: 'custom',
        title: 'Свой обработчик',
        url: '#custom',
        action(ctx, event) {
            console.log('Клик по пункту', ctx.actionId);
            return false; // отменить переход по ссылке
        }
    }
]
                    `);
                </script>
            </div>
        </div>

        <!-- getCurrentWindow / getWindow / getWindows -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Чтение состояния окон <a class="anchor-link" href="#api-get-window">#</a></h3>
                <p class="card-text">
                    Публичные методы чтения данных окон:
                    <code>getCurrentWindow(boxId)</code>,
                    <code>getWindow(id, boxId)</code>,
                    <code>getWindows(boxId)</code>.
                    Возвращают объект <code>winData</code> (или <code>null</code>) и копию массива окон бокса.
                    Параметр <code>boxId</code> здесь — точный идентификатор бокса;
                    специальное значение <code>'next'</code> доступно только при открытии
                    окна через <code>XPopup.open()</code>.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary js-api-inspect-open">Открыть инспектор окон</button>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Чтение данных окон', `
// Текущее окно активного бокса (или null)
const current = XPopup.getCurrentWindow();
if (current) {
    console.log(current.id, current.opts.type, current.opts.headerCaption);
}

// Окно по id: ищется в активном боксе, затем в остальных
const win = XPopup.getWindow('cart-popup');
if (win) {
    console.log('Родитель:', win.parentId);
    console.log('Опции:', win.opts);
}

// Все окна активного бокса (или указанного boxId)
const windows = XPopup.getWindows();
const box2Windows = XPopup.getWindows(2);

// Можно ограничить поиск конкретным боксом
const onlyInBox2 = XPopup.getWindow('cart-popup', 2);

// Данные окна, возвращённые open()/update()
const id = XPopup.open({ ... });
const updated = XPopup.update({ headerCaption: 'Новый' }, id);
                    `);
                </script>
            </div>
        </div>

        <!-- AJAX update -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Обновление AJAX-контента <a class="anchor-link" href="#api-ajax-update">#</a></h3>
                <p class="card-text">
                    <code>update({ content: url })</code> перезагружает AJAX-окно по новому адресу.
                    Предыдущий запрос отменяется, а запоздавшие ответы игнорируются.
                    Можно также сменить тип окна на <code>ajax</code> из inline-контента.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary js-api-ajax-auto">Открыть AJAX и обновить через 2 сек</button>
                    <button class="btn btn-xs btn-primary js-api-ajax-switch">Заменить inline на AJAX</button>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Обновление AJAX-окна', `
const id = XPopup.open({
    id: 'products-window',
    type: 'ajax',
    headerCaption: 'Товары',
    content: 'data/ajax-products.php?page=1'
});

// Обновить содержимое окна по id при смене фильтра/страницы
XPopup.update({
    headerCaption: 'Товары — страница 2',
    content: 'data/ajax-products.php?page=2',
    reqParams: { filter: 'sale' }
}, 'products-window');

// События загрузки/обновления
$(document).on('xpopup_window_loading', function () {
    console.log('Загрузка нового контента...');
});
$(document).on('xpopup_window_ready', function () {
    console.log('Новый контент готов');
});

// Можно заменить inline-контент на AJAX и наоборот
XPopup.update({ type: 'ajax', content: 'data/ajax-content-1.php' });
XPopup.update({ type: 'inline', content: '#another-block' });
                    `);
                </script>
            </div>
        </div>

        <!-- События update -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">События при обновлении окна <a class="anchor-link" href="#api-events">#</a></h3>
                <p class="card-text">
                    При <code>update()</code> генерируются те же события, что и при обычном
                    рендере: <code>window_change_before/after</code>, <code>window_loading</code>,
                    <code>window_ready</code>, <code>window_new_status</code>.
                    Подробнее — в разделе <a href="<?= pageUrl('examples/events') ?>">События</a>.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary js-api-events-open">Открыть окно с логом событий</button>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Подписка на события update()', `
// Обновление опций (без замены контента):
// window_change_before → window_change_after
$(document).on('xpopup_window_change_before', function (e, api) {
    console.log('Опции/классы окна меняются');
});

// Замена контента:
// window_loading → window_change_before → window_change_after → window_ready
$(document).on('xpopup_window_loading', function (e, api) {
    console.log('Началась загрузка нового контента');
});
$(document).on('xpopup_window_ready', function (e, api) {
    const win = api.getCurrentWindow();
    console.log('Окно готово:', win && win.id);
});
$(document).on('xpopup_window_new_status', function (e, api, data) {
    console.log(data.oldStatus, '→', data.newStatus);
});
                    `);
                </script>
            </div>
        </div>

        <!-- close() -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">XPopup.close(options) <a class="anchor-link" href="#api-close">#</a></h3>
                <p class="card-text">
                    Закрывает окна или боксы. Без параметров закрывает все открытые боксы.
                </p>
                <p><strong>Параметры:</strong></p>
                <ul>
                    <li><code>'win'</code> или <code>{ objType: 'win' }</code> — закрыть текущее окно (с возвратом к родителю)</li>
                    <li><code>'box'</code> или <code>{ objType: 'box' }</code> — закрыть текущий бокс</li>
                    <li><code>objCount: N</code> — закрыть не менее N окон/боксов последовательно
                        (<code>{ objType: 'win', objCount: 2 }</code>, <code>{ objType: 'box', objCount: 2 }</code>)</li>
                    <li>Без параметров — закрыть все открытые боксы; используется флаг
                        <code>requestCloseAll()</code> / проверка <code>isCloseAllRequested()</code></li>
                </ul>
                <p class="card-text">
                    Алиасы: <code>closeWindow()</code> = <code>close('win')</code>,
                    <code>closeBox()</code> = <code>close('box')</code>.
                    Для <code>objType: 'win'</code> корневое окно закрывает бокс целиком;
                    для <code>close()</code> без параметров следующие боксы закрываются
                    по очереди после завершения анимации текущего. Закрытие без параметров
                    идёт через <code>requestCloseAll()</code> — флаг
                    <code>isCloseAllRequested()</code> продолжает цепочку.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary js-api-close">Открыть и закрыть через 2 сек</button>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'close()', `
// Закрыть текущее окно
XPopup.close('win');
// или
XPopup.closeWindow();

// Закрыть текущий бокс (все окна в нём)
XPopup.close('box');
// или
XPopup.closeBox();

// Закрыть всё
XPopup.close();

// Закрыть 2 окна последовательно
XPopup.close({ objType: 'win', objCount: 2 });

// Закрыть 2 бокса последовательно
XPopup.close({ objType: 'box', objCount: 2 });

// Запросить закрытие всех боксов и проверить флаг
XPopup.requestCloseAll();
if (XPopup.isCloseAllRequested()) {
    console.log('Закрытие всех боксов запрошено');
}
                    `);
                </script>
            </div>
        </div>

        <!-- back() -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">XPopup.back(options, triggerEl) <a class="anchor-link" href="#api-back">#</a></h3>
                <p class="card-text">
                    Возвращает к родительскому окну в том же боксе (открывает уже существующее
                    родительское окно из стека). Используется кнопкой «Назад» в шапке, а также
                    доступен для программного вызова. Бокс выбирается по <code>options.boxId</code>,
                    затем по DOM-элементу <code>triggerEl</code> (если он находится внутри бокса),
                    иначе берётся активный бокс. Если в выбранном боксе у текущего окна нет
                    родителя в стеке, возвращает <code>false</code> и не переключает активный бокс;
                    при успехе возвращает <code>true</code>.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary js-api-back">Цепочка с back()</button>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'back()', `
// Программный возврат к родительскому окну текущего бокса
XPopup.back();

// Явно указать бокс или элемент-триггер (например, из другого бокса)
XPopup.back({ boxId: 2 });
XPopup.back({}, triggerEl);

// Проверить родителя текущего окна
const current = XPopup.getCurrentWindow();
if (current && current.parentId) {
    console.log('Родитель:', current.parentId);
    XPopup.back();
}

// Используется в кнопке «Назад»:
// <span class="b-xpopup-action b-xpopup-action_type_back">Назад</span>
                    `);
                </script>
            </div>
        </div>

        <!-- isOpen() -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">XPopup.isOpen() <a class="anchor-link" href="#api-isopen">#</a></h3>
                <p class="card-text">
                    Проверяет, открыт ли хотя бы один попап.
                    Возвращает <code>true</code> или <code>false</code>.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary js-api-isopen">Проверить isOpen()</button>
                    <span class="js-api-isopen-result" style="margin-left:10px; font-weight:bold;"></span>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'isOpen()', `
if (XPopup.isOpen()) {
    console.log('Какой-то попап уже открыт');
    // Например, обновить текущее окно вместо открытия второго
    XPopup.update({ headerCaption: 'Уже открыто' });
} else {
    XPopup.open({ ... });
}
                    `);
                </script>
            </div>
        </div>

        <!-- setGlobalSettings() -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">XPopup.setGlobalSettings(settings) <a class="anchor-link" href="#api-settings">#</a></h3>
                <p class="card-text">
                    Устанавливает глобальные настройки для всех попапов или для определённого типа контента.
                </p>
                <p><strong>Ключи верхнего уровня:</strong></p>
                <ul>
                    <li><code>'common'</code> — общие настройки для всех попапов</li>
                    <li><code>'content_type.ajax'</code>, <code>'content_type.inline'</code>,
                        <code>'content_type.image'</code>, <code>'content_type.iframe'</code> — настройки
                        плагинов типов контента</li>
                    <li><code>'custom.fotorama'</code>, <code>'gallery'</code>,
                        <code>'window_ctrl'</code> — служебные встроенные плагины</li>
                    <li>имя любого зарегистрированного плагина (например,
                        <code>'custom.my_plugin'</code>) — объединяется с его <code>defaults</code></li>
                </ul>
                <p class="card-text">
                    Объединение поверхностное (<code>{ ...defaults, ...settings }</code>):
                    вложенные объекты (например, <code>i18n</code> или <code>markup</code>)
                    заменяются целиком. Для глубокого объединения используйте
                    <code>$.extend(true, {}, ...)</code>.
                    Подробнее — в разделе <a href="<?= pageUrl('examples/plugins') ?>">Плагины</a>.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary js-api-settings">После глобальных настроек</button>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'setGlobalSettings()', `
// Глобальные настройки для всех попапов
XPopup.setGlobalSettings({
    'common': {
        skin: 'vk',
        closeOnBgClick: false
    }
});

// Настройки для конкретного типа контента
XPopup.setGlobalSettings({
    'content_type.image': {
        boxAnimation: true,
        boxAnimationOpen: 'zoom-in'
    },
    'content_type.ajax': {
        preloader: false
    },
    'content_type.inline': {
        skin: 'default'
    }
});

// Настройки своего плагина (сливаются с plugin.defaults)
XPopup.setGlobalSettings({
    'custom.my_plugin': {
        myOption: 'value'
    }
});
                    `);
                </script>
            </div>
        </div>

        <!-- emit() -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">XPopup.emit(eventName, data, context) <a class="anchor-link" href="#api-emit">#</a></h3>
                <p class="card-text">
                    Генерирует кастомное событие XPopup: вызывает одноимённый хук плагинов
                    (<code>xpopup_my_custom_event</code> → <code>my_custom_event</code> →
                    <code>onMyCustomEvent(ctx)</code>) и генерирует DOM-событие на
                    <code>document</code>. Пользовательский код может подписываться через
                    <code>$(document).on()</code>; обработчик получает
                    <code>(e, api, data, context)</code>.
                </p>
                <p class="card-text">
                    Необязательный <code>context</code> — объект <code>{ boxId, winData, elements }</code>
                    (можно передавать свои поля). Он передаётся плагинам в <code>ctx</code>
                    (с явным <code>boxId</code>) и DOM-обработчику третьим аргументом после
                    <code>api</code> и <code>data</code>, не завися от активного бокса.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary js-api-emit">Сгенерировать событие</button>
                    <span class="js-api-emit-result" style="margin-left:10px; font-weight:bold;"></span>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'emit()', `
// Генерация события с контекстом целевого бокса/окна
XPopup.emit('xpopup_my_custom_event', { key: 'value' }, { boxId: 1 });

// Подписка на событие
$(document).on('xpopup_my_custom_event', function (e, api, data, context) {
    console.log('Событие получено:', data.key, context && context.boxId);
});
                    `);
                </script>
            </div>
        </div>

        <!-- Плагинная система -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Плагинная система <a class="anchor-link" href="#api-plugins">#</a></h3>
                <p class="card-text">
                    Методы для работы с плагинами: <code>registerPlugin()</code>,
                    <code>pluginGet()</code>, <code>pluginGetContentTypePlugin()</code>,
                    <code>pluginInvoke()</code>, <code>pluginInvokeAll()</code>.
                    Встроенные плагины: <code>content_type.ajax</code>,
                    <code>content_type.inline</code>, <code>content_type.image</code>,
                    <code>content_type.iframe</code>, <code>custom.fotorama</code>,
                    <code>gallery</code>, <code>window_ctrl</code>.
                </p>
                <p class="card-text">
                    <code>pluginInvokeAll(hookName, data, context?)</code> передаёт каждому
                    плагину явный контекст
                    <code>ctx = { hook, data, options, boxId, winData, elements }</code>.
                    Необязательный <code>context</code> с полями
                    <code>{ boxId, winData, elements, type }</code> адресует хук конкретному
                    боксу или фоновому окну, не переключая активный бокс.
                    Живые примеры своих типов контента и хуков —
                    в разделе <a href="<?= pageUrl('examples/plugins') ?>">Плагины и свой контент</a>.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary js-api-plugin-register">Зарегистрировать custom.api_demo</button>
                    <button class="btn btn-xs btn-primary js-api-plugin-invoke">Вызвать pluginInvoke()</button>
                    <span class="js-api-plugin-result" style="margin-left:10px; font-weight:bold;"></span>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Плагины: получение и вызов', `
// Зарегистрировать свой плагин
XPopup.registerPlugin('custom.api_demo', {
    echo(text) {
        return 'echo: ' + text;
    }
});

// Получить плагин по имени (или null)
const plugin = XPopup.pluginGet('custom.api_demo');
const ajax = XPopup.pluginGetContentTypePlugin('ajax'); // content_type.ajax

// Вызвать метод плагина; аргументы после funcName передаются как есть
const res = XPopup.pluginInvoke('custom.api_demo', 'echo', 'привет'); // 'echo: привет'

// Вызвать хук у всех плагинов вручную
// context необязателен и позволяет явно указать целевой бокс/окно
XPopup.pluginInvokeAll('window_settings_alter', opts, { boxId: 1 });

// Плагин типа контента для open({ type: '...' }) должен иметь
// fetchAndBuildContent(successCallback, errorCallback)
// и (опционально) disposeContent(activeWinData, elements).
                    `);
                </script>
            </div>
        </div>

        <!-- addEventCommands() -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">XPopup.addEventCommands(eventName, commandsData, owner?, scopeBoxId?, scopeWindowId?) <a class="anchor-link" href="#api-event-commands">#</a></h3>
                <p class="card-text">
                    Привязывает набор команд <code>XSyst.execCommands(commandsData)</code> к событию
                    XPopup. Используется при интеграции с XSyst и декларативными настройками
                    <code>eventsCommands</code> в опциях окна. Несколько подписок не затирают друг
                    друга; метод возвращает функцию отписки.
                </p>
                <p class="card-text">
                    Необязательные параметры: <code>owner</code> группирует подписки под уникальным
                    namespace (их можно снять через <code>removeEventCommands(owner)</code>);
                    <code>scopeBoxId</code> и <code>scopeWindowId</code> ограничивают срабатывание
                    обработчика событиями указанного бокса/окна. Для декларативной опции
                    <code>eventsCommands</code> владельцем считается конкретное окно: её обработчики
                    привязаны к <code>boxId</code> и <code>id</code> окна (включая события
                    <code>xpopup_window_*</code>), не срабатывают для чужих окон/боксов и
                    очищаются при закрытии, <code>dispose</code>, <code>update()</code> и переносе
                    окна в другой бокс. Вызов с двумя аргументами полностью совместим с прежним API.
                </p>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'addEventCommands()', `
// При закрытии бокса выполнить команды XSyst
const unsubscribe = XPopup.addEventCommands('xpopup_box_closed', [
    { command: 'FlashMessage', text: 'Попап закрыт' }
]);
// Позже: unsubscribe();

// Ограничить подписку конкретным боксом/окном
XPopup.addEventCommands(
    'xpopup_window_ready',
    [{ command: 'FlashMessage', text: 'Окно готово' }],
    null,
    1,
    'my-window'
);

// Эквивалентная декларативная запись в опциях окна
XPopup.open({
    type: 'inline',
    content: '#my-content',
    eventsCommands: {
        box_closed: [
            { command: 'FlashMessage', text: 'Попап закрыт' }
        ]
    }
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
                    <a class="btn btn-xs btn-primary js-api-jquery" data-xpopup-header-caption="jQuery плагин" href="#api-content-jquery">Кликни меня</a>
                </div>
            </div>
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
                <h3 class="card-title">Полный сценарий: open → getWindow → update → close <a class="anchor-link" href="#api-full">#</a></h3>
                <p class="card-text">
                    Демонстрация последовательного использования API: открытие с id,
                    проверка состояния, чтение данных, обновление контента и закрытие
                    с логированием событий.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary js-api-full">Запустить сценарий</button>
                </div>
                <div class="alert alert-info mt-2 js-api-full-log" style="display:none;">
                    <strong>Лог:</strong>
                    <pre class="js-api-full-log-content" style="margin:5px 0; font-size:12px;"></pre>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Комплексный сценарий', `
// 1. Открываем окно с известным id
const id = XPopup.open({
    id: 'order-window',
    type: 'inline',
    headerCaption: 'Заказ №123',
    content: '#order-content'
});

// 2. Читаем данные текущего окна
const current = XPopup.getCurrentWindow();
console.log('Открыто окно:', current.id);

// 3. Обновляем заголовок без перерисовки контента
XPopup.update({ headerCaption: 'Заказ №123 — оплачен' }, id);

// 4. Заменяем контент новым HTML
XPopup.update({
    html: '<div class="alert alert-success">Оплата прошла успешно</div>'
}, id);

// 5. Проверяем результат и закрываем
console.log(XPopup.getWindow(id).opts.headerCaption);
XPopup.close('win');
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
                    <td><code>XPopup.open(options, triggerEl)</code></td>
                    <td>Открыть новое окно (можно задать <code>id</code>), активировать существующее по id; возвращает id окна или <code>null</code></td>
                </tr>
                <tr>
                    <td><code>XPopup.update(options, windowId, boxId)</code></td>
                    <td>Обновить опции и/или контент текущего окна или окна по id; для фонового окна данные сохраняются до следующего показа. Возвращает <code>winData</code> или <code>null</code></td>
                </tr>
                <tr>
                    <td><code>XPopup.getCurrentWindow(boxId)</code></td>
                    <td>Получить <code>winData</code> текущего окна активного (или указанного) бокса</td>
                </tr>
                <tr>
                    <td><code>XPopup.getWindow(id, boxId)</code></td>
                    <td>Найти <code>winData</code> окна по id в активном, остальных или указанном боксе</td>
                </tr>
                <tr>
                    <td><code>XPopup.getWindows(boxId)</code></td>
                    <td>Получить копию массива окон активного (или указанного) бокса</td>
                </tr>
                <tr>
                    <td><code>XPopup.close(options)</code></td>
                    <td>Закрыть окно/бокс/всё</td>
                </tr>
                <tr>
                    <td><code>XPopup.closeWindow()</code></td>
                    <td>Закрыть текущее окно (алиас <code>close('win')</code>)</td>
                </tr>
                <tr>
                    <td><code>XPopup.closeBox()</code></td>
                    <td>Закрыть текущий бокс (алиас <code>close('box')</code>)</td>
                </tr>
                <tr>
                    <td><code>XPopup.requestCloseAll()</code></td>
                    <td>Запросить закрытие всех открытых боксов</td>
                </tr>
                <tr>
                    <td><code>XPopup.isCloseAllRequested()</code></td>
                    <td>Проверить, запрошено ли закрытие всех боксов</td>
                </tr>
                <tr>
                    <td><code>XPopup.back(options, triggerEl)</code></td>
                    <td>Вернуться к родительскому окну в выбранном боксе (<code>options.boxId</code>, <code>triggerEl</code> или активный бокс); <code>false</code>, если родителя нет</td>
                </tr>
                <tr>
                    <td><code>XPopup.isOpen()</code></td>
                    <td>Проверить, открыт ли хотя бы один попап</td>
                </tr>
                <tr>
                    <td><code>XPopup.setGlobalSettings(settings)</code></td>
                    <td>Установить глобальные настройки для <code>common</code> и/или плагинов (поверхностное объединение)</td>
                </tr>
                <tr>
                    <td><code>XPopup.emit(eventName, data, context)</code></td>
                    <td>Сгенерировать событие и вызвать хук плагинов; <code>context</code> получают плагины и DOM-обработчик</td>
                </tr>
                <tr>
                    <td><code>XPopup.addEventCommands(eventName, commandsData, owner?, scopeBoxId?, scopeWindowId?)</code></td>
                    <td>Добавить команды XSyst на событие; возвращает функцию отписки, необязательные параметры группируют и ограничивают подписку</td>
                </tr>
                <tr>
                    <td><code>XPopup.setBoxStatus(newStatus)</code></td>
                    <td>Установить статус бокса (служебный метод)</td>
                </tr>
                <tr>
                    <td><code>XPopup.getStorage()</code></td>
                    <td>Получить хранилище окон/боксов (для продвинутого использования)</td>
                </tr>
                <tr>
                    <td><code>XPopup.getBoxCtrl()</code></td>
                    <td>Получить контроллер бокса</td>
                </tr>
                <tr>
                    <td><code>XPopup.getWindowCtrl()</code></td>
                    <td>Получить контроллер окна</td>
                </tr>
                <tr>
                    <td><code>XPopup.getUtils()</code></td>
                    <td>Получить утилиты</td>
                </tr>
                <tr>
                    <td><code>XPopup.escapeHtml(html)</code></td>
                    <td>Экранировать HTML-спецсимволы</td>
                </tr>
                <tr>
                    <td><code>XPopup.t(key, params, winData)</code></td>
                    <td>Получить локализованную строку</td>
                </tr>
                <tr>
                    <td><code>XPopup.registerPlugin(name, plugin)</code></td>
                    <td>Зарегистрировать плагин (<code>content_type.&lt;тип&gt;</code>, <code>custom.&lt;имя&gt;</code> и др.)</td>
                </tr>
                <tr>
                    <td><code>XPopup.pluginGet(name)</code></td>
                    <td>Получить плагин по имени или <code>null</code></td>
                </tr>
                <tr>
                    <td><code>XPopup.pluginGetContentTypePlugin(contentType)</code></td>
                    <td>Получить плагин типа контента (<code>content_type.&lt;тип&gt;</code>)</td>
                </tr>
                <tr>
                    <td><code>XPopup.pluginInvoke(pluginName, funcName, ...args)</code></td>
                    <td>Вызвать метод плагина с аргументами; <code>null</code> если плагин/метод не найдены</td>
                </tr>
                <tr>
                    <td><code>XPopup.pluginInvokeAll(hookName, data, context?)</code></td>
                    <td>Вызвать хук у всех плагинов (сначала у плагина текущего типа контента).
                        Обработчик получает <code>ctx = { hook, data, options, boxId, winData, elements }</code>;
                        <code>context</code> позволяет явно передать <code>boxId</code>, <code>winData</code>,
                        <code>type</code> и <code>elements</code> для целевого/фонового окна
                        (для <code>window_settings_alter</code> в <code>ctx.options</code> лежат
                        изменяемые опции нового окна)</td>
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

    <p class="text-muted">
        Поля объекта <code>winData</code>: <code>id</code>, <code>parentId</code>,
        <code>boxId</code>, <code>opts</code> (итоговые опции окна), <code>triggerEl</code>,
        <code>passedOptions</code>, <code>contentOptions</code>, <code>ajaxResponseOptions</code>,
        <code>overrideOptions</code> (изменения из <code>update()</code>).
        Список событий и их данных — в разделе <a href="<?= pageUrl('examples/events') ?>">События</a>.
    </p>

    <!-- Скрытый контент для примеров -->
    <div id="api-content-basic" style="display:none;">
        <div style="padding:10px;">
            <p>Этот попап открыт через <code>XPopup.open()</code> с явным
                <code>id: 'api-demo-open'</code>.</p>
            <p class="mb-0">ID окна доступен из возвращаемого значения <code>open()</code>,
                а также через <code>XPopup.getCurrentWindow().id</code>.</p>
        </div>
    </div>

    <div id="api-content-update-live" style="display:none;">
        <div style="padding:10px;">
            <p>Измените значение поля, затем нажимайте кнопки обновления опций —
                введённый текст сохранится, потому что контент окна не перерисовывается.</p>
            <div class="form-group">
                <label for="api-live-input"><strong>Поле ввода:</strong></label>
                <input id="api-live-input" class="form-control" value="Введите что-нибудь...">
            </div>
            <div>
                <button type="button" class="btn btn-xs btn-primary js-api-live-caption">Сменить заголовок</button>
                <button type="button" class="btn btn-xs btn-primary js-api-live-skin">Сменить скин</button>
                <button type="button" class="btn btn-xs btn-primary js-api-live-size">Ширина 640 / 560</button>
                <button type="button" class="btn btn-xs btn-primary js-api-live-footer">Добавить подвал</button>
                <button type="button" class="btn btn-xs btn-secondary js-api-live-reset">Сбросить опции</button>
            </div>
        </div>
    </div>

    <div id="api-content-update-content-1" style="display:none;">
        <div style="padding:10px;">
            <p>Это исходный inline-блок <code>#api-content-update-content-1</code>.</p>
            <div>
                <button type="button" class="btn btn-xs btn-primary js-api-content-inline">Заменить на inline #2</button>
                <button type="button" class="btn btn-xs btn-primary js-api-content-html">Заменить на HTML из JS</button>
            </div>
        </div>
    </div>

    <div id="api-content-update-content-2" style="display:none;">
        <div style="padding:10px;">
            <p>Это второй inline-блок <code>#api-content-update-content-2</code>.</p>
            <p>Старый блок возвращён на исходное место в документе, а этот вставлен в попап.</p>
            <button type="button" class="btn btn-xs btn-primary js-api-content-reset">Вернуть первый блок</button>
        </div>
    </div>

    <div id="api-content-parent" style="display:none;">
        <div style="padding:10px;">
            <p>Родительское окно открыто с <code>id: 'api-parent-window'</code>.</p>
            <p class="mb-0">Сейчас поверх него откроется дочернее окно. Родитель останется
                в стеке как фоновое окно.</p>
        </div>
    </div>

    <div id="api-content-parent-updated" style="display:none;">
        <div style="padding:10px;">
            <p><strong>Контент родителя обновлён, пока он был в фоне.</strong></p>
            <p class="mb-0">Изменения сохраняются в данных окна и применяются при возврате к нему.</p>
        </div>
    </div>

    <div id="api-content-child" style="display:none;">
        <div style="padding:10px;">
            <p>Дочернее окно открыто поверх родителя. Родитель — фоновое окно.</p>
            <p>Нажмите кнопку, чтобы обновить родителя по его <code>id</code>,
                не переключая текущее окно:</p>
            <div>
                <button type="button" class="btn btn-xs btn-primary js-api-child-update-parent">Обновить родителя по id</button>
                <button type="button" class="btn btn-xs btn-primary js-api-child-back">XPopup.back()</button>
            </div>
            <div class="alert alert-success mt-2 js-api-child-status" style="display:none;"></div>
        </div>
    </div>

    <div id="api-content-ajax-launcher" style="display:none;">
        <div style="padding:10px;">
            <p>Это inline-контент. Нажмите кнопку — окно заменит тип контента на
                <code>ajax</code> и загрузит внешний файл через <code>update()</code>.</p>
            <div>
                <button type="button" class="btn btn-xs btn-primary js-api-load-ajax-1">Загрузить data/ajax-content-1.php</button>
                <button type="button" class="btn btn-xs btn-primary js-api-load-ajax-3">Загрузить data/ajax-content-3.php</button>
            </div>
        </div>
    </div>

    <div id="api-content-inspect" style="display:none;">
        <div style="padding:10px;">
            <p>Нажмите кнопку — код прочитает данные окон через публичные методы API.</p>
            <div>
                <button type="button" class="btn btn-xs btn-primary js-api-inspect-refresh">Показать данные окон</button>
                <button type="button" class="btn btn-xs btn-primary js-api-inspect-child">Открыть дочернее окно</button>
            </div>
            <pre class="js-api-inspect-output" style="margin-top:10px; white-space:pre-wrap;"></pre>
        </div>
    </div>

    <div id="api-content-inspect-child" style="display:none;">
        <div style="padding:10px;">
            <p>Дочернее окно. Теперь в стеке два окна — нажмите кнопку и посмотрите список.</p>
            <div>
                <button type="button" class="btn btn-xs btn-primary js-api-inspect-refresh">Показать данные окон</button>
                <button type="button" class="btn btn-xs btn-primary js-api-inspect-back">Назад</button>
            </div>
            <pre class="js-api-inspect-output" style="margin-top:10px; white-space:pre-wrap;"></pre>
        </div>
    </div>

    <div id="api-content-events-1" style="display:none;">
        <div style="padding:10px;">
            <p>Обновляйте заголовок или заменяйте контент и смотрите, какие события
                генерирует <code>update()</code>.</p>
            <div>
                <button type="button" class="btn btn-xs btn-primary js-api-events-options">Обновить только заголовок</button>
                <button type="button" class="btn btn-xs btn-primary js-api-events-content">Заменить контент</button>
            </div>
            <pre class="api-events-sink" style="margin-top:10px; max-height:220px; overflow:auto; white-space:pre-wrap;"></pre>
        </div>
    </div>

    <div id="api-content-events-2" style="display:none;">
        <div style="padding:10px;">
            <p>Контент заменён через <code>update({ content: '#api-content-events-2' })</code>.</p>
            <div>
                <button type="button" class="btn btn-xs btn-primary js-api-events-options">Обновить только заголовок</button>
                <button type="button" class="btn btn-xs btn-primary js-api-events-reset">Вернуть первый контент</button>
            </div>
            <pre class="api-events-sink" style="margin-top:10px; max-height:220px; overflow:auto; white-space:pre-wrap;"></pre>
        </div>
    </div>

    <div id="api-content-close" style="display:none;">
        <div style="padding:10px;">
            <p>Этот попап закроется автоматически через 2 секунды.</p>
            <p class="mb-0">Используется <code>XPopup.close('win')</code> в <code>setTimeout</code>.</p>
        </div>
    </div>

    <div id="api-content-back-parent" style="display:none;">
        <div style="padding:10px;">
            <p>Родительское окно открыто с <code>id: 'api-back-parent'</code>.</p>
            <p class="mb-0">Нажмите кнопку, чтобы открыть дочернее окно с кнопкой «Назад».</p>
            <button type="button" class="btn btn-xs btn-primary js-api-open-back-child" style="margin-top:10px;">Открыть дочернее окно</button>
        </div>
    </div>

    <div id="api-content-back-child" style="display:none;">
        <div style="padding:10px;">
            <p>Дочернее окно. Кнопка «Назад» в шапке вернёт к родительскому окну.</p>
            <button type="button" class="btn btn-xs btn-primary js-api-back-programmatic">XPopup.back()</button>
        </div>
    </div>

    <div id="api-content-isopen" style="display:none;">
        <div style="padding:10px;">
            <p class="mb-0">Попап для демонстрации <code>isOpen()</code>.</p>
        </div>
    </div>

    <div id="api-content-settings" style="display:none;">
        <div style="padding:10px;">
            <p>Этот попап открыт после <code>XPopup.setGlobalSettings()</code>:</p>
            <ul class="mb-0">
                <li><code>skin: 'vk'</code></li>
                <li><code>headerCaption: 'Глобальный заголовок'</code></li>
            </ul>
        </div>
    </div>

    <div id="api-content-jquery" style="display:none;">
        <div style="padding:10px;">
            <p class="mb-0">Этот попап открыт через jQuery плагин <code>$.fn.xpopup()</code>.</p>
        </div>
    </div>

    <div id="api-content-full" style="display:none;">
        <div style="padding:10px;">
            <p class="mb-0">Окно открыто с id <code>api-full-window</code>. Через мгновение
                его заголовок и контент будут обновлены через <code>update()</code>.</p>
        </div>
    </div>

</div>
<script src="assets/js/pages/api.js"></script>

<?php
$pageBody = ob_get_clean();
