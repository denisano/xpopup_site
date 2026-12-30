<?php

return [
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
                ['label' => 'API справочник', 'slug' => 'examples/api'],
                ['label' => 'События', 'slug' => 'examples/events'],
                ['label' => 'Плагины и свой контент', 'slug' => 'examples/plugins'],
            ],
        ],
    ],
];
