---
title: "Плагины и свой контент"
metaTitle: "XPopup \/ Примеры \/ Плагины"
description: "Плагинная архитектура XPopup: собственные типы контента, методы, хуки жизненного цикла и изменение опций окна."
---

XPopup строится на плагинной архитектуре: типы контента, управление окнами и галерея — это тоже плагины. Вы можете подключать собственные типы контента, добавлять методы, перехватывать хуки жизненного цикла и менять опции окна до его отрисовки.

Как устроена система плагинов
-----------------------------

 Плагин регистрируется методом `XPopup.registerPlugin(name, plugin)`. Имя задаёт тип плагина:

- `content_type.<тип>` — источник контента для опции `type` (например, `content_type.hello` → `open({ type: 'hello' })`);
- `custom.<имя>` или любое имя без точки — вспомогательный плагин (наблюдатель событий, интеграция, набор методов);
- служебные встроенные плагины — `window_ctrl`, `gallery`.

 При регистрации `registerPlugin()` автоматически добавляет плагину методы `getStorage()`, `getWindowCtrl()`, `getBoxCtrl()` и `getWindowData()` (возвращает опции текущего окна; `getWindowData(true)` внутри хука — опции собираемого окна). Обработчики событий вызываются с `this`, указывающим на сам плагин, и получают объект контекста `ctx`: `{ hook, data, options, boxId, winData, elements }`.

@partial('plugins/raw-1')

Живые примеры
-------------

@demo('plugins/card-1')

@demo('plugins/card-2')

@demo('plugins/card-3')

Хуки плагинов
-------------

 Хуки — это методы плагина, которые `pluginInvokeAll()` вызывает при событиях XPopup: имя события `xpopup_<имя>` преобразуется в метод `on<Имя>` (snake\_case → PascalCase). Хук получает `this` = плагин и явный контекст `ctx`. Для события `window_ready` это `onWindowReady(ctx)`, для `box_closed` — `onBoxClosed(ctx)` и т.д. Поля контекста: `hook` — имя хука, `data` — payload события, `options` — изменяемые опции для `window_settings_alter` (иначе `null`), `boxId` — id целевого бокса (или `null`), `winData` — данные окна, `elements` — DOM-элементы целевого бокса. Контекст передаётся в каждый вызов, поэтому вложенные `pluginInvokeAll()` и ошибки в одном плагине не влияют на остальные обработчики.

 Метод `pluginInvokeAll(hookName, data, context?)` принимает необязательный `context` с полями `{ boxId, winData, elements, type }` — он позволяет явно адресовать хук конкретному боксу или фоновому окну, не переключая активный бокс.

@partial('plugins/raw-6')

@partial('plugins/raw-2')

Глобальные настройки плагинов
-----------------------------

 `XPopup.setGlobalSettings(settings)` поверхностно объединяет настройки с `defaults` плагина. Ключ верхнего уровня — имя плагина (или `common` для общих опций). Для встроенных типов контента доступны `content_type.ajax`, `content_type.image`, `content_type.inline`, `content_type.iframe`, `custom.fotorama`, `gallery`, `window_ctrl`. Для своего плагина — его зарегистрированное имя.

@partial('plugins/raw-7')

Шаблон markup и renderTemplate()
--------------------------------

 Плагин контента может хранить HTML-шаблон в `defaults.markup` (так делают `content_type.image` и `content_type.iframe`), а затем подставлять данные утилитой `xpopupUtils.renderTemplate(template, values)`. Плейсхолдеры имеют вид `{name}`, подставляемые значения нужно экранировать через `XPopup.escapeHtml()`.

@partial('plugins/raw-8')

@partial('plugins/raw-3')

@partial('plugins/raw-4')

@partial('plugins/raw-5')

@partial('plugins/raw-9')
