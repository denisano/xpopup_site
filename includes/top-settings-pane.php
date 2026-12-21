<?php

/**
 * Панель глобальных настроек XPopup
 * 
 * Плавающая иконка в правом верхнем углу, при клике открывает окно настроек
 * Все настройки сохраняются в localStorage и применяются глобально
 * 
 * @version 1.0
 * @package XPopupDemo
 */
?>

<!-- ============================================================ -->
<!-- ПЛАВАЮЩАЯ ИКОНКА НАСТРОЕК -->
<!-- ============================================================ -->
<div class="xpopup-settings-trigger" id="xpopup-settings-trigger" title="Глобальные настройки XPopup">
    <div class="xpopup-settings-icon">⚙️</div>
</div>

<!-- ============================================================ -->
<!-- СКРЫТЫЙ КОНТЕНТ ДЛЯ ПОПАПА НАСТРОЕК -->
<!-- ============================================================ -->
<div id="xpopup-settings-content" style="display: none;">
    <div class="xpopup-settings-inner">

        <!-- Группа: Основные настройки -->
        <div class="xpopup-settings-group">
            <div class="xpopup-settings-group-title">🌐 Основные</div>

            <!-- Язык интерфейса -->
            <div class="xpopup-setting-row">
                <label for="xpopup-global-lang">🌍 Lang:</label>
                <select id="xpopup-global-lang" class="xpopup-setting-select">
                    <option value="ru">Русский (ru)</option>
                    <option value="en">English (en)</option>
                    <option value="de">Deutsch (de)</option>
                    <option value="fr">Français (fr)</option>
                </select>
            </div>

            <!-- Тёмный режим -->
            <div class="xpopup-setting-row">
                <label for="xpopup-global-darkMode">🌙 Dark Mode:</label>
                <select id="xpopup-global-darkMode" class="xpopup-setting-select">
                    <option value="false">Выключен</option>
                    <option value="true">Включен</option>
                    <option value="auto">Auto (по системе)</option>
                </select>
            </div>

            <!-- Скин оформления -->
            <div class="xpopup-setting-row">
                <label for="xpopup-global-skin">🎨 Skin:</label>
                <select id="xpopup-global-skin" class="xpopup-setting-select">
                    <optgroup label="Светлые скины">
                        <option value="default">Default</option>
                        <option value="vk">VK</option>
                        <option value="ios">iOS</option>
                        <option value="material3">Material 3</option>
                        <option value="ya">Яндекс</option>
                        <option value="gos">Госуслуги</option>
                        <option value="strong">Strong</option>
                        <option value="lite">Lite</option>
                    </optgroup>
                    <optgroup label="Тёмные скины">
                        <option value="default-dark">Default Dark</option>
                        <option value="vk-dark">VK Dark</option>
                        <option value="ios-dark">iOS Dark</option>
                        <option value="material3-dark">Material 3 Dark</option>
                        <option value="ya-dark">Яндекс Dark</option>
                        <option value="gos-dark">Госуслуги Dark</option>
                        <option value="strong-dark">Strong Dark</option>
                        <option value="lite-dark">Lite Dark</option>
                    </optgroup>
                </select>
            </div>
        </div>

        <!-- Разделитель -->
        <div class="xpopup-setting-divider"></div>

        <!-- Группа: Загрузка и производительность -->
        <div class="xpopup-settings-group">
            <div class="xpopup-settings-group-title">⏳ Загрузка</div>

            <!-- Тип индикатора загрузки -->
            <div class="xpopup-setting-row">
                <label for="xpopup-global-loader">⏳ Loader:</label>
                <select id="xpopup-global-loader" class="xpopup-setting-select">
                    <option value="default">Default (спиннер)</option>
                    <option value="circle">Circle (круг)</option>
                    <option value="line">Line (полоса)</option>
                    <option value="pulse">Pulse (пульс)</option>
                    <option value="none">None (без индикатора)</option>
                </select>
            </div>

            <!-- Минимальное время показа лоадера -->
            <div class="xpopup-setting-row">
                <label for="xpopup-global-minLoadingTimeout">⏱️ Min Timeout:</label>
                <select id="xpopup-global-minLoadingTimeout" class="xpopup-setting-select">
                    <option value="0">0 ms (нет задержки)</option>
                    <option value="500">500 ms</option>
                    <option value="1000">1000 ms</option>
                    <option value="2000">2000 ms</option>
                    <option value="3000">3000 ms</option>
                </select>
            </div>
        </div>

        <!-- Разделитель -->
        <div class="xpopup-setting-divider"></div>

        <!-- Группа: Поведение -->
        <div class="xpopup-settings-group">
            <div class="xpopup-settings-group-title">🎯 Поведение</div>

            <!-- Прокрутка страницы -->
            <div class="xpopup-setting-row">
                <label for="xpopup-global-bodyScrollable">📜 Body Scroll:</label>
                <select id="xpopup-global-bodyScrollable" class="xpopup-setting-select">
                    <option value="false">Блокировать</option>
                    <option value="true">Разрешить</option>
                </select>
            </div>
        </div>

        <!-- Разделитель -->
        <div class="xpopup-setting-divider"></div>

        <!-- Группа: Анимации -->
        <div class="xpopup-settings-group">
            <div class="xpopup-settings-group-title">✨ Анимации</div>

            <!-- Размытие фона -->
            <div class="xpopup-setting-row">
                <label for="xpopup-global-bgBlur">🎭 BG Blur:</label>
                <select id="xpopup-global-bgBlur" class="xpopup-setting-select">
                    <option value="true">Включена</option>
                    <option value="false">Выключена</option>
                </select>
            </div>

            <!-- Анимация фона -->
            <div class="xpopup-setting-row">
                <label for="xpopup-global-bgAnimation">🎭 BG Anim:</label>
                <select id="xpopup-global-bgAnimation" class="xpopup-setting-select">
                    <option value="true">Включена</option>
                    <option value="false">Выключена</option>
                </select>
            </div>


            <!-- Анимация окна (вкл/выкл) -->
            <div class="xpopup-setting-row">
                <label for="xpopup-global-boxAnimation">✨ Box Anim:</label>
                <select id="xpopup-global-boxAnimation" class="xpopup-setting-select">
                    <option value="true">Включена</option>
                    <option value="false">Выключена</option>
                </select>
            </div>

            <!-- Эффект открытия -->
            <div class="xpopup-setting-row">
                <label for="xpopup-global-boxAnimationOpen">🎬 Open Anim:</label>
                <select id="xpopup-global-boxAnimationOpen" class="xpopup-setting-select">
                    <option value="fade-in">Fade In (затухание)</option>
                    <option value="slide-down">Slide Down (съезжание)</option>
                    <option value="zoom-in">Zoom In (увеличение)</option>
                    <option value="none">None (без анимации)</option>
                </select>
            </div>

            <!-- Эффект закрытия -->
            <div class="xpopup-setting-row">
                <label for="xpopup-global-boxAnimationClose">🎬 Close Anim:</label>
                <select id="xpopup-global-boxAnimationClose" class="xpopup-setting-select">
                    <option value="fade-out">Fade Out (затухание)</option>
                    <option value="slide-up">Slide Up (съезжание)</option>
                    <option value="zoom-out">Zoom Out (уменьшение)</option>
                    <option value="none">None (без анимации)</option>
                </select>
            </div>

            <!-- Анимация изменения размеров окна -->
            <div class="xpopup-setting-row">
                <label for="xpopup-global-resizeAnimation">📏 Resize Anim:</label>
                <select id="xpopup-global-resizeAnimation" class="xpopup-setting-select">
                    <option value="true">Включена</option>
                    <option value="false">Выключена</option>
                </select>
            </div>
        </div>

        <!-- Разделитель -->
        <div class="xpopup-setting-divider"></div>

        <!-- Статус применения настроек -->
        <div class="xpopup-settings-status" id="xpopup-global-status">
            ✓ Настройки применены
        </div>

        <!-- Кнопка сброса -->
        <button id="xpopup-global-reset" class="xpopup-settings-reset">
            ↺ Сбросить все настройки
        </button>

    </div>
