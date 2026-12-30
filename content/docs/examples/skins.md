---
title: "Скины и модификаторы"
metaTitle: "XPopup \/ Примеры \/ Скины"
description: "Скины XPopup: 22 встроенные темы (11 светлых и 11 тёмных), модификаторы skinMod, выбор темы и автопереключение."
---

XPopup поставляется с 11 светлыми скинами и их 11 тёмными версиями (всего 22), а также модификаторами, которые можно комбинировать. Скины управляются через опцию `skin` (включая `'auto'` — выбор под платформу), тема — через `darkMode: 'light'` / `darkMode: 'dark'` / `darkMode: 'auto'` (по системной теме с живым переключением) или суффикс `-dark` в имени скина, модификаторы — через `skinMod`.

 Хотите добавить собственный скин (светлую и тёмную версию) или свой модификатор? Смотрите отдельное руководство: [Свои скины и модификаторы](/examples/custom-skins).

Встроенные скины
----------------

@demo('skins/card-1')

@demo('skins/card-2')

@demo('skins/card-3')

@demo('skins/card-4')

@demo('skins/card-5')

@demo('skins/card-6')

@demo('skins/card-7')

@demo('skins/card-8')

@demo('skins/card-9')

@demo('skins/card-10')

@demo('skins/card-11')

@demo('skins/card-12')

## Тёмные версии скинов и darkMode {#dark-mode}

 У каждого из 11 скинов есть тёмная версия: `default-dark`, `strong-dark`, `vk-dark`, `lite-dark`, `ios-dark`, `material3-dark`, `ya-dark`, `gos-dark`, `windows-dark`, `linux-gnome-dark`, `macos-dark`. Включить её можно явно (имя скина с суффиксом `-dark`), значением `darkMode: 'dark'` — плагин добавит `-dark` к имени скина, если он ещё не тёмный, — или режимом `darkMode: 'auto'`. Опция `darkMode` принимает строки `'light'` (по умолчанию), `'dark'` и `'auto'`.

@partial('skins/raw-1')

@demo('skins/card-13')

## Автовыбор скина по платформе (skin: 'auto') {#skin-auto}

 Значение `skin: 'auto'` — специальная команда выбрать системный скин под платформу пользователя. Его можно комбинировать с `darkMode: 'auto'`, чтобы получить оформление, максимально близкое к системному.

@partial('skins/raw-6')

 Платформа определяется по `navigator.userAgent` / `navigator.platform` (включая iPadOS, который может представляться как macOS при наличии touch-точек). Android проверяется раньше Linux, так как его User-Agent содержит слово Linux.

@demo('skins/card-14')

Модификаторы скинов (skinMod)
-----------------------------

Модификаторы можно комбинировать с любым скином через точку: `skinMod: 'no-border.header-center'`

@demo('skins/card-15')

@demo('skins/card-16')

@demo('skins/card-17')

@demo('skins/card-18')

@demo('skins/card-19')

@demo('skins/card-20')

@demo('skins/card-21')

@demo('skins/card-22')

@demo('skins/card-23')

Сравнение всех скинов
---------------------

Таблица сравнения светлых скинов; тёмные версии повторяют их геометрию и меняют палитру на тёмную.

@partial('skins/raw-7')

### Тёмные версии

@partial('skins/raw-8')

## CSS-переменные скинов {#skin-css-variables}

 Скины и модификаторы построены на CSS-переменных `--xpopup__*` и `--xpopup_*`. Каждый скин задаёт их прямо на корневом боксе окна (`.b-xpopup.b-xpopup__box.b-xpopup_skin_*`), поэтому переопределять их нужно **на том же боксе** (или на его потомке): в `:root` значения скина перекроют их. Подключите свой CSS после `xpopup-skins.css` и используйте селекторы:

- `.b-xpopup.b-xpopup__box` — для всех окон;
- `.b-xpopup.b-xpopup_name_my-theme` — для окон с опцией `name: 'my-theme'`;
- `.b-xpopup.my-theme` — для окон с `extraClass: 'my-theme'`;
- `.b-xpopup.b-xpopup_dark-mode_true` — тёмный режим (`darkMode: 'dark'` или `'auto'` при тёмной системной теме).

@partial('skins/raw-9')

@partial('skins/raw-10')

## Как изменить цвет шапки без нового скина {#skin-header-color}

 Для частого сценария — «своя» шапка у всех или отдельных окон — новый скин не нужен: достаточно переопределить несколько CSS-переменных на корневом боксе. Задайте `extraClass` (или `name`) окну и опишите цвета для светлого и тёмного режимов. Тёмный режим включается через `darkMode: 'dark'`, `'auto'` или тёмный скин, при этом на боксе появляется класс `b-xpopup_dark-mode_true`. При `darkMode: 'auto'` цвета переключаются на лету вместе с системной темой.

 `--xpopup__header_icon_color` меняет сразу все иконки шапки (крестик, «Назад», меню действий, подсказку), а `--xpopup__header_subcaption_color` — подзаголовок. Для скина `ios` с залипающей шапкой дополнительно задайте `--xpopup__header_sticked_background`; для `gos` — `--xpopup__header_link_hover_color`; для `lite` можно убрать текстовую тень через `--xpopup__header_text_shadow: none`.

 **Попробуйте:** кнопки ниже открывают обычные окна XPopup с одним и тем же `extraClass: 'xpopup-header-theme'`, разными скинами и режимами темы.

@partial('skins/raw-11')

@demo('skins/card-24')

### Пример 1. Шапка в цвет контента (скин default) {#skin-header-flat}

 В скине `default` фон контента задаёт переменная `--xpopup_background`. Укажите её же для фона шапки и отключите нижнюю границу — шапка сольётся с контентом. В тёмной теме (`default-dark`) переменная уже равна тёмному цвету, поэтому правило работает для обеих тем без отдельного условия:

@partial('skins/raw-12')

@demo('skins/card-25')

### Пример 2. Градиентная шапка {#skin-header-gradient}

 Переменная `--xpopup__header_background` принимает любое значение свойства `background`, в том числе `linear-gradient(...)`. Достаточно задать градиент и светлые цвета текста, иконок и подзаголовка:

@partial('skins/raw-13')

@demo('skins/card-26')

@partial('skins/raw-2')

@partial('skins/raw-3')

@partial('skins/raw-4')

@partial('skins/raw-5')

@partial('skins/raw-14')
