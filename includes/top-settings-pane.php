<!-- Панель глобальных настроек XPopup -->
<div class="xpopup-global-settings" style="position: sticky; top: 0; z-index: 1000; background: #2c3e50; color: white; padding: 8px 16px; font-size: 13px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 15px; max-width: 1400px; margin: 0 auto;">
        
        <!-- Lang -->
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="margin: 0; font-size: 12px;">🌍 Lang:</label>
            <select id="xpopup-global-lang" style="padding: 4px 8px; border-radius: 4px; border: none; font-size: 12px;">
                <option value="ru">Русский (ru)</option>
                <option value="en">English (en)</option>
            </select>
        </div>
        
        <!-- Dark Mode -->
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="margin: 0; font-size: 12px;">🌙 Dark Mode:</label>
            <select id="xpopup-global-darkMode" style="padding: 4px 8px; border-radius: 4px; border: none; font-size: 12px;">
                <option value="false">Выключен</option>
                <option value="true">Включен</option>
                <option value="auto">Auto (по системным настройкам)</option>
            </select>
        </div>
        
        <!-- Skin -->
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="margin: 0; font-size: 12px;">🎨 Skin:</label>
            <select id="xpopup-global-skin" style="padding: 4px 8px; border-radius: 4px; border: none; font-size: 12px;">
                <option value="default">Default</option>
                <option value="default-dark">Default Dark</option>
                <option value="vk">VK</option>
                <option value="vk-dark">VK Dark</option>
                <option value="ios">iOS</option>
                <option value="ios-dark">iOS Dark</option>
                <option value="material3">Material 3</option>
                <option value="material3-dark">Material 3 Dark</option>
                <option value="ya">Яндекс</option>
                <option value="ya-dark">Яндекс Dark</option>
                <option value="gos">Госуслуги</option>
                <option value="gos-dark">Госуслуги Dark</option>
                <option value="strong">Strong</option>
                <option value="strong-dark">Strong Dark</option>
                <option value="lite">Lite</option>
                <option value="lite-dark">Lite Dark</option>
            </select>
        </div>
        
        <!-- Loader -->
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="margin: 0; font-size: 12px;">⏳ Loader:</label>
            <select id="xpopup-global-loader" style="padding: 4px 8px; border-radius: 4px; border: none; font-size: 12px;">
                <option value="default">Default (спиннер)</option>
                <option value="circle">Circle (круг)</option>
                <option value="line">Line (полоса)</option>
                <option value="pulse">Pulse (пульс)</option>
                <option value="none">None (без индикатора)</option>
            </select>
        </div>
        
        <!-- Min Loading Timeout -->
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="margin: 0; font-size: 12px;">⏱️ Min Timeout:</label>
            <select id="xpopup-global-minLoadingTimeout" style="padding: 4px 8px; border-radius: 4px; border: none; font-size: 12px;">
                <option value="0">0 ms (нет задержки)</option>
                <option value="500">500 ms</option>
                <option value="1000">1000 ms</option>
                <option value="2000">2000 ms</option>
                <option value="3000">3000 ms</option>
            </select>
        </div>
        
        <!-- Body Scrollable -->
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="margin: 0; font-size: 12px;">📜 Body Scroll:</label>
            <select id="xpopup-global-bodyScrollable" style="padding: 4px 8px; border-radius: 4px; border: none; font-size: 12px;">
                <option value="false">Блокировать</option>
                <option value="true">Разрешить</option>
            </select>
        </div>
        
        <!-- BG Animation -->
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="margin: 0; font-size: 12px;">🎭 BG Anim:</label>
            <select id="xpopup-global-bgAnimation" style="padding: 4px 8px; border-radius: 4px; border: none; font-size: 12px;">
                <option value="true">Включена</option>
                <option value="false">Выключена</option>
            </select>
        </div>
        
        <!-- Box Animation -->
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="margin: 0; font-size: 12px;">✨ Box Anim:</label>
            <select id="xpopup-global-boxAnimation" style="padding: 4px 8px; border-radius: 4px; border: none; font-size: 12px;">
                <option value="true">Включена</option>
                <option value="false">Выключена</option>
            </select>
        </div>
        
        <!-- Box Animation Open -->
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="margin: 0; font-size: 12px;">🎬 Open Anim:</label>
            <select id="xpopup-global-boxAnimationOpen" style="padding: 4px 8px; border-radius: 4px; border: none; font-size: 12px;">
                <option value="fade-in">Fade In (затухание)</option>
                <option value="slide-down">Slide Down (съезжание вниз)</option>
                <option value="zoom-in">Zoom In (увеличение)</option>
                <option value="none">None (без анимации)</option>
            </select>
        </div>
        
        <!-- Box Animation Close -->
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="margin: 0; font-size: 12px;">🎬 Close Anim:</label>
            <select id="xpopup-global-boxAnimationClose" style="padding: 4px 8px; border-radius: 4px; border: none; font-size: 12px;">
                <option value="fade-out">Fade Out (затухание)</option>
                <option value="slide-up">Slide Up (съезжание вверх)</option>
                <option value="zoom-out">Zoom Out (уменьшение)</option>
                <option value="none">None (без анимации)</option>
            </select>
        </div>
        
        <!-- Сброс -->
        <button id="xpopup-global-reset" style="padding: 4px 12px; border-radius: 4px; border: none; background: #e74c3c; color: white; cursor: pointer; font-size: 12px;">↺ Сброс</button>
        
        <!-- Статус -->
        <?php /*
        <span id="xpopup-global-status" style="font-size: 11px; color: #95a5a6; position: fixed; ">Настройки сохранены</span>
        */ ?>
    </div>
