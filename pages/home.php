<?php
$pageTitle = "Xpopup — лёгкие всплывающие окна для любого контента";

ob_start();
?>
<div>

    <!-- ============================================================ -->
    <!-- ШАПКА СТРАНИЦЫ -->
    <!-- ============================================================ -->

    <div class="xpopup-hero">
        <div class="xpopup-hero__left">
            <div class="xpopup-hero__logo"><img src="logo.svg" width="200" /></div>
            <h1 class="xpopup-hero__title">
                Лёгкие всплывающие окна<br /> для любого контента
            </h1>
            <h2 class="xpopup-hero__lead">
                Изображения, видео, формы, AJAX, iframe —<br /> всё, что нужно, в удобном модальном окне
            </h2>
        </div>
        <div class="xpopup-hero__right">

        </div>
    </div>
</div>


<!-- ============================================================ -->
<!-- БЫСТРЫЕ ПРИМЕРЫ -->
<!-- ============================================================ -->

<div class="row">
    <div class="col-md-8">
        <h2>Особенности</h2>


        <!-- Группа 1: Основное -->
        <h4 style="margin-top: 20px;">🚀 Основные возможности</h4>
        <ul>
            <li>⚡ Быстрый, лёгкий (~25 KB gzip), простой в использовании</li>
            <li>📦 Не требует внешних зависимостей (кроме jQuery)</li>
            <li>🔄 Поддержка типов контента: inline, iframe, image, ajax, а также галерея изображений</li>
            <li>🎯 Автоопределение типа контента по URL</li>
        </ul>

        <!-- Группа 2: Настройка -->
        <h4 style="margin-top: 15px;">🎛️ Гибкая настройка</h4>
        <ul>
            <li>🏷️ Полная конфигурация через <code>data-</code> атрибуты элемента-триггера</li>
            <li>📄 Управление через <code>data-</code> атрибуты внутри контента (<code>.b-xpopup-data-container</code>)</li>
            <li>🎨 22 готовых скина (11 светлых + 11 тёмных): default, vk, ios, material3, ya, gos, strong, lite, windows, linux-gnome, macos</li>
            <li>🔧 Модификаторы скинов: <code>no-border</code>, <code>header-center</code>, <code>header-bold</code> и другие</li>
            <li>🌍 Интернационализация (i18n): русский и английский; свой словарь и <code>t()</code> для своих строк</li>
            <li>🌙 Тёмная тема (Dark Mode): <code>darkMode: 'dark'</code> переключает скин на тёмную версию, <code>darkMode: 'light'</code> — светлая, <code>darkMode: 'auto'</code> следует системной теме и переключает открытые окна на лету</li>
            <li>🖥️ Системный скин под платформу: <code>skin: 'auto'</code> выбирает iOS, Material 3 (Android), Windows, Linux GNOME или macOS</li>
        </ul>

        <!-- Группа 3: Внешний вид и анимации -->
        <h4 style="margin-top: 15px;">✨ Внешний вид и анимации</h4>
        <ul>
            <li>📐 Автоматический подбор оптимальных размеров и позиции окна</li>
            <li>🎬 Web Animations API: плавные анимации открытия/закрытия (fade, slide, zoom)</li>
            <li>📏 Плавное изменение размеров окна при <code>update()</code>, смене опций, переходах по цепочке и «Назад» (<code>resizeAnimation</code>)</li>
            <li>🎭 Раздельная анимация окна и фона</li>
            <li>📱 Адаптивный дизайн (responsive режим для мобильных устройств и боковые отступы компактных окон)</li>
            <li>🖼️ Настройка заголовка, иконки, подвала с кнопками</li>
        </ul>

        <!-- Группа 4: Галерея и изображения -->
        <h4 style="margin-top: 15px;">🖼️ Галерея и изображения</h4>
        <ul>
            <li>🔢 Галерея изображений в одном окне: счётчик, стрелки, клавиатура и свайпы</li>
            <li>👆 Плавное листание с drag-свайпом, доводкой и возвратом на краях</li>
            <li>📦 Предзагрузка соседних изображений (5 вперёд, 2 назад)</li>
            <li>💾 Кэширование загруженных изображений</li>
        </ul>

        <!-- Группа 5: API и события -->
        <h4 style="margin-top: 15px;">🔌 API и расширение</h4>
        <ul>
            <li>💻 Полноценный API для программного управления (<code>XPopup.open()</code>, <code>XPopup.close()</code>)</li>
            <li>📡 Система событий жизненного цикла (открытие, закрытие, загрузка контента)</li>
            <li>🔌 Плагинная архитектура для расширения функциональности</li>
            <li>🔄 Поддержка History API и уникальных URL для каждого окна</li>
            <li>📜 Навигация по стеку открытых окон, кнопка «Назад»</li>
        </ul>
        <p class="text-muted small mb-0">
            API публикуется как глобальный объект <code>XPopup</code> (<code>window.XPopup</code>).
            Старый алиас <code>$.xpopup</code> оставлен как deprecated.
        </p>

        <!-- Группа 6: Дополнительно -->
        <h4 style="margin-top: 15px;">⚙️ Дополнительные возможности</h4>
        <ul>
            <li>⏳ Два режима загрузчика: спиннер (на весь экран) и оверлей (внутри окна)</li>
            <li>🎭 Placeholder (skeleton screen) для имитации мгновенной загрузки</li>
            <li>🔒 Модальный режим (запрет закрытия по клику на фон)</li>
            <li>♿ Доступность: <code>role="dialog"</code>, <code>aria-modal="true"</code>, <code>aria-labelledby</code>/<code>aria-label</code> и <code>aria-hidden</code> на фоне</li>
            <li>⌨️ Управление с клавиатуры: <code>Esc</code>, <code>Tab</code>, <code>Enter</code>/<code>Space</code> для кнопок, стрелки ←/→ для галереи</li>
            <li>🎯 Управление фокусом: перенос в диалог при открытии и возврат на триггер при закрытии (без прокрутки)</li>
            <li>📥 Скачивание изображений и кнопка "Поделиться" (Web Share API)</li>
        </ul>
    </div>

    <!-- ============================================================ -->
    <!-- ПРАВАЯ КОЛОНКА: БЫСТРЫЕ ПРИМЕРЫ -->
    <!-- ============================================================ -->

    <div class="col-md-4">
        <div class="quick-examples">
            <h4>🎬 Быстрые примеры</h4>
            <p class="text-muted" style="font-size: 13px;">Нажмите на любой пример — окно откроется сразу</p>

            <!-- Пример 1: Простой inline -->
            <div class="quick-example-item">
                <button class="btn btn-sm btn-outline-primary quick-example-btn" onclick="XPopup.open({ type:'inline', headerCaption:'Простой inline', content:'#quick-inline-content' })">
                    📄 Простой inline
                </button>
                <span class="quick-example-desc">Текстовый контент со страницы</span>
            </div>

            <!-- Пример 2: Изображение -->
            <div class="quick-example-item">
                <button class="btn btn-sm btn-outline-primary quick-example-btn" onclick="XPopup.open({ type:'image', content:'assets/images/example1/1.jpg', headerCaption:'Пример изображения' })">
                    🖼️ Просмотр изображения
                </button>
                <span class="quick-example-desc">С затемнением фона и кнопкой закрытия</span>
            </div>

            <!-- Пример 3: AJAX -->
            <div class="quick-example-item">
                <button class="btn btn-sm btn-outline-primary quick-example-btn" onclick="XPopup.open({ type:'ajax', content:'data/ajax-content-1.php', headerCaption:'AJAX-контент' })">
                    🔄 AJAX-загрузка
                </button>
                <span class="quick-example-desc">Контент подгружается с сервера</span>
            </div>

            <!-- Пример 4: Форма -->
            <div class="quick-example-item">
                <button class="btn btn-sm btn-outline-primary quick-example-btn" onclick="XPopup.open({ type:'inline', headerCaption:'Форма обратной связи', content:'#quick-form-content', width:450 })">
                    📝 Форма входа
                </button>
                <span class="quick-example-desc">С полями ввода и кнопкой отправки</span>
            </div>

            <!-- Пример 5: YouTube видео -->
            <div class="quick-example-item">
                <button class="btn btn-sm btn-outline-primary quick-example-btn" onclick="XPopup.open({ type:'iframe', content:'https://www.youtube.com/embed/DMoloSUjDkk', headerCaption:'Видео YouTube', width:800, height:450 })">
                    🎥 YouTube видео
                </button>
                <span class="quick-example-desc">Встраивание видео через iframe</span>
            </div>

            <!-- Пример 6: Галерея -->
            <div class="quick-example-item">
                <button class="btn btn-sm btn-outline-primary quick-example-btn" onclick="openQuickGallery()">
                    🖼️ Галерея изображений
                </button>
                <span class="quick-example-desc">Несколько фото с навигацией</span>
            </div>

            <hr class="my-3">
            <div class="text-center">
                <a href="<?= pageUrl('examples/inline-content') ?>" class="btn btn-link btn-sm">📖 Все примеры →</a>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- КАК ИСПОЛЬЗОВАТЬ: ОСНОВНЫЕ РАЗДЕЛЫ С ПРИМЕРАМИ -->
