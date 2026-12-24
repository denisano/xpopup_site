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
                        <li><a href="<?= pageUrl('examples/media') ?>" class="<?= strpos($page, 'media') !== false ? 'active' : '' ?>">Фото и галереи</a></li>
                        <li><a href="<?= pageUrl('examples/image-gallery-advanced') ?>" class="<?= strpos($page, 'image-gallery-advanced') !== false ? 'active' : '' ?>">Галерея: Zoom, Свайпы</a></li>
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

<style>
    /* Стили для боковой навигации */
    .xpopup-sidebar {
        position: relative;
        margin-bottom: 20px;
    }

    /* ===== ЛОГОТИП ===== */
    .xpopup-sidebar-logo {
        padding: 0 15px 15px 15px;
        margin-bottom: 10px;
        border-bottom: 1px solid #e9ecef;
        text-align: center;
    }

    .xpopup-logo-link {
        display: inline-block;
        text-decoration: none !important;
        transition: transform 0.2s ease;
    }


    .xpopup-logo {
        display: block;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -0.5px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        text-shadow: none;
        background: #027bff;
        box-shadow: 0px 0px 251px #027bff;
        color: white;
        padding: 5px 35px;
        text-decoration: none !important;
        border-radius: 8px;
    }

    .xpopup-version {
        display: inline-block;
        font-size: 10px;
        font-weight: normal;
        color: #111;
        background: #fff;
        padding: 2px 8px;
        border-radius: 20px;
        margin-top: 5px;
    }

    .xpopup-tagline {
        font-size: 12px;
        color: #027bff;
        margin: 5px 0 0 0;
        letter-spacing: 0.3px;
    }

    /* ===== КНОПКА ТОГГЛЕРА ===== */
    .xpopup-sidebar-toggle {
        display: none;
        width: 100%;
        padding: 12px 15px;
        background: #007bff;
        opacity: .7;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 500;
        color: white;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .xpopup-sidebar-toggle:hover {
        opacity: 1;
        transform: translateY(-1px);
    }

    /* ===== СОДЕРЖИМОЕ САЙДБАРА ===== */
    .xpopup-sidebar-content {
        /* top: 20px; */
        /* border-radius: 8px; */
        /* padding: 0; */
    }

    .xpopup-sidebar-main {
        overflow-y: auto;
        scrollbar-width: thin;
        /* max-height: calc(100vh - 100px - 135px); */
    }

    .xpopup-sidebar-content::-webkit-scrollbar {
        width: 5px;
    }

    .xpopup-sidebar-content::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .xpopup-sidebar-content::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 10px;
    }

    .xpopup-sidebar-content::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    .xpopup-sidebar-inner {
        padding: 0 0 20px 0;
    }

    /* ===== РАЗДЕЛЫ ===== */
    .xpopup-sidebar-section {
        margin-bottom: 10px;
        padding: 0 15px;
    }

    .xpopup-sidebar-title {
        font-weight: 600;
        font-size: 16px;
        color: #495057;
        padding: 8px 0 6px 0;
        margin-bottom: 8px;
        letter-spacing: 0.3px;
    }

    .xpopup-sidebar-section ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .xpopup-sidebar-section li {
        margin: 0;
    }

    .xpopup-sidebar-section a {
        display: block;
        padding: 3px 0 6px 20px;
        font-size: 14px;
        color: #4a5057d6;
        text-decoration: none;
        border-left: 3px solid transparent;
        transition: all 0.2s ease;
    }

    .xpopup-sidebar-section a:hover {
        color: #667eea;
        border-left-color: #667eea;
        background: linear-gradient(90deg, rgba(102, 126, 234, 0.05) 0%, rgba(102, 126, 234, 0) 100%);
    }

    .xpopup-sidebar-section a.active {
        color: #667eea;
        border-left-color: #667eea;
        background: linear-gradient(90deg, rgba(102, 126, 234, 0.1) 0%, rgba(102, 126, 234, 0) 100%);
        font-weight: 500;
    }

    /* ===== АДАПТИВНОСТЬ ===== */
    @media (max-width: 991px) {
        .xpopup-sidebar-toggle {
            display: block;
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: auto;
            z-index: 1060;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            border-radius: 50px;
            padding: 12px 20px;
        }

        .xpopup-sidebar-content {
            position: fixed;
            top: 0;
            left: -300px;
            width: 280px;
            height: 100vh;
            max-height: 100vh;
            z-index: 1050;
            background: #fff;
            box-shadow: 2px 0 20px rgba(0, 0, 0, 0.15);
            transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 0;
            padding-top: 0;
        }

        .xpopup-sidebar-content.open {
            left: 0;
        }

        .xpopup-sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
            display: none;
        }

        .xpopup-sidebar-overlay.open {
            display: block;
        }

        .xpopup-sidebar-logo {
            padding-top: 30px;
        }
    }

    @media (min-width: 992px) {
        .xpopup-sidebar {
            /* position: sticky; */
            /* top: 20px; */
        }
    }
</style>

<script>
    // Toggle для мобильной версии
    (function() {
        const toggle = document.getElementById('xpopup-sidebar-toggle');
        const sidebar = document.getElementById('xpopup-sidebar-content');
        let overlay = document.querySelector('.xpopup-sidebar-overlay');

        if (!overlay) {
            overlay = document.createElement('div');
            overlay.className = 'xpopup-sidebar-overlay';
            document.body.appendChild(overlay);
        }

        if (toggle) {
            toggle.addEventListener('click', function(e) {
                e.stopPropagation();
                sidebar.classList.toggle('open');
                overlay.classList.toggle('open');
                document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
            });
        }

        overlay.addEventListener('click', function() {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
            document.body.style.overflow = '';
        });

        // Закрытие при клике на ссылку на мобильном
        if (sidebar) {
            sidebar.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth <= 991) {
                        sidebar.classList.remove('open');
                        overlay.classList.remove('open');
                        document.body.style.overflow = '';
                    }
                });
            });
        }

        // Закрытие по Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && sidebar && sidebar.classList.contains('open')) {
                sidebar.classList.remove('open');
                overlay.classList.remove('open');
                document.body.style.overflow = '';
            }
        });
    })();
</script>