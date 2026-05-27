<?php
$pageTitle = "XPopup / Примеры / AJAX с Placeholder'ом (скелетон)";

ob_start();
?>
<style>
    /* Скелетон для диалога */
    .dialog-skeleton {
        padding: 0;
        background: #fff;
        width: 600px;
    }

    .dialog-header-skeleton {
        display: flex;
        align-items: center;
        padding: 16px 20px;
        border-bottom: 1px solid #e9ecef;
        gap: 12px;
    }

    .avatar-skeleton {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: linear-gradient(90deg, #e0e0e0 25%, #f0f0f0 50%, #e0e0e0 75%);
        background-size: 200% 100%;
        animation: skeleton-loading 1.5s ease-in-out infinite;
    }

    .info-skeleton {
        flex: 1;
    }

    .name-skeleton {
        width: 150px;
        height: 18px;
        border-radius: 4px;
        margin-bottom: 8px;
        background: linear-gradient(90deg, #e0e0e0 25%, #f0f0f0 50%, #e0e0e0 75%);
        background-size: 200% 100%;
        animation: skeleton-loading 1.5s ease-in-out infinite;
    }

    .status-skeleton {
        width: 80px;
        height: 12px;
        border-radius: 4px;
        background: linear-gradient(90deg, #e0e0e0 25%, #f0f0f0 50%, #e0e0e0 75%);
        background-size: 200% 100%;
        animation: skeleton-loading 1.5s ease-in-out infinite;
    }

    .messages-skeleton {
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
        min-height: 350px;
    }

    .message-skeleton {
        max-width: 70%;
        padding: 12px 16px;
        border-radius: 18px;
        background: linear-gradient(90deg, #e0e0e0 25%, #f0f0f0 50%, #e0e0e0 75%);
        background-size: 200% 100%;
        animation: skeleton-loading 1.5s ease-in-out infinite;
    }

    .message-skeleton.left {
        align-self: flex-start;
        border-bottom-left-radius: 4px;
        background: #e9ecef;
    }

    .message-skeleton.right {
        align-self: flex-end;
        border-bottom-right-radius: 4px;
        background: linear-gradient(90deg, #cfe2ff 25%, #dfebff 50%, #cfe2ff 75%);
        background-size: 200% 100%;
        width: 55%;
    }

    .message-skeleton.short {
        width: 40%;
    }

    .message-skeleton.medium {
        width: 60%;
    }

    .message-skeleton.long {
        width: 75%;
    }

    .input-skeleton {
        margin: 16px 20px 20px;
        height: 42px;
        border-radius: 21px;
        background: linear-gradient(90deg, #e0e0e0 25%, #f0f0f0 50%, #e0e0e0 75%);
        background-size: 200% 100%;
        animation: skeleton-loading 1.5s ease-in-out infinite;
    }

    @keyframes skeleton-loading {
        0% {
            background-position: 200% 0;
        }

        100% {
            background-position: -200% 0;
        }
    }

    /* Скелетон для карточки товара */
    .product-skeleton {
        display: flex;
        gap: 20px;
        padding: 20px;
    }

    .product-image-skeleton {
        width: 120px;
        height: 120px;
        border-radius: 12px;
        background: linear-gradient(90deg, #e0e0e0 25%, #f0f0f0 50%, #e0e0e0 75%);
        background-size: 200% 100%;
        animation: skeleton-loading 1.5s ease-in-out infinite;
        flex-shrink: 0;
    }

    .product-details-skeleton {
        flex: 1;
    }

    .product-title-skeleton {
        height: 24px;
        width: 70%;
        border-radius: 4px;
        margin-bottom: 12px;
        background: linear-gradient(90deg, #e0e0e0 25%, #f0f0f0 50%, #e0e0e0 75%);
        background-size: 200% 100%;
        animation: skeleton-loading 1.5s ease-in-out infinite;
    }

    .product-price-skeleton {
        height: 28px;
        width: 40%;
        border-radius: 4px;
        margin-bottom: 16px;
        background: linear-gradient(90deg, #e0e0e0 25%, #f0f0f0 50%, #e0e0e0 75%);
        background-size: 200% 100%;
        animation: skeleton-loading 1.5s ease-in-out infinite;
    }

    .product-desc-skeleton {
        height: 14px;
        width: 100%;
        border-radius: 4px;
        margin-bottom: 8px;
        background: linear-gradient(90deg, #e0e0e0 25%, #f0f0f0 50%, #e0e0e0 75%);
        background-size: 200% 100%;
        animation: skeleton-loading 1.5s ease-in-out infinite;
    }

    .product-desc-skeleton:last-child {
        width: 80%;
    }

    /* Стили для реального диалога (AJAX-контент) */
    .real-dialog {
        display: flex;
        flex-direction: column;
        background: #fff;
    }

    .real-dialog-header {
        display: flex;
        align-items: center;
        padding: 16px 20px;
        border-bottom: 1px solid #e9ecef;
        gap: 12px;
    }

    .real-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #6c757d;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: bold;
    }

    .real-name {
        font-weight: 600;
        font-size: 16px;
    }

    .real-status {
        font-size: 12px;
        color: #28a745;
    }

    .real-messages {
        flex: 1;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        min-height: 350px;
    }

    .real-message {
        display: flex;
        flex-direction: column;
        max-width: 75%;
    }

    .real-message.received {
        align-self: flex-start;
    }

    .real-message.sent {
        align-self: flex-end;
    }

    .real-message-bubble {
        padding: 10px 14px;
        border-radius: 18px;
        background: #f0f0f0;
        word-wrap: break-word;
        font-size: 14px;
    }

    .real-message.sent .real-message-bubble {
        background: #007bff;
        color: white;
    }

    .real-message-time {
        font-size: 10px;
        color: #6c757d;
        margin-top: 4px;
        margin-left: 8px;
    }

    .real-dialog-input {
        padding: 16px 20px;
        border-top: 1px solid #e9ecef;
        display: flex;
        gap: 12px;
    }

    .real-dialog-input input {
        flex: 1;
        padding: 10px 16px;
        border: 1px solid #ced4da;
        border-radius: 24px;
        outline: none;
    }

    .real-dialog-input button {
        padding: 10px 20px;
        border-radius: 24px;
    }

    /* Реальный контент для карточки товара */
    .real-product {
        display: flex;
        gap: 24px;
        padding: 24px;
    }

    .real-product-image {
        width: 180px;
        height: 180px;
        background: #f8f9fa;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 64px;
        flex-shrink: 0;
    }

    .real-product-details {
        flex: 1;
    }

    .real-product-title {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .real-product-price {
        font-size: 28px;
        color: #dc3545;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .real-product-desc {
        color: #6c757d;
        line-height: 1.6;
    }

    .real-product-actions {
        margin-top: 24px;
        display: flex;
        gap: 12px;
    }
</style>
<div class="container">
    <?php print buildContentHeader(); ?>
    <?php print buildContentBreadcrumb(); ?>

    <h1>AJAX с Placeholder'ом (скелетон-загрузка)</h1>

    <div class="alert alert-info">
        <strong>📌 Что это?</strong> Пользователь видит структуру окна мгновенно,
        а реальный контент подгружается в фоне. Создаётся ощущение быстрой работы.
    </div>

    <!-- ============================================================ -->
    <h2>Как это работает</h2>
    <!-- ============================================================ -->

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4>Обычный AJAX</h4>
                    <ul>
                        <li>Пользователь видит спиннер</li>
                        <li>Контент загружается</li>
                        <li>Появляется окно с контентом</li>
                    </ul>
                    <pre style="font-size:12px; background:#f5f5f5; padding:10px; border-radius:5px;">
$.xpopup.open({
    type: 'ajax',
    content: '/api/data'
});
                        </pre>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-primary">
                <div class="card-body">
                    <h4>AJAX с Placeholder'ом</h4>
                    <ul>
                        <li>Окно открывается <strong>мгновенно</strong> с заглушкой</li>
                        <li>AJAX-контент загружается в фоне</li>
                        <li>После загрузки — <strong>плавная замена</strong></li>
                    </ul>
                    <pre style="font-size:12px; background:#f5f5f5; padding:10px; border-radius:5px;">
$.xpopup.open({
    type: 'ajax',
    content: '/api/data',
    placeholder: '#mySkeleton',   // ← главное отличие
    replaceAnimation: true
});
                        </pre>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================ -->
    <h2>Примеры использования</h2>
    <!-- ============================================================ -->

    <div class="cards">

        <!-- Пример 1: Диалог в мессенджере -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Диалог в мессенджере <a class="anchor-link" href="#example-dialog">#</a>
                </h3>
                <p class="card-text">
                    Демонстрация загрузки диалога с пользователем.
                    Сначала показывается скелетон — заглушка диалогового окна,
                    затем подгружаются реальные сообщения.
                </p>
                <div>
                    <button class="btn btn-primary b-xpopup-trigger-dialog">
                        📱 Открыть диалог с Алексеем
                    </button>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Код примера с диалогом', `
$(".b-xpopup-trigger-dialog").click(function() {
    $.xpopup.open({
        type: 'ajax',
        content: 'data/ajax-dialog-content.php',
        placeholder: '#dialog-skeleton',
        headerCaption: 'Алексей Иванов',
        headerSubcaption: 'Был(а) 5 мин назад',
        replaceAnimation: true,
        width: 480,
        minHeight: 500,
        skin: 'default',
        skinMod: 'no-border'
    }, this);
});
                    `);
                    printCodeSnippet('html', 'Скелетон-заглушка (#dialog-skeleton)', `
<div id="dialog-skeleton" style="display:none;">
    <div class="dialog-skeleton">
        <div class="dialog-header-skeleton">
            <div class="avatar-skeleton"></div>
            <div class="info-skeleton">
                <div class="name-skeleton"></div>
                <div class="status-skeleton"></div>
            </div>
        </div>
        <div class="messages-skeleton">
            <div class="message-skeleton left medium"></div>
            <div class="message-skeleton right short"></div>
            <div class="message-skeleton left long"></div>
            <div class="message-skeleton right medium"></div>
            <div class="message-skeleton left short"></div>
        </div>
        <div class="input-skeleton"></div>
    </div>
</div>
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 2: Карточка товара -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Карточка товара <a class="anchor-link" href="#example-product">#</a></h3>
                <p class="card-text">
                    Загрузка подробной информации о товаре.
                    Скелетон повторяет структуру конечного контента.
                </p>
                <div>
                    <button class="btn btn-primary b-xpopup-trigger-product">
                        🛍️ Посмотреть товар
                    </button>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Код примера с товаром', `
$(".b-xpopup-trigger-product").click(function() {
    $.xpopup.open({
        type: 'ajax',
        content: 'data/ajax-product-content.php',
        placeholder: '#product-skeleton',
        headerCaption: 'Информация о товаре',
        replaceAnimation: true,
        replaceDelay: 0,
        width: 600,
        skin: 'default'
    }, this);
});
                    `);
                    printCodeSnippet('html', 'Скелетон-заглушка (#product-skeleton)', `
<div id="product-skeleton" style="display:none;">
    <div class="product-skeleton">
        <div class="product-image-skeleton"></div>
        <div class="product-details-skeleton">
            <div class="product-title-skeleton"></div>
            <div class="product-price-skeleton"></div>
            <div class="product-desc-skeleton"></div>
            <div class="product-desc-skeleton"></div>
            <div class="product-desc-skeleton"></div>
        </div>
    </div>
</div>
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 3: Сравнение с обычным AJAX -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Сравнение: спиннер vs скелетон <a class="anchor-link"
                        href="#example-compare">#</a></h3>
                <p class="card-text">
                    Нажмите на кнопки и сравните восприятие.
                    Оба окна загружают один и тот же контент с искусственной задержкой 1.5 секунды.
                </p>
                <div class="btn-group" role="group">
                    <button class="btn btn-secondary b-xpopup-trigger-compare-spinner">
                        ⏳ Обычный AJAX (спиннер)
                    </button>
                    <button class="btn btn-primary b-xpopup-trigger-compare-skeleton">
                        🚀 AJAX + скелетон
                    </button>
                </div>
                <div class="alert alert-light mt-3 small">
                    <strong>Результат:</strong> скелетон создаёт ощущение
                    <strong>мгновенной загрузки</strong> — пользователь видит структуру окна сразу,
                    а контент появляется плавно.
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'Обычный AJAX (спиннер)', `
$.xpopup.open({
    type: 'ajax',
    content: 'data/ajax-slow-content.php?delay=1500',
    headerCaption: 'Загрузка...',
    // без placeholder — показывается спиннер
});
                    `);
                    printCodeSnippet('javascript', 'AJAX со скелетоном', `
$.xpopup.open({
    type: 'ajax',
    content: 'data/ajax-slow-content.php?delay=1500',
    placeholder: '#dialog-skeleton',
    headerCaption: 'Диалог',
    replaceAnimation: true
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 4: Без анимации замены -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Без анимации замены <a class="anchor-link"
                        href="#example-no-animation">#</a></h3>
                <p class="card-text">
                    Если не нужна плавная замена, можно отключить анимацию опцией
                    <code>replaceAnimation: false</code>. Контент заменится мгновенно.
                </p>
                <div>
                    <button class="btn btn-primary b-xpopup-trigger-no-animation">
                        🔄 Без анимации замены
                    </button>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'replaceAnimation: false', `
$.xpopup.open({
    type: 'ajax',
    content: 'data/ajax-dialog-content.php',
    placeholder: '#dialog-skeleton',
    replaceAnimation: false,   // мгновенная замена
    headerCaption: 'Диалог'
});
                    `);
                </script>
            </div>
        </div>

        <!-- Пример 5: Задержка перед заменой -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Задержка перед заменой <a class="anchor-link" href="#example-delay">#</a>
                </h3>
                <p class="card-text">
                    Опция <code>replaceDelay: 1000</code> задаёт задержку между получением контента
                    и его отображением. Полезно для демонстрации или синхронизации с анимациями.
                </p>
                <div>
                    <button class="btn btn-primary b-xpopup-trigger-delay">
                        ⏱️ Замена через 1 секунду
                    </button>
                </div>
            </div>
            <div class="card-code">
                <script>
                    printCodeSnippet('javascript', 'replaceDelay', `
$.xpopup.open({
    type: 'ajax',
    content: 'data/ajax-dialog-content.php',
    placeholder: '#dialog-skeleton',
    replaceDelay: 1000,        // ждём 1 секунду после загрузки
    replaceAnimation: true,
    headerCaption: 'Диалог (с задержкой)'
});
                    `);
                </script>
            </div>
        </div>

    </div><!-- /.cards -->

    <!-- ============================================================ -->
    <h2>Доступные опции для AJAX с placeholder'ом</h2>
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
                    <td><code>placeholder</code></td>
                    <td>string</td>
                    <td><code>null</code></td>
                    <td>CSS-селектор скрытого элемента-заглушки. Если указан, включается режим "сначала
                        заглушка, потом AJAX".</td>
                </tr>
                <tr>
                    <td><code>replaceAnimation</code></td>
                    <td>boolean</td>
                    <td><code>true</code></td>
                    <td>Плавная замена заглушки на реальный контент (fadeOut/fadeIn).</td>
                </tr>
                <tr>
                    <td><code>replaceDelay</code></td>
                    <td>number</td>
                    <td><code>0</code></td>
                    <td>Задержка в миллисекундах перед заменой контента (после успешной загрузки).</td>
                </tr>
                <tr>
                    <td><code>clearPlaceholderAfterLoad</code></td>
                    <td>boolean</td>
                    <td><code>true</code></td>
                    <td>Удалять клон placeholder'а из DOM после загрузки реального контента.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- ============================================================ -->
    <h2>Рекомендации по созданию скелетонов</h2>
    <!-- ============================================================ -->

    <ul>
        <li><strong>Повторяйте структуру</strong> — скелетон должен визуально соответствовать реальному контенту
        </li>
        <li><strong>Используйте CSS-анимацию</strong> (пульсация, градиент) для индикации загрузки</li>
        <li><strong>Не делайте скелетон слишком детальным</strong> — достаточно общих очертаний</li>
        <li><strong>Прячьте оригинал</strong> — элемент-заглушка должен быть скрыт
            (<code>style="display:none;"</code>)</li>
        <li><strong>Тестируйте на медленных соединениях</strong> — эффект наиболее заметен при задержках
            300-1500 мс</li>
    </ul>

    <div class="alert alert-success mt-3">
        <strong>✨ Итог:</strong> Placeholder'и (скелетоны) значительно улучшают восприятие скорости загрузки.
        Пользователь видит интерфейс мгновенно, а данные подгружаются незаметно.
    </div>

</div>

<!-- ============================================================ -->
<!-- СКРЫТЫЕ ЭЛЕМЕНТЫ-ЗАГЛУШКИ (скелетоны) -->
<!-- ============================================================ -->

<!-- Скелетон для диалога -->
<div id="dialog-skeleton" style="display:none;">
    <div class="dialog-skeleton">
        <div class="dialog-header-skeleton">
            <div class="avatar-skeleton"></div>
            <div class="info-skeleton">
                <div class="name-skeleton"></div>
                <div class="status-skeleton"></div>
            </div>
        </div>
        <div class="messages-skeleton">
            <div class="message-skeleton left medium"></div>
            <div class="message-skeleton right short"></div>
            <div class="message-skeleton left long"></div>
            <div class="message-skeleton right medium"></div>
            <div class="message-skeleton left short"></div>
        </div>
        <div class="input-skeleton"></div>
    </div>
</div>

<!-- Скелетон для товара -->
<div id="product-skeleton" style="display:none;">
    <div class="product-skeleton">
        <div class="product-image-skeleton"></div>
        <div class="product-details-skeleton">
            <div class="product-title-skeleton"></div>
            <div class="product-price-skeleton"></div>
            <div class="product-desc-skeleton"></div>
            <div class="product-desc-skeleton"></div>
            <div class="product-desc-skeleton"></div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- СКРИПТЫ ПРИМЕРОВ -->
<!-- ============================================================ -->

<script>
    $(document).ready(function() {

        // Пример 1: Диалог
        $(".b-xpopup-trigger-dialog").click(function() {
            $.xpopup.open({
                headerCaption: 'Алексей Иванов',
                headerSubcaption: 'Был(а) 5 мин назад',
                content: '#dialog-skeleton',
                width: 480,
                minHeight: 400,
                skin: 'default',
                skinMod: 'no-border'
            });
            $.xpopup.open({
                type: 'ajax',
                content: 'data/ajax-dialog-content.php',
                // loaderPlaceholder: '#dialog-skeleton',
                headerCaption: 'Алексей Иванов',
                headerSubcaption: 'Был(а) 5 мин назад',
                replaceAnimation: true,
                // minLoadingTimeout: 1800,
                width: 480,
                minHeight: 500,
                skin: 'default',
                skinMod: 'no-border'
            }, this);
        });

        // Пример 2: Товар
        $(".b-xpopup-trigger-product").click(function() {
            $.xpopup.open({
                type: 'ajax',
                content: 'data/ajax-product-content.php',
                placeholder: '#product-skeleton',
                headerCaption: 'Информация о товаре',
                replaceAnimation: true,
                width: 600,
                skin: 'default'
            }, this);
        });

        // Пример 3: Сравнение — обычный AJAX (спиннер)
        $(".b-xpopup-trigger-compare-spinner").click(function() {
            $.xpopup.open({
                type: 'ajax',
                content: 'data/ajax-slow-content.php?delay=1500',
                headerCaption: 'Обычная загрузка...',
                width: 480,
                minHeight: 400
            }, this);
        });

        // Пример 3: Сравнение — AJAX со скелетоном
        $(".b-xpopup-trigger-compare-skeleton").click(function() {
            $.xpopup.open({
                type: 'ajax',
                content: 'data/ajax-slow-content.php?delay=1500',
                placeholder: '#dialog-skeleton',
                headerCaption: 'Диалог (мгновенное открытие)',
                headerSubcaption: 'Контент загружается...',
                replaceAnimation: true,
                width: 480,
                minHeight: 500,
                skin: 'default',
                skinMod: 'no-border'
            }, this);
        });

        // Пример 4: Без анимации замены
        $(".b-xpopup-trigger-no-animation").click(function() {
            $.xpopup.open({
                type: 'ajax',
                content: 'data/ajax-dialog-content.php',
                placeholder: '#dialog-skeleton',
                replaceAnimation: false,
                headerCaption: 'Диалог (мгновенная замена)',
                width: 480,
                minHeight: 500
            }, this);
        });

        // Пример 5: С задержкой замены
        $(".b-xpopup-trigger-delay").click(function() {
            $.xpopup.open({
                type: 'ajax',
                content: 'data/ajax-dialog-content.php',
                placeholder: '#dialog-skeleton',
                replaceDelay: 1000,
                // minLoadingTimeout: 2000,
                replaceAnimation: true,
                headerCaption: 'Диалог (замена через 1 сек)',
                width: 480,
                minHeight: 500
            }, this);
        });

    });
</script>

<?php
$pageBody = ob_get_clean();
