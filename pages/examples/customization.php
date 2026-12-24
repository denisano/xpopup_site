<?php
$pageTitle = "XPopup / Примеры / Кастомизация";

ob_start();
?>
<div>
    <h1>Кастомизация — продвинутые настройки</h1>
    <p class="lead">
        В этом разделе демонстрируются продвинутые возможности кастомизации XPopup:
        управление контейнером, прокруткой страницы, залипающей шапкой, адаптивным режимом
        и ограничением размеров.
    </p>

    <div class="cards">

        <!-- Пример 1: prependTo — выбор контейнера -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">prependTo — выбор контейнера <a class="anchor-link" href="#example-1">#</a></h3>
                <p class="card-text">
                    По умолчанию XPopup вставляет разметку в <code>&lt;body&gt;</code>.
                    Опция <code>prependTo</code> позволяет указать другой контейнер.
                    Это полезно, если у вас есть модальный режим на整个 странице или особые требования к z-index.
                </p>
                <div id="custom-container" style="position:relative; border:2px dashed #007bff; padding:20px; margin:10px 0; border-radius:5px;">
                    <p style="margin:0; color:#007bff;"><strong>↳ Контейнер для попапа</strong></p>
                </div>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-custom-1">Открыть в #custom-container</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-custom-1").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'В кастомном контейнере',
                            prependTo: '#custom-container',
                            width: 400,
                            content: '#custom-content-1'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'prependTo', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'В кастомном контейнере',
    prependTo: '#custom-container',  // CSS-селектор контейнера
    content: '#custom-content-1'
});
                    `);
                    printCodeSnippet('html', 'data-атрибут', `
