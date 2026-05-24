<?php
$pageTitle = "XPopup / Примеры / Индикаторы загрузки";

ob_start();
?>
<!-- Кастомный лоадер-сердечко -->
<style>
    .my-heart-loader {
        width: 50px;
        height: 50px;
        animation: heartbeat 1s ease infinite;
    }

    .my-heart-loader::before {
        content: '❤️';
        font-size: 40px;
        line-height: 1;
    }

    @keyframes heartbeat {

        0%,
        100% {
            transform: translate(-50%, -50%) scale(1);
        }

        25% {
            transform: translate(-50%, -50%) scale(1.3);
        }

        50% {
            transform: translate(-50%, -50%) scale(1);
        }
    }

    /* Стили для placeholder-заглушки (skeleton screen) */
    .skeleton-dialog {
        padding: 20px;
    }

    .skeleton-header {
        height: 24px;
        width: 60%;
        background: #e0e0e0;
        border-radius: 4px;
        margin-bottom: 20px;
        animation: skeleton-pulse 1.5s ease-in-out infinite;
    }

    .skeleton-line {
        height: 14px;
        background: #e0e0e0;
        border-radius: 4px;
        margin-bottom: 10px;
        animation: skeleton-pulse 1.5s ease-in-out infinite;
    }

    .skeleton-line:last-child {
        width: 40%;
    }

    @keyframes skeleton-pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.4;
        }
    }
</style>
<div class="container">
    <?php print buildContentHeader(); ?>
    <?php print buildContentBreadcrumb(); ?>

    <h1>Индикаторы загрузки (Loading)</h1>
    <p class="lead">
        XPopup предоставляет несколько встроенных типов индикаторов загрузки и позволяет
        использовать кастомные CSS-анимации. Также поддерживаются заглушки (skeleton screens),
        которые создают иллюзию мгновенного открытия.
    </p>

    <div class="alert alert-info">
        <strong>Как работают примеры:</strong> для демонстрации лоадеров используется опция
        <code>minLoadingTimeout: 2000</code>, которая удерживает попап в состоянии загрузки
        минимум 2 секунды, даже если контент уже готов.
        В реальном приложении эта задержка определяется временем ответа сервера.
    </div>

    <!-- ============================================================ -->
    <h2>Встроенные типы лоадеров</h2>
    <p>
        Опция <code>loader</code> управляет внешним лоадером (при первом открытии попапа).
        Допустимые значения: <code>'default'</code>, <code>'circle'</code>,
        <code>'line'</code>, <code>'pulse'</code>, <code>'none'</code>, или произвольный CSS-класс.
    </p>
    <!-- ============================================================ -->

    <div class="cards">

        <!-- default -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">default (стандартный) <a class="anchor-link" href="#loader-default">#</a></h3>
                <p class="card-text">
                    Стандартный спиннер через SVG-изображение. Используется по умолчанию
                    (когда <code>loader: null</code>).
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-loading-default">Показать</button>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'default', `
$.xpopup.open({
    type: 'inline',
    loader: 'default',
    minLoadingTimeout: 2000,   // минимум 2 сек показываем лоадер
    content: '<div>Контент</div>'
});
                            `);
                </script>
            </div>
        </div>

        <!-- circle -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">circle (вращающийся круг) <a class="anchor-link" href="#loader-circle">#</a></h3>
                <p class="card-text">
                    Вращающийся круг на чистом CSS. Цвет наследуется через <code>currentColor</code>.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-loading-circle">Показать</button>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'circle', `
$.xpopup.open({
    type: 'inline',
    loader: 'circle',
    minLoadingTimeout: 2000,
    content: '<div>Контент</div>'
});
                            `);
                </script>
            </div>
        </div>


        <!-- line -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">line (бегущая полоса) <a class="anchor-link" href="#loader-line">#</a></h3>
                <p class="card-text">
                    Горизонтальная полоса, похожая на индикатор загрузки YouTube.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-loading-line">Показать</button>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'line', `
$.xpopup.open({
    type: 'inline',
    loader: 'line',
    minLoadingTimeout: 2000,
    content: '<div>Контент</div>'
});
                            `);
                </script>
            </div>
        </div>

        <!-- pulse -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">pulse (пульсирующая точка) <a class="anchor-link" href="#loader-pulse">#</a></h3>
                <p class="card-text">
                    Минималистичная пульсирующая точка. Занимает минимум места.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-loading-pulse">Показать</button>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'pulse', `