<!-- ============================================================ -->

<hr class="my-4">

<h2>🚀 Быстрый старт</h2>
<p class="lead" style="font-size: 1rem;">Попробуйте прямо сейчас — кликайте на кнопки внутри инструкций</p>

<!-- Раздел 1: Настройка размера окна -->
<div class="doc-section">
    <h3>📐 Настройка размера окна</h3>
    <p>Размеры задаются через опции <code>width</code> и <code>height</code>. Можно использовать пиксели, проценты или auto.</p>

    <div class="doc-demo">
        <button class="btn btn-sm btn-secondary" onclick="XPopup.open({ type:'inline', headerCaption:'Маленькое окно', content:'#quick-inline-content', width:300 })">300px</button>
        <button class="btn btn-sm btn-secondary" onclick="XPopup.open({ type:'inline', headerCaption:'Большое окно', content:'#quick-inline-content', width:'80%', height:'80%' })">80% × 80%</button>
        <button class="btn btn-sm btn-secondary" onclick="XPopup.open({ type:'inline', headerCaption:'Авторазмер', content:'#quick-inline-content', width:'auto' })">Авто</button>
        <a href="<?= pageUrl('examples/customization') ?>" class="btn btn-sm btn-link">Подробнее →</a>
    </div>

    <script>
        printCodeSnippet('javascript', 'Примеры задания размеров', `
// Фиксированный размер
XPopup.open({ width: 400, height: 300, ... });

// Относительный размер
XPopup.open({ width: '80%', height: '80%', ... });

// Авторазмер (по содержимому)
XPopup.open({ width: 'auto', ... });
            `);
    </script>
</div>

<!-- Раздел 2: Анимации -->
<div class="doc-section">
    <h3>🎭 Анимации открытия и закрытия</h3>
    <p>XPopup поддерживает плавные CSS-анимации: fade, slide, zoom. Анимации окна и фона настраиваются отдельно.</p>

    <div class="doc-demo">
        <button class="btn btn-sm btn-secondary" onclick="XPopup.open({ type:'inline', headerCaption:'Fade', boxAnimation:true, boxAnimationOpen:'fade-in', boxAnimationClose:'fade-out', content:'#quick-inline-content' })">Fade</button>
        <button class="btn btn-sm btn-secondary" onclick="XPopup.open({ type:'inline', headerCaption:'Slide', boxAnimation:true, boxAnimationOpen:'slide-down', boxAnimationClose:'slide-up', content:'#quick-inline-content' })">Slide</button>
        <button class="btn btn-sm btn-secondary" onclick="XPopup.open({ type:'inline', headerCaption:'Zoom', boxAnimation:true, boxAnimationOpen:'zoom-in', boxAnimationClose:'zoom-out', content:'#quick-inline-content' })">Zoom</button>
        <a href="<?= pageUrl('examples/animations') ?>" class="btn btn-sm btn-link">Подробнее →</a>
    </div>

    <script>
        printCodeSnippet('javascript', 'Настройка анимаций', `
XPopup.open({
    boxAnimation: true,
    boxAnimationOpen: 'zoom-in',
    boxAnimationClose: 'zoom-out',
    bgAnimation: true,
    ...
});
            `);
    </script>
