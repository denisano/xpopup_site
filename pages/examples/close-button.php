<?php
$pageTitle = "XPopup / Примеры / Кнопка закрытия";

ob_start();
?>
<div>
    <h1>Кнопка закрытия — режимы позиционирования</h1>
    <p class="lead">
        XPopup предоставляет гибкую систему позиционирования кнопки закрытия.
        Четыре режима (<code>inside</code>, <code>outside</code>, <code>screen</code>, <code>none</code>)
        и автоматический выбор (<code>auto</code>) покрывают все сценарии использования.
    </p>

    <!-- ============================================================ -->
    <h2>Режимы кнопки закрытия</h2>
    <!-- ============================================================ -->

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Режим</th>
                    <th>Позиция</th>
                    <th>Когда использовать</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>inside</code></td>
                    <td>Внутри контейнера, в правом верхнем углу</td>
                    <td>Окна с шапкой (header)</td>
                </tr>
                <tr>
                    <td><code>outside</code></td>
                    <td>Рядом с верхним правым углом контейнера (адаптивно)</td>
                    <td>Маленькие окна без шапки (формы, подтверждения)</td>
                </tr>
                <tr>
                    <td><code>screen</code></td>
                    <td>Фиксированно в правом верхнем углу экрана</td>
                    <td>Полноэкранные окна, просмотр изображений</td>
                </tr>
                <tr>
                    <td><code>none</code></td>
                    <td>Скрыта</td>
                    <td>Модальные окна с собственными кнопками</td>
                </tr>
                <tr>
                    <td><code>auto</code></td>
                    <td>Автоматический выбор (по умолчанию)</td>
                    <td>Универсальный вариант</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="alert alert-info">
        <strong>Логика <code>auto</code>:</strong>
        <ul>
            <li>Есть header → <code>inside</code></li>
            <li>Нет header, но sizeMode='screen' или type='image' → <code>screen</code></li>
            <li>Нет header, маленькое окно → <code>outside</code></li>
        </ul>
    </div>

    <!-- ============================================================ -->
    <h2>Демонстрация режимов</h2>
    <!-- ============================================================ -->

    <div class="cards">

        <!-- Режим inside -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">inside — внутри контейнера <a class="anchor-link" href="#mode-inside">#</a></h3>
                <p class="card-text">
                    Кнопка находится в правом верхнем углу шапки. Стандартное поведение для окон с заголовком.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-close-inside">inside (с header)</button>
                    <button class="btn btn-xs btn-secondary b-xpopup-trigger-close-inside-noheader">inside (без header)</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-close-inside").click(function() {
                        XPopup.open({
                            type: 'inline',
                            headerCaption: 'Кнопка inside',
                            closeBtnType: 'inside',
                            content: '#close-content'
                        }, this);
                    });
                    $(".b-xpopup-trigger-close-inside-noheader").click(function() {
                        XPopup.open({
                            type: 'inline',
                            closeBtnType: 'inside',
                            content: '#close-content-noheader'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'inside', `
XPopup.open({
    type: 'inline',
    headerCaption: 'Кнопка inside',
    closeBtnType: 'inside',
    content: '#close-content'
});
                    `);
                </script>
            </div>
        </div>

        <!-- Режим outside -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">outside — адаптивная позиция <a class="anchor-link" href="#mode-outside">#</a></h3>
                <p class="card-text">
                    Кнопка позиционируется рядом с верхним правым углом контейнера.
                    <strong>Адаптивное поведение:</strong> если места сверху или справа недостаточно,
                    кнопка перемещается внутрь контейнера и меняет цвет.
                </p>
                <p class="card-text">
                    <strong>Попробуйте:</strong> откройте окно и измените размер браузера —
                    кнопка автоматически перестроится.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-close-outside">outside (маленькое окно)</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-close-outside").click(function() {
                        XPopup.open({
                            type: 'inline',
                            closeBtnType: 'outside',
                            width: 400,
                            content: '#close-content-outside'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'outside', `
XPopup.open({
    type: 'inline',
    closeBtnType: 'outside',
    width: 400,
    content: '#close-content-outside'
});
                    `);
                </script>
            </div>
        </div>

        <!-- Адаптивное поведение outside -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Адаптивное поведение outside <a class="anchor-link" href="#mode-outside-adaptive">#</a></h3>
                <p class="card-text">
                    Алгоритм адаптивного позиционирования outside-кнопки определяет
                    оптимальную позицию в зависимости от доступного пространства:
                </p>
                <ol>
                    <li><strong>Места хватает сверху и справа</strong> → кнопка снаружи (белая)</li>
                    <li><strong>Места нет справа</strong> → кнопка внутри по X, снаружи по Y</li>
                    <li><strong>Места нет сверху</strong> → кнопка снаружи по X, внутри по Y</li>
                    <li><strong>Места нет ни сверху, ни справа</strong> → кнопка внутри (цвет шапки)</li>
                </ol>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-close-outside-adaptive">Показать (width=90%)</button>
                </div>
                <div class="alert alert-info mt-2">
                    <strong>Попробуйте:</strong> откройте это окно на весь экран (width=90%)
                    и уменьшайте высоту браузера — кнопка переместится внутрь контейнера.
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-close-outside-adaptive").click(function() {
                        XPopup.open({
                            type: 'inline',
                            closeBtnType: 'outside',
                            width: '90%',
                            height: '80%',
                            content: '#close-content-adaptive'
                        }, this);
                    });
                });
            </script>
        </div>

        <!-- Режим screen -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">screen — фиксированная в углу экрана <a class="anchor-link" href="#mode-screen">#</a></h3>
                <p class="card-text">
                    Кнопка фиксирована в правом верхнем углу экрана. Идеально для полноэкранных
                    окон и просмотра изображений. Режим <code>sizeMode: 'screen'</code> заполняет
                    весь экран: без скруглений и без отступов сверху и снизу.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-close-screen">screen (sizeMode='screen')</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-close-screen").click(function() {
                        XPopup.open({
                            type: 'inline',
                            headerCaption: 'Кнопка screen',
                            closeBtnType: 'screen',
                            sizeMode: 'screen',
                            content: '#close-content-screen'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'screen', `
XPopup.open({
    type: 'inline',
    headerCaption: 'Полноэкранное окно',
    closeBtnType: 'screen',
    sizeMode: 'screen',
    content: '#close-content-screen'
});
                    `);
                </script>
            </div>
        </div>

        <!-- Режим screen для изображений -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">screen для изображений (auto) <a class="anchor-link" href="#mode-screen-image">#</a></h3>
                <p class="card-text">
                    Для изображений режим <code>screen</code> включается автоматически.
                    Кнопка отображается в углу экрана на полупрозрачном фоне.
                </p>
                <p>
                    <a class="b-xpopup-trigger-close-image" href="assets/images/example1/1.jpg" title="Изображение">
                        <img src="assets/images/example1/1_thumb.jpg" alt="image 1" />
                    </a>
                </p>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-close-image").xpopup();
                });
            </script>
        </div>

        <!-- Режим none -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">none — без кнопки закрытия <a class="anchor-link" href="#mode-none">#</a></h3>
                <p class="card-text">
                    Кнопка закрытия скрыта. Пользователь должен закрыть окно другим способом
                    (например, через кнопку в футере или по Escape).
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-close-none">none (без кнопки)</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-close-none").click(function() {
                        XPopup.open({
                            type: 'inline',
                            headerCaption: 'Без кнопки закрытия',
                            closeBtnType: 'none',
                            footerActions: [{
                                xtype: 'close',
                                text: 'Закрыть',
                                classes: 'btn btn-primary',
                                position: 'center'
                            }],
                            content: '#close-content-none'
                        }, this);
                    });
                });
            </script>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'none', `
XPopup.open({
    type: 'inline',
    headerCaption: 'Без кнопки закрытия',
    closeBtnType: 'none',
    footerActions: [
        { xtype: 'close', text: 'Закрыть', classes: 'btn btn-primary', position: 'center' }
    ],
    content: '#close-content-none'
});
                    `);
                </script>
            </div>
        </div>

    </div><!-- /.cards -->

    <!-- ============================================================ -->
    <h2>Сводная таблица режимов</h2>
    <!-- ============================================================ -->

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Режим</th>
                    <th>Позиция</th>
                    <th>Цвет</th>
                    <th>z-index</th>
                    <th>Адаптивность</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>inside</code></td>
                    <td>absolute, внутри контейнера</td>
                    <td>Цвет текста шапки</td>
                    <td>1046</td>
                    <td>Нет</td>
                </tr>
                <tr>
                    <td><code>outside</code></td>
                    <td>absolute, относительно $box</td>
                    <td>Белый / цвет шапки</td>
                    <td>1047</td>
                    <td>Да (4 сценария)</td>
                </tr>
                <tr>
                    <td><code>screen</code></td>
                    <td>fixed, в углу экрана</td>
                    <td>По цвету скина (белый у lite/image)</td>
                    <td>1051</td>
                    <td>Нет</td>
                </tr>
                <tr>
                    <td><code>none</code></td>
                    <td>—</td>
                    <td>—</td>
                    <td>—</td>
                    <td>—</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Скрытый контент для примеров -->
    <div id="close-content" style="display:none;">
        <div style="padding:10px;">
            <p>Кнопка закрытия находится <strong>внутри</strong> шапки, в правом верхнем углу.</p>
        </div>
    </div>

    <div id="close-content-noheader" style="display:none;">
        <div style="padding:10px;">
            <p>Окно без шапки. Кнопка закрытия находится <strong>внутри</strong> контейнера, в правом верхнем углу.</p>
        </div>
    </div>

    <div id="close-content-outside" style="display:none;">
        <div style="padding:10px;">
            <p>Кнопка закрытия находится <strong>снаружи</strong> контейнера, рядом с верхним правым углом.</p>
            <p>Уменьшите окно браузера — кнопка переместится внутрь.</p>
        </div>
    </div>

    <div id="close-content-adaptive" style="display:none;">
        <div style="padding:20px;">
            <p>Это окно занимает 90% ширины и 80% высоты экрана.</p>
            <p>Кнопка закрытия снаружи. Уменьшайте высоту браузера — когда места сверху не хватит, кнопка переместится внутрь контейнера и изменит цвет на цвет шапки.</p>
        </div>
    </div>

    <div id="close-content-screen" style="display:none;">
        <div style="padding:10px;">
            <p>Полноэкранное окно. Кнопка закрытия фиксирована в правом верхнем углу экрана.</p>
        </div>
    </div>

    <div id="close-content-none" style="display:none;">
        <div style="padding:10px;">
            <p>В этом окне нет кнопки закрытия. Используйте кнопку внизу.</p>
        </div>
    </div>

</div>
<?php
$pageBody = ob_get_clean();
