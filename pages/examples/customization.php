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
                    <strong>Попробуйте:</strong> откройте попап и прокрутите контент вниз — шапка останется на месте.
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
                            headerSubcaption: 'Прокрутите вниз',
                            headerSticked: true,
                            height: 300,
                            content: '#custom-content-3'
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
    headerSticked: true,
    height: 300,
    content: '#custom-content-3'
});
                    `);
                    printCodeSnippet('html', 'data-атрибут', `
<a data-xpopup-type="inline"
   data-xpopup-header-caption="Залипающая шапка"
   data-xpopup-header-sticked="true"
   href="#my-content">Открыть</a>
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 4: responsive — адаптивный режим -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">responsive — адаптивный режим <a class="anchor-link" href="#example-4">#</a></h3>
                <p class="card-text">
                    Опция <code>responsive: true</code> включает адаптивный режим для смартфонов
                    (ширина экрана &lt; 480px). В этом режиме окно занимает всю высоту экрана,
                    убираются скругления, контент подстраивается под доступное пространство.
                </p>
                <p class="card-text">
                    <strong>Попробуйте:</strong> откройте в инструментах разработчика режим эмуляции смартфона.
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
                            headerSubcaption: 'Работает на экранах < 480px',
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
    responsive: true,      // включить адаптивность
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
                    <td><code>false</code></td>
                    <td>Адаптивный режим для экранов &lt; 480px</td>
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

    <div id="custom-content-4" style="display:none;">
        <div style="padding:10px;">
            <p>Этот попап использует адаптивный режим.</p>
            <p>На экранах шире 480px он отображается как обычное окно.</p>
            <p>На узких экранах (&lt; 480px) окно занимает всю высоту.</p>
        </div>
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
