<?php
$pageTitle = "XPopup / Примеры / Система иконок";

ob_start();
?>
<div>
    <h1>Система иконок</h1>
    <p class="lead">
        XPopup использует встроенную систему иконок на основе CSS <code>mask-image</code>.
        Все иконки не зависят от внешних шрифтов, автоматически наследуют цвет через
        CSS-переменные и выглядят единообразно во всех скинах.
    </p>

    <!-- ============================================================ -->
    <h2>Встроенные иконки</h2>
    <!-- ============================================================ -->
    <p>
        Встроенный набор иконок используется в интерфейсе XPopup (кнопки закрытия,
        навигации и действий изображения) и доступен для пунктов меню действий
        (<code>headerActions</code>). Каждая иконка имеет CSS-класс
        <code>.b-xpopup-ico_{имя}</code>.
    </p>

    <?php
    $builtInIcons = [
        'close' => 'Закрытие окна',
        'back' => 'Стрелка «Назад»',
        'actions' => 'Три точки — меню действий',
        'question' => 'Знак вопроса — подсказка',
        'arrow-left' => 'Стрелка влево',
        'arrow-right' => 'Стрелка вправо',
        'arrow-left-filled' => 'Стрелка влево (закрашенная)',
        'arrow-right-filled' => 'Стрелка вправо (закрашенная)',
        'arrow-up' => 'Стрелка вверх',
        'arrow-down' => 'Стрелка вниз',
        'check' => 'Галочка / выбранный пункт',
        'circle' => 'Пустой кружок / невыбранный пункт',
        'dot' => 'Точка / маркер',
        'info' => 'Информация',
        'warning' => 'Предупреждение',
        'error' => 'Ошибка',
        'plus' => 'Добавить',
        'plus-circle' => 'Добавить (в кружке)',
        'minus' => 'Убрать',
        'trash' => 'Удалить',
        'refresh' => 'Обновить / повторить',
        'search' => 'Поиск',
        'zoom-in' => 'Увеличить (лупа с плюсом)',
        'zoom-out' => 'Уменьшить (лупа с минусом)',
        'edit' => 'Редактировать',
        'copy' => 'Копировать',
        'download' => 'Скачать / сохранить',
        'upload' => 'Загрузить / отправить',
        'share' => 'Поделиться',
        'link' => 'Ссылка',
        'eye' => 'Просмотр / показать',
        'eye-off' => 'Скрыть / отключить показ',
        'pin' => 'Закрепить',
        'pin-off' => 'Открепить',
        'lock' => 'Заблокировать / закрыто',
        'unlock' => 'Разблокировать / открыто',
        'message' => 'Сообщение / чат',
        'mail' => 'Почта / написать',
        'user' => 'Пользователь / профиль',
        'user-edit' => 'Редактировать профиль',
        'users' => 'Группа / пользователи',
        'heart' => 'Нравится / избранное (закрашенное)',
        'heart-outline' => 'Нравится / избранное (контур)',
        'star' => 'Звезда / важное (закрашенная)',
        'star-outline' => 'Звезда / важное (контур)',
        'settings' => 'Настройки',
        'logout' => 'Выход',
        'qr-code' => 'Вход по QR-коду',
        'sun' => 'Солнце / светлая тема',
        'bell' => 'Уведомления',
        'bell-off' => 'Уведомления отключены',
        'calendar' => 'Календарь / дата',
        'folder' => 'Папка',
        'file' => 'Файл / документ',
    ];
    ?>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Иконка</th>
                    <th>CSS-класс</th>
                    <th>Назначение</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($builtInIcons as $iconName => $iconPurpose): ?>
                    <tr>
                        <td><span class="b-xpopup-ico b-xpopup-ico_<?= $iconName ?>" style="color:#000;"></span></td>
                        <td><code>.b-xpopup-ico_<?= $iconName ?></code></td>
                        <td><?= $iconPurpose ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="alert alert-info">
        <strong>Как это работает:</strong> иконки используют CSS-свойство <code>mask-image</code>
        с встроенным SVG из переменной <code>--xpopup-ico-svg</code>. Цвет задаётся через
        <code>background-color: currentColor</code>, поэтому иконка обычно наследует цвет текста
        родительского элемента; у базовых иконок интерфейса он дополнительно управляется
        CSS-переменными скина.
        <br>
        Набор иконок вынесен в отдельный файл <code>xpopup-icons.css</code>: подключайте его
        после <code>xpopup.css</code> (в собранном <code>dist/css/xpopup.min.css</code> он уже включён).
    </div>

    <!-- ============================================================ -->
    <h2>CSS-переменные для управления цветом</h2>
    <!-- ============================================================ -->
    <p>
        Каждый скин определяет набор CSS-переменных, которые управляют цветом иконок.
        Вы можете переопределить эти переменные в своём CSS для кастомизации.
    </p>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>CSS-переменная</th>
                    <th>Назначение</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>--xpopup__ico_close_color</code></td>
                    <td>Цвет крестика закрытия (внутри окна)</td>
                </tr>
                <tr>
                    <td><code>--xpopup__ico_close_color_outside</code></td>
                    <td>Цвет крестика закрытия (снаружи окна)</td>
                </tr>
                <tr>
                    <td><code>--xpopup__ico_back_color</code></td>
                    <td>Цвет стрелки «Назад»</td>
                </tr>
                <tr>
                    <td><code>--xpopup__ico_actions_color</code></td>
                    <td>Цвет иконки меню действий</td>
                </tr>
                <tr>
                    <td><code>--xpopup__ico_question_color</code></td>
                    <td>Цвет иконки подсказки</td>
                </tr>
            </tbody>
        </table>
    </div>

    <script>
        printCodeSnippet('css', 'Пример переопределения цвета иконок', `
/* Переопределите переменные в вашем CSS */
.b-xpopup_skin_default {
    --xpopup__ico_close_color: #ff0000;
    --xpopup__ico_back_color: #00aa00;
}
            `);
    </script>

    <!-- ============================================================ -->
    <h2>Цвет иконок в разных скинах</h2>
    <!-- ============================================================ -->
    <p>
        Нажмите на кнопки ниже, чтобы увидеть, как иконки выглядят в разных скинах.
        Обратите внимание на цвет крестика, стрелки «Назад» и иконки меню действий.
    </p>

    <div class="cards">

        <!-- Скин: default -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Default скин <a class="anchor-link" href="#icons-default">#</a></h3>
                <p class="card-text">
                    В default-скине иконки тёмные (<code>#000</code>), под цвет текста шапки.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-icons-default">Показать</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-icons-default").click(function() {
                        XPopup.open({
                            type: 'inline',
                            skin: 'default',
                            headerCaption: 'Default скин',
                            headerSubcaption: 'Иконки наследуют цвет шапки',
                            backBtn: true,
                            headerActions: [{
                                    url: '#',
                                    title: 'Действие 1',
                                    iconClass: 'b-xpopup-ico b-xpopup-ico_question'
                                },
                                {
                                    type: 'separator'
                                },
                                {
                                    url: '#',
                                    title: 'Действие 2'
                                }
                            ],
                            content: '#icons-content'
                        }, this);
                    });
                });
            </script>
        </div>

        <!-- Скин: vk -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">VK скин <a class="anchor-link" href="#icons-vk">#</a></h3>
                <p class="card-text">
                    В VK-скине иконки белые (<code>#fff</code>), под цвет текста на синей шапке.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-icons-vk">Показать</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-icons-vk").click(function() {
                        XPopup.open({
                            type: 'inline',
                            skin: 'vk',
                            headerCaption: 'VK скин',
                            headerSubcaption: 'Белые иконки на синей шапке',
                            backBtn: true,
                            headerActions: [{
                                    url: '#',
                                    title: 'Действие 1',
                                    iconClass: 'b-xpopup-ico b-xpopup-ico_question'
                                },
                                {
                                    type: 'separator'
                                },
                                {
                                    url: '#',
                                    title: 'Действие 2'
                                }
                            ],
                            content: '#icons-content'
                        }, this);
                    });
                });
            </script>
        </div>

        <!-- Скин: strong -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Strong скин <a class="anchor-link" href="#icons-strong">#</a></h3>
                <p class="card-text">
                    В Strong-скине иконки чёрные (<code>#000</code>), строгий стиль.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-icons-strong">Показать</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-icons-strong").click(function() {
                        XPopup.open({
                            type: 'inline',
                            skin: 'strong',
                            headerCaption: 'Strong скин',
                            headerSubcaption: 'Чёрные иконки, строгий стиль',
                            backBtn: true,
                            headerActions: [{
                                    url: '#',
                                    title: 'Действие 1',
                                    iconClass: 'b-xpopup-ico b-xpopup-ico_question'
                                },
                                {
                                    type: 'separator'
                                },
                                {
                                    url: '#',
                                    title: 'Действие 2'
                                }
                            ],
                            content: '#icons-content'
                        }, this);
                    });
                });
            </script>
        </div>

        <!-- Скин: lite -->
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Lite скин <a class="anchor-link" href="#icons-lite">#</a></h3>
                <p class="card-text">
                    В Lite-скине иконки белые (<code>#fff</code>) — для тёмного фона изображений.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary b-xpopup-trigger-icons-lite">Показать</button>
                </div>
            </div>
            <script>
                $(document).ready(function() {
                    $(".b-xpopup-trigger-icons-lite").click(function() {
                        XPopup.open({
                            type: 'inline',
                            skin: 'lite',
                            headerCaption: 'Lite скин',
                            headerSubcaption: 'Белые иконки для тёмного фона',
                            backBtn: true,
                            content: '#icons-content'
                        }, this);
                    });
                });
            </script>
        </div>

    </div><!-- /.cards -->

    <!-- ============================================================ -->
    <h2>Использование иконок в headerActions</h2>
    <!-- ============================================================ -->
    <p>
        Для добавления иконок в меню действий используйте поле <code>iconClass</code>
        с полным CSS-классом иконки. Можно использовать как встроенные иконки XPopup.
        В меню, где иконки есть только у части пунктов, колонка иконки резервируется для всех
        пунктов — подписи остаются выровненными. Также можно использовать свои классы
        (например, Font Awesome).
    </p>

    <script>
        printCodeSnippet('javascript', 'Пример headerActions с иконками', `
XPopup.open({
    headerActions: [
        {
            url: '/share',
            title: 'Поделиться',
            iconClass: 'b-xpopup-ico b-xpopup-ico_share'    // встроенная иконка XPopup
        },
        {
            url: '/settings',
            title: 'Настройки',
            iconClass: 'b-xpopup-ico b-xpopup-ico_settings' // встроенная иконка XPopup
        },
        { type: 'separator' },
        {
            url: '/help',
            title: 'Помощь',
            hint: 'Открыть справку'                        // иконка подсказки (b-xpopup-ico_question)
        }
    ]
});
            `);
    </script>

    <!-- ============================================================ -->
    <h2>Создание собственных иконок</h2>
    <!-- ============================================================ -->
    <p>
        Вы можете создать свои иконки, используя тот же подход с <code>mask-image</code>.
        Достаточно определить CSS-класс с SVG-маской и переменной цвета.
    </p>

    <script>
        printCodeSnippet('css', 'Пример создания своей иконки', `
/* Определяем свою иконку: достаточно задать SVG-маску */
.b-xpopup-ico_custom {
    --xpopup-ico-svg: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z' fill='white'/%3E%3C/svg%3E");
}

/* Использование в headerActions */
XPopup.open({
    headerActions: [
        { url: 'mailto:...', title: 'Написать', iconClass: 'b-xpopup-ico b-xpopup-ico_custom' }
    ]
});
            `);
    </script>

    <!-- Скрытый контент для примеров -->
    <div id="icons-content" style="display:none;">
        <div style="padding:10px;">
            <p>Обратите внимание на иконки в шапке этого окна:</p>
            <ul>
                <li><strong>Крестик закрытия</strong> — в правом верхнем углу</li>
                <li><strong>Стрелка «Назад»</strong> — слева в шапке</li>
                <li><strong>Три точки</strong> — меню действий справа</li>
                <li><strong>Знак вопроса</strong> — рядом с пунктом «Действие 1»</li>
            </ul>
            <p>Цвет всех иконок соответствует цветовой схеме выбранного скина.</p>
        </div>
    </div>

</div>
<?php
$pageBody = ob_get_clean();