</div>

<!-- ============================================================ -->
<!-- СТИЛИ -->
<!-- ============================================================ -->
<style>
    /*----------------------------------------------
 * ПЛАВАЮЩАЯ ИКОНКА НАСТРОЕК
 *----------------------------------------------*/
    .xpopup-settings-trigger {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1100;
        cursor: pointer;
        background: #2c3e50;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
        border: 2px solid rgba(255, 255, 255, 0.2);
    }

    .xpopup-settings-trigger:hover {
        transform: scale(1.05);
        background: #34495e;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
    }

    .xpopup-settings-trigger:hover .xpopup-settings-icon {
        transform: rotate(30deg);
    }

    .xpopup-settings-icon {
        font-size: 24px;
        color: white;
        transition: transform 0.3s ease;
    }

    /*----------------------------------------------
 * СТИЛИ ДЛЯ КОНТЕНТА ВНУТРИ ПОПАПА
 * (минимальные, остальное делает XPopup в тёмном режиме)
 *----------------------------------------------*/
    .xpopup-settings-inner {
        padding: 5px 0;
        min-width: 280px;
    }

    /* Группы настроек */
    .xpopup-settings-group {
        margin-bottom: 5px;
    }

    .xpopup-settings-group-title {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #888;
        margin-bottom: 12px;
        padding-left: 2px;
    }

    /* Строка настройки */
    .xpopup-setting-row {
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .xpopup-setting-row label {
        font-size: 13px;
        font-weight: 500;
        min-width: 100px;
        cursor: pointer;
    }

    /* Поля ввода (select) */
    .xpopup-setting-select {
        padding: 6px 10px;
        border-radius: 8px;
        border: 1px solid #ddd;
        font-size: 12px;
        flex: 1;
        cursor: pointer;
        background: #f8f9fa;
        transition: all 0.2s ease;
    }

    .xpopup-setting-select:hover {
        border-color: #667eea;
    }

    .xpopup-setting-select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.2);
    }

    /* Разделитель */
    .xpopup-setting-divider {
        height: 1px;
        background: #e9ecef;
        margin: 16px 0;
    }

    /* Статус применения */
    .xpopup-settings-status {
        font-size: 11px;
        text-align: center;
        margin-bottom: 14px;
        padding: 4px;
        border-radius: 20px;
        opacity: 0;
        transition: opacity 0.2s ease;
    }

    .xpopup-settings-status.show {
        opacity: 1;
    }

    /* Кнопка сброса */
    .xpopup-settings-reset {
        width: 100%;
        padding: 9px 12px;
        background: #e74c3c;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .xpopup-settings-reset:hover {
        background: #c0392b;
        transform: translateY(-1px);
    }

    .xpopup-settings-reset:active {
        transform: translateY(0);
    }

    /*----------------------------------------------
 * АДАПТИВНОСТЬ ДЛЯ МОБИЛЬНЫХ УСТРОЙСТВ
 *----------------------------------------------*/
    @media (max-width: 768px) {
        .xpopup-settings-trigger {
            top: 20px;
            right: 20px;
            width: 44px;
            height: 44px;
        }

        .xpopup-settings-icon {
            font-size: 20px;
        }

        .xpopup-settings-inner {
            min-width: 260px;
        }

        .xpopup-setting-row label {
            min-width: 85px;
            font-size: 12px;
        }
    }