</div>

<!-- Раздел: Доступность -->
<div class="doc-section">
    <h3>♿ Доступность и управление фокусом</h3>
    <p>Окно оформляется как модальный диалог: <code>role="dialog"</code>, <code>aria-modal="true"</code>,
        <code>tabindex="-1"</code> и доступное имя через <code>aria-labelledby</code> (для видимого заголовка)
        или <code>aria-label</code> (запасной вариант). Фон получает <code>aria-hidden="true"</code>,
        кнопки закрытия, «Назад», стрелки и переключатель меню — <code>role="button"</code>,
        <code>tabindex="0"</code>, <code>aria-label</code> и активацию <code>Enter</code>/<code>Space</code>.
        Фокус переносится в диалог при открытии и возвращается на триггер при закрытии без прокрутки
        страницы; независимые боксы хранят фокус и обработчики раздельно.</p>

    <div class="doc-demo">
        <button class="btn btn-sm btn-primary" title="Открыть диалог"
            onclick="XPopup.open({ type:'inline', headerCaption:'Доступное окно', headerActions:[{ title:'Пункт меню', url:'javascript:void(0);' }], content:'#quick-inline-content' }, this)">
            Открыть доступное окно
        </button>
        <a href="<?= pageUrl('examples/accessibility') ?>" class="btn btn-sm btn-link">Подробнее об ARIA и фокусе →</a>
    </div>

    <script>
        printCodeSnippet('javascript', 'Итог для вспомогательных технологий', `
<!-- Внутри .b-xpopup__box -->
role="dialog"
aria-modal="true"
tabindex="-1"
aria-labelledby="b-xpopup-dialog-title-1"  // или aria-label="..."
            `);
    </script>
</div>

<!-- Раздел 3: Скины и тёмный режим -->
<div class="doc-section">
    <h3>🎨 Скины и тёмный режим</h3>
    <p>22 встроенных скина (11 светлых + 11 тёмных). Значение <code>darkMode: 'dark'</code> включает тёмную версию текущего скина,
        <code>darkMode: 'light'</code> фиксирует светлую, <code>darkMode: 'auto'</code> следует системной теме и переключает уже открытые окна в реальном времени,
        а <code>skin: 'auto'</code> выбирает системный скин под платформу.</p>

    <div class="doc-demo">
        <button class="btn btn-sm btn-secondary" onclick="XPopup.open({ type:'inline', headerCaption:'Default skin', skin:'default', content:'#quick-inline-content' })">Default</button>
        <button class="btn btn-sm btn-secondary" onclick="XPopup.open({ type:'inline', headerCaption:'VK skin', skin:'vk', content:'#quick-inline-content' })">VK</button>
        <button class="btn btn-sm btn-secondary" onclick="XPopup.open({ type:'inline', headerCaption:'iOS skin', skin:'ios', content:'#quick-inline-content' })">iOS</button>
        <button class="btn btn-sm btn-secondary" onclick="XPopup.open({ type:'inline', headerCaption:'Windows skin', skin:'windows', content:'#quick-inline-content' })">Windows</button>
        <button class="btn btn-sm btn-secondary" onclick="XPopup.open({ type:'inline', headerCaption:'Dark mode', darkMode:'dark', content:'#quick-inline-content' })">🌙 Dark</button>
        <button class="btn btn-sm btn-secondary" onclick="XPopup.open({ type:'inline', headerCaption:'Auto', skin:'auto', darkMode:'auto', content:'#quick-inline-content' })">Auto (skin + тема)</button>
        <a href="<?= pageUrl('examples/skins') ?>" class="btn btn-sm btn-link">Все скины →</a>
    </div>

    <script>
        printCodeSnippet('javascript', 'Смена скина и тёмного режима', `
// Указать конкретный скин
XPopup.open({ skin: 'vk', ... });

// Включить тёмную версию скина ('vk' -> 'vk-dark')
XPopup.open({ darkMode: 'dark', ... });

// Автоматически по системной теме (открытые окна переключаются на лету)
XPopup.open({ skin: 'vk', darkMode: 'auto', ... });

// Системный скин под платформу + системная тема
XPopup.open({ skin: 'auto', darkMode: 'auto', ... });
            `);
    </script>
</div>

<!-- Раздел 4: Кнопка закрытия -->
<div class="doc-section">
    <h3>❌ Кнопка закрытия</h3>
    <p>Три режима позиционирования: внутри окна, снаружи (адаптивно) или зафиксированная на экране.</p>

    <div class="doc-demo">
        <button class="btn btn-sm btn-secondary" onclick="XPopup.open({ type:'inline', headerCaption:'Inside', closeBtnType:'inside', content:'#quick-inline-content' })">Inside</button>
        <button class="btn btn-sm btn-secondary" onclick="XPopup.open({ type:'inline', closeBtnType:'outside', width:300, content:'#quick-inline-content' })">Outside</button>
        <button class="btn btn-sm btn-secondary" onclick="XPopup.open({ type:'inline', headerCaption:'Screen', closeBtnType:'screen', sizeMode:'screen', content:'#quick-inline-content' })">Screen</button>
        <a href="<?= pageUrl('examples/close-button') ?>" class="btn btn-sm btn-link">Подробнее →</a>
    </div>

    <script>
        printCodeSnippet('javascript', 'Режимы кнопки закрытия', `
XPopup.open({ closeBtnType: 'inside' ... });  // внутри окна
XPopup.open({ closeBtnType: 'outside' ... }); // снаружи (адаптивно)
XPopup.open({ closeBtnType: 'screen' ... });  // фиксированная на экране
XPopup.open({ closeBtnType: 'none' ... });    // без кнопки
            `);
    </script>
</div>

