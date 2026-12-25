<?php
$pageTitle = "XPopup / Руководство / Свои скины и модификаторы";

ob_start();
?>
<style>
    /* ============================================================
       Демонстрационный скин mybrand (для живой песочницы на странице)
       ============================================================ */

    /* --- Светлая версия: skin: 'mybrand' --- */
    .b-xpopup_skin_mybrand {
        --xpopup_border-radius: 14px;
        --xpopup_background: #ffffff;
        --xpopup_box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.08), 0 16px 40px rgba(15, 23, 42, 0.18);
        --xpopup_padding_base: 20px;

        --xpopup__box_padding: 8px;

        --xpopup__header_height: 52px;
        --xpopup__header_background: #f1f5ff;
        --xpopup__header_color: #1e1b4b;
        --xpopup__header_border-bottom: 1px solid #dbe4ff;
        --xpopup__header_font-size: 15px;
        --xpopup__header_font-weight: 600;

        --xpopup__content_padding: var(--xpopup_padding_base);
        --xpopup__content_color: #1e293b;

        --xpopup__footer_background: #f1f5ff;
        --xpopup__footer_border-top: 1px solid #dbe4ff;
        --xpopup__footer_color: #334155;

        --xpopup__close_type_inside: #6366f1;

        --xpopup__ico_close_color: #6366f1;
        --xpopup__ico_close_color_outside: #ffffff;
        --xpopup__ico_back_color: #4f46e5;
        --xpopup__ico_actions_color: #6366f1;
        --xpopup__ico_question_color: #6366f1;
        --xpopup__ico_arrow_left_color: #6366f1;
        --xpopup__ico_arrow_right_color: #6366f1;
    }

    /* --- Тёмная версия: skin: 'mybrand' + darkMode: 'dark' / 'auto' --- */
    .b-xpopup_skin_mybrand-dark {
        --xpopup_border-radius: 14px;
        --xpopup_background: #141826;
        --xpopup_box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.08), 0 16px 40px rgba(0, 0, 0, 0.5);
        --xpopup_padding_base: 20px;

        --xpopup__box_padding: 8px;

        --xpopup__header_height: 52px;
        --xpopup__header_background: #1d2235;
        --xpopup__header_color: #e0e7ff;
        --xpopup__header_border-bottom: 1px solid #2c3554;
        --xpopup__header_font-size: 15px;
        --xpopup__header_font-weight: 600;

        --xpopup__content_padding: var(--xpopup_padding_base);
        --xpopup__content_color: #e2e8f0;

        --xpopup__footer_background: #1d2235;
        --xpopup__footer_border-top: 1px solid #2c3554;
        --xpopup__footer_color: #cbd5e1;

        --xpopup__close_type_inside: #a5b4fc;

        --xpopup__ico_close_color: #a5b4fc;
        --xpopup__ico_close_color_outside: #ffffff;
        --xpopup__ico_back_color: #a5b4fc;
        --xpopup__ico_actions_color: #a5b4fc;
        --xpopup__ico_question_color: #a5b4fc;
        --xpopup__ico_arrow_left_color: #a5b4fc;
        --xpopup__ico_arrow_right_color: #a5b4fc;

        /* Согласуем вложенные элементы с общими стилями darkMode */
        --xpopup-content-bg: #141826;
        --xpopup-content-text: #e2e8f0;
        --xpopup-content-border: #2c3554;
        --xpopup-input-bg: #1d2235;
        --xpopup-input-text: #e2e8f0;
        --xpopup-input-border: #2c3554;
    }

    /* --- Общий каркас обеих версий --- */
    .b-xpopup_skin_mybrand.b-xpopup__box,
    .b-xpopup_skin_mybrand-dark.b-xpopup__box {
        padding-top: var(--xpopup__box_padding);
        padding-bottom: var(--xpopup__box_padding);
    }

    .b-xpopup_skin_mybrand .b-xpopup__content-container,
    .b-xpopup_skin_mybrand-dark .b-xpopup__content-container {
        position: relative;
        text-align: left;
        min-width: 200px;
        border-radius: var(--xpopup_border-radius);
        box-shadow: var(--xpopup_box-shadow);
        overflow: hidden;
        background: var(--xpopup_background);
    }

    .b-xpopup_skin_mybrand .b-xpopup__content,
    .b-xpopup_skin_mybrand-dark .b-xpopup__content {
        background: var(--xpopup_background);
        padding: var(--xpopup__content_padding);
        color: var(--xpopup__content_color);
        font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
        font-size: 15px;
        line-height: 1.5;
    }

    .b-xpopup_skin_mybrand.b-xpopup_has-header_true .b-xpopup__content,
    .b-xpopup_skin_mybrand-dark.b-xpopup_has-header_true .b-xpopup__content {
        border-top-left-radius: 0 !important;
        border-top-right-radius: 0 !important;
    }
    .b-xpopup_skin_mybrand.b-xpopup_has-footer_true .b-xpopup__content,
    .b-xpopup_skin_mybrand-dark.b-xpopup_has-footer_true .b-xpopup__content {
        border-bottom-left-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
    }
    .b-xpopup_skin_mybrand .b-xpopup__footer-container,
    .b-xpopup_skin_mybrand-dark .b-xpopup__footer-container {
        border-radius: 0;
    }
    .b-xpopup_skin_mybrand.b-xpopup_has-footer_true .b-xpopup__footer-container,
    .b-xpopup_skin_mybrand-dark.b-xpopup_has-footer_true .b-xpopup__footer-container {
        border-bottom-left-radius: var(--xpopup_border-radius);
        border-bottom-right-radius: var(--xpopup_border-radius);
        overflow: hidden;
    }
    .b-xpopup_skin_mybrand .b-xpopup__header,
    .b-xpopup_skin_mybrand-dark .b-xpopup__header {
        border-radius: 0;
        background: var(--xpopup__header_background);
        border-bottom: var(--xpopup__header_border-bottom);
        color: var(--xpopup__header_color);
        font-weight: var(--xpopup__header_font-weight);
        font-size: var(--xpopup__header_font-size);
        padding: 0 calc(var(--xpopup_padding_base) + 30px) 0 var(--xpopup_padding_base);
        height: var(--xpopup__header_height);
        display: flex;
        align-items: center;
        line-height: 1.2;
    }
    .b-xpopup_skin_mybrand.b-xpopup_has-header_true .b-xpopup__header,
    .b-xpopup_skin_mybrand-dark.b-xpopup_has-header_true .b-xpopup__header {
        border-top-left-radius: var(--xpopup_border-radius);
        border-top-right-radius: var(--xpopup_border-radius);
    }
    .b-xpopup_skin_mybrand .b-xpopup__header a,
    .b-xpopup_skin_mybrand-dark .b-xpopup__header a {
        color: var(--xpopup__header_color);
    }
    .b-xpopup_skin_mybrand .b-xpopup__header-caption,
    .b-xpopup_skin_mybrand-dark .b-xpopup__header-caption {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .b-xpopup_skin_mybrand .b-xpopup__header-subcaption,
    .b-xpopup_skin_mybrand-dark .b-xpopup__header-subcaption {
        font-size: 0.78em;
        font-weight: normal;
        opacity: 0.65;
    }
    .b-xpopup_skin_mybrand .b-xpopup__header-icon,
    .b-xpopup_skin_mybrand-dark .b-xpopup__header-icon {
        font-size: 24px;
        width: 28px;
        margin-right: 12px;
        overflow: hidden;
        border-radius: 4px;
        display: inline-flex;
    }
    .b-xpopup_skin_mybrand .b-xpopup__footer,
    .b-xpopup_skin_mybrand-dark .b-xpopup__footer {
        padding: var(--xpopup_padding_base);
        background: var(--xpopup__footer_background);
        color: var(--xpopup__footer_color);
        font-size: 14px;
    }
    .b-xpopup_skin_mybrand.b-xpopup_has-footer_true .b-xpopup__content,
    .b-xpopup_skin_mybrand-dark.b-xpopup_has-footer_true .b-xpopup__content {
        border-bottom: var(--xpopup__footer_border-top);
    }
    .b-xpopup_skin_mybrand .b-xpopup__close_type_inside,
    .b-xpopup_skin_mybrand-dark .b-xpopup__close_type_inside {
        color: var(--xpopup__close_type_inside);
    }
    .b-xpopup_skin_mybrand .b-xpopup-error,
    .b-xpopup_skin_mybrand-dark .b-xpopup-error {
        border-radius: var(--xpopup_border-radius);
    }
    .b-xpopup_skin_mybrand .b-xpopup-error {
        background: #fee2e2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }
    .b-xpopup_skin_mybrand-dark .b-xpopup-error {
        background: #3b1d20;
        border: 1px solid #5c2b30;
        color: #ff8a8a;
    }

    /* ============================================================
       Демонстрационные модификаторы skinMod
       ============================================================ */

    .b-xpopup_skinmod_brand-compact {
        --xpopup_padding_base: 14px;
    }
    .b-xpopup_skinmod_brand-compact .b-xpopup__content {
        padding: 12px 16px !important;
    }
    .b-xpopup_skinmod_brand-compact .b-xpopup__header {
        height: 42px;
        padding-right: 44px;
    }
    .b-xpopup_skinmod_brand-compact .b-xpopup__footer {
        padding: 12px 16px;
    }

    .b-xpopup_skinmod_brand-accent {
        --xpopup__header_color: #ffffff;
        --xpopup__close_type_inside: #ffffff;
        --xpopup__ico_close_color: #ffffff;
        --xpopup__ico_back_color: #ffffff;
        --xpopup__ico_actions_color: #ffffff;
        --xpopup__ico_question_color: #ffffff;
    }
    .b-xpopup_skinmod_brand-accent .b-xpopup__content-container {
        box-shadow: 0 0 0 2px #6366f1, 0 14px 36px rgba(79, 70, 229, 0.35);
    }
    .b-xpopup_skinmod_brand-accent .b-xpopup__header {
        background: linear-gradient(135deg, #4f46e5, #0ea5e9);
        border-bottom-color: transparent;
        color: #ffffff;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .b-xpopup_skinmod_brand-accent .b-xpopup__header a,
    .b-xpopup_skinmod_brand-accent .b-xpopup__header-caption,
    .b-xpopup_skinmod_brand-accent .b-xpopup__header-subcaption {
        color: #ffffff;
    }
    .b-xpopup_skinmod_brand-accent .b-xpopup__footer {
        background: #eef2ff;
        border-top-color: #c7d2fe;
    }
    .b-xpopup_dark-mode_true.b-xpopup_skinmod_brand-accent .b-xpopup__footer {
        background: #1e1b4b;
        border-top-color: #3730a3;
        color: #e0e7ff;
    }
</style>

<div>
    <h1>Свои скины и модификаторы</h1>
    <p class="lead">
        Подробная инструкция о том, как добавить собственный скин XPopup (светлую и тёмную версию)
        и собственный модификатор <code>skinMod</code>. Ядро плагина менять не нужно — достаточно
        написать CSS и правильно назвать классы.
    </p>

    <div class="alert alert-info">
        <strong>Коротко:</strong> имя скина превращается в класс <code>.b-xpopup_skin_&lt;имя&gt;</code>,
        имя модификатора — в <code>.b-xpopup_skinmod_&lt;имя&gt;</code>. Оба класса плагин добавляет
        на корневой бокс окна автоматически по опциям <code>skin</code> и <code>skinMod</code>.
        Для тёмной версии достаточно объявить класс <code>.b-xpopup_skin_&lt;имя&gt;-dark</code> —
        плагин подставит его сам при <code>darkMode: 'dark'</code> или <code>darkMode: 'auto'</code>.
    </div>

    <p><strong>Содержание:</strong></p>
    <ul>
        <li><a href="#how-skins-work">1. Как плагин применяет скин и skinMod</a></li>
        <li><a href="#add-skin">2. Добавляем свой скин (светлая версия)</a></li>
        <li><a href="#add-skin-dark">3. Добавляем тёмную версию скина</a></li>
        <li><a href="#connect-skin">4. Подключаем и используем скин</a></li>
        <li><a href="#add-skinmod">5. Добавляем свой skinMod</a></li>
        <li><a href="#live-demo">6. Живая песочница</a></li>
        <li><a href="#faq">7. Частые вопросы и ошибки</a></li>
    </ul>

    <!-- ============================================================ -->
    <h2 id="how-skins-work">1. Как плагин применяет скин и skinMod</h2>
    <p>
        При открытии окна (и при каждом <code>update()</code>) плагин вычисляет классы оформления
        и добавляет их на корневой бокс окна вместе с базовыми классами <code>b-xpopup</code> и
        <code>b-xpopup__box</code>. Ваши исходные опции при этом не изменяются — пересчёт можно
        безопасно повторять при обновлении окна или смене системной темы.
    </p>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Опция (или data-атрибут)</th>
                    <th>Пример значения</th>
                    <th>Классы на корневом боксе</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>skin</code></td>
                    <td><code>'mybrand'</code></td>
                    <td><code>b-xpopup_skin_mybrand</code></td>
                </tr>
                <tr>
                    <td><code>skin</code> (несколько скинов)</td>
                    <td><code>'mybrand.extra'</code> или <code>['mybrand', 'extra']</code></td>
                    <td><code>b-xpopup_skin_mybrand</code>, <code>b-xpopup_skin_extra</code></td>
                </tr>
                <tr>
                    <td><code>darkMode</code></td>
                    <td><code>'light'</code> / <code>'dark'</code> / <code>'auto'</code></td>
                    <td>
                        Для <code>'dark'</code> (и <code>'auto'</code> при тёмной системной теме):
                        <code>mybrand</code> → <code>mybrand-dark</code> (если ни один скин ещё не заканчивается
                        на <code>-dark</code>) + <code>b-xpopup_dark-mode_true</code>;
                        для <code>'light'</code> — суффикс не добавляется и ставится
                        <code>b-xpopup_dark-mode_false</code>
                    </td>
                </tr>
                <tr>
                    <td><code>skinMod</code></td>
                    <td><code>'my-mod'</code>, <code>'my-mod.second'</code> или <code>['my-mod', 'second']</code></td>
                    <td><code>b-xpopup_skinmod_my-mod</code>, <code>b-xpopup_skinmod_second</code></td>
                </tr>
                <tr>
                    <td><code>extraClass</code></td>
                    <td><code>'my-extra'</code> (несколько — через пробел)</td>
                    <td><code>my-extra</code> — доп. классы на корневом боксе для точечных переопределений
                        (селектор <code>.b-xpopup.my-extra</code>); снимаются при <code>update()</code></td>
                </tr>
                <tr>
                    <td><code>name</code></td>
                    <td><code>'my-theme'</code></td>
                    <td><code>b-xpopup_name_my-theme</code> — именованный класс окна
                        (селектор <code>.b-xpopup.b-xpopup_name_my-theme</code>)</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="alert alert-info">
        <strong>Не обязательно создавать новый скин ради цвета шапки.</strong>
        Задайте окну <code>extraClass</code> (или <code>name</code>) и переопределите на корневом
        боксе переменные <code>--xpopup__header_*</code>: фон, цвет текста, иконок и подзаголовка.
        Для тёмного режима добавьте правило с <code>.b-xpopup_dark-mode_true</code> — при
        <code>darkMode: 'auto'</code> оно переключится само. Живой пример и таблица переменных —
        в разделе
        <a href="<?= pageUrl('examples/skins') ?>#skin-header-color">«Как изменить цвет шапки без нового скина»</a>.
    </div>

    <p><strong>Вложенность элементов окна</strong>, на которую вы будете опираться в CSS:</p>
    <ul>
        <li><code>.b-xpopup.b-xpopup__box.b-xpopup_skin_mybrand.b-xpopup_skinmod_my-mod.b-xpopup_dark-mode_true</code> — корневой бокс окна (здесь висят переменные скина);</li>
        <li><code>.b-xpopup__content-container</code> — контейнер окна со скруглениями и тенью;</li>
        <li><code>.b-xpopup__header</code> — шапка (класс <code>b-xpopup_has-header_true</code> на боксе добавляется только при наличии шапки);</li>
        <li><code>.b-xpopup__content</code> — область контента;</li>
        <li><code>.b-xpopup__footer-container</code> / <code>.b-xpopup__footer</code> — подвал (класс <code>b-xpopup_has-footer_true</code> на боксе при наличии подвала);</li>
        <li><code>.b-xpopup__close_type_inside</code> — кнопка закрытия внутри окна;</li>
        <li><code>.b-xpopup-error</code> — сообщение об ошибке загрузки.</li>
    </ul>

    <div class="alert alert-warning mb-4">
        <strong>Важные правила:</strong>
        <ul class="mb-0">
            <li>Имя скина не должно содержать точку — точка разделяет несколько скинов. Используйте строчные латинские буквы, цифры и дефис: <code>mybrand</code>, <code>my-brand</code>.</li>
            <li>Имя модификатора также не должно содержать точку и пробелы; префикс <code>b-xpopup_skinmod_</code> в опцию не пишется — его добавляет плагин.</li>
            <li>Свой CSS подключайте <strong>после</strong> <code>xpopup.css</code> и <code>xpopup-skins.css</code>: правила с равной специфичностью будут перекрывать встроенные стили за счёт порядка подключения.</li>
            <li>Имя <code>auto</code> зарезервировано плагином для автовыбора системного скина.</li>
        </ul>
    </div>

    <!-- ============================================================ -->
    <h2 id="add-skin">2. Добавляем свой скин (светлая версия)</h2>
    <p>
        Скин — это набор CSS-переменных <code>--xpopup_*</code> / <code>--xpopup__*</code> и правил,
        которые их применяют. Создайте файл, например <code>css/xpopup-mybrand.css</code>, и
        опишите класс <code>.b-xpopup_skin_mybrand</code>.
    </p>

    <script>
        printCodeSnippet('css', 'Светлая версия скина mybrand', `
/* Файл: css/xpopup-mybrand.css
   Подключайте после xpopup.css и xpopup-skins.css */

/* ---------- Переменные скина ---------- */
.b-xpopup_skin_mybrand {
    --xpopup_border-radius: 14px;
    --xpopup_background: #ffffff;
    --xpopup_box-shadow: 0 0 0 1px rgba(15, 23, 42, .08), 0 16px 40px rgba(15, 23, 42, .18);
    --xpopup_padding_base: 20px;

    --xpopup__box_padding: 8px;

    --xpopup__header_height: 52px;
    --xpopup__header_background: #f1f5ff;
    --xpopup__header_color: #1e1b4b;
    --xpopup__header_border-bottom: 1px solid #dbe4ff;
    --xpopup__header_font-size: 15px;
    --xpopup__header_font-weight: 600;

    --xpopup__content_padding: var(--xpopup_padding_base);
    --xpopup__content_color: #1e293b;

    --xpopup__footer_background: #f1f5ff;
    --xpopup__footer_border-top: 1px solid #dbe4ff;
    --xpopup__footer_color: #334155;

    --xpopup__close_type_inside: #6366f1;

    --xpopup__ico_close_color: #6366f1;
    --xpopup__ico_close_color_outside: #ffffff;
    --xpopup__ico_back_color: #4f46e5;
    --xpopup__ico_actions_color: #6366f1;
    --xpopup__ico_question_color: #6366f1;
    --xpopup__ico_arrow_left_color: #6366f1;
    --xpopup__ico_arrow_right_color: #6366f1;
}

/* ---------- Отступы вокруг контейнера ---------- */
.b-xpopup_skin_mybrand.b-xpopup__box {
    padding-top: var(--xpopup__box_padding);
    padding-bottom: var(--xpopup__box_padding);
}

/* ---------- Контейнер и контент ---------- */
.b-xpopup_skin_mybrand .b-xpopup__content-container {
    position: relative;
    text-align: left;
    min-width: 200px;
    border-radius: var(--xpopup_border-radius);
    box-shadow: var(--xpopup_box-shadow);
    overflow: hidden;
    background: var(--xpopup_background);
}
.b-xpopup_skin_mybrand .b-xpopup__content {
    background: var(--xpopup_background);
    padding: var(--xpopup__content_padding);
    color: var(--xpopup__content_color);
    font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
    font-size: 15px;
    line-height: 1.5;
}

/* ---------- Скругления при наличии шапки и подвала ---------- */
.b-xpopup_skin_mybrand.b-xpopup_has-header_true .b-xpopup__content {
    border-top-left-radius: 0 !important;
    border-top-right-radius: 0 !important;
}
.b-xpopup_skin_mybrand.b-xpopup_has-footer_true .b-xpopup__content {
    border-bottom-left-radius: 0 !important;
    border-bottom-right-radius: 0 !important;
}
.b-xpopup_skin_mybrand .b-xpopup__footer-container {
    border-radius: 0;
}
.b-xpopup_skin_mybrand.b-xpopup_has-footer_true .b-xpopup__footer-container {
    border-bottom-left-radius: var(--xpopup_border-radius);
    border-bottom-right-radius: var(--xpopup_border-radius);
    overflow: hidden;
}
.b-xpopup_skin_mybrand .b-xpopup__header {
    border-radius: 0;
}
.b-xpopup_skin_mybrand.b-xpopup_has-header_true .b-xpopup__header {
    border-top-left-radius: var(--xpopup_border-radius);
    border-top-right-radius: var(--xpopup_border-radius);
}

/* ---------- Шапка ---------- */
.b-xpopup_skin_mybrand .b-xpopup__header {
    background: var(--xpopup__header_background);
    border-bottom: var(--xpopup__header_border-bottom);
    color: var(--xpopup__header_color);
    font-weight: var(--xpopup__header_font-weight);
    font-size: var(--xpopup__header_font-size);
    padding: 0 calc(var(--xpopup_padding_base) + 30px) 0 var(--xpopup_padding_base);
    height: var(--xpopup__header_height);
    display: flex;
    align-items: center;
    line-height: 1.2;
}
.b-xpopup_skin_mybrand .b-xpopup__header a {
    color: var(--xpopup__header_color);
}
.b-xpopup_skin_mybrand .b-xpopup__header-caption {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.b-xpopup_skin_mybrand .b-xpopup__header-subcaption {
    font-size: .78em;
    font-weight: normal;
    opacity: .65;
}
.b-xpopup_skin_mybrand .b-xpopup__header-icon {
    font-size: 24px;
    width: 28px;
    margin-right: 12px;
    overflow: hidden;
    border-radius: 4px;
    display: inline-flex;
}

/* ---------- Подвал ---------- */
.b-xpopup_skin_mybrand .b-xpopup__footer {
    padding: var(--xpopup_padding_base);
    background: var(--xpopup__footer_background);
    color: var(--xpopup__footer_color);
    font-size: 14px;
}
.b-xpopup_skin_mybrand.b-xpopup_has-footer_true .b-xpopup__content {
    border-bottom: var(--xpopup__footer_border-top);
}

/* ---------- Кнопка закрытия и ошибки ---------- */
.b-xpopup_skin_mybrand .b-xpopup__close_type_inside {
    color: var(--xpopup__close_type_inside);
}
.b-xpopup_skin_mybrand .b-xpopup-error {
    border-radius: var(--xpopup_border-radius);
    background: #fee2e2;
    border: 1px solid #fecaca;
    color: #991b1b;
}
.b-xpopup_skin_mybrand .b-xpopup-error a {
    color: #991b1b;
}
        `);
    </script>

    <p>
        Этого достаточно для базового окна. При желании можно добавить более специфичные правила
        для типов <code>image</code> / <code>iframe</code> (например, прозрачный фон или акцентную
        кнопку закрытия) — по аналогии со встроенным скином <code>lite</code>.
    </p>

    <!-- ============================================================ -->
    <h2 id="add-skin-dark">3. Добавляем тёмную версию скина</h2>
    <p>
        Ключевой момент: при <code>darkMode: 'dark'</code> или <code>darkMode: 'auto'</code> плагин
        <strong>не добавляет</strong> к боксу оба класса одновременно. Он заменяет имя первого скина
        на <code>имя-dark</code> (если ни одно имя в <code>skin</code> ещё не заканчивается на
        <code>-dark</code>). Поэтому тёмной версии нужен отдельный класс
        <code>.b-xpopup_skin_mybrand-dark</code> с полным набором правил.
    </p>

    <p>
        Проще всего продублировать блок светлой версии, заменить
        <code>.b-xpopup_skin_mybrand</code> на <code>.b-xpopup_skin_mybrand-dark</code> и поменять
        цвета. Ниже — готовый тёмный блок для нашего примера:
    </p>

    <script>
        printCodeSnippet('css', 'Тёмная версия скина mybrand', `
/* ---------- Переменные тёмной версии ---------- */
.b-xpopup_skin_mybrand-dark {
    --xpopup_border-radius: 14px;
    --xpopup_background: #141826;
    --xpopup_box-shadow: 0 0 0 1px rgba(255, 255, 255, .08), 0 16px 40px rgba(0, 0, 0, .5);
    --xpopup_padding_base: 20px;

    --xpopup__box_padding: 8px;

    --xpopup__header_height: 52px;
    --xpopup__header_background: #1d2235;
    --xpopup__header_color: #e0e7ff;
    --xpopup__header_border-bottom: 1px solid #2c3554;
    --xpopup__header_font-size: 15px;
    --xpopup__header_font-weight: 600;

    --xpopup__content_padding: var(--xpopup_padding_base);
    --xpopup__content_color: #e2e8f0;

    --xpopup__footer_background: #1d2235;
    --xpopup__footer_border-top: 1px solid #2c3554;
    --xpopup__footer_color: #cbd5e1;

    --xpopup__close_type_inside: #a5b4fc;

    --xpopup__ico_close_color: #a5b4fc;
    --xpopup__ico_close_color_outside: #ffffff;
    --xpopup__ico_back_color: #a5b4fc;
    --xpopup__ico_actions_color: #a5b4fc;
    --xpopup__ico_question_color: #a5b4fc;
    --xpopup__ico_arrow_left_color: #a5b4fc;
    --xpopup__ico_arrow_right_color: #a5b4fc;

    /* Цвета для общих правил darkMode внутри контента (формы, таблицы и т.п.) */
    --xpopup-content-bg: #141826;
    --xpopup-content-text: #e2e8f0;
    --xpopup-content-border: #2c3554;
    --xpopup-input-bg: #1d2235;
    --xpopup-input-text: #e2e8f0;
    --xpopup-input-border: #2c3554;
}

/* ---------- Каркас тёмной версии ---------- */
.b-xpopup_skin_mybrand-dark.b-xpopup__box {
    padding-top: var(--xpopup__box_padding);
    padding-bottom: var(--xpopup__box_padding);
}
.b-xpopup_skin_mybrand-dark .b-xpopup__content-container {
    position: relative;
    text-align: left;
    min-width: 200px;
    border-radius: var(--xpopup_border-radius);
    box-shadow: var(--xpopup_box-shadow);
    overflow: hidden;
    background: var(--xpopup_background);
}
.b-xpopup_skin_mybrand-dark .b-xpopup__content {
    background: var(--xpopup_background);
    padding: var(--xpopup__content_padding);
    color: var(--xpopup__content_color);
    font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
    font-size: 15px;
    line-height: 1.5;
}
.b-xpopup_skin_mybrand-dark.b-xpopup_has-header_true .b-xpopup__content {
    border-top-left-radius: 0 !important;
    border-top-right-radius: 0 !important;
}
.b-xpopup_skin_mybrand-dark.b-xpopup_has-footer_true .b-xpopup__content {
    border-bottom-left-radius: 0 !important;
    border-bottom-right-radius: 0 !important;
}
.b-xpopup_skin_mybrand-dark .b-xpopup__footer-container {
    border-radius: 0;
}
.b-xpopup_skin_mybrand-dark.b-xpopup_has-footer_true .b-xpopup__footer-container {
    border-bottom-left-radius: var(--xpopup_border-radius);
    border-bottom-right-radius: var(--xpopup_border-radius);
    overflow: hidden;
}
.b-xpopup_skin_mybrand-dark .b-xpopup__header {
    border-radius: 0;
    background: var(--xpopup__header_background);
    border-bottom: var(--xpopup__header_border-bottom);
    color: var(--xpopup__header_color);
    font-weight: var(--xpopup__header_font-weight);
    font-size: var(--xpopup__header_font-size);
    padding: 0 calc(var(--xpopup_padding_base) + 30px) 0 var(--xpopup_padding_base);
    height: var(--xpopup__header_height);
    display: flex;
    align-items: center;
    line-height: 1.2;
}
.b-xpopup_skin_mybrand-dark.b-xpopup_has-header_true .b-xpopup__header {
    border-top-left-radius: var(--xpopup_border-radius);
    border-top-right-radius: var(--xpopup_border-radius);
}
.b-xpopup_skin_mybrand-dark .b-xpopup__header a {
    color: var(--xpopup__header_color);
}
.b-xpopup_skin_mybrand-dark .b-xpopup__header-caption {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.b-xpopup_skin_mybrand-dark .b-xpopup__header-subcaption {
    font-size: .78em;
    font-weight: normal;
    opacity: .65;
}
.b-xpopup_skin_mybrand-dark .b-xpopup__header-icon {
    font-size: 24px;
    width: 28px;
    margin-right: 12px;
    overflow: hidden;
    border-radius: 4px;
    display: inline-flex;
}
.b-xpopup_skin_mybrand-dark .b-xpopup__footer {
    padding: var(--xpopup_padding_base);
    background: var(--xpopup__footer_background);
    color: var(--xpopup__footer_color);
    font-size: 14px;
}
.b-xpopup_skin_mybrand-dark.b-xpopup_has-footer_true .b-xpopup__content {
    border-bottom: var(--xpopup__footer_border-top);
}
.b-xpopup_skin_mybrand-dark .b-xpopup__close_type_inside {
    color: var(--xpopup__close_type_inside);
}
.b-xpopup_skin_mybrand-dark .b-xpopup-error {
    border-radius: var(--xpopup_border-radius);
    background: #3b1d20;
    border: 1px solid #5c2b30;
    color: #ff8a8a;
}
.b-xpopup_skin_mybrand-dark .b-xpopup-error a {
    color: #ff8a8a;
}
        `);
    </script>

    <div class="alert alert-secondary">
        <strong>Совет:</strong> чтобы не дублировать геометрию, общий каркас можно сгруппировать через
        <code>:is(.b-xpopup_skin_mybrand, .b-xpopup_skin_mybrand-dark) .b-xpopup__content { ... }</code>,
        оставив в отдельных блоках только переменные цветов и отступов. Главное — не забудьте
        указать <code>background</code> у <code>.b-xpopup__content</code> для тёмного класса:
        общие правила <code>b-xpopup_dark-mode_true</code> из <code>xpopup.css</code> тоже задают фон
        контента, и ваш файл, подключённый позже, должен их перекрывать.
    </div>

    <!-- ============================================================ -->
    <h2 id="connect-skin">4. Подключаем и используем скин</h2>

    <script>
        printCodeSnippet('html', 'Порядок подключения CSS', `
<link rel="stylesheet" href="assets/xpopup/src/css/xpopup.css">
<link rel="stylesheet" href="assets/xpopup/src/css/xpopup-icons.css">
<link rel="stylesheet" href="assets/xpopup/src/css/xpopup-skins.css">
<link rel="stylesheet" href="css/xpopup-mybrand.css"> <!-- ваш скин -->
        `);
    </script>

    <script>
        printCodeSnippet('javascript', 'Использование в JS', `
// Светлая версия
XPopup.open({
    skin: 'mybrand',
    headerCaption: 'Окно mybrand',
    content: '#my-content'
});

// Тёмная версия: плагин сам превратит mybrand в mybrand-dark
XPopup.open({
    skin: 'mybrand',
    darkMode: 'dark',
    headerCaption: 'Окно mybrand-dark',
    content: '#my-content'
});

// Следует системной теме и переключает уже открытые окна на лету
XPopup.open({
    skin: 'mybrand',
    darkMode: 'auto',
    headerCaption: 'Окно mybrand auto',
    content: '#my-content'
});

// Скин по умолчанию для всех новых окон
XPopup.setGlobalSettings({
    common: { skin: 'mybrand', darkMode: 'auto' }
});

// Переключить оформление уже открытого окна
XPopup.update({ skin: 'mybrand', darkMode: 'light' });
        `);
    </script>

    <script>
        printCodeSnippet('html', 'Использование через data-атрибуты', `
<a href="#my-content"
   data-xpopup-open
   data-xpopup-type="inline"
   data-xpopup-skin="mybrand"
   data-xpopup-dark-mode="dark"
   data-xpopup-header-caption="Окно mybrand">
    Открыть своё окно
</a>
        `);
    </script>

    <div class="alert alert-info">
        <strong>Про <code>skin: 'auto'</code>:</strong> это встроенное сопоставление платформы со
        штатным скином (<code>ios</code>, <code>material3</code>, <code>windows</code>,
        <code>linux-gnome</code>, <code>macos</code>, <code>default</code>). Свой скин в этой карте
        не участвует, поэтому передавайте его имя явно (<code>skin: 'mybrand'</code>) или задайте
        через <code>setGlobalSettings</code>.
    </div>

    <!-- ============================================================ -->
    <h2 id="add-skinmod">5. Добавляем свой модификатор skinMod</h2>
    <p>
        Модификатор — это дополнительный класс на корневом боксе, который накладывается поверх любого
        скина и меняет отдельные детали: отступы, высоту шапки, границы, акценты, анимации.
        В отличие от скина, модификатор не заменяет его класс, а дополняет.
    </p>

    <p>Правила именования и применения:</p>
    <ul>
        <li>имя опции <code>skinMod</code> превращается в класс <code>.b-xpopup_skinmod_&lt;имя&gt;</code>;</li>
        <li>несколько модификаторов передаются через точку (<code>'a.b'</code>) или массивом (<code>['a', 'b']</code>);</li>
        <li>в HTML-атрибутах: <code>data-xpopup-skin-mod="my-mod.second"</code>;</li>
        <li>точек, пробелов и префикса <code>b-xpopup_skinmod_</code> в имени быть не должно;</li>
        <li>при <code>update()</code> плагин снимает старые классы модификаторов и ставит новые, так что
            переключать их можно на лету.</li>
    </ul>

    <p>
        Модификаторы <strong>не получают</strong> суффикс <code>-dark</code> автоматически. Если
        модификатор должен выглядеть по-разному в светлой и тёмной теме, используйте в селекторе
        класс <code>.b-xpopup_dark-mode_true</code> или тёмный класс скина
        <code>.b-xpopup_skin_mybrand-dark</code>.
    </p>

    <script>
        printCodeSnippet('css', 'Примеры своих модификаторов', `
/* Файл: css/xpopup-mymods.css — подключайте после xpopup-skins.css */

/* Вариант 1: компактные отступы и невысокая шапка.
   Можно менять переменные скина — они унаследуются контентом и шапкой. */
.b-xpopup_skinmod_brand-compact {
    --xpopup_padding_base: 14px;
}
.b-xpopup_skinmod_brand-compact .b-xpopup__content {
    padding: 12px 16px !important;
}
.b-xpopup_skinmod_brand-compact .b-xpopup__header {
    height: 42px;
    padding-right: 44px;
}
.b-xpopup_skinmod_brand-compact .b-xpopup__footer {
    padding: 12px 16px;
}

/* Вариант 2: акцентная рамка и градиентная шапка. */
.b-xpopup_skinmod_brand-accent {
    --xpopup__header_color: #ffffff;
    --xpopup__close_type_inside: #ffffff;
    --xpopup__ico_close_color: #ffffff;
    --xpopup__ico_back_color: #ffffff;
    --xpopup__ico_actions_color: #ffffff;
    --xpopup__ico_question_color: #ffffff;
}
.b-xpopup_skinmod_brand-accent .b-xpopup__content-container {
    box-shadow: 0 0 0 2px #6366f1, 0 14px 36px rgba(79, 70, 229, .35);
}
.b-xpopup_skinmod_brand-accent .b-xpopup__header {
    background: linear-gradient(135deg, #4f46e5, #0ea5e9);
    border-bottom-color: transparent;
    color: #ffffff;
    text-transform: uppercase;
    letter-spacing: .03em;
}
.b-xpopup_skinmod_brand-accent .b-xpopup__header a,
.b-xpopup_skinmod_brand-accent .b-xpopup__header-caption,
.b-xpopup_skinmod_brand-accent .b-xpopup__header-subcaption {
    color: #ffffff;
}

/* Вариант 2 в тёмной теме — отдельное правило по классу darkMode */
.b-xpopup_dark-mode_true.b-xpopup_skinmod_brand-accent .b-xpopup__footer {
    background: #1e1b4b;
    border-top-color: #3730a3;
    color: #e0e7ff;
}
        `);
    </script>

    <div class="alert alert-secondary">
        <strong>Специфичность:</strong> селектор модификатора
        <code>.b-xpopup_skinmod_my-mod .b-xpopup__content</code> имеет ту же специфичность, что и
        <code>.b-xpopup_skin_mybrand .b-xpopup__content</code>, поэтому работает порядок подключения CSS.
        Если ваш файл подключён раньше <code>xpopup-skins.css</code>, увеличьте специфичность
        (например, <code>.b-xpopup.b-xpopup_skinmod_my-mod .b-xpopup__content</code>) или используйте
        <code>!important</code>.
    </div>

    <script>
        printCodeSnippet('javascript', 'Использование skinMod', `
// Один модификатор
XPopup.open({
    skin: 'mybrand',
    skinMod: 'brand-compact',
    headerCaption: 'Компактное окно',
    content: '#my-content'
});

// Несколько модификаторов через точку
XPopup.open({
    skin: 'mybrand',
    skinMod: 'brand-compact.brand-accent',
    headerCaption: 'Компактное акцентное окно',
    content: '#my-content'
});

// Или массивом
XPopup.open({
    skin: 'mybrand',
    skinMod: ['brand-compact', 'brand-accent'],
    headerCaption: 'То же самое массивом',
    content: '#my-content'
});

// Смена модификаторов у открытого окна (старые классы снимутся)
XPopup.update({ skinMod: 'brand-accent' });
        `);
    </script>

    <script>
        printCodeSnippet('html', 'skinMod через data-атрибут', `
<a href="#my-content"
   data-xpopup-open
   data-xpopup-type="inline"
   data-xpopup-skin="mybrand"
   data-xpopup-skin-mod="brand-compact.brand-accent"
   data-xpopup-header-caption="Окно с модификаторами">
    Открыть окно с модификаторами
</a>
        `);
    </script>

    <!-- ============================================================ -->
    <h2 id="live-demo">6. Живая песочница</h2>
    <p>
        На этой странице подключены примеры скина <code>mybrand</code> и модификаторов
        <code>brand-compact</code> / <code>brand-accent</code> (CSS страницы находится после стилей
        плагина, поэтому всё работает сразу). Попробуйте кнопки — окна откроются с описанными выше
        классами и являются обычными окнами XPopup.
    </p>

    <div class="cards">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Скин <code>mybrand</code> и его тёмная версия <a class="anchor-link" href="#demo-skin">#</a></h3>
                <p class="card-text">
                    Светлая версия (<code>darkMode: 'light'</code>), принудительно тёмная
                    (<code>darkMode: 'dark'</code>) и автоматическая по системной теме
                    (<code>darkMode: 'auto'</code>). Во всех случаях используется один и тот же
                    <code>skin: 'mybrand'</code>.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary js-custom-skin-demo" data-dark="light" data-caption="mybrand + darkMode: 'light'">darkMode: 'light'</button>
                    <button class="btn btn-xs btn-primary js-custom-skin-demo" data-dark="dark" data-caption="mybrand + darkMode: 'dark'">darkMode: 'dark'</button>
                    <button class="btn btn-xs btn-primary js-custom-skin-demo" data-dark="auto" data-caption="mybrand + darkMode: 'auto'">darkMode: 'auto'</button>
                </div>
            </div>
            <script>
                printCodeSnippet('javascript', 'Демо скина mybrand', `
XPopup.open({
    type: 'inline',
    skin: 'mybrand',
    darkMode: 'dark',               // 'light' | 'dark' | 'auto'
    headerCaption: "mybrand + darkMode: 'dark'",
    content: '#custom-skins-demo-content',
    footerActions: [
        { xtype: 'close', text: 'Закрыть', classes: 'btn btn-sm btn-primary' }
    ]
});
                `);
            </script>
        </div>

        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Свои модификаторы <code>skinMod</code> <a class="anchor-link" href="#demo-skinmod">#</a></h3>
                <p class="card-text">
                    Модификаторы накладываются поверх скина и комбинируются через точку. Последняя кнопка
                    показывает связку скина, модификаторов и автотемы.
                </p>
                <div>
                    <button class="btn btn-xs btn-primary js-custom-skin-demo" data-dark="light" data-skinmod="brand-compact" data-caption="mybrand + brand-compact">brand-compact</button>
                    <button class="btn btn-xs btn-primary js-custom-skin-demo" data-dark="light" data-skinmod="brand-accent" data-caption="mybrand + brand-accent">brand-accent</button>
                    <button class="btn btn-xs btn-primary js-custom-skin-demo" data-dark="light" data-skinmod="brand-compact.brand-accent" data-caption="mybrand + оба модификатора">brand-compact + brand-accent</button>
                    <button class="btn btn-xs btn-primary js-custom-skin-demo" data-dark="auto" data-skinmod="brand-compact.brand-accent" data-caption="mybrand + darkMode: 'auto' + моды">Всё вместе + auto</button>
                </div>
            </div>
            <script>
                printCodeSnippet('javascript', 'Демо skinMod', `
XPopup.open({
    type: 'inline',
    skin: 'mybrand',
    darkMode: 'auto',
    skinMod: 'brand-compact.brand-accent',
    headerCaption: "mybrand + darkMode: 'auto' + моды",
    content: '#custom-skins-demo-content',
    footerActions: [
        { xtype: 'close', text: 'Закрыть', classes: 'btn btn-sm btn-primary' }
    ]
});
                `);
            </script>
        </div>
    </div>

    <!-- ============================================================ -->
    <h2 id="faq">7. Частые вопросы и ошибки</h2>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Симптом</th>
                    <th>Причина и решение</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Скин не применяется</td>
                    <td>
                        Проверьте точное имя класса <code>.b-xpopup_skin_имя</code> (регистр важен),
                        отсутствие точек в имени и что ваш CSS подключён после
                        <code>xpopup-skins.css</code>. В DevTools на корневом боксе окна должен быть
                        класс <code>b-xpopup_skin_имя</code>.
                    </td>
                </tr>
                <tr>
                    <td><code>darkMode: 'dark'</code> не включает тёмную версию скина</td>
                    <td>
                        Плагин ищет класс с суффиксом <code>-dark</code>: для <code>skin: 'mybrand'</code>
                        нужен <code>.b-xpopup_skin_mybrand-dark</code>. Если в <code>skin</code> уже есть
                        имя, заканчивающееся на <code>-dark</code>, суффикс не добавляется. При нескольких
                        скинах <code>-dark</code> добавляется к первому.
                    </td>
                </tr>
                <tr>
                    <td><code>darkMode: 'auto'</code> не реагирует на смену темы</td>
                    <td>
                        Убедитесь, что у окна (или в <code>setGlobalSettings</code>) задано именно
                        <code>darkMode: 'auto'</code>, а не <code>'light'</code>/<code>'dark'</code>.
                        Плагин слушает <code>prefers-color-scheme: dark</code> через <code>matchMedia</code>;
                        если <code>matchMedia</code> недоступен, используется светлая тема.
                    </td>
                </tr>
                <tr>
                    <td>Модификатор не переопределяет стиль скина</td>
                    <td>
                        Равенство специфичности решает порядок подключения CSS. Подключите свои правила
                        после <code>xpopup-skins.css</code> или усильте селектор
                        (<code>.b-xpopup.b-xpopup_skinmod_имя ...</code>) / используйте <code>!important</code>.
                    </td>
                </tr>
                <tr>
                    <td>Модификатор не меняется в тёмной теме</td>
                    <td>
                        <code>skinMod</code> не имеет автоматической пары <code>-dark</code>. Добавьте
                        правило с <code>.b-xpopup_dark-mode_true.b-xpopup_skinmod_имя</code> или
                        <code>.b-xpopup_skin_mybrand-dark.b-xpopup_skinmod_имя</code>.
                    </td>
                </tr>
                <tr>
                    <td>Нужно поменять только цвет шапки (без нового скина)</td>
                    <td>
                        Передайте окну <code>extraClass: 'my-theme'</code> (или <code>name: 'my-theme'</code>)
                        и переопределите на корневом боксе <code>--xpopup__header_background</code>,
                        <code>--xpopup__header_color</code>, <code>--xpopup__header_icon_color</code>,
                        <code>--xpopup__header_subcaption_color</code>. Тёмный режим — отдельное правило
                        с <code>.b-xpopup_dark-mode_true</code>. Не задавайте эти переменные в
                        <code>:root</code>: скин объявляет их прямо на боксе и перекроет унаследованное значение.
                    </td>
                </tr>
                <tr>
                    <td><code>skin: 'auto'</code> не выбирает мой скин</td>
                    <td>
                        <code>'auto'</code> — встроенная карта платформ. Указывайте свой скин явно:
                        <code>skin: 'mybrand'</code>, либо сделайте его скином по умолчанию через
                        <code>XPopup.setGlobalSettings({ common: { skin: 'mybrand' } })</code>.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <p>
        Готовые встроенные скины и модификаторы можно посмотреть в исходниках
        <code>assets/xpopup/src/css/xpopup-skins.css</code> и на странице
        <a href="<?= pageUrl('examples/skins') ?>">Скины и модификаторы</a>.
    </p>

    <!-- Скрытый контент для демо -->
    <div id="custom-skins-demo-content" style="display:none;">
        <div>
            <h4>Свой скин работает</h4>
            <p>
                Это окно открыто с опцией <code>skin: 'mybrand'</code>. В шапке и подвале используются
                переменные <code>--xpopup__header_*</code> и <code>--xpopup__footer_*</code>, а в
                контенте — <code>--xpopup__content_padding</code> и <code>--xpopup__content_color</code>.
                <a href="#" onclick="return false;">Пример ссылки</a>.
            </p>
            <p class="mb-0">
                Проверьте: скругления, цвета, тень, отступы и кнопку закрытия. При
                <code>darkMode: 'dark'</code> или <code>'auto'</code> подставляется класс
                <code>b-xpopup_skin_mybrand-dark</code>.
            </p>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $(".js-custom-skin-demo").click(function() {
            var $btn = $(this);
            XPopup.open({
                type: 'inline',
                skin: 'mybrand',
                darkMode: $btn.attr("data-dark"),
                skinMod: $btn.data("skinmod") || "",
                headerCaption: $btn.data("caption"),
                headerSubcaption: 'Скин mybrand из руководства',
                content: '#custom-skins-demo-content',
                footerActions: [
                    { xtype: 'close', text: 'Закрыть', classes: 'btn btn-sm btn-primary' }
                ]
            }, this);
        });
    });
</script>
<?php

$pageBody = ob_get_clean();
