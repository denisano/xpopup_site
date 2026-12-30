<?php

return [
    // Стили конкретных страниц: подключаются только на нужной странице.
    'page_styles' => [
        'home' => ['/assets/css/pages/home.css'],
        'examples/skins' => ['/assets/css/pages/skins.css'],
        'examples/custom-skins' => ['/assets/css/pages/custom-skins.css'],
        'examples/loading' => ['/assets/css/pages/loading.css'],
        'examples/ajax-placeholder' => ['/assets/css/pages/ajax-placeholder.css'],
        'examples/drawer' => ['/assets/css/pages/drawer.css'],
    ],

    'sidebar' => [
        [
            'title' => '📦 Типы контента',
            'items' => [
                ['label' => 'Inline, формы', 'slug' => 'examples/inline-content'],
                ['label' => 'AJAX (базовый)', 'slug' => 'examples/ajax'],
                ['label' => 'AJAX (продвинутый)', 'slug' => 'examples/ajax-advanced'],
                ['label' => 'AJAX со скелетоном', 'slug' => 'examples/ajax-placeholder'],
                ['label' => 'Iframe', 'slug' => 'examples/iframe'],
                ['label' => 'Фото, галереи и действия', 'slug' => 'examples/media'],
            ],
        ],
        [
            'title' => '🎨 Интерфейс',
            'items' => [
                ['label' => 'Скины', 'slug' => 'examples/skins'],
                ['label' => 'Свои скины и модификаторы', 'slug' => 'examples/custom-skins'],
                ['label' => 'Шапки, подвалы, действия', 'slug' => 'examples/headers-footers-actions'],
                ['label' => 'Действия в шапке: action, AJAX', 'slug' => 'examples/header-actions'],
                ['label' => 'Система иконок', 'slug' => 'examples/icons'],
                ['label' => 'Кнопка закрытия', 'slug' => 'examples/close-button'],
                ['label' => 'Drawer и bottom-sheet', 'slug' => 'examples/drawer'],
            ],
        ],
        [
            'title' => '⚙️ Поведение',
            'items' => [
                ['label' => 'Анимации, размытие фона', 'slug' => 'examples/animations'],
                ['label' => 'Индикаторы загрузки', 'slug' => 'examples/loading'],
                ['label' => 'Несколько окон', 'slug' => 'examples/multiple-windows'],
                ['label' => 'Формы и модальные цепочки', 'slug' => 'examples/forms-modal-chains'],
                ['label' => 'Доступность (ARIA, фокус)', 'slug' => 'examples/accessibility'],
            ],
        ],
        [
            'title' => '🚀 Дополнительно',
            'items' => [
                ['label' => 'Конструктор опций', 'slug' => 'examples/options'],
                ['label' => 'Кастомизация', 'slug' => 'examples/customization'],
                ['label' => 'Адаптивный режим', 'slug' => 'examples/responsive'],
                ['label' => 'History API', 'slug' => 'examples/history-api'],
                ['label' => 'Управление из контента', 'slug' => 'examples/data-container'],
                ['label' => 'Без JS: data-атрибуты', 'slug' => 'examples/data-attributes'],
                ['label' => 'Интернационализация (i18n)', 'slug' => 'examples/i18n'],
            ],
        ],
        [
            'title' => '🔌 API и события',
            'items' => [
                ['label' => 'Promise API и handle', 'slug' => 'examples/promise-api'],
                ['label' => 'Confirm и alert', 'slug' => 'examples/dialogs'],
                ['label' => 'API справочник', 'slug' => 'examples/api'],
                ['label' => 'События', 'slug' => 'examples/events'],
                ['label' => 'Плагины и свой контент', 'slug' => 'examples/plugins'],
            ],
        ],
    ],
];