<!-- Раздел 5: Кнопка Назад и цепочки окон -->
<div class="doc-section">
    <h3>🔙 Кнопка «Назад» и цепочки окон</h3>
    <p>Открывайте несколько окон в одном боксе и возвращайтесь назад с помощью кнопки в шапке.</p>

    <div class="doc-demo">
        <button class="btn btn-sm btn-secondary" onclick="openFirstWindow()">Открыть цепочку окон</button>
        <a href="<?= pageUrl('examples/multiple-windows') ?>" class="btn btn-sm btn-link">Подробнее →</a>
    </div>

    <script>
        printCodeSnippet('javascript', 'Кнопка «Назад»', `
XPopup.open({
    type: 'inline',
    headerCaption: 'Окно 1',
    content: '#content1'
});

// В контенте открываем второе окно с кнопкой «Назад»
XPopup.open({
    type: 'inline',
    headerCaption: 'Окно 2',
    backBtn: true,
    content: '#content2'
});
            `);

        function openFirstWindow() {
            XPopup.open({
                type: 'inline',
                headerCaption: 'Шаг 1: Главное окно',
                content: '<div style="padding:20px"><p>Нажмите кнопку, чтобы открыть второе окно</p><button class="btn btn-primary" onclick="openSecondWindow()">Открыть окно 2</button></div>'
            });
        }

        function openSecondWindow() {
            XPopup.open({
                type: 'inline',
                headerCaption: 'Шаг 2: Второе окно',
                backBtn: true,
                content: '<div style="padding:20px"><p>Вы во втором окне. Нажмите «Назад» в шапке для возврата.</p></div>'
            });
        }
    </script>
</div>

<!-- ============================================================ -->
<!-- ДАЛЬНЕЙШАЯ ДОКУМЕНТАЦИЯ -->
<!-- ============================================================ -->

<hr class="my-4">

<h2>📖 Полная документация</h2>

<div class="row doc-links">
    <div class="col-md-4">
        <h5>🔧 Основные опции</h5>
        <ul>
            <li><a href="#options-table">Таблица всех опций</a> (ниже на странице)</li>
            <li><a href="<?= pageUrl('examples/options') ?>">Конструктор опций</a> — интерактивная настройка</li>
            <li><a href="<?= pageUrl('examples/skins') ?>">Скины и тёмный режим</a></li>
            <li><a href="<?= pageUrl('examples/custom-skins') ?>">Свои скины и модификаторы</a> — руководство</li>
            <li><a href="<?= pageUrl('examples/data-container') ?>">Управление из контента</a></li>
            <li><a href="<?= pageUrl('examples/data-attributes') ?>">Без JavaScript: data-атрибуты</a></li>
            <li><a href="<?= pageUrl('examples/header-actions') ?>">Действия в шапке: action, AJAX</a></li>
            <li><a href="<?= pageUrl('examples/i18n') ?>">Интернационализация (i18n)</a></li>
            <li><a href="<?= pageUrl('examples/accessibility') ?>">Доступность: ARIA и фокус</a></li>
        </ul>
    </div>
    <div class="col-md-4">
        <h5>🎯 API и события</h5>
        <ul>
            <li><a href="<?= pageUrl('examples/api') ?>">API справочник</a></li>
            <li><a href="<?= pageUrl('examples/events') ?>">События жизненного цикла</a></li>
            <li><a href="<?= pageUrl('examples/plugins') ?>">Плагины и свой тип контента</a></li>
        </ul>
    </div>
    <div class="col-md-4">
        <h5>📦 Примеры использования</h5>
        <ul>
            <li><a href="<?= pageUrl('examples/inline-content') ?>">Inline и формы</a></li>
            <li><a href="<?= pageUrl('examples/ajax') ?>">AJAX-загрузка</a></li>
            <li><a href="<?= pageUrl('examples/media') ?>">Фото, галереи и действия</a></li>
        </ul>
    </div>
</div>


<!-- ============================================================ -->
<!-- ОСНОВНЫЕ ОПЦИИ (ТАБЛИЦА) -->
<!-- ============================================================ -->

<h3 id="options-table">📋 Основные опции XPopup</h3>