</div>

<style>
    .xpopup-global-settings select:hover {
        cursor: pointer;
        opacity: 0.9;
    }
    .xpopup-global-settings button:hover {
        background: #c0392b !important;
    }
    @media (max-width: 900px) {
        .xpopup-global-settings > div {
            gap: 8px;
        }
        .xpopup-global-settings select,
        .xpopup-global-settings button {
            font-size: 10px;
            padding: 2px 6px;
        }
        .xpopup-global-settings label {
            font-size: 10px;
        }
    }
    @media (max-width: 768px) {
        .xpopup-global-settings > div {
            gap: 6px;
        }
    }
</style>

<script>
    // Ключ для localStorage
    const STORAGE_KEY = 'xpopup_global_settings';
    
    // Значения по умолчанию
    const DEFAULT_SETTINGS = {
        lang: 'ru',
        darkMode: 'false',
        skin: 'default',
        loader: 'default',
        minLoadingTimeout: 0,
        bodyScrollable: 'false',
        bgAnimation: 'true',
        boxAnimation: 'true',
        boxAnimationOpen: 'zoom-in',
        boxAnimationClose: 'zoom-out'
    };
    
    // Загрузка настроек из localStorage
    function loadGlobalSettings() {
        const saved = localStorage.getItem(STORAGE_KEY);
        if (saved) {
            try {
                return JSON.parse(saved);
            } catch(e) {
                console.warn('Failed to parse saved settings', e);
                return { ...DEFAULT_SETTINGS };
            }
        }
        return { ...DEFAULT_SETTINGS };
    }
    
    // Сохранение настроек в localStorage
    function saveGlobalSettings(settings) {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(settings));
    }
    
    // Применение настроек к XPopup (глобальные настройки)
    function applyGlobalSettings(settings) {
        // Формируем объект для setGlobalSettings
        const globalConfig = {
            common: {}
        };
        
        // Lang
        if (settings.lang) {
            globalConfig.common.lang = settings.lang;
        }
        
        // Dark Mode (преобразуем string в boolean)
        if (settings.darkMode !== undefined) {
            if (settings.darkMode === 'auto') {
                // Auto: проверяем системные настройки
                const isDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                globalConfig.common.darkMode = isDark;
                // Обновляем индикатор
                $('#xpopup-global-darkMode-status').text(isDark ? 'вкл (auto)' : 'выкл (auto)');
            } else {
                globalConfig.common.darkMode = settings.darkMode === 'true';
            }
        }
        
        // Skin
        if (settings.skin) {
            globalConfig.common.skin = settings.skin;
        }
        
        // Loader
        if (settings.loader) {
            globalConfig.common.loader = settings.loader;
        }
        
        // Min Loading Timeout
        if (settings.minLoadingTimeout !== undefined) {
            globalConfig.common.minLoadingTimeout = parseInt(settings.minLoadingTimeout);
        }
        
        // Body Scrollable
        if (settings.bodyScrollable !== undefined) {
            globalConfig.common.bodyScrollable = settings.bodyScrollable === 'true';
        }
        
        // BG Animation
        if (settings.bgAnimation !== undefined) {
            globalConfig.common.bgAnimation = settings.bgAnimation === 'true';
        }
        
        // Box Animation
        if (settings.boxAnimation !== undefined) {
            globalConfig.common.boxAnimation = settings.boxAnimation === 'true';
        }
        
        // Box Animation Open
        if (settings.boxAnimationOpen && settings.boxAnimationOpen !== 'none') {
            globalConfig.common.boxAnimationOpen = settings.boxAnimationOpen;
        } else if (settings.boxAnimationOpen === 'none') {
            // Если выбрано 'none', отключаем анимацию или используем значение по умолчанию
            if (settings.boxAnimation !== 'true') {
                globalConfig.common.boxAnimation = false;
            }
        }
        
        // Box Animation Close
        if (settings.boxAnimationClose && settings.boxAnimationClose !== 'none') {
            globalConfig.common.boxAnimationClose = settings.boxAnimationClose;
        }
        
        // Применяем глобальные настройки
        if ($.xpopup && $.xpopup.setGlobalSettings) {
            $.xpopup.setGlobalSettings(globalConfig);
            console.debug('XPopup global settings applied:', globalConfig);
        }
        
        // Показываем статус
        // const statusEl = $('#xpopup-global-status');
        // statusEl.text('✓ Настройки применены').css('opacity', '1').show();
        // setTimeout(() => {
        //     statusEl.fadeOut(1000);
        // }, 1500);
    }
    
    // Обновление UI из настроек
    function updateUIFromSettings(settings) {
        $('#xpopup-global-lang').val(settings.lang);
        $('#xpopup-global-darkMode').val(settings.darkMode);
        $('#xpopup-global-skin').val(settings.skin);
        $('#xpopup-global-loader').val(settings.loader);
        $('#xpopup-global-minLoadingTimeout').val(settings.minLoadingTimeout);
        $('#xpopup-global-bodyScrollable').val(settings.bodyScrollable);
        $('#xpopup-global-bgAnimation').val(settings.bgAnimation);
        $('#xpopup-global-boxAnimation').val(settings.boxAnimation);
        $('#xpopup-global-boxAnimationOpen').val(settings.boxAnimationOpen || 'zoom-in');
        $('#xpopup-global-boxAnimationClose').val(settings.boxAnimationClose || 'zoom-out');
    }
    
    // Получение настроек из UI
    function getSettingsFromUI() {
        return {
            lang: $('#xpopup-global-lang').val(),
            darkMode: $('#xpopup-global-darkMode').val(),
            skin: $('#xpopup-global-skin').val(),
            loader: $('#xpopup-global-loader').val(),
            minLoadingTimeout: $('#xpopup-global-minLoadingTimeout').val(),
            bodyScrollable: $('#xpopup-global-bodyScrollable').val(),
            bgAnimation: $('#xpopup-global-bgAnimation').val(),
            boxAnimation: $('#xpopup-global-boxAnimation').val(),
            boxAnimationOpen: $('#xpopup-global-boxAnimationOpen').val(),
            boxAnimationClose: $('#xpopup-global-boxAnimationClose').val()
        };
    }
    
    // Инициализация
    $(document).ready(function() {
        // Загружаем сохранённые настройки
        let settings = loadGlobalSettings();
        
        // Обновляем UI
        updateUIFromSettings(settings);
        
        // Применяем настройки к XPopup
        applyGlobalSettings(settings);
        
        // Слушаем изменения в UI
        $('#xpopup-global-lang, #xpopup-global-darkMode, #xpopup-global-skin, #xpopup-global-loader, #xpopup-global-minLoadingTimeout, #xpopup-global-bodyScrollable, #xpopup-global-bgAnimation, #xpopup-global-boxAnimation, #xpopup-global-boxAnimationOpen, #xpopup-global-boxAnimationClose').on('change', function() {
            settings = getSettingsFromUI();
            saveGlobalSettings(settings);
            applyGlobalSettings(settings);
        });
        
        // Синхронизация boxAnimationOpen/Close с boxAnimation
        function syncBoxAnimation() {
            const boxAnim = $('#xpopup-global-boxAnimation').val();
            const openAnim = $('#xpopup-global-boxAnimationOpen').val();
            const closeAnim = $('#xpopup-global-boxAnimationClose').val();
            
            // Если boxAnimation выключен, но выбраны анимации — автоматически включаем boxAnimation
            if (boxAnim === 'false' && (openAnim !== 'none' || closeAnim !== 'none')) {
                $('#xpopup-global-boxAnimation').val('true').trigger('change');
            }
        }
        
        $('#xpopup-global-boxAnimationOpen, #xpopup-global-boxAnimationClose').on('change', syncBoxAnimation);
        
        // Кнопка сброса
        $('#xpopup-global-reset').on('click', function() {
            settings = { ...DEFAULT_SETTINGS };
            saveGlobalSettings(settings);
            updateUIFromSettings(settings);
            applyGlobalSettings(settings);
            
            // Дополнительно сбрасываем darkMode auto, если был
            if (settings.darkMode === 'auto') {
                const isDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                $('#xpopup-global-darkMode-status').text(isDark ? 'вкл (auto)' : 'выкл (auto)');
            }
        });
        
        // Отслеживаем изменения системной темы (для darkMode: auto)
        if (window.matchMedia) {
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                const currentDarkMode = $('#xpopup-global-darkMode').val();
                if (currentDarkMode === 'auto') {
                    // Обновляем статус
                    const isDark = e.matches;
                    $('#xpopup-global-darkMode-status').text(isDark ? 'вкл (auto)' : 'выкл (auto)');
                    // Переприменяем настройки
                    const currentSettings = getSettingsFromUI();
                    applyGlobalSettings(currentSettings);
                }
            });
        }
    });
</script>