</style>

<!-- ============================================================ -->
<!-- СКРИПТЫ -->
<!-- ============================================================ -->
<script>
    /**
     * XPopup Global Settings
     * Управление глобальными настройками с сохранением в localStorage
     */

    (function() {
        'use strict';

        // ============================================================
        // КОНСТАНТЫ
        // ============================================================

        /** Ключ для сохранения в localStorage */
        const STORAGE_KEY = 'xpopup_global_settings';

        /** Значения по умолчанию */
        const DEFAULT_SETTINGS = {
            lang: 'ru',
            darkMode: 'false',
            skin: 'default',
            loader: 'default',
            minLoadingTimeout: 0,
            bodyScrollable: 'false',
            bgAnimation: 'true',
            bgBlur: 'false',
            boxAnimation: 'true',
            boxAnimationOpen: 'zoom-in',
            boxAnimationClose: 'zoom-out',
            resizeAnimation: 'true'
        };

        // ============================================================
        // ВСПОМОГАТЕЛЬНЫЕ ФУНКЦИИ
        // ============================================================

        /**
         * Загрузка настроек из localStorage
         * @returns {Object} Объект с настройками
         */
        function loadSettings() {
            const saved = localStorage.getItem(STORAGE_KEY);
            if (saved) {
                try {
                    const parsed = JSON.parse(saved);
                    // Мержим с DEFAULT_SETTINGS на случай добавления новых полей
                    return {
                        ...DEFAULT_SETTINGS,
                        ...parsed
                    };
                } catch (e) {
                    console.warn('[XPopup Settings] Failed to parse saved settings:', e);
                    return {
                        ...DEFAULT_SETTINGS
                    };
                }
            }
            return {
                ...DEFAULT_SETTINGS
            };
        }

        /**
         * Сохранение настроек в localStorage
         * @param {Object} settings - Объект с настройками
         */
        function saveSettings(settings) {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(settings));
        }

        /**
         * Применение настроек к XPopup (глобальные настройки)
         * @param {Object} settings - Объект с настройками
         */
        function applySettings(settings) {
            const globalConfig = {
                common: {}
            };

            // Язык
            if (settings.lang) {
                globalConfig.common.lang = settings.lang;
            }

            // Тёмный режим
            if (settings.darkMode !== undefined) {
                if (settings.darkMode === 'auto') {
                    const isDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                    globalConfig.common.darkMode = isDark;
                } else {
                    globalConfig.common.darkMode = settings.darkMode === 'true';
                }
            }

            // Скин
            if (settings.skin) {
                globalConfig.common.skin = settings.skin;
            }

            // Индикатор загрузки
            if (settings.loader) {
                globalConfig.common.loader = settings.loader;
            }

            // Минимальное время загрузки
            if (settings.minLoadingTimeout !== undefined) {
                globalConfig.common.minLoadingTimeout = parseInt(settings.minLoadingTimeout, 10);
            }

            // Прокрутка страницы
            if (settings.bodyScrollable !== undefined) {
                globalConfig.common.bodyScrollable = settings.bodyScrollable === 'true';
            }

            // Размытие фона
            if (settings.bgBlur !== undefined) {
                globalConfig.common.bgBlur = settings.bgBlur === 'true';
            }

            // Анимация фона
            if (settings.bgAnimation !== undefined) {
                globalConfig.common.bgAnimation = settings.bgAnimation === 'true';
            }

            // Анимация окна
            if (settings.boxAnimation !== undefined) {
                globalConfig.common.boxAnimation = settings.boxAnimation === 'true';
            }

            // Эффект открытия
            if (settings.boxAnimationOpen && settings.boxAnimationOpen !== 'none') {
                globalConfig.common.boxAnimationOpen = settings.boxAnimationOpen;
            }

            // Эффект закрытия
            if (settings.boxAnimationClose && settings.boxAnimationClose !== 'none') {
                globalConfig.common.boxAnimationClose = settings.boxAnimationClose;
            }

            // Анимация изменения размеров открытого окна
            if (settings.resizeAnimation !== undefined) {
                globalConfig.common.resizeAnimation = settings.resizeAnimation === 'true';
            }

            // Применяем глобальные настройки
            if ($.xpopup && $.xpopup.setGlobalSettings) {
                $.xpopup.setGlobalSettings(globalConfig);
                console.debug('[XPopup Settings] Applied:', globalConfig);
            }

            // Показываем уведомление
            showStatusMessage();
        }

        /**
         * Показывает временное уведомление о применении настроек
         */
        function showStatusMessage() {
            const $status = $('#xpopup-global-status');
            if (!$status.length) return;

            $status.addClass('show');
            setTimeout(() => {
                $status.removeClass('show');
            }, 2000);
        }

        /**
         * Обновление UI из объекта настроек
         * @param {Object} settings - Объект с настройками
         */
        function updateUI(settings) {
            $('#xpopup-global-lang').val(settings.lang);
            $('#xpopup-global-darkMode').val(settings.darkMode);
            $('#xpopup-global-skin').val(settings.skin);
            $('#xpopup-global-loader').val(settings.loader);
            $('#xpopup-global-minLoadingTimeout').val(settings.minLoadingTimeout);
            $('#xpopup-global-bodyScrollable').val(settings.bodyScrollable);
            $('#xpopup-global-bgBlur').val(settings.bgBlur);
            $('#xpopup-global-bgAnimation').val(settings.bgAnimation);
            $('#xpopup-global-boxAnimation').val(settings.boxAnimation);
            $('#xpopup-global-boxAnimationOpen').val(settings.boxAnimationOpen || 'zoom-in');
            $('#xpopup-global-boxAnimationClose').val(settings.boxAnimationClose || 'zoom-out');
            $('#xpopup-global-resizeAnimation').val(settings.resizeAnimation || 'true');
        }

        /**
         * Получение настроек из UI
         * @returns {Object} Объект с настройками
         */
        function getSettingsFromUI() {
            return {
                lang: $('#xpopup-global-lang').val(),
                darkMode: $('#xpopup-global-darkMode').val(),
                skin: $('#xpopup-global-skin').val(),
                loader: $('#xpopup-global-loader').val(),
                minLoadingTimeout: $('#xpopup-global-minLoadingTimeout').val(),
                bodyScrollable: $('#xpopup-global-bodyScrollable').val(),
                bgBlur: $('#xpopup-global-bgBlur').val(),
                bgAnimation: $('#xpopup-global-bgAnimation').val(),
                boxAnimation: $('#xpopup-global-boxAnimation').val(),
                boxAnimationOpen: $('#xpopup-global-boxAnimationOpen').val(),
                boxAnimationClose: $('#xpopup-global-boxAnimationClose').val(),
                resizeAnimation: $('#xpopup-global-resizeAnimation').val()
            };
        }

        /**
         * Синхронизация анимаций: если выбрана анимация, но Box Anim выключен — включаем
         */
        function syncBoxAnimation() {
            const boxAnim = $('#xpopup-global-boxAnimation').val();
            const openAnim = $('#xpopup-global-boxAnimationOpen').val();
            const closeAnim = $('#xpopup-global-boxAnimationClose').val();

            if (boxAnim === 'false' && (openAnim !== 'none' || closeAnim !== 'none')) {
                $('#xpopup-global-boxAnimation').val('true').trigger('change');
            }
        }

        /**
         * Сброс всех настроек к значениям по умолчанию
         */
        function resetSettings() {
            const settings = {
                ...DEFAULT_SETTINGS
            };
            saveSettings(settings);
            updateUI(settings);
            applySettings(settings);
        }

        // ============================================================
        // ИНИЦИАЛИЗАЦИЯ
        // ============================================================

        $(document).ready(function() {
            // Загружаем сохранённые настройки
            let settings = loadSettings();

            // Обновляем UI
            updateUI(settings);

            // Применяем настройки к XPopup
            applySettings(settings);

            // ========================================================
            // ОТКРЫТИЕ ОКНА НАСТРОЕК ЧЕРЕЗ XPOPUP
            // ========================================================
            $('#xpopup-settings-trigger').on('click', function(e) {
                e.stopPropagation();

                // Проверяем, не открыто ли уже окно настроек
                if ($.xpopup.isOpen() && window._settingsWindowOpen) {
                    return;
                }

                window._settingsWindowOpen = true;

                $.xpopup.open({
                    type: 'inline',
                    content: '#xpopup-settings-content',
                    headerCaption: '⚙️ Глобальные настройки XPopup',
                    width: 400,
                    skin: 'default',
                    closeBtnType: 'inside',
                    boxAnimation: true,
                    boxAnimationOpen: 'zoom-in',
                    boxAnimationClose: 'zoom-out'
                });

                // Сбрасываем флаг при закрытии окна
                $(document).one('xpopup_box_closed', function() {
                    window._settingsWindowOpen = false;
                });
            });

            // ========================================================
            // ОБРАБОТЧИКИ ИЗМЕНЕНИЙ
            // ========================================================

            // Слушаем изменения всех select'ов (делегирование)
            $(document).on('change', '#xpopup-global-lang, #xpopup-global-darkMode, #xpopup-global-skin, #xpopup-global-loader, #xpopup-global-minLoadingTimeout, #xpopup-global-bodyScrollable, #xpopup-global-bgBlur, #xpopup-global-bgAnimation, #xpopup-global-boxAnimation, #xpopup-global-boxAnimationOpen, #xpopup-global-boxAnimationClose, #xpopup-global-resizeAnimation', function() {
                settings = getSettingsFromUI();
                saveSettings(settings);
                applySettings(settings);
            });

            // Синхронизация анимаций
            $(document).on('change', '#xpopup-global-boxAnimationOpen, #xpopup-global-boxAnimationClose', syncBoxAnimation);

            // Кнопка сброса
            $(document).on('click', '#xpopup-global-reset', function() {
                resetSettings();
            });

            // ========================================================
            // ОТСЛЕЖИВАНИЕ СИСТЕМНОЙ ТЕМЫ (для darkMode: auto)
            // ========================================================
            if (window.matchMedia) {
                const darkModeQuery = window.matchMedia('(prefers-color-scheme: dark)');

                const handleSystemThemeChange = (e) => {
                    const currentDarkMode = $('#xpopup-global-darkMode').val();
                    if (currentDarkMode === 'auto') {
                        const currentSettings = getSettingsFromUI();
                        applySettings(currentSettings);
                    }
                };

                // Современный API
                if (darkModeQuery.addEventListener) {
                    darkModeQuery.addEventListener('change', handleSystemThemeChange);
                }
                // Fallback для старых браузеров
                else if (darkModeQuery.addListener) {
                    darkModeQuery.addListener(handleSystemThemeChange);
                }
            }
        });

    })();
</script>