<div class="table-responsive">
    <table class="table table-striped table-bordered table-hover">
        <thead class="thead-light">
            <tr>
                <th>Опция</th>
                <th>По умолчанию</th>
                <th>Описание</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>type</strong></td>
                <td>— (авто)</td>
                <td>Тип контента: <code>inline</code>, <code>ajax</code>, <code>image</code>, <code>iframe</code> или свой, зарегистрированный плагином</td>
            </tr>
            <tr>
                <td><strong>content</strong></td>
                <td>—</td>
                <td>URL, CSS-селектор или HTML-строка</td>
            </tr>
            <tr>
                <td><strong>html</strong></td>
                <td>—</td>
                <td>Готовый HTML-контент (строка или jQuery-элемент); если задан, плагин типа контента не вызывается</td>
            </tr>

            <tr>
                <td colspan="3" class="table-info"><strong>Внешний вид</strong></td>
            </tr>
            <tr>
                <td>skin</td>
                <td><code>'default'</code></td>
                <td>Скин: <code>default</code>, <code>vk</code>, <code>ios</code>, <code>material3</code>, <code>ya</code>, <code>gos</code>, <code>strong</code>, <code>lite</code>, <code>windows</code>, <code>linux-gnome</code>, <code>macos</code> + тёмные версии <code>*-dark</code>; можно несколько через точку; <code>'auto'</code> — системный скин под платформу</td>
            </tr>
            <tr>
                <td>skinMod</td>
                <td><code>''</code></td>
                <td>Модификаторы скина через точку: <code>no-border.big-padding.header-center.header-uppercase.header-bold.with-border.content-background-transparent.content-container-overflow</code></td>
            </tr>
            <tr>
                <td>darkMode</td>
                <td><code>'light'</code></td>
                <td>Строка: <code>'light'</code> — светлая версия скина; <code>'dark'</code> добавляет к имени скина <code>-dark</code> (если он ещё не тёмный); <code>'auto'</code> — тема по системной настройке <code>prefers-color-scheme: dark</code> с живым переключением открытых окон (без <code>matchMedia</code> — светлая)</td>
            </tr>
            <tr>
                <td>extraClass</td>
                <td><code>''</code></td>
                <td>Дополнительные CSS-классы на корневой элемент бокса</td>
            </tr>
            <tr>
                <td>width</td>
                <td><code>null</code></td>
                <td>Ширина: <code>800</code>, <code>'80%'</code>, <code>'50em'</code>, <code>'auto'</code></td>
            </tr>
            <tr>
                <td>height</td>
                <td><code>null</code></td>
                <td>Высота: <code>600</code>, <code>'80%'</code>, <code>'auto'</code></td>
            </tr>
            <tr>
                <td>minWidth / minHeight</td>
                <td><code>null</code></td>
                <td>Минимальные размеры окна</td>
            </tr>
            <tr>
                <td>maxWidth / maxHeight</td>
                <td><code>null</code></td>
                <td>Максимальные размеры окна</td>
            </tr>
            <tr>
                <td>sizeMode</td>
                <td><code>'auto'</code></td>
                <td>Режим размеров: <code>auto</code>, <code>strict</code>, <code>screen</code> — на весь экран без отступов и скруглений</td>
            </tr>
            <tr>
                <td>responsive</td>
                <td><code>true</code></td>
                <td>Адаптивный режим для смартфонов (по умолчанию включён); компактные окна не на всю высоту получают боковые отступы 8px, если их ширина упирается в края экрана</td>
            </tr>

            <tr>
                <td colspan="3" class="table-info"><strong>Шапка и подвал</strong></td>
            </tr>
            <tr>
                <td>headerCaption</td>
                <td><code>null</code></td>
                <td>Заголовок окна</td>
            </tr>
            <tr>
                <td>headerSubcaption</td>
                <td><code>null</code></td>
                <td>Подзаголовок</td>
            </tr>
            <tr>
                <td>headerCaptionIsSelector</td>
                <td><code>false</code></td>
                <td>Если <code>true</code>, <code>headerCaption</code> — CSS-селектор элемента, из которого берётся HTML заголовка</td>
            </tr>
            <tr>
                <td>headerIconUrl / headerIconClass</td>
                <td><code>null</code></td>
                <td>Иконка в шапке: URL картинки или CSS-класс иконки</td>
            </tr>
            <tr>
                <td>headerIconLink</td>
                <td><code>null</code></td>
                <td>URL, на который ведёт иконка в шапке</td>
            </tr>
            <tr>
                <td>headerSticked</td>
                <td><code>false</code></td>
                <td>Залипающая шапка при прокрутке контента</td>
            </tr>
            <tr>
                <td>headerHide</td>
                <td><code>false</code></td>
                <td>Скрыть шапку</td>
            </tr>
            <tr>
                <td>headerActionsSelector</td>
                <td><code>null</code></td>
                <td>Селектор ссылок внутри контента, из которых собираются действия шапки</td>
            </tr>
            <tr>
                <td>headerActions</td>
                <td><code>null</code></td>
                <td>Массив действий в шапке: <code>url</code>, <code>action(ctx, event)</code>, AJAX (<code>ajax</code> + <code>onSuccess</code>/<code>onError</code>), <code>disabled</code>, <code>iconClass</code>. Программное обновление — <code>updateHeaderAction()</code>/<code>updateHeaderActions()</code>. <a href="<?= pageUrl('examples/header-actions') ?>">Подробнее</a></td>
            </tr>
            <tr>
                <td>headerActionsHide</td>
                <td><code>false</code></td>
                <td>Скрыть действия в шапке</td>
            </tr>
            <tr>
                <td>footerActions</td>
                <td><code>null</code></td>
                <td>Массив действий в подвале окна</td>
            </tr>
            <tr>
                <td>footerHide</td>
                <td><code>false</code></td>
                <td>Не рендерить подвал с действиями (в defaults также объявлен <code>footerActionsHide</code>, но рендер проверяет <code>footerHide</code>)</td>
            </tr>
            <tr>
                <td>backBtn</td>
                <td><code>false</code></td>
                <td>Показывать кнопку «Назад»</td>
            </tr>
            <tr>
                <td>canBeParent</td>
                <td><code>true</code></td>
                <td>Может ли окно быть родителем для других окон (влияет на <code>parentId</code> и <code>back()</code>)</td>
            </tr>

            <tr>
                <td colspan="3" class="table-info"><strong>Поведение</strong></td>
            </tr>
            <tr>
                <td>closeBtnType</td>
                <td><code>'auto'</code></td>
                <td>Режим кнопки закрытия: <code>auto</code>, <code>inside</code>, <code>outside</code>, <code>screen</code>, <code>none</code></td>
            </tr>
            <tr>
                <td>closeOnBgClick</td>
                <td><code>true</code></td>
                <td>Закрывать по клику на фон</td>
            </tr>
            <tr>
                <td>closeOnContentClick</td>
                <td><code>false</code></td>
                <td>Закрывать по клику на контент</td>
            </tr>
            <tr>
                <td>closeOnEsc</td>
                <td><code>true</code></td>
                <td>Закрывать по Escape</td>
            </tr>
            <tr>
                <td>modal</td>
                <td><code>false</code></td>
                <td>Модальный режим (отключает закрытие кликом на фон, контент и Escape)</td>
            </tr>
            <tr>
                <td>bodyScrollable</td>
                <td><code>false</code></td>
                <td>Разрешить скролл страницы при открытом окне</td>
            </tr>
            <tr>
                <td>changeUrl</td>
                <td><code>false</code></td>
                <td>Менять URL в адресной строке при открытии окна</td>
            </tr>
            <tr>
                <td>changeUrlHistory</td>
                <td><code>false</code></td>
                <td>Сохранять изменения URL в History API</td>
            </tr>
            <tr>
                <td>eventsCommands</td>
                <td><code>null</code></td>
                <td>Команды XSyst, выполняемые по событиям окна (см. <a href="<?= pageUrl('examples/events') ?>">События</a>)</td>
            </tr>
            <tr>
                <td>debug</td>
                <td><code>false</code></td>
                <td>Отладочные сообщения в консоли</td>
            </tr>

            <tr>
                <td colspan="3" class="table-info"><strong>Загрузка</strong></td>
            </tr>
            <tr>
                <td>preloader</td>
                <td><code>true</code></td>
                <td>Предзагрузка соседних кадров галереи (<code>false</code> отключает предзагрузку и индикатор кадра). Индикаторы окна управляются опциями <code>loader</code> / <code>loaderIn</code> / <code>loaderPlaceholder</code></td>
            </tr>
            <tr>
                <td>loader</td>
                <td><code>null</code> → <code>'pulse'</code></td>
                <td>Тип внешнего индикатора при первом открытии: <code>default</code>, <code>circle</code>, <code>line</code>, <code>pulse</code>, <code>none</code>, свой CSS-класс</td>
            </tr>
            <tr>
                <td>loaderIn</td>
                <td><code>null</code></td>
                <td>Тип индикатора внутри уже открытого окна; <code>null</code> — как <code>loader</code></td>
            </tr>
            <tr>
                <td>loaderPlaceholder</td>
                <td><code>null</code></td>
                <td>CSS-селектор элемента-заглушки (skeleton screen) вместо лоадера</td>
            </tr>
            <tr>
                <td>minLoadingTimeout</td>
                <td><code>0</code></td>
                <td>Минимальное время показа состояния загрузки, мс</td>
            </tr>

            <tr>
                <td colspan="3" class="table-info"><strong>Анимация</strong></td>
            </tr>
            <tr>
                <td>boxAnimation</td>
                <td><code>true</code></td>
                <td>Анимация открытия/закрытия окна</td>
            </tr>
            <tr>
                <td>boxAnimationOpen</td>
                <td><code>'fade-in'</code></td>
                <td>Эффект открытия: <code>fade-in</code>, <code>slide-down</code>, <code>zoom-in</code></td>
            </tr>
            <tr>
                <td>boxAnimationClose</td>
                <td><code>'fade-out'</code></td>
                <td>Эффект закрытия: <code>fade-out</code>, <code>slide-up</code>, <code>zoom-out</code></td>
            </tr>
            <tr>
                <td>resizeAnimation</td>
                <td><code>true</code></td>
                <td>Плавная анимация изменения размеров открытого окна при <code>update()</code>, смене опций, переходах по цепочке и «Назад»</td>
            </tr>
            <tr>
                <td>bgAnimation</td>
                <td><code>true</code></td>
                <td>Анимация фона (плавное затемнение)</td>
            </tr>
            <tr>
                <td>bgBlur</td>
                <td><code>false</code></td>
                <td>Размытие фона</td>
            </tr>

            <tr>
                <td colspan="3" class="table-info"><strong>Изображения и галерея</strong></td>
            </tr>
            <tr>
                <td>galleryLoop</td>
                <td><code>true</code></td>
                <td>Зациклить галерею (последнее ↔ первое)</td>
            </tr>
            <tr>
                <td>share</td>
                <td><code>false</code></td>
                <td>Показать кнопку «Поделиться» (при <code>imageShareAction: 'auto'</code>)</td>
            </tr>
            <tr>
                <td>imageShareAction</td>
                <td><code>'auto'</code></td>
                <td>Кнопка «Поделиться»: <code>'auto'</code> — если <code>share</code>, <code>'always'</code> — всегда, <code>'none'</code> — никогда</td>
            </tr>
            <tr>
                <td>downloadUrl</td>
                <td>—</td>
                <td>URL для кнопки скачивания</td>
            </tr>
            <tr>
                <td>imageDownloadAction</td>
                <td><code>'auto'</code></td>
                <td>Кнопка скачивания: <code>'auto'</code> — если задан <code>downloadUrl</code>, <code>'always'</code> — всегда (фолбэк на <code>content</code>), <code>'none'</code> — никогда</td>
            </tr>
            <tr>
                <td>imageZoomScale</td>
                <td><code>2</code></td>
                <td>Кратность зума (<code>2</code> = 200%); <code>false</code> или <code>&lt;= 1</code> — зум отключён</td>
            </tr>
            <tr>
                <td>imageZoomTrigger</td>
                <td><code>'click'</code></td>
                <td>Режим зума: <code>'click'</code> — одиночный клик/тап, <code>'dblclick'</code> — двойной, <code>'none'</code> — зум отключён</td>
            </tr>
            <tr>
                <td>imageZoomAction</td>
                <td><code>'auto'</code></td>
                <td>Кнопка-лупа в панели действий: <code>'auto'</code> — показывать, <code>'none'</code> — скрыть кнопку</td>
            </tr>

            <tr>
                <td colspan="3" class="table-info"><strong>i18n</strong></td>
            </tr>
            <tr>
                <td>lang</td>
                <td><code>'ru'</code></td>
                <td>Язык встроенных подписей: <code>'ru'</code>, <code>'en'</code>; для неизвестного языка fallback на <code>ru</code></td>
            </tr>
            <tr>
                <td>i18n</td>
                <td>словарь ru/en</td>
                <td>Свой словарь <code>{ ru: {...}, en: {...} }</code>; заменяет встроенный целиком (см. <a href="<?= pageUrl('examples/i18n') ?>">i18n</a>)</td>
            </tr>
        </tbody>
    </table>
