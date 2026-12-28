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
        darkMode: 'light',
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
     * Приводит сохранённое значение darkMode к строковому API:
     * 'light' | 'dark' | 'auto'. Старые 'false'/'true' из localStorage
     * поддерживаются для миграции.
     */
    function normalizeDarkMode(value) {
        if (value === 'auto') return 'auto';
        if (value === 'dark' || value === 'true' || value === true) return 'dark';
        return 'light';
    }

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
                const merged = {
                    ...DEFAULT_SETTINGS,
                    ...parsed
                };
                merged.darkMode = normalizeDarkMode(merged.darkMode);
                return merged;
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

        // Тёмный режим: строка 'light' | 'dark' | 'auto'.
        // 'auto' передаём как есть — плагин сам следит за prefers-color-scheme
        // и переключает открытые окна
        if (settings.darkMode !== undefined) {
            globalConfig.common.darkMode = normalizeDarkMode(settings.darkMode);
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
        if (typeof XPopup !== 'undefined' && XPopup.setGlobalSettings) {
            XPopup.setGlobalSettings(globalConfig);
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
        $('#xpopup-global-darkMode').val(normalizeDarkMode(settings.darkMode));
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
            if (XPopup.isOpen() && window._settingsWindowOpen) {
                return;
            }

            window._settingsWindowOpen = true;

            XPopup.open({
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
    });

})();
