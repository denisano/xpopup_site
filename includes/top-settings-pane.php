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
                </select>
            </div>

            <!-- Тёмный режим -->
            <div class="xpopup-setting-row">
                <label for="xpopup-global-darkMode">🌙 Dark Mode:</label>
                <select id="xpopup-global-darkMode" class="xpopup-setting-select">
                    <option value="light">Светлый</option>
                    <option value="dark">Тёмный</option>
                    <option value="auto">Auto (по системе)</option>
                </select>
            </div>

            <!-- Скин оформления -->
            <div class="xpopup-setting-row">
                <label for="xpopup-global-skin">🎨 Skin:</label>
                <select id="xpopup-global-skin" class="xpopup-setting-select">
                    <option value="auto">Auto (по платформе)</option>
                    <optgroup label="Светлые скины">
                        <option value="default">Default</option>
                        <option value="vk">VK</option>
                        <option value="ios">iOS</option>
                        <option value="material3">Material 3</option>
                        <option value="ya">Яндекс</option>
                        <option value="gos">Госуслуги</option>
                        <option value="strong">Strong</option>
                        <option value="lite">Lite</option>
                        <option value="windows">Windows</option>
                        <option value="linux-gnome">Linux GNOME</option>
                        <option value="macos">macOS</option>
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
                        <option value="windows-dark">Windows Dark</option>
                        <option value="linux-gnome-dark">Linux GNOME Dark</option>
                        <option value="macos-dark">macOS Dark</option>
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

<!-- Стили панели: assets/css/top-settings-pane.css -->
<script src="assets/js/top-settings-pane.js"></script>