<a data-xpopup-type="inline"
   data-xpopup-prepend-to="#my-container"
   href="#my-content">Открыть в #my-container</a>
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 2: bodyScrollable — прокрутка страницы -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">bodyScrollable — прокрутка страницы <a class="anchor-link" href="#example-2">#</a></h3>
                <p class="card-text">
                    По умолчанию при открытии попапа прокрутка страницы блокируется.
                    Опция <code>bodyScrollable: true</code> разрешает скроллить страницу
                    при открытом попапе. Полезно для небольших уведомлений.
                </p>
                <p class="card-text">
                    <strong>Попробуйте:</strong> откройте попап и попробуйте прокрутить страницу.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-custom-2a">С прокруткой (true)</button>
                    <button class="btn btn-xs btn-secondary b-xpopup-trigger-custom-2b">Без прокрутки (false)</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-custom-2a").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'bodyScrollable: true',
                            bodyScrollable: true,
                            content: '#custom-content-2'
                        }, this);
                    });
                    $(".b-xpopup-trigger-custom-2b").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'bodyScrollable: false',
                            bodyScrollable: false,
                            content: '#custom-content-2'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'bodyScrollable', `
// Разрешить прокрутку страницы
$.xpopup.open({
    type: 'inline',
    bodyScrollable: true,
    content: '#custom-content-2'
});

// Запретить прокрутку (по умолчанию)
$.xpopup.open({
    type: 'inline',
    bodyScrollable: false,
    content: '#custom-content-2'
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 3: headerSticked — залипающая шапка -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">headerSticked — залипающая шапка <a class="anchor-link" href="#example-3">#</a></h3>
                <p class="card-text">
                    Опция <code>headerSticked: true</code> заставляет шапку «прилипать» к верхней
                    границе окна при прокрутке контента. Полезно для длинных попапов с важным заголовком.
                    В обычном состоянии верхние скругления шапки соответствуют текущему скину,
                    а в прилипшем — убираются, чтобы шапка визуально сливалась с верхней границей окна.
                </p>
                <p class="card-text">
                    <strong>Попробуйте:</strong> откройте попап и прокрутите окно вниз — шапка останется на месте,
                    а её верхние скругления исчезнут.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-custom-3">Залипающая шапка</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-custom-3").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'Залипающая шапка',
                            headerSubcaption: 'Прокрутите окно вниз',
                            headerSticked: true,
                            width: 600,
                            content: '#custom-content-sticky-long'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'headerSticked', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Залипающая шапка',
    headerSubcaption: 'Прокрутите окно вниз',
    headerSticked: true,
    width: 600,
    content: '#custom-content-sticky-long'
});
                    `);
                    printCodeSnippet('html', 'data-атрибут', `
<a data-xpopup-open
   data-xpopup-type="inline"
   data-xpopup-header-caption="Залипающая шапка"
   data-xpopup-header-sticked="true"
   href="#my-content">Открыть</a>
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 3a: headerSticked + скин и футер -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Залипающая шапка + скин и футер <a class="anchor-link" href="#example-sticky-skin-footer">#</a></h3>
                <p class="card-text">
                    В скине <code>material3</code> у шапки заметные скругления (<code>16px</code>).
                    Пока окно не прокручено, они видны; при прилипании шапки к верху — исчезают.
                    Футер с кнопками остаётся внизу окна и доступен после прокрутки до конца.
                </p>
                <p class="card-text">
                    <strong>Попробуйте:</strong> прокрутите окно вниз и обратите внимание на скругления шапки
                    и на кнопки в футере.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-sticky-skin-footer">Скин material3 + футер</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-sticky-skin-footer").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            skin: 'material3',
                            headerCaption: 'Настройки уведомлений',
                            headerSubcaption: 'Шапка залипает, футер остаётся внизу',
                            headerSticked: true,
                            width: 600,
                            footerActions: [
                                {
                                    xtype: 'close',
                                    text: 'Отмена',
                                    classes: 'btn btn-secondary',
                                    position: 'right'
                                },
                                {
                                    xtype: 'close',
                                    text: 'Понятно',
                                    classes: 'btn btn-primary',
                                    position: 'right'
                                }
                            ],
                            content: '#custom-content-sticky-long'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'headerSticked + skin + footerActions', `
$.xpopup.open({
    type: 'inline',
    skin: 'material3',
    headerCaption: 'Настройки уведомлений',
    headerSubcaption: 'Шапка залипает, футер остаётся внизу',
    headerSticked: true,
    width: 600,
    footerActions: [
        { xtype: 'close', text: 'Отмена', classes: 'btn btn-secondary', position: 'right' },
        { xtype: 'close', text: 'Понятно', classes: 'btn btn-primary', position: 'right' }
    ],
    content: '#custom-content-sticky-long'
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 3b: headerSticked + меню действий в шапке -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Залипающая шапка + меню действий <a class="anchor-link" href="#example-sticky-actions">#</a></h3>
                <p class="card-text">
                    Меню действий в шапке (<code>headerActions</code>) остаётся доступным и в прилипшем
                    состоянии. У скина <code>vk</code> скругления равны <code>12px</code> — до прилипания
                    они видны, после — верхние углы становятся прямыми.
                </p>
                <p class="card-text">
                    <strong>Попробуйте:</strong> прокрутите окно вниз и откройте меню действий в шапке.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-sticky-actions">VK скин + действия</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-sticky-actions").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            skin: 'vk',
                            headerCaption: 'Список документов',
                            headerSubcaption: 'Действия доступны при прокрутке',
                            headerSticked: true,
                            width: 600,
                            headerActions: [{
                                    url: 'javascript:void(0);',
                                    title: 'Справка',
                                    iconClass: 'b-xpopup-ico b-xpopup-ico_question'
                                },
                                {
                                    type: 'separator'
                                },
                                {
                                    url: 'javascript:void(0);',
                                    title: 'Второе действие'
                                }
                            ],
                            content: '#custom-content-sticky-long'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'headerSticked + headerActions', `
$.xpopup.open({
    type: 'inline',
    skin: 'vk',
    headerCaption: 'Список документов',
    headerSubcaption: 'Действия доступны при прокрутке',
    headerSticked: true,
    width: 600,
    headerActions: [
        { url: 'javascript:void(0);', title: 'Справка', iconClass: 'b-xpopup-ico b-xpopup-ico_question' },
        { type: 'separator' },
        { url: 'javascript:void(0);', title: 'Второе действие' }
    ],
    content: '#custom-content-sticky-long'
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 3c: headerSticked через data-атрибуты -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Залипающая шапка через data-атрибуты <a class="anchor-link" href="#example-sticky-data">#</a></h3>
                <p class="card-text">
                    Опцию можно задать прямо в HTML: <code>data-xpopup-header-sticked="true"</code>.
                    Ссылка открывает длинное inline-окно со скином <code>ya</code>; шапка ведёт себя так же,
                    как при открытии через JavaScript.
                </p>
                <div>
                    <a class="btn btn-xs btn-primary"
                       href="#custom-content-sticky-long"
                       data-xpopup-open
                       data-xpopup-type="inline"
                       data-xpopup-skin="ya"
                       data-xpopup-width="600"
                       data-xpopup-header-caption="Инструкция"
                       data-xpopup-header-subcaption="Открыто через data-атрибуты"
                       data-xpopup-header-sticked="true">Открыть по data-атрибутам</a>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('html', 'data-атрибуты', `
<a href="#custom-content-sticky-long"
   data-xpopup-open
   data-xpopup-type="inline"
   data-xpopup-skin="ya"
   data-xpopup-width="600"
   data-xpopup-header-caption="Инструкция"
   data-xpopup-header-subcaption="Открыто через data-атрибуты"
   data-xpopup-header-sticked="true">Открыть по data-атрибутам</a>
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 4: responsive — адаптивный режим -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">responsive — адаптивный режим <a class="anchor-link" href="#example-4">#</a></h3>
                <p class="card-text">
                    Опция <code>responsive: true</code> включает адаптивный режим на смартфонах:
                    при ширине экрана &lt; 480px и мобильном браузере (mobile UA, touch или coarse pointer —
                    например, в эмуляции устройства). Опция включена по умолчанию; укажите
                    <code>responsive: false</code>, чтобы её отключить. В этом режиме окно занимает
                    всю ширину и высоту экрана, убираются отступы и скругления, а контент
                    растягивается на доступную высоту за вычетом шапки и футера.
                    Компактные окна, которые не занимают всю высоту экрана
                    (например, при <code>responsive: false</code> или <code>sizeMode: 'strict'</code>)
                    и упираются в боковые края viewport, сохраняют минимальные
                    боковые отступы <code>8px</code> (<code>--xpopup__box_side_padding</code>)
                    на смартфонах, планшетах и в узких окнах браузера.
                </p>
                <p class="card-text">
                    <strong>Попробуйте:</strong> откройте в инструментах разработчика режим эмуляции смартфона
                    с шириной экрана меньше 480px. На обычном десктопе и в <code>sizeMode: 'strict'</code>
                    окно останется обычным.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-custom-4">Адаптивный режим</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-custom-4").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'Адаптивный режим',
                            headerSubcaption: 'Работает на смартфонах < 480px',
                            responsive: true,
                            content: '#custom-content-4'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'responsive', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Адаптивный режим',
    responsive: true,      // включить адаптивность (по умолчанию уже true)
    content: '#custom-content-4'
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 4a: responsive + headerSticked + скин -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Адаптивность + залипающая шапка <a class="anchor-link" href="#example-responsive-sticky">#</a></h3>
                <p class="card-text">
                    Длинное окно со скином <code>ios</code>, адаптивным режимом и залипающей шапкой.
                    На десктопе окно остаётся обычным, со скруглениями и отступами. На смартфоне
                    оно разворачивается на весь экран без скруглений, а шапка остаётся у верхнего края
                    при прокрутке длинного контента.
                </p>
                <p class="card-text">
                    <strong>Попробуйте:</strong> на смартфоне прокрутите окно вниз — шапка прилипнет к верху,
                    а окно останется прокручиваемым на всю доступную высоту.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-responsive-sticky">Длинный контент</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-responsive-sticky").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            skin: 'ios',
                            headerCaption: 'Инструкция',
                            headerSubcaption: 'Шапка залипает при прокрутке',
                            responsive: true,
                            headerSticked: true,
                            width: 600,
                            content: '#custom-content-sticky-long'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'responsive + headerSticked', `
$.xpopup.open({
    type: 'inline',
    skin: 'ios',
    headerCaption: 'Инструкция',
    headerSubcaption: 'Шапка залипает при прокрутке',
    responsive: true,
    headerSticked: true,
    width: 600,
    content: '#custom-content-sticky-long'
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 4b: responsive + форма + footerActions -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Адаптивная форма с футером <a class="anchor-link" href="#example-responsive-form">#</a></h3>
                <p class="card-text">
                    Форма обратной связи в скине <code>material3</code> с кнопками в футере.
                    На смартфоне окно занимает весь экран, контент растягивается на доступную высоту,
                    а кнопки футера остаются внизу экрана. На десктопе — обычное компактное окно.
                </p>
                <p class="card-text">
                    <strong>Попробуйте:</strong> откройте форму в эмуляции смартфона — поля не прижаты к кнопкам,
                    а футер аккуратно закреплён в нижней части экрана.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-responsive-form">Открыть форму</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-responsive-form").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            skin: 'material3',
                            headerCaption: 'Обратная связь',
                            headerSubcaption: 'Адаптивная форма',
                            responsive: true,
                            width: 460,
                            footerActions: [{
                                    xtype: 'close',
                                    text: 'Отмена',
                                    classes: 'btn btn-secondary',
                                    position: 'right'
                                },
                                {
                                    xtype: 'close',
                                    text: 'Отправить',
                                    classes: 'btn btn-primary',
                                    position: 'right'
                                }
                            ],
                            content: '#custom-content-responsive-form'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'responsive + форма + footerActions', `
