<?php
$pageTitle = "XPopup / Примеры / .b-xpopup-data-container";

ob_start();
?>
<div>
    <h1>.b-xpopup-data-container — настройки попапа из контента</h1>
    <p class="lead">
        <code>.b-xpopup-data-container</code> — это специальный CSS-класс, который позволяет
        содержимому попапа управлять его настройками. Data-атрибуты этого элемента автоматически
        применяются как опции попапа при загрузке контента.
    </p>

    <!-- ============================================================ -->
    <h2>Как это работает</h2>
    <!-- ============================================================ -->
    <p>
        При загрузке контента (AJAX, inline) XPopup ищет внутри него элемент с классом
        <code>b-xpopup-data-container</code>. Все <code>data-xpopup-*</code> атрибуты
        этого элемента преобразуются в опции попапа и применяются к текущему окну.
    </p>
    <p>
        <strong>Приоритет опций (от низшего к высшему):</strong>
    </p>
    <ol>
        <li>Глобальные настройки (<code>XPopup.defaults</code>)</li>
        <li>Настройки плагина типа контента</li>
        <li>Автоопределённые настройки</li>
        <li>Опции, переданные в <code>XPopup.open()</code></li>
        <li><strong>Data-атрибуты триггера</strong></li>
        <li><strong>AJAX-ответ (JSON)</strong></li>
        <li><strong><code>.b-xpopup-data-container</code> в контенте</strong> ← наивысший приоритет</li>
    </ol>

    <div class="alert alert-info">
        <strong>Важно:</strong> <code>.b-xpopup-data-container</code> имеет наивысший приоритет!
        Это позволяет серверу полностью контролировать отображение попапа.
    </div>
    <p>
        Примеры открытия окон и вложенных действий только через HTML и
        <code>data-xpopup-*</code> (без JavaScript) собраны на отдельной странице
        <a href="<?= pageUrl('examples/data-attributes') ?>">«XPopup без JavaScript:
        data-атрибуты»</a>.
    </p>

    <!-- ============================================================ -->
    <h2>Базовый синтаксис</h2>
    <!-- ============================================================ -->
    <script>
        printCodeSnippet('html', 'Базовый шаблон', `
<div class="b-xpopup-data-container"
     data-xpopup-skin="default"
     data-xpopup-width="600"
     data-xpopup-header-caption="Заголовок из контента"
     data-xpopup-modal="true">
  <!-- Содержимое попапа -->
</div>
            `);
    </script>

    <!-- ============================================================ -->
    <h2>Живые примеры</h2>
    <!-- ============================================================ -->

    <div class="cards">

        <!-- Пример 1: скин и заголовок из контента -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Скин и заголовок из контента <a class="anchor-link" href="#example-1">#</a></h3>
                <p class="card-text">
                    Контент содержит <code>.b-xpopup-data-container</code> с настройками
                    <code>data-xpopup-skin="vk"</code> и <code>data-xpopup-header-caption</code>.
                    При загрузке скин изменится на VK, а заголовок возьмётся из контента.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-dc-1">Загрузить через AJAX</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-dc-1").click(function() {
                        XPopup.open({
                            type: 'ajax',
                            content: 'data/ajax-content-2.php' // содержит .b-xpopup-data-container
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('html', 'data/ajax-content-2.php (фрагмент)', `
<div class="b-xpopup-data-container"
  data-xpopup-skin="vk"
  data-xpopup-header-caption="AJAX-контент №2"
  data-xpopup-header-subcaption="Заголовок из контента"
  data-xpopup-width="600">
  <h2>Гладиатор</h2>
  <p>...</p>
</div>
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 2: модальное окно из inline-контента -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Модальное окно из inline-контента <a class="anchor-link" href="#example-2">#</a></h3>
                <p class="card-text">
                    Inline-контент задаёт <code>data-xpopup-modal="true"</code> —
                    окно становится модальным. Также заданы размеры и подвал с кнопками.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-dc-2">Открыть inline</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-dc-2").click(function() {
                        XPopup.open({
                            type: 'inline',
                            content: '#dc-content-2'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('html', 'Inline-контент с data-container', `
<div id="dc-content-2" style="display:none;">
    <div class="b-xpopup-data-container"
         data-xpopup-skin="strong"
         data-xpopup-header-caption="Модальное окно"
         data-xpopup-modal="true"
         data-xpopup-width="450"
         data-xpopup-footer-actions='[{"xtype":"close","text":"Понятно","classes":"btn btn-primary","position":"center"}]'>
        <p>Это модальное окно. Все настройки заданы в контенте.</p>
        <p>Его нельзя закрыть кликом на фон или Escape.</p>
    </div>
</div>
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 3: headerActions из контента -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Действия в шапке из контента <a class="anchor-link" href="#example-3">#</a></h3>
                <p class="card-text">
                    Контент задаёт <code>data-xpopup-header-actions</code> с JSON-массивом действий.
                    Также используется <code>data-xpopup-header-icon-class</code> для иконки.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-dc-3">Открыть с действиями</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-dc-3").click(function() {
                        XPopup.open({
                            type: 'inline',
                            content: '#dc-content-3'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('html', 'Контент с headerActions', `
<div id="dc-content-3" style="display:none;">
    <div class="b-xpopup-data-container"
         data-xpopup-header-caption="Действия из контента"
         data-xpopup-header-icon-class="b-xpopup-ico b-xpopup-ico_settings"
         data-xpopup-header-actions='[{"url":"https://ru.wikipedia.org","title":"Wikipedia","iconClass":"b-xpopup-ico b-xpopup-ico_question"},{"type":"separator"},{"url":"https://google.com","title":"Google"}]'>
        <p>Меню действий в шапке задано через data-атрибут контента.</p>
        <p>Нажмите на три точки в шапке, чтобы увидеть меню.</p>
    </div>
</div>
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 4: анимации из контента -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Анимации из контента <a class="anchor-link" href="#example-4">#</a></h3>
                <p class="card-text">
                    Контент задаёт параметры анимации появления и исчезновения.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-dc-4">Открыть с анимацией</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-dc-4").click(function() {
                        XPopup.open({
                            type: 'inline',
                            content: '#dc-content-4'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('html', 'Контент с анимациями', `
<div id="dc-content-4" style="display:none;">
    <div class="b-xpopup-data-container"
         data-xpopup-header-caption="Анимированное окно"
         data-xpopup-box-animation="true"
         data-xpopup-box-animation-open="slide-down"
         data-xpopup-box-animation-close="fade-out"
         data-xpopup-bg-animation="true">
        <p>Это окно появляется с анимацией slide-down.</p>
        <p>Закройте его — увидите fade-out.</p>
    </div>
</div>
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 5: переопределение настроек триггера -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Переопределение настроек триггера <a class="anchor-link" href="#example-5">#</a></h3>
                <p class="card-text">
                    Триггер задаёт скин <code>vk</code>, но контент переопределяет его на <code>strong</code>.
                    Так как <code>.b-xpopup-data-container</code> имеет высший приоритет,
                    результирующий скин будет <code>strong</code>.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-dc-5" data-xpopup-skin="vk" data-xpopup-header-caption="Триггер: VK">Открыть (триггер: VK)</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-dc-5").click(function() {
                        XPopup.open({
                            type: 'inline',
                            content: '#dc-content-5'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('html', 'Триггер с data-атрибутами', `
<button class="btn btn-primary"
        data-xpopup-skin="vk"
        data-xpopup-header-caption="Триггер: VK">
    Открыть
</button>
                    `);
                    printCodeSnippet('html', 'Контент переопределяет скин', `
<div id="dc-content-5" style="display:none;">
    <div class="b-xpopup-data-container"
         data-xpopup-skin="strong"
         data-xpopup-header-caption="Контент: Strong">
        <p>Триггер хотел VK, но контент установил Strong.</p>
        <p><code>.b-xpopup-data-container</code> имеет высший приоритет.</p>
    </div>
</div>
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 6: футер из контента -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Футер из контента <a class="anchor-link" href="#example-6">#</a></h3>
                <p class="card-text">
                    Контент задаёт футер с кнопками, сгруппированными по позициям.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-dc-6">Открыть с футером</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-dc-6").click(function() {
                        XPopup.open({
                            type: 'inline',
                            content: '#dc-content-6'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('html', 'Контент с footerActions', `
<div id="dc-content-6" style="display:none;">
    <div class="b-xpopup-data-container"
         data-xpopup-header-caption="Футер из контента"
         data-xpopup-footer-actions='[{"href":"https://example.com","text":"Узнать больше","classes":"btn btn-outline-primary","position":"left"},{"xtype":"close","text":"Закрыть","classes":"btn btn-secondary","position":"right"}]'>
        <p>Футер с кнопками задан через data-атрибут контента.</p>
        <p>Обратите внимание на группировку кнопок по позициям.</p>
    </div>
</div>
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 7: все настройки сразу -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Все настройки сразу <a class="anchor-link" href="#example-7">#</a></h3>
                <p class="card-text">
                    Пример контента, который задаёт максимальное количество настроек:
                    скин, размеры, модальность, анимации, шапку, подвал, действия.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-dc-7">Открыть полный пример</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-dc-7").click(function() {
                        XPopup.open({
                            type: 'inline',
                            content: '#dc-content-7'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('html', 'Полный пример data-container', `
<div id="dc-content-7" style="display:none;">
    <div class="b-xpopup-data-container"
         data-xpopup-skin="default-white"
         data-xpopup-skin-mod="header-bold"
         data-xpopup-header-caption="Полная настройка"
         data-xpopup-header-subcaption="Все опции из контента"
         data-xpopup-header-icon-class="⭐"
         data-xpopup-header-actions='[{"url":"#","title":"Действие","iconClass":"b-xpopup-ico b-xpopup-ico_question"}]'
         data-xpopup-modal="false"
         data-xpopup-close-btn-type="inside"
         data-xpopup-width="550"
         data-xpopup-box-animation="true"
         data-xpopup-box-animation-open="zoom-in"
         data-xpopup-box-animation-close="zoom-out"
         data-xpopup-footer-actions='[{"xtype":"close","text":"OK","classes":"btn btn-success","position":"center"}]'>
        <p><strong>Все настройки этого попапа заданы в контенте.</strong></p>
        <p>Сервер может полностью контролировать внешний вид и поведение попапа через <code>.b-xpopup-data-container</code>.</p>
    </div>
</div>
                    `);
                </script>
            </div>
        </div>

    </div><!-- /.cards -->

    <!-- ============================================================ -->
    <h2>Доступные data-атрибуты</h2>
    <!-- ============================================================ -->
    <p>
        Любая опция XPopup может быть передана через <code>data-xpopup-*</code> атрибут.
        Название опции преобразуется из camelCase в kebab-case с префиксом <code>data-xpopup-</code>.
    </p>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Опция (camelCase)</th>
                    <th>data-атрибут</th>
                    <th>Пример значения</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>skin</code></td>
                    <td><code>data-xpopup-skin</code></td>
                    <td><code>"vk"</code></td>
                </tr>
                <tr>
                    <td><code>skinMod</code></td>
                    <td><code>data-xpopup-skin-mod</code></td>
                    <td><code>"no-border.header-center"</code></td>
                </tr>
                <tr>
                    <td><code>headerCaption</code></td>
                    <td><code>data-xpopup-header-caption</code></td>
                    <td><code>"Заголовок"</code></td>
                </tr>
                <tr>
                    <td><code>headerSubcaption</code></td>
                    <td><code>data-xpopup-header-subcaption</code></td>
                    <td><code>"Подзаголовок"</code></td>
                </tr>
                <tr>
                    <td><code>headerHide</code></td>
                    <td><code>data-xpopup-header-hide</code></td>
                    <td><code>"true"</code></td>
                </tr>
                <tr>
                    <td><code>headerSticked</code></td>
                    <td><code>data-xpopup-header-sticked</code></td>
                    <td><code>"true"</code></td>
                </tr>
                <tr>
                    <td><code>headerIconClass</code></td>
                    <td><code>data-xpopup-header-icon-class</code></td>
                    <td><code>"b-xpopup-ico b-xpopup-ico_settings"</code></td>
                </tr>
                <tr>
                    <td><code>headerActions</code></td>
                    <td><code>data-xpopup-header-actions</code></td>
                    <td><code>'[{"url":"...","title":"..."}]'</code></td>
                </tr>
                <tr>
                    <td><code>modal</code></td>
                    <td><code>data-xpopup-modal</code></td>
                    <td><code>"true"</code></td>
                </tr>
                <tr>
                    <td><code>closeBtnType</code></td>
                    <td><code>data-xpopup-close-btn-type</code></td>
                    <td><code>"inside"</code></td>
                </tr>
                <tr>
                    <td><code>width</code></td>
                    <td><code>data-xpopup-width</code></td>
                    <td><code>"600"</code></td>
                </tr>
                <tr>
                    <td><code>height</code></td>
                    <td><code>data-xpopup-height</code></td>
                    <td><code>"400"</code></td>
                </tr>
                <tr>
                    <td><code>sizeMode</code></td>
                    <td><code>data-xpopup-size-mode</code></td>
                    <td><code>"screen"</code></td>
                </tr>
                <tr>
                    <td><code>boxAnimation</code></td>
                    <td><code>data-xpopup-box-animation</code></td>
                    <td><code>"true"</code></td>
                </tr>
                <tr>
                    <td><code>boxAnimationOpen</code></td>
                    <td><code>data-xpopup-box-animation-open</code></td>
                    <td><code>"slide-down"</code></td>
                </tr>
                <tr>
                    <td><code>boxAnimationClose</code></td>
                    <td><code>data-xpopup-box-animation-close</code></td>
                    <td><code>"fade-out"</code></td>
                </tr>
                <tr>
                    <td><code>resizeAnimation</code></td>
                    <td><code>data-xpopup-resize-animation</code></td>
                    <td><code>"true"</code></td>
                </tr>
                <tr>
                    <td><code>bgAnimation</code></td>
                    <td><code>data-xpopup-bg-animation</code></td>
                    <td><code>"true"</code></td>
                </tr>
                <tr>
                    <td><code>footerActions</code></td>
                    <td><code>data-xpopup-footer-actions</code></td>
                    <td><code>'[{"xtype":"close",...}]'</code></td>
                </tr>
                <tr>
                    <td><code>changeUrl</code></td>
                    <td><code>data-xpopup-change-url</code></td>
                    <td><code>"true"</code></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- ============================================================ -->
    <!-- Скрытый контент для примеров -->
    <!-- ============================================================ -->

    <div id="dc-content-2" style="display:none;">
        <div class="b-xpopup-data-container"
            data-xpopup-skin="strong"
            data-xpopup-header-caption="Модальное окно"
            data-xpopup-modal="true"
            data-xpopup-width="450"
            data-xpopup-footer-actions='[{"xtype":"close","text":"Понятно","classes":"btn btn-primary","position":"center"}]'>
            <div style="padding:10px;">
                <p>Это модальное окно. Все настройки заданы в контенте.</p>
                <p>Его нельзя закрыть кликом на фон или Escape.</p>
            </div>
        </div>
    </div>

    <div id="dc-content-3" style="display:none;">
        <div class="b-xpopup-data-container"
            data-xpopup-header-caption="Действия из контента"
            data-xpopup-header-icon-class="b-xpopup-ico b-xpopup-ico_settings"
            data-xpopup-header-actions='[{"url":"https://ru.wikipedia.org","title":"Wikipedia","iconClass":"b-xpopup-ico b-xpopup-ico_question"},{"type":"separator"},{"url":"https://google.com","title":"Google"}]'>
            <div style="padding:10px;">
                <p>Меню действий в шапке задано через data-атрибут контента.</p>
                <p>Нажмите на три точки в шапке, чтобы увидеть меню.</p>
            </div>
        </div>
    </div>

    <div id="dc-content-4" style="display:none;">
        <div class="b-xpopup-data-container"
            data-xpopup-header-caption="Анимированное окно"
            data-xpopup-box-animation="true"
            data-xpopup-box-animation-open="slide-down"
            data-xpopup-box-animation-close="fade-out"
            data-xpopup-bg-animation="true">
            <div style="padding:10px;">
                <p>Это окно появляется с анимацией slide-down.</p>
                <p>Закройте его — увидите fade-out.</p>
            </div>
        </div>
    </div>

    <div id="dc-content-5" style="display:none;">
        <div class="b-xpopup-data-container"
            data-xpopup-skin="strong"
            data-xpopup-header-caption="Контент: Strong">
            <div style="padding:10px;">
                <p>Триггер хотел VK, но контент установил Strong.</p>
                <p><code>.b-xpopup-data-container</code> имеет высший приоритет.</p>
            </div>
        </div>
    </div>

    <div id="dc-content-6" style="display:none;">
        <div class="b-xpopup-data-container"
            data-xpopup-header-caption="Футер из контента"
            data-xpopup-footer-actions='[{"href":"https://example.com","text":"Узнать больше","classes":"btn btn-outline-primary","position":"left"},{"xtype":"close","text":"Закрыть","classes":"btn btn-secondary","position":"right"}]'>
            <div style="padding:10px;">
                <p>Футер с кнопками задан через data-атрибут контента.</p>
                <p>Обратите внимание на группировку кнопок по позициям.</p>
            </div>
        </div>
    </div>

    <div id="dc-content-7" style="display:none;">
        <div class="b-xpopup-data-container"
            data-xpopup-skin="default-dark"
            data-xpopup-skin-mod="header-bold"
            data-xpopup-header-caption="Полная настройка"
            data-xpopup-header-subcaption="Все опции из контента"
            data-xpopup-header-icon="⭐"
            data-xpopup-header-actions='[{"url":"#","title":"Действие","iconClass":"b-xpopup-ico b-xpopup-ico_question"}]'
            data-xpopup-modal="false"
            data-xpopup-close-btn-type="inside"
            data-xpopup-width="550"
            data-xpopup-box-animation="true"
            data-xpopup-box-animation-open="zoom-in"
            data-xpopup-box-animation-close="zoom-out"
            data-xpopup-footer-actions='[{"xtype":"close","text":"OK","classes":"btn btn-success","position":"center"}]'>
            <div style="padding:10px;">
                <p><strong>Все настройки этого попапа заданы в контенте.</strong></p>
                <p>Сервер может полностью контролировать внешний вид и поведение попапа через <code>.b-xpopup-data-container</code>.</p>
            </div>
        </div>
    </div>

</div>
<?php
$pageBody = ob_get_clean();
