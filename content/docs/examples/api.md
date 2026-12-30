---
title: "API — программное управление"
metaTitle: "XPopup \/ Примеры \/ API"
description: "API XPopup для программного управления: открытие, обновление контента и опций, чтение состояния, навигация и закрытие окон."
---

XPopup предоставляет API для программного управления попапами: открытие, обновление контента и опций, чтение состояния окон, навигация и закрытие. Все методы доступны через объект `XPopup`.

@partial('api/raw-1')

@partial('api/raw-2')

Быстрый старт
-------------

@partial('api/raw-24')

@partial('api/raw-25')

Основные методы
---------------

@demo('api/card-1')

@demo('api/card-2')

@demo('api/card-3')

@demo('api/card-4')

@demo('api/card-5')

@demo('api/card-6')

@demo('api/card-7')

@demo('api/card-8')

@demo('api/card-9')

@demo('api/card-10')

@demo('api/card-11')

@demo('api/card-12')

@demo('api/card-13')

@demo('api/card-14')

@demo('api/card-15')

Promise API, confirm и alert
----------------------------

 Помимо `XPopup.open()`, возвращающего `id`, доступны `XPopup.openHandle()`/`XPopup.openAsync()` с Promise `ready`/`closed`, а также готовые диалоги `XPopup.confirm()` и `XPopup.alert()`. Подробные примеры и описание — в разделах [«Promise API и handle»](/examples/promise-api) и [«Confirm и alert»](/examples/dialogs).

Сводка API
----------

@partial('api/raw-23')

 Поля объекта `winData`: `id`, `parentId`, `boxId`, `opts` (итоговые опции окна), `triggerEl`, `passedOptions`, `contentOptions`, `ajaxResponseOptions`, `overrideOptions` (изменения из `update()`). Список событий и их данных — в разделе [События](/examples/events).

@partial('api/raw-4')

@partial('api/raw-5')

@partial('api/raw-6')

@partial('api/raw-7')

@partial('api/raw-8')

@partial('api/raw-9')

@partial('api/raw-10')

@partial('api/raw-11')

@partial('api/raw-12')

@partial('api/raw-13')

@partial('api/raw-14')

@partial('api/raw-15')

@partial('api/raw-16')

@partial('api/raw-17')

@partial('api/raw-18')

@partial('api/raw-19')

@partial('api/raw-20')

@partial('api/raw-21')

@partial('api/raw-22')

@partial('api/raw-26')
