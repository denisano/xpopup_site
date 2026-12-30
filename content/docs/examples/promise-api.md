---
title: "Promise API и handle окна"
metaTitle: "XPopup \/ Примеры \/ Promise API и handle"
description: "Promise API XPopup: openHandle() и openAsync(), ready/closed, методы update/close/back/on и работа с ошибками загрузки."
---

Классический `XPopup.open()` возвращает `id` окна и остаётся полностью совместимым. Для сценариев, где удобно использовать `await`, добавлены `XPopup.openHandle()` и `XPopup.openAsync()`.

@demo('promise-api/card-1')

## openHandle() {#open-handle}

`XPopup.openHandle(options, triggerEl)` синхронно открывает окно и возвращает объект handle:

```js
const win = XPopup.openHandle({
    type: 'ajax',
    content: '/data/ajax-content-1.php',
    headerCaption: 'Загрузка по AJAX'
});

win.id;       // id окна (как у XPopup.open())
win.boxId;    // id бокса

await win.ready;   // окно готово: контент загружен и отрисован
await win.closed;  // окно закрыто или удалено

win.update({ headerCaption: 'Новый заголовок' });
win.close();       // закрыть именно это окно
win.back();        // вернуться к родительскому окну цепочки
```

### Методы и свойства handle

| Свойство / метод | Описание |
|---|---|
| `id`, `boxId` | Идентификаторы окна и бокса |
| `ready` | Promise, резолвится handle после события готовности окна |
| `closed` | Promise, резолвится объектом `{ id, boxId, reason }` при закрытии |
| `isOpen()` | Открыто ли ещё окно |
| `elements()` | DOM-элементы бокса (`$box`, `$content`, `$header`, ...) |
| `update(options)` | Обновить опции/контент этого окна (`XPopup.update()`) |
| `close()` | Закрыть текущее окно своего бокса (ближайший аналог `XPopup.closeWindow()`); для фонового/родительского окна цепочки возвращает `false` |
| `back()` | Вернуться к родителю по цепочке (`XPopup.back()`), если окно handle сейчас текущее в боксе |
| `on(event, handler)` | Подписка на событие, отфильтрованное по этому окну; возвращает функцию отписки |

```js
const win = XPopup.openHandle({ html: '<p>Пример</p>' });
const off = win.on('ready', () => console.log('Готово'));
const info = await win.closed;
off();
```

## openAsync() {#open-async}

`XPopup.openAsync(options, triggerEl)` — сокращённая обёртка: возвращает `handle.ready`, поэтому можно сразу писать `await`:

```js
try {
    const win = await XPopup.openAsync({
        type: 'inline',
        content: '#product-content',
        headerCaption: 'Товар'
    });
    win.update({ headerCaption: 'Товар — обновлено' });
} catch (e) {
    console.error('Окно не открылось:', e);
}
```

> `handle.close()` и `handle.back()` намеренно работают только с текущим окном своего бокса: закрытие фонового или родительского окна цепочки напрямую сломало бы связи `parentId`. Для управления цепочками используйте `XPopup.closeWindow()` / `XPopup.back()` или открывайте нужное окно активным.

## Ошибки и закрытие до готовности {#promise-errors}

- Если окно закрыли **до** того, как оно стало готово (например, во время ожидания AJAX или `minLoadingTimeout`), `ready` отклоняется с ошибкой `XPopup window closed before ready`.
- `closed` при этом резолвится как обычно — с `id`, `boxId` и `reason`.
- Внутренний `catch` у `ready` подавляет необработанные отказы, если вы ждёте только `closed`.
- Для загрузки с ошибкой окно отображает встроенное сообщение об ошибке и переходит в состояние готовности — `ready` резолвится, а контент содержит ошибку.

## События и совместимость {#promise-events}

Handle не заменяет систему событий: `XPopup.open()` по-прежнему возвращает `id`, а события (`xpopup_window_ready`, `xpopup_window_dispose_after`, `xpopup_box_closed` и другие) продолжают работать через `$(document).on(...)` и DOM. Подробнее — в [API справочнике](/examples/api) и [Событиях](/examples/events).

@partial('promise-api/raw-1')

@partial('promise-api/raw-2')