$.xpopup.open({
    type: 'inline',
    loader: 'pulse',
    minLoadingTimeout: 2000,
    content: '<div>Контент</div>'
});
                            `);
                </script>
            </div>
        </div>

        <!-- none -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">none (без индикации) <a class="anchor-link" href="#loader-none">#</a></h3>
                <p class="card-text">
                    Полное отключение индикатора загрузки. Пользователь не видит
                    ничего, пока контент не загрузится.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-loading-none">Показать</button>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'none', `
$.xpopup.open({
    type: 'inline',
    loader: 'none',
    minLoadingTimeout: 2000,
    content: '<div>Контент</div>'
});
                            `);
                </script>
            </div>
        </div>

    </div><!-- /.cards -->

    <!-- ============================================================ -->
    <h2>Кастомный лоадер</h2>
    <p>
        Вы можете создать любой лоадер, определив CSS-класс с анимацией, и передать его имя
        в опцию <code>loader</code>. XPopup добавит ваш класс к элементу
        <code>.b-xpopup-loader__spinner</code>.
    </p>
    <!-- ============================================================ -->

    <div class="cards">

        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Кастомный лоадер: сердце ❤️ <a class="anchor-link" href="#loader-custom">#</a></h3>
                <p class="card-text">
                    Пример полностью кастомного лоадера на CSS. Никаких изображений —
                    только псевдоэлемент <code>::before</code> с эмодзи и анимация.
                </p>
                <div class="card-code">
                    <script>
                        printCodeSnippet('css', 'Определение кастомного лоадера', `
.my-heart-loader {
    width: 50px; height: 50px;
    animation: heartbeat 1s ease infinite;
}
.my-heart-loader::before {
    content: '❤️';
    font-size: 40px; line-height: 1;
}
@keyframes heartbeat {
    0%, 100% { transform: translate(-50%, -50%) scale(1); }
    25% { transform: translate(-50%, -50%) scale(1.3); }
    50% { transform: translate(-50%, -50%) scale(1); }
}
                                `);
                    </script>
                    <script>
                        printCodeSnippet('javascript', 'Использование', `
$.xpopup.open({
    type: 'inline',
    loader: 'my-heart-loader',
    minLoadingTimeout: 2500,
    content: '<div>Контент</div>'
});
                                `);
                    </script>
                </div>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-loading-heart">Показать с сердечком</button>
                </div>
            </div>
        </div>

    </div><!-- /.cards -->

    <!-- ============================================================ -->
    <h2>Раздельные лоадеры: loader и loaderIn</h2>
    <p>
        <code>loader</code> — при первом открытии попапа (на весь экран).<br>
        <code>loaderIn</code> — при обновлении контента внутри уже открытого окна.<br>
        Если <code>loaderIn</code> не указан (<code>null</code>), используется значение <code>loader</code>.
    </p>
    <!-- ============================================================ -->

    <div class="cards">

        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Разные лоадеры для открытия и обновления <a class="anchor-link" href="#loader-separate">#</a></h3>
                <p class="card-text">
                    Первое открытие — <code>loader: 'circle'</code> (круг).<br>
                    Обновление контента — <code>loaderIn: 'line'</code> (полоса).
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-loading-separate">Показать</button>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Раздельные лоадеры', `
$.xpopup.open({
    type: 'inline',
    loader: 'circle',
    loaderIn: 'line',
    minLoadingTimeout: 2000,
    content: '<div>Контент</div>'
});
                            `);
                </script>
            </div>
        </div>

    </div><!-- /.cards -->

    <!-- ============================================================ -->
    <h2>Placeholder (заглушка / skeleton screen)</h2>
    <p>
        Опция <code>loaderPlaceholder</code> принимает CSS-селектор скрытого элемента,
        содержимое которого показывается <strong>вместо</strong> лоадера. В сочетании с
        <code>minLoadingTimeout</code> это создаёт иллюзию мгновенного открытия —
        пользователь сразу видит структуру окна, а через заданное время появляется реальный контент.
    </p>
    <!-- ============================================================ -->

    <div class="cards">

        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Skeleton screen (заглушка диалога) <a class="anchor-link" href="#loader-placeholder">#</a></h3>
                <p class="card-text">
                    <strong>Сценарий:</strong> пользователь нажимает кнопку «Открыть диалог».
                    Вместо спиннера он сразу видит структуру диалога (серые полоски-скелетоны).
                    Через 3 секунды контент подгружается и заменяет заглушку — никакого спиннера!
                </p>
                <p class="card-text">
                    <strong>Как это работает:</strong>
                </p>
                <ol>
                    <li>Создаётся скрытый элемент <code>#skeleton-placeholder</code> с вёрсткой заглушки</li>
                    <li>В опциях передаётся <code>loaderPlaceholder: '#skeleton-placeholder'</code> и <code>minLoadingTimeout: 3000</code></li>
                    <li>XPopup показывает содержимое заглушки вместо лоадера на 3 секунды</li>
                    <li>По истечении времени заглушка заменяется реальным контентом</li>
                </ol>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-loading-placeholder">Показать с заглушкой</button>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Placeholder', `