</div>

<p class="text-muted">Любые опции можно передать через <code>data-xpopup-*</code> атрибуты на элементе-триггере или внутри контента через <code>.b-xpopup-data-container</code>.</p>

<!-- ============================================================ -->
<!-- УСТАНОВКА И ПОДКЛЮЧЕНИЕ -->
<!-- ============================================================ -->

<div class="doc-section">
    <h2>📦 Установка и подключение</h2>

    <h4>1. Скачайте плагин</h4>

    <p>Выберите удобный способ:</p>

    <h5 style="margin-top: 15px;">Git-репозиторий</h5>
    <script>
        printCodeSnippet('bash', 'Клонирование через Git', `
# Перейдите в папку assets вашего проекта
cd your-project/assets

# Клонируйте репозиторий
git clone https://github.com/denisano/xpopup.git

# Или добавьте как submodule (рекомендуется)
git submodule add https://github.com/denisano/xpopup.git assets/xpopup
            `);
    </script>

    <h5 style="margin-top: 15px;">Скачать ZIP</h5>
    <p>
        <a href="https://github.com/denisano/xpopup/archive/refs/heads/master.zip" class="btn btn-sm btn-outline-secondary">
            📥 Скачать ZIP-архив
        </a>
    </p>
    <p>Распакуйте архив и скопируйте папки <code>css/</code> и <code>js/</code> в <code>assets/xpopup/</code> вашего проекта.</p>

    <h4 style="margin-top: 25px;">2. Подключите в <code>&lt;head&gt;</code></h4>

    <p>Добавьте следующие строки в секцию <code>&lt;head&gt;</code> вашей HTML-страницы:</p>

    <?php
    $installCode = <<<'HTML'
