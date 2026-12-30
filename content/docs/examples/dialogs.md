---
title: "Confirm и alert — встроенные диалоги на Promise"
metaTitle: "XPopup \/ Примеры \/ Confirm и alert"
description: "Встроенные диалоги XPopup.confirm() и XPopup.alert() на Promise: подтверждение действий, уведомления, danger-кнопка, локализация и управление фокусом."
---

В XPopup 4.4 появились готовые диалоги `XPopup.confirm()` и `XPopup.alert()`. Они возвращают Promise, сами создают разметку с кнопками, ставят фокус на безопасное действие и поддерживают локализацию — не нужно вручную собирать inline-контент и подписываться на события.

@demo('dialogs/card-1')

## XPopup.confirm() {#confirm}

```js
const ok = await XPopup.confirm({
    title: 'Удалить файл?',
    message: 'Файл будет удалён без возможности восстановления.',
    confirmText: 'Удалить',
    cancelText: 'Отмена',
    danger: true
});

if (ok) {
    // пользователь подтвердил
}
```

Promise резолвится в `true` при нажатии кнопки подтверждения и в `false` при отмене, нажатии `Esc`, клике по фону или закрытии окна крестиком.

## XPopup.alert() {#alert}

```js
await XPopup.alert({
    title: 'Готово',
    message: 'Изменения сохранены.',
    confirmText: 'Понятно'
});
```

`alert()` ждёт подтверждения или закрытия окна и резолвится в `true`.

## Опции диалогов {#dialog-options}

| Опция | Назначение |
|---|---|
| `title` | Заголовок окна (текст экранируется) |
| `titleHtml` | Заголовок окна как сырой HTML (осознанно, без экранирования) |
| `headerCaption` | Альтернативный заголовок окна (сырой HTML, как в обычном XPopup) |
| `message` | Текст сообщения (экранируется, HTML не выполняется) |
| `html` | Готовый HTML сообщения (осознанно, без экранирования) |
| `confirmText` | Подпись кнопки подтверждения (по умолчанию `Label__Ok`) |
| `cancelText` | Подпись кнопки отмены в `confirm()` (по умолчанию `Label__Cancel`) |
| `danger` | Красная кнопка подтверждения для опасных действий |
| `width` | Ширина окна, по умолчанию `420px` |
| `closeOnBgClick`, `closeOnEsc` | Разрешить закрытие кликом по фону / клавишей `Esc` |
| `lang`, `i18n` | Язык подписей и свой словарь |
| `initialFocus` | Селектор начального фокуса (по умолчанию «Отмена» в `confirm`, «OK» в `alert`) |

### Безопасность заголовка и сообщения {#dialog-security}

`message` и `title` по умолчанию экранируются, поэтому пользовательские строки безопасно передавать в них напрямую. Если нужен осознанный HTML в заголовке или сообщении, используйте `titleHtml` / `html`.

## Локализация {#dialog-i18n}

Подписи кнопок берутся из словаря XPopup: ключи `Label__Ok` и `Label__Cancel`. Их можно переопределить через `confirmText` / `cancelText`, через `i18n` в опциях или глобально через `XPopup.addLocale()`:

```js
XPopup.addLocale('de', { Label__Ok: 'OK', Label__Cancel: 'Abbrechen' });

await XPopup.confirm({
    lang: 'de',
    message: 'Wirklich löschen?'
});
```

## Доступность {#dialog-a11y}

Диалоги используют тот же механизм доступности, что и обычные окна XPopup: `role="dialog"`, `aria-modal="true"`, focus-trap по `Tab`/`Shift+Tab`, `inert` на фоне и возврат фокуса на элемент, откуда диалог открыли. В `confirm()` начальный фокус ставится на кнопку «Отмена» как на менее опасное действие.

@partial('dialogs/raw-1')