$.xpopup.open({
    type: 'inline',
    headerCaption: 'Диалог',
    loaderPlaceholder: '#skeleton-placeholder',
    minLoadingTimeout: 3000,   // 3 секунды показываем skeleton
    content: '<div>Реальный контент диалога</div>'
});
                            `);
                    printCodeSnippet('html', 'Элемент-заглушка (скрыт на странице)', `
<div id="skeleton-placeholder" style="display:none;">
    <div class="skeleton-dialog">
        <div class="skeleton-header"></div>
        <div class="skeleton-line"></div>
        <div class="skeleton-line"></div>
        <div class="skeleton-line"></div>
    </div>
</div>
                            `);
                    printCodeSnippet('css', 'CSS для skeleton-анимации', `
.skeleton-header {
    height: 24px; width: 60%;
    background: #e0e0e0; border-radius: 4px;
    margin-bottom: 20px;
    animation: skeleton-pulse 1.5s ease-in-out infinite;
}
.skeleton-line {
    height: 14px;
    background: #e0e0e0; border-radius: 4px;
    margin-bottom: 10px;
    animation: skeleton-pulse 1.5s ease-in-out infinite;
}
@keyframes skeleton-pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}
                            `);
                </script>
            </div>
        </div>

    </div><!-- /.cards -->

    <!-- ============================================================ -->
    <h2>Сводная таблица опций</h2>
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
                    <td><code>loader</code></td>
                    <td>string|null</td>
                    <td><code>null</code></td>
                    <td>
                        Тип внешнего лоадера (при первом открытии).<br>
                        Встроенные: <code>'default'</code>, <code>'circle'</code>,
                        <code>'line'</code>, <code>'pulse'</code>, <code>'none'</code>.<br>
                        Произвольная строка — CSS-класс кастомного лоадера.<br>
                        <code>null</code> — используется <code>'default'</code>.
                    </td>
                </tr>
                <tr>
                    <td><code>loaderIn</code></td>
                    <td>string|null</td>
                    <td><code>null</code></td>
                    <td>
                        Тип внутреннего лоадера (при обновлении контента).<br>
                        Формат такой же как у <code>loader</code>.<br>
                        <code>null</code> — используется значение <code>loader</code>.
                    </td>
                </tr>
                <tr>
                    <td><code>loaderPlaceholder</code></td>
                    <td>string|null</td>
                    <td><code>null</code></td>
                    <td>
                        CSS-селектор скрытого элемента-заглушки.<br>
                        Если указан, вместо лоадера показывается содержимое этого элемента.<br>
                        После загрузки контента заглушка автоматически заменяется.
                    </td>
                </tr>
                <tr>
                    <td><code>minLoadingTimeout</code></td>
                    <td>number|null</td>
                    <td><code>null</code></td>
                    <td>
                        Минимальное время (мс), которое попап проведёт в состоянии загрузки.<br>
                        Если контент загрузился быстрее, статус <code>ready</code> будет отложен.<br>
                        <code>null</code> — без задержки (определяется скоростью загрузки).<br>
                        Полезно для демонстрации лоадеров и skeleton screens.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- ============================================================ -->
    <h2>Как создать свой лоадер</h2>
    <!-- ============================================================ -->
    <ol>
        <li>Определите CSS-класс с анимацией (например, <code>.my-spinner</code>)</li>
        <li>Стилизуйте его: размеры, цвета, ключевые кадры</li>
        <li>Передайте имя класса в опцию <code>loader</code></li>
    </ol>
    <p>XPopup добавит ваш класс к элементу <code>.b-xpopup-loader__spinner</code>. Элемент уже
        отцентрирован абсолютным позиционированием, поэтому вам нужно задать только размеры
        и анимацию.</p>

    <!-- Скрытый контент для примеров -->
    <div id="loading-content-separate" style="display:none;">
        <div style="padding:10px;">
            <p>Окно открыто с <code>loader: 'circle'</code> (внешний лоадер).</p>
            <p>При обновлении контента будет использоваться <code>loaderIn: 'line'</code>.</p>
        </div>
    </div>

    <!-- Skeleton placeholder (скрыт) -->
    <div id="skeleton-placeholder" style="display:none;">
        <div class="skeleton-dialog" style="width: 400px; background: #ffffff; padding: 25px; border-radius: 15px;">
            <div class="skeleton-header"></div>
            <div class="skeleton-line"></div>
            <div class="skeleton-line"></div>
            <div class="skeleton-line"></div>
        </div>
    </div>

</div>

<!-- ============================================================ -->
<!-- Скрипты примеров -->
<!-- ============================================================ -->
<script>
    $(document).ready(function() {

        // Пример 1: default
        $(".b-xpopup-trigger-loading-default").click(function() {
            $.xpopup.open({
                type: 'inline',
                headerCaption: 'default',
                loader: 'default',
                minLoadingTimeout: 2000,
                content: '<div style="padding:20px;"><h3>Контент загружен!</h3><p>Лоадер: <strong>default</strong></p></div>'
            });
        });

        // Пример 2: circle
        $(".b-xpopup-trigger-loading-circle").click(function() {
            $.xpopup.open({
                type: 'inline',
                headerCaption: 'circle',
                loader: 'circle',
                minLoadingTimeout: 2000,
                content: '<div style="padding:20px;"><h3>Контент загружен!</h3><p>Лоадер: <strong>circle</strong></p></div>'
            });
        });

        // Пример 4: line
        $(".b-xpopup-trigger-loading-line").click(function() {
            $.xpopup.open({
                type: 'inline',
                headerCaption: 'line',
                loader: 'line',
                minLoadingTimeout: 2000,
                content: '<div style="padding:20px;"><h3>Контент загружен!</h3><p>Лоадер: <strong>line</strong></p></div>'
            });
        });

        // Пример 5: pulse
        $(".b-xpopup-trigger-loading-pulse").click(function() {
            $.xpopup.open({
                type: 'inline',
                headerCaption: 'pulse',
                loader: 'pulse',
                minLoadingTimeout: 2000,
                content: '<div style="padding:20px;"><h3>Контент загружен!</h3><p>Лоадер: <strong>pulse</strong></p></div>'
            });
        });

        // Пример 6: none (без лоадера — но с задержкой)
        $(".b-xpopup-trigger-loading-none").click(function() {
            $.xpopup.open({
                type: 'inline',
                headerCaption: 'none',
                loader: 'none',
                minLoadingTimeout: 2000,
                content: '<div style="padding:20px;"><h3>Контент загружен!</h3><p>Лоадер: <strong>none</strong> (без индикации)</p></div>'
            });
        });

        // Пример 7: кастомное сердце
        $(".b-xpopup-trigger-loading-heart").click(function() {
            $.xpopup.open({
                type: 'inline',
                headerCaption: 'Кастомный лоадер',
                loader: 'my-heart-loader',
                minLoadingTimeout: 2500,
                content: '<div style="padding:20px;"><h3>Контент загружен!</h3><p>Лоадер: <strong>my-heart-loader</strong> (сердечко)</p></div>'
            });
        });

        // Пример 8: раздельные лоадеры (без minLoadingTimeout — сразу готов)
        $(".b-xpopup-trigger-loading-separate").click(function() {
            $.xpopup.open({
                type: 'inline',
                headerCaption: 'Раздельные лоадеры',
                loader: 'circle',
                loaderIn: 'line',
                content: '#loading-content-separate'
            });
        });

        // Пример 9: placeholder (skeleton screen)
        $(".b-xpopup-trigger-loading-placeholder").click(function() {
            $.xpopup.open({
                type: 'inline',
                headerCaption: 'Диалог с заглушкой',
                loaderPlaceholder: '#skeleton-placeholder',
                minLoadingTimeout: 3000,
                content: '<div style="padding:20px;"><h3>Диалог загружен!</h3><p>Это реальный контент, который заменил skeleton-заглушку.</p><p>Пользователь увидел структуру окна мгновенно, а контент подгрузился через 3 секунды.</p></div>'
            });
        });

    });
</script>

<?php

$pageBody = ob_get_clean();