<!-- Viewport для адаптивности (рекомендуется) -->
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- jQuery (обязательная зависимость) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- XPopup: стили -->
<link rel="stylesheet" href="assets/xpopup/src/css/xpopup.css">
<link rel="stylesheet" href="assets/xpopup/src/css/xpopup-icons.css">
<link rel="stylesheet" href="assets/xpopup/src/css/xpopup-skins.css">

<!-- XPopup: скрипты (порядок важен!) -->
<script src="assets/xpopup/src/js/jquery.xpopup.js"></script>
<script src="assets/xpopup/src/js/xpopup_utils.js"></script>
<script src="assets/xpopup/src/js/xpopup_storage.js"></script>
<script src="assets/xpopup/src/js/xpopup_window_image.js"></script>
<script src="assets/xpopup/src/js/xpopup_window_ui.js"></script>
<script src="assets/xpopup/src/js/xpopup_window_size.js"></script>
<script src="assets/xpopup/src/js/xpopup_window_anim.js"></script>
<script src="assets/xpopup/src/js/xpopup_window_ctrl.js"></script>
<script src="assets/xpopup/src/js/xpopup_gallery.js"></script>
<script src="assets/xpopup/src/js/xpopup_types.js"></script>
<script src="assets/xpopup/src/js/xpopup_autorun.js"></script>
HTML;
    ?>

    <?php printCodeSnippet('html', 'Полное подключение в <head>', $installCode); ?>

    <div class="alert alert-warning" style="border-left: 4px solid #ffc107;">
        <strong>⚠️ Порядок скриптов важен!</strong><br>
        <code>jquery.xpopup.js</code> должен подключаться первым — он определяет <code>XPopup</code>.<br>
        <code>xpopup_utils.js</code> и <code>xpopup_storage.js</code> — после него, но до <code>xpopup_window_ctrl.js</code> и <code>xpopup_types.js</code>.<br>
        <code>xpopup_window_image.js</code>, <code>xpopup_window_ui.js</code>, <code>xpopup_window_size.js</code> и <code>xpopup_window_anim.js</code> подключаются до <code>xpopup_window_ctrl.js</code> — это mixin-модули контроллера окна (зум изображений, построение шапки/подвала, размеры окна и resize-анимации, анимации открытия/закрытия бокса и фона).<br>
        <code>xpopup_gallery.js</code> подключается между <code>xpopup_window_ctrl.js</code> и <code>xpopup_types.js</code> — он отвечает за карусель галереи изображений и стрелки навигации.
    </div>

    <h4 style="margin-top: 25px;">3. Используйте</h4>

    <script>
        printCodeSnippet('javascript', 'Программный вызов', `
// Открыть изображение
XPopup.open({ content: 'photo.jpg' });

// Открыть скрытый HTML
XPopup.open({ type: 'inline', content: '#my-content' });

// Закрыть
XPopup.close();
            `);
    </script>

    <script>
        printCodeSnippet('html', 'Декларативный вызов (data-атрибут)', `
<!-- Просто добавьте атрибут к ссылке — без JavaScript -->
<a href="photo.jpg" data-xpopup-open>Открыть фото</a>

<!-- С дополнительными опциями -->
<a href="#my-content"
   data-xpopup-open
   data-xpopup-skin="ios"
   data-xpopup-dark-mode="dark"
   data-xpopup-header-caption="Мой заголовок">
   Открыть окно
</a>

<!-- Кнопка закрытия и «Назад» в любом месте -->
<button data-xpopup-close>Закрыть</button>
<button data-xpopup-back>Назад</button>
            `);
    </script>
</div>

<!-- ============================================================ -->
<!-- DATA-АТРИБУТЫ: ТРИГГЕРЫ ОТКРЫТИЯ/ЗАКРЫТИЯ -->
<!-- ============================================================ -->

<div class="doc-section">
    <h2>🏷️ Декларативное управление через data-атрибуты</h2>
    <p>
        XPopup автоматически находит элементы с атрибутами <code>data-xpopup-open</code>,
        <code>data-xpopup-close</code> и <code>data-xpopup-back</code> — вам не нужно писать
        JavaScript для открытия и закрытия окон.
    </p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Атрибут</th>
                <th>Действие</th>
                <th>Пример</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><code>data-xpopup-open</code></td>
                <td>Открыть попап</td>
                <td><code>&lt;a href="photo.jpg" data-xpopup-open&gt;</code></td>
            </tr>
            <tr>
                <td><code>data-xpopup-close</code></td>
                <td>Закрыть текущий попап</td>
                <td><code>&lt;button data-xpopup-close&gt;Закрыть&lt;/button&gt;</code></td>
            </tr>
            <tr>
                <td><code>data-xpopup-back</code></td>
                <td>Вернуться к родительскому окну</td>
                <td><code>&lt;button data-xpopup-back&gt;Назад&lt;/button&gt;</code></td>
            </tr>
        </tbody>
    </table>

    <h4 style="margin-top: 20px;">Дополнительные опции через data-атрибуты</h4>
    <p>
        Любые опции плагина можно передать через <code>data-xpopup-*</code> атрибуты
        на том же элементе, где указан <code>data-xpopup-open</code>.
    </p>
    <p>
        Название опции записывается в kebab-case после префикса <code>data-xpopup-</code>.
        Например, <code>headerCaption</code> → <code>data-xpopup-header-caption</code>.
    </p>

    <div class="doc-demo">
        <a href="#quick-inline-content"
            data-xpopup-open
            data-xpopup-skin="vk"
            data-xpopup-header-caption="Окно VK"
            data-xpopup-width="400"
            data-xpopup-close-btn-type="inside"
            class="btn btn-sm btn-outline-primary">
            Открыть окно VK (data-атрибуты)
        </a>

        <button data-xpopup-open
            data-xpopup-type="inline"
            data-xpopup-content="#quick-inline-content"
            data-xpopup-skin="ios"
            data-xpopup-dark-mode="dark"
            data-xpopup-header-caption="Тёмное окно iOS"
            class="btn btn-sm btn-outline-primary">
            Тёмное окно iOS
        </button>
    </div>

    <script>
        printCodeSnippet('html', 'Примеры с data-атрибутами', `
<!-- Простое открытие изображения -->
<a href="photo.jpg" data-xpopup-open>Открыть фото</a>

<!-- С указанием типа и скина -->
<a href="#my-content"
   data-xpopup-open
   data-xpopup-type="inline"
   data-xpopup-skin="ios"
   data-xpopup-dark-mode="dark"
   data-xpopup-header-caption="Тёмное окно iOS">
   Открыть окно iOS
</a>

<!-- Кнопка закрытия в любом месте -->
<button data-xpopup-close>Закрыть окно</button>

<!-- Кнопка «Назад» в любом месте -->
<button data-xpopup-back>← Назад</button>
            `);
    </script>
