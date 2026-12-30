---
title: "XPopup без JavaScript: действия и настройки через data-атрибуты"
metaTitle: "XPopup \/ Примеры \/ Без JavaScript: data-атрибуты"
description: "Как использовать XPopup без JavaScript: открытие, закрытие и настройка окон через data-xpopup-* атрибуты с живыми примерами."
---

XPopup можно использовать полностью декларативно: открывать окна, закрывать их, возвращаться назад, настраивать внешний вид и содержимое, а также размещать кнопки и ссылки внутри контента — только с помощью HTML и атрибутов `data-xpopup-*`. JavaScript нужен лишь для подключения самой библиотеки.

@partial('data-attributes/raw-1')

1\. Подключение
---------------

 Подключите jQuery, стили XPopup и скрипты в том же порядке, что и обычно. Для автоматических действий через `data-xpopup-*` обязательно нужен `xpopup_autorun.js` — он подключается последним. Дополнительный пользовательский JavaScript для открытия и закрытия окон не требуется.

@partial('data-attributes/raw-7')

2\. Базовые действия
--------------------

 Достаточно добавить один из атрибутов ниже на ссылку или кнопку. Значение атрибута может быть пустым.

@partial('data-attributes/raw-5')

 Любая опция XPopup передаётся как атрибут `data-xpopup-<имя-опции>`. Имя опции записывается в kebab-case: `headerCaption` → `data-xpopup-header-caption`, `headerActions` → `data-xpopup-header-actions`. Массивы и объекты (например, `headerActions` и `footerActions`) задаются JSON-строкой.

@partial('data-attributes/raw-8')

3\. Живые примеры
-----------------

@demo('data-attributes/card-1')

@demo('data-attributes/card-2')

@demo('data-attributes/card-3')

@demo('data-attributes/card-4')

4\. Справочник по data-атрибутам
--------------------------------

 Ниже перечислены основные атрибуты. Полный список опций смотрите в [конструкторе опций](/examples/options) и [API справочнике](/examples/api): любая опция из `XPopup.defaults` доступна как `data-xpopup-*`.

@partial('data-attributes/raw-6')

5\. Как это устроено и что важно знать
--------------------------------------

- `xpopup_autorun.js` подписывается на клики по `[data-xpopup-open]`, `[data-xpopup-close]` и `[data-xpopup-back]` через делегирование на `document`. Поэтому ссылки и кнопки в только что загруженном AJAX-фрагменте работают без вызова `.xpopup()` или других обработчиков.
- При клике по `data-xpopup-open` XPopup читает `data-xpopup-*` с нажатого элемента и передаёт его как `triggerEl` — это обеспечивает возврат фокуса на триггер после закрытия окна.
- `data-xpopup-close` вызывает `XPopup.close()` и закрывает открытые окна. Если нужно вернуться не ко всей странице, а к предыдущему окну цепочки, используйте `data-xpopup-back`.
- Настройки из `.b-xpopup-data-container` внутри контента имеют приоритет над атрибутами триггера. Подробнее — на странице [«Настройки из контента»](/examples/data-container).
- Если нужны обработчики-функции, AJAX-запросы с обновлением пунктов меню или программное управление окнами, смотрите [действия в шапке](/examples/header-actions) и [API справочник](/examples/api). Открытие окна по хэшу `#xpopup=...` описано в разделе [History API](/examples/history-api).

@partial('data-attributes/raw-2')

@partial('data-attributes/raw-3')

@partial('data-attributes/raw-4')
