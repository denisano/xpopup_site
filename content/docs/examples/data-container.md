---
title: ".b-xpopup-data-container — настройки попапа из контента"
metaTitle: "XPopup \/ Примеры \/ .b-xpopup-data-container"
description: "Класс .b-xpopup-data-container позволяет содержимому попапа управлять настройками окна через data-атрибуты."
---

`.b-xpopup-data-container` — это специальный CSS-класс, который позволяет содержимому попапа управлять его настройками. Data-атрибуты этого элемента автоматически применяются как опции попапа при загрузке контента.

Как это работает
----------------

 При загрузке контента (AJAX, inline) XPopup ищет внутри него элемент с классом `b-xpopup-data-container`. Все `data-xpopup-*` атрибуты этого элемента преобразуются в опции попапа и применяются к текущему окну.

 **Приоритет опций (от низшего к высшему):**

1. Глобальные настройки (`XPopup.defaults`)
2. Настройки плагина типа контента
3. Автоопределённые настройки
4. Опции, переданные в `XPopup.open()`
5. **Data-атрибуты триггера**
6. **AJAX-ответ (JSON)**
7. **`.b-xpopup-data-container` в контенте** ← наивысший приоритет

@partial('data-container/raw-1')

 Примеры открытия окон и вложенных действий только через HTML и `data-xpopup-*` (без JavaScript) собраны на отдельной странице [«XPopup без JavaScript: data-атрибуты»](/examples/data-attributes).

Базовый синтаксис
-----------------

@partial('data-container/raw-9')

Живые примеры
-------------

@demo('data-container/card-1')

@demo('data-container/card-2')

@demo('data-container/card-3')

@demo('data-container/card-4')

@demo('data-container/card-5')

@demo('data-container/card-6')

@demo('data-container/card-7')

Доступные data-атрибуты
-----------------------

 Любая опция XPopup может быть передана через `data-xpopup-*` атрибут. Название опции преобразуется из camelCase в kebab-case с префиксом `data-xpopup-`.

@partial('data-container/raw-8')

@partial('data-container/raw-2')

@partial('data-container/raw-3')

@partial('data-container/raw-4')

@partial('data-container/raw-5')

@partial('data-container/raw-6')

@partial('data-container/raw-7')

@partial('data-container/raw-10')