</div>


<!-- ============================================================ -->
<!-- АВТОРЫ И ЛИЦЕНЗИЯ -->
<!-- ============================================================ -->

<hr class="my-4">

<div class="row">
    <div class="col-md-6">
        <h2>👨‍💻 Авторы</h2>
        <ul>
            <li>Разработка: <a href="mailto:denis.anokhin@gmail.com">Денис Анохин</a> и <a href="mailto:maxim.anokhin@gmail.com">Максим Анохин</a></li>
            <li><a href="https://xmmgroup.ru" target="_blank">XMM Group</a></li>
        </ul>
    </div>
    <div class="col-md-6">
        <h2>📄 Лицензия</h2>
        <p>XPopup — открытое ПО под лицензией <a href="http://opensource.org/licenses/MIT" target="_blank">MIT</a>.</p>
    </div>
</div>

</div>

<!-- Скрытый контент для быстрых примеров -->
<div id="quick-inline-content" style="display:none;">
    <div style="padding: 20px;">
        <h4>Пример контента</h4>
        <p>Этот контент взят со страницы и показан во всплывающем окне.</p>
        <p>Вы можете размещать здесь любую информацию: текст, изображения, формы.</p>
        <button class="btn btn-sm btn-secondary" onclick="XPopup.close('win')">Закрыть</button>
    </div>
</div>

<div id="quick-form-content" style="display:none;">
    <div style="padding: 20px;">
        <form onsubmit="alert('Форма отправлена!'); XPopup.close(); return false;">
            <div class="form-group">
                <label>Имя</label>
                <input type="text" class="form-control" placeholder="Ваше имя" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" placeholder="example@mail.ru" required>
            </div>
            <div class="form-group">
                <label>Сообщение</label>
                <textarea class="form-control" rows="3" placeholder="Ваше сообщение"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Отправить</button>
            <button type="button" class="btn btn-secondary" onclick="XPopup.close('win')">Отмена</button>
        </form>
    </div>
</div>

<!-- Скрытые триггеры галереи для быстрого примера -->
<div id="quick-gallery-content" style="display:none;">
    <a class="b-xpopup-gallery" data-xpopup-gallery-id="quick" href="assets/images/example1/1.jpg" title="Цветок 1"></a>
    <a class="b-xpopup-gallery" data-xpopup-gallery-id="quick" href="assets/images/example1/2.jpg" title="Цветок 2"></a>
    <a class="b-xpopup-gallery" data-xpopup-gallery-id="quick" href="assets/images/example1/3.jpg" title="Цветок 3"></a>
</div>

<script>
    // Функция для открытия галереи: кадры собираются из группы триггеров
    function openQuickGallery() {
        var triggerEl = document.querySelector('#quick-gallery-content .b-xpopup-gallery');
        if (!triggerEl) return;
        XPopup.open({
            type: 'image'
        }, triggerEl);
    }
</script>

<style>
    /* Стили для главной страницы */
    .xpopup-hero {
        display: inline-grid;
        grid-template-columns: 3fr 2fr;
        gap: 60px;
        margin-bottom: 20px;
    }

    .xpopup-hero__logo {
        margin-top: 55px;
        margin-bottom: 35px;
    }

    .xpopup-hero__right {
        background: url(assets/resources/header.svg) right no-repeat;
    }


    .xpopup-hero__title {
        margin-bottom: 2rem;
        font-weight: 700;
        font-size: 3.6rem;
        line-height: 1;
        color: #3c3c43;
    }

    .xpopup-hero__lead {
        font-size: 2.4rem;
        color: #67686e;
        margin-bottom: 65px;
    }

    @media (max-width: 768px) {
        .xpopup-hero {
            display: block;
        }

        .xpopup-hero__logo {
            margin-top: 0;
        }

        .xpopup-hero__right {
            display: none;
        }

        .xpopup-hero__title {
            margin-top: 20px;
            font-size: 2.2rem;
        }

        .xpopup-hero__lead {
            font-size: 1.6rem;

        }

    }

    /* Быстрые примеры */
    .quick-examples {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 20px;
        margin-top: 10px;
    }

    .quick-example-item {
        margin-bottom: 15px;
    }

    .quick-example-btn {
        width: 140px;
        margin-right: 10px;
    }

    .quick-example-desc {
        font-size: 12px;
        color: #6c757d;
    }

    /* Секции документации */
    .doc-section {
        background: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
        transition: box-shadow 0.2s ease;
    }

    .doc-section:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .doc-section h3 {
        margin-top: 0;
        margin-bottom: 15px;
        font-size: 1.25rem;
    }

    .doc-demo {
        margin: 15px 0;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
    }

    .doc-links ul {
        padding-left: 20px;
        margin-bottom: 20px;
    }

    .doc-links li {
        margin-bottom: 5px;
    }

    /* Адаптивность */
    @media (max-width: 768px) {
        .quick-example-btn {
            width: 100%;
            margin-right: 0;
            margin-bottom: 5px;
        }

        .quick-example-desc {
            display: block;
            margin-top: 5px;
        }

        .doc-demo {
            flex-direction: column;
            align-items: stretch;
        }

        .doc-demo .btn {
            width: 100%;
        }
    }
</style>

<?php
$pageBody = ob_get_clean();
