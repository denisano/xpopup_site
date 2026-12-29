<?php

/**
 * Боковая навигация для документации XPopup
 * Подключается на всех страницах
 */
$isHome = $page === 'home' || empty($page);
?>

<div class="xpopup-sidebar">
    <button class="xpopup-sidebar-toggle" id="xpopup-sidebar-toggle">Меню</button>

    <div class="xpopup-sidebar-content" id="xpopup-sidebar-content">
        <div class="xpopup-sidebar-inner" <?php print $isHome ? 'style="margin-top: 290px;"' : ''; ?>>

            <!-- Логотип и версия -->
            <?php if (!$isHome): ?>
                <div class="xpopup-sidebar-logo">
                    <a href="<?= pageUrl('home') ?>" class="xpopup-logo-link">
                        <div class="xpopup-hero__lodgo"><img src="logo.svg" width="200" /></div>
                    </a>
                    <span class="xpopup-version"><?php print getVersion(); ?></span>
                </div>
            <?php endif; ?>

            <!-- Разделы навигации -->
            <div class="xpopup-sidebar-main">
                <div class="xpopup-sidebar-section">
                    <div class="xpopup-sidebar-title">📦 Типы контента</div>
                    <ul>
                        <li><a href="<?= pageUrl('examples/inline-content') ?>" class="<?= strpos($page, 'inline-content') !== false ? 'active' : '' ?>">Inline, формы</a></li>
                        <li><a href="<?= pageUrl('examples/ajax') ?>" class="<?= strpos($page, 'ajax') !== false && strpos($page, 'ajax-advanced') === false && strpos($page, 'ajax-placeholder') === false ? 'active' : '' ?>">AJAX (базовый)</a></li>
                        <li><a href="<?= pageUrl('examples/ajax-advanced') ?>" class="<?= strpos($page, 'ajax-advanced') !== false ? 'active' : '' ?>">AJAX (продвинутый)</a></li>
                        <li><a href="<?= pageUrl('examples/ajax-placeholder') ?>" class="<?= strpos($page, 'ajax-placeholder') !== false ? 'active' : '' ?>">AJAX со скелетоном</a></li>
                        <li><a href="<?= pageUrl('examples/iframe') ?>" class="<?= strpos($page, 'iframe') !== false ? 'active' : '' ?>">Iframe</a></li>
                        <li><a href="<?= pageUrl('examples/media') ?>" class="<?= strpos($page, 'media') !== false ? 'active' : '' ?>">Фото, галереи и действия</a></li>
                    </ul>
                </div>

                <div class="xpopup-sidebar-section">
                    <div class="xpopup-sidebar-title">🎨 Интерфейс</div>
                    <ul>
                        <li><a href="<?= pageUrl('examples/skins') ?>" class="<?= $page === 'examples/skins' ? 'active' : '' ?>">Скины</a></li>
                        <li><a href="<?= pageUrl('examples/custom-skins') ?>" class="<?= $page === 'examples/custom-skins' ? 'active' : '' ?>">Свои скины и модификаторы</a></li>
                        <li><a href="<?= pageUrl('examples/headers-footers-actions') ?>" class="<?= strpos($page, 'headers-footers-actions') !== false ? 'active' : '' ?>">Шапки, подвалы, действия</a></li>
                        <li><a href="<?= pageUrl('examples/header-actions') ?>" class="<?= $page === 'examples/header-actions' ? 'active' : '' ?>">Действия в шапке: action, AJAX</a></li>
                        <li><a href="<?= pageUrl('examples/icons') ?>" class="<?= strpos($page, 'icons') !== false ? 'active' : '' ?>">Система иконок</a></li>
                        <li><a href="<?= pageUrl('examples/close-button') ?>" class="<?= strpos($page, 'close-button') !== false ? 'active' : '' ?>">Кнопка закрытия</a></li>
                    </ul>
                </div>

                <div class="xpopup-sidebar-section">
                    <div class="xpopup-sidebar-title">⚙️ Поведение</div>
                    <ul>
                        <li><a href="<?= pageUrl('examples/animations') ?>" class="<?= strpos($page, 'animations') !== false ? 'active' : '' ?>">Анимации, размытие фона</a></li>
                        <li><a href="<?= pageUrl('examples/loading') ?>" class="<?= strpos($page, 'loading') !== false ? 'active' : '' ?>">Индикаторы загрузки</a></li>
                        <li><a href="<?= pageUrl('examples/multiple-windows') ?>" class="<?= strpos($page, 'multiple-windows') !== false ? 'active' : '' ?>">Несколько окон</a></li>
                        <li><a href="<?= pageUrl('examples/forms-modal-chains') ?>" class="<?= strpos($page, 'forms-modal-chains') !== false ? 'active' : '' ?>">Формы и модальные цепочки</a></li>
                        <li><a href="<?= pageUrl('examples/accessibility') ?>" class="<?= strpos($page, 'accessibility') !== false ? 'active' : '' ?>">Доступность (ARIA, фокус)</a></li>
                    </ul>
                </div>

                <div class="xpopup-sidebar-section">
                    <div class="xpopup-sidebar-title">🚀 Дополнительно</div>
                    <ul>
                        <li><a href="<?= pageUrl('examples/options') ?>" class="<?= strpos($page, 'options') !== false ? 'active' : '' ?>">Конструктор опций</a></li>
                        <li><a href="<?= pageUrl('examples/customization') ?>" class="<?= strpos($page, 'customization') !== false ? 'active' : '' ?>">Кастомизация</a></li>
                        <li><a href="<?= pageUrl('examples/responsive') ?>" class="<?= strpos($page, 'responsive') !== false ? 'active' : '' ?>">Адаптивный режим</a></li>
                        <li><a href="<?= pageUrl('examples/history-api') ?>" class="<?= strpos($page, 'history-api') !== false ? 'active' : '' ?>">History API</a></li>
                        <li><a href="<?= pageUrl('examples/data-container') ?>" class="<?= strpos($page, 'data-container') !== false ? 'active' : '' ?>">Управление из контента</a></li>
                        <li><a href="<?= pageUrl('examples/data-attributes') ?>" class="<?= $page === 'examples/data-attributes' ? 'active' : '' ?>">Без JS: data-атрибуты</a></li>
                        <li><a href="<?= pageUrl('examples/i18n') ?>" class="<?= strpos($page, 'i18n') !== false ? 'active' : '' ?>">Интернационализация (i18n)</a></li>
                    </ul>
                </div>

                <div class="xpopup-sidebar-section">
                    <div class="xpopup-sidebar-title">🔌 API и события</div>
                    <ul>
                        <li><a href="<?= pageUrl('examples/api') ?>" class="<?= $page === 'examples/api' ? 'active' : '' ?>">API справочник</a></li>
                        <li><a href="<?= pageUrl('examples/events') ?>" class="<?= strpos($page, 'events') !== false ? 'active' : '' ?>">События</a></li>
                        <li><a href="<?= pageUrl('examples/plugins') ?>" class="<?= strpos($page, 'plugins') !== false ? 'active' : '' ?>">Плагины и свой контент</a></li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="assets/js/sidebar-nav.js"></script>
