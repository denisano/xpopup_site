---
title: "Фото, галереи и действия с изображениями"
metaTitle: "XPopup \/ Примеры \/ Фото, галереи и действия"
description: "Фото, галереи и действия с изображениями в XPopup: просмотр, зум, свайпы, скачивание, кэширование и ошибки загрузки."
---

В этом разделе собраны все возможности XPopup для просмотра изображений: одиночный просмотр, галерея с навигацией и миниатюрами, зум и панорамирование, кнопки «Поделиться» и «Скачать», свайпы и клавиатура, обработка ошибок загрузки, кэширование и группировка кадров.

@partial('media/raw-1')

@demo('media/card-1')

@demo('media/card-2')

@demo('media/card-3')

@demo('media/card-4')

@demo('media/card-5')

@demo('media/card-6')

@demo('media/card-7')

@demo('media/card-8')

@demo('media/card-9')

@demo('media/card-10')

@demo('media/card-11')

## Миниатюры галереи {#gallery-thumbnails}

Опция `imageThumbnails: true` включает полосу превью под галереей. Активная миниатюра подсвечивается и синхронизируется со стрелками, клавиатурой, свайпами и колесом; клик по миниатюре открывает нужный кадр.

```js
$(".b-xpopup-gallery").xpopup({
    imageThumbnails: true
});

// Для отдельного окна:
XPopup.open({
    type: 'image',
    content: '/images/full-1.jpg',
    imageThumbnails: true
});
```

Источник миниатюры выбирается по цепочке: `data-xpopup-thumb` на триггере → `<img>` внутри триггера → полный `href`/`src`. Для одиночного изображения полоса не показывается; без `imageThumbnails: true` разметка и поведение галереи остаются прежними.

@demo('media/card-12')

@partial('media/raw-2')