$.xpopup.open({
    type: 'inline',
    skin: 'material3',
    headerCaption: 'Обратная связь',
    headerSubcaption: 'Адаптивная форма',
    responsive: true,
    width: 460,
    footerActions: [
        { xtype: 'close', text: 'Отмена', classes: 'btn btn-secondary', position: 'right' },
        { xtype: 'close', text: 'Отправить', classes: 'btn btn-primary', position: 'right' }
    ],
    content: '#custom-content-responsive-form'
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 4c: responsive + меню действий в шапке -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Адаптивное окно с меню действий <a class="anchor-link" href="#example-responsive-actions">#</a></h3>
                <p class="card-text">
                    Скин <code>vk</code> и меню действий в шапке в адаптивном режиме.
                    На смартфоне окно разворачивается на весь экран, шапка сохраняет синий фон,
                    а меню действий остаётся доступным и корректно позиционируется.
                </p>
                <p class="card-text">
                    <strong>Попробуйте:</strong> откройте меню действий в шапке на смартфоне.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-responsive-actions">Меню действий</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-responsive-actions").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            skin: 'vk',
                            headerCaption: 'Настройки',
                            headerSubcaption: 'Действия в шапке',
                            responsive: true,
                            headerActions: [{
                                    url: 'javascript:void(0);',
                                    title: 'Справка',
                                    iconClass: 'b-xpopup-ico b-xpopup-ico_question'
                                },
                                {
                                    type: 'separator'
                                },
                                {
                                    url: 'javascript:void(0);',
                                    title: 'Обновить'
                                }
                            ],
                            content: '#custom-content-4'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'responsive + headerActions', `
$.xpopup.open({
    type: 'inline',
    skin: 'vk',
    headerCaption: 'Настройки',
    headerSubcaption: 'Действия в шапке',
    responsive: true,
    headerActions: [
        { url: 'javascript:void(0);', title: 'Справка', iconClass: 'b-xpopup-ico b-xpopup-ico_question' },
        { type: 'separator' },
        { url: 'javascript:void(0);', title: 'Обновить' }
    ],
    content: '#custom-content-4'
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 5: maxSize — контроль максимального размера -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">maxSize — ограничение размера <a class="anchor-link" href="#example-5">#</a></h3>
                <p class="card-text">
                    Опция <code>maxSize: 'screen'</code> гарантирует, что окно никогда не будет
                    больше размеров экрана (viewport'а). Это предотвращает появление ненужных
                    отступов и двойного скролла.
                </p>
                <p class="card-text">
                    Автоматически включается, если заданы <code>maxHeight='100%'</code> и
                    <code>maxWidth='100%'</code>.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-custom-5a">maxSize: 'screen'</button>
                    <button class="btn btn-xs btn-secondary b-xpopup-trigger-custom-5b">Без ограничения</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-custom-5a").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'maxSize: screen',
                            maxSize: 'screen',
                            maxHeight: '100%',
                            maxWidth: '100%',
                            content: '#custom-content-5'
                        }, this);
                    });
                    $(".b-xpopup-trigger-custom-5b").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            headerCaption: 'Без maxSize',
                            content: '#custom-content-5'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'maxSize', `
// С ограничением размера
$.xpopup.open({
    type: 'inline',
    maxSize: 'screen',   // окно не больше экрана
    maxHeight: '100%',
    maxWidth: '100%',
    content: '#custom-content-5'
});

// Без ограничения (по умолчанию)
$.xpopup.open({
    type: 'inline',
    // maxSize не задан — окно может быть больше экрана
    content: '#custom-content-5'
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 6: Комбинация настроек -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Комбинация настроек <a class="anchor-link" href="#example-6">#</a></h3>
                <p class="card-text">
                    Все опции кастомизации можно комбинировать для создания оптимального UX.
                    Ниже пример с залипающей шапкой, адаптивным режимом и ограничением размера.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-custom-6">Все вместе</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-custom-6").click(function() {
                        $.xpopup.open({
                            type: 'inline',
                            skin: 'default',
                            headerCaption: 'Полная кастомизация',
                            headerSubcaption: 'sticked + responsive + maxSize',
                            headerSticked: true,
                            responsive: true,
                            maxSize: 'screen',
                            maxHeight: '90%',
                            height: 400,
                            content: '#custom-content-3'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Комбинация', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Полная кастомизация',
    headerSticked: true,     // залипающая шапка
    responsive: true,        // адаптивность на мобильных
    maxSize: 'screen',       // не больше экрана
    maxHeight: '90%',
    height: 400,
    content: '#custom-content-3'
});
                    `);
                </script>
            </div>
        </div>

    </div><!-- /.cards -->

    <!-- ============================================================ -->
    <h2>Сводная таблица опций кастомизации</h2>
    <!-- ============================================================ -->

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Опция</th>
                    <th>Тип</th>
                    <th>По умолчанию</th>
                    <th>Описание</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>prependTo</code></td>
                    <td>string</td>
                    <td><code>'body'</code></td>
                    <td>CSS-селектор контейнера для вставки попапа</td>
                </tr>
                <tr>
                    <td><code>bodyScrollable</code></td>
                    <td>boolean</td>
                    <td><code>false</code></td>
                    <td>Разрешить прокрутку страницы при открытом попапе</td>
                </tr>
                <tr>
                    <td><code>headerSticked</code></td>
                    <td>boolean</td>
                    <td><code>false</code></td>
                    <td>Залипающая шапка при прокрутке контента (скругления шапки сохраняются до прилипания и убираются в прилипшем состоянии)</td>
                </tr>
                <tr>
                    <td><code>responsive</code></td>
                    <td>boolean</td>
                    <td><code>true</code></td>
                    <td>Адаптивный режим для смартфонов (ширина &lt; 480px + мобильный браузер/эмуляция). По умолчанию включён</td>
                </tr>
                <tr>
                    <td><code>maxSize</code></td>
                    <td>string|null</td>
                    <td><code>null</code></td>
                    <td>Ограничение размера: <code>'screen'</code> или <code>null</code></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Скрытый контент для примеров -->
    <div id="custom-content-1" style="display:none;">
        <div style="padding:10px;">
            <p>Этот попап вставлен в кастомный контейнер <code>#custom-container</code>.</p>
            <p>Обратите внимание: затемнение фона ограничено этим контейнером.</p>
        </div>
    </div>

    <div id="custom-content-2" style="display:none;">
        <div style="padding:10px;">
            <p>Попробуйте прокрутить страницу при открытом попапе.</p>
            <p>При <code>bodyScrollable: true</code> прокрутка разрешена.</p>
        </div>
    </div>

    <div id="custom-content-3" style="display:none;">
        <div style="padding:10px;">
            <p><strong>Прокрутите контент вниз — шапка останется на месте.</strong></p>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
            <p>Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.</p>
            <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum.</p>
            <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia.</p>
            <p>Deserunt mollit anim id est laborum.</p>
        </div>
    </div>

    <!-- Длинный контент для примеров с залипающей шапкой -->
    <div id="custom-content-sticky-long" style="display:none;">
        <div style="padding:10px 10px 24px;">
            <h5 style="margin-top:0;">Введение</h5>
            <p><strong>Прокрутите окно вниз — шапка останется на месте, а её верхние скругления исчезнут только в прилипшем состоянии.</strong></p>
            <p>Пока окно находится в самом начале прокрутки, шапка выглядит как обычная часть окна: её верхние углы скруглены в соответствии с выбранным скином. Как только шапка доходит до верхней границы окна, она «прилипает» и верхние скругления убираются, чтобы не было визуального разрыва.</p>
            <p>Этот пример использует длинный inline-контент без фиксированной высоты: окно само становится выше экрана, а прокручивается весь бокс попапа.</p>

            <h5>Как это работает</h5>
            <p>При включённой опции <code>headerSticked: true</code> контейнер шапки получает класс <code>b-xpopup-stick-top</code> и позиционируется как <code>sticky</code> с учётом верхнего отступа бокса.</p>
            <p>При прокрутке обработчик отслеживает положение окна и добавляет класс <code>b-xpopup_has-sticked</code> на бокс. Этот класс убирает верхние скругления у контейнера, шапки и её обёртки.</p>
            <p>Когда вы прокручиваете окно обратно к началу, класс снимается, и скругления возвращаются к значениям текущего скина.</p>

            <h5>Когда это полезно</h5>
            <p>Залипающая шапка удобна для длинных инструкций, списков документов, форм с большим количеством полей и настроек, которые не помещаются на один экран.</p>
            <p>Пользователь всегда видит заголовок и может быстро закрыть окно или воспользоваться действиями из меню шапки, не прокручивая страницу наверх.</p>
            <p>При этом контент остаётся читаемым: шапка не перекрывает его навсегда, а занимает только свою высоту.</p>

            <h5>Советы по оформлению</h5>
            <p>Если у скина большие скругления, эффект исчезновения скруглений при прилипании особенно заметен. Попробуйте открыть этот же контент в скинах <code>ios</code>, <code>material3</code> или <code>vk</code>.</p>
            <p>Не задавайте слишком маленькую фиксированную высоту окна, если контента много: в этом случае часть содержимого может не поместиться. Лучше позволить окну расти естественно или задать высоту больше экрана.</p>
            <p>Для мобильных устройств комбинируйте <code>headerSticked: true</code> с <code>responsive: true</code> — шапка останется доступной, а окно займёт доступную высоту.</p>

            <h5>Доступность</h5>
            <p>Залипающая шапка не мешает управлению с клавиатуры: кнопка закрытия и действия в шапке остаются в DOM и доступны в любой момент прокрутки.</p>
            <p>Если в шапке есть меню действий, оно также остаётся кликабельным в прилипшем состоянии.</p>
            <p>При закрытии окна все временные классы и таймеры очищаются, поэтому повторное открытие снова начинается с обычного состояния шапки.</p>

            <h5>Проверка</h5>
            <p>Обратите внимание на верхние углы шапки в начале прокрутки: они должны быть скруглены так же, как у контейнера окна.</p>
            <p>После прокрутки вниз на несколько десятков пикселей верхние углы шапки и контейнера должны стать прямыми, а шапка — остаться у верхнего края экрана.</p>
            <p>Вернитесь в начало прокрутки — скругления должны восстановиться.</p>

            <h5>Заключение</h5>
            <p>Такой приём делает длинные попапы удобнее и визуально аккуратнее: шапка всегда под рукой, а переход в прилипшее состояние выглядит завершённым.</p>
            <p>Используйте этот пример как основу для собственных длинных окон и адаптируйте контент под свои задачи.</p>
            <p style="margin-bottom:0;">Конец документа.</p>
        </div>
    </div>

    <div id="custom-content-4" style="display:none;">
        <div style="padding:10px;">
            <p>Этот попап использует адаптивный режим.</p>
            <p>На смартфонах (ширина экрана &lt; 480px и мобильный браузер/эмуляция) окно занимает всю ширину и высоту экрана: отступы и скругления убираются, а контент растягивается на доступную высоту.</p>
            <p>На десктопе и в обычном окне без эмуляции смартфона попап остаётся компактным окном со скруглениями.</p>
        </div>
    </div>

    <div id="custom-content-responsive-form" style="display:none;">
        <form onsubmit="return false;">
            <div class="form-group">
                <label for="resp-form-name">Имя</label>
                <input type="text" class="form-control" id="resp-form-name" placeholder="Как к вам обращаться">
            </div>
            <div class="form-group">
                <label for="resp-form-email">Email</label>
                <input type="email" class="form-control" id="resp-form-email" placeholder="you@example.com">
            </div>
            <div class="form-group">
                <label for="resp-form-message">Сообщение</label>
                <textarea class="form-control" id="resp-form-message" rows="3" placeholder="Текст сообщения"></textarea>
            </div>
        </form>
    </div>

    <div id="custom-content-5" style="display:none;">
        <div style="padding:10px;">
            <p>Окно с ограничением размера.</p>
            <p>При <code>maxSize: 'screen'</code> окно никогда не будет больше экрана.</p>
        </div>
    </div>

</div>
<?php
$pageBody = ob_get_clean();
