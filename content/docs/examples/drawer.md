---
title: "Drawer и bottom-sheet (панели у края экрана)"
metaTitle: "XPopup \/ Примеры \/ Drawer и bottom-sheet"
description: "Drawer и bottom-sheet в XPopup: опция position для панелей слева, справа, сверху и снизу с любым типом контента, анимациями и адаптивностью."
---

Опция `position` превращает обычное окно XPopup в выезжающую панель (drawer) или bottom-sheet. Она работает с любым типом контента — `inline`, `ajax`, `iframe`, изображениями и вашими плагинами — и сохраняет шапку, подвал, кнопку закрытия, фокус-trap и блокировку прокрутки.

@demo('drawer/card-1')

## Как открыть панель {#drawer-basic}

Укажите `position: 'left' | 'right' | 'top' | 'bottom'`. Значение по умолчанию — `'center'` (обычное центрированное окно).

```js
XPopup.open({
    type: 'inline',
    content: '#side-menu',
    headerCaption: 'Меню раздела',
    position: 'left',
    width: 340
});

XPopup.open({
    type: 'inline',
    content: '#filter-panel',
    headerCaption: 'Фильтры',
    position: 'bottom',
    maxHeight: '80vh'
});
```

## Размеры и отступы {#drawer-size}

- **`left` / `right`** — панель на всю высоту экрана. Ширина берётся из `width` или CSS-переменной `--xpopup_drawer_width` (по умолчанию `min(360px, 100vw)`).
- **`top` / `bottom`** — панель на всю ширину. Высота подстраивается под контент с ограничением `max-height` (по умолчанию `85vh`); можно задать `height` или `min-height`.
- **Отступы и скругления скина** для drawer-позиций обнуляются, чтобы панель была прижата к краю экрана; контент прокручивается внутри панели, а у нижней панели учитывается `safe-area-inset-bottom` на устройствах с «вырезом».
- **`responsive`** не растягивает drawer на весь экран — панель сама адаптируется к ширине viewport.

## Анимации {#drawer-animation}

Для drawer-позиций по умолчанию используется выезд с соответствующей стороны (`slide-in-left`, `slide-in-right`, `slide-in-top`, `slide-in-bottom` и обратные `slide-out-*`). Поведение можно отключить или переопределить:

```js
XPopup.open({
    type: 'inline',
    content: '#panel',
    position: 'right',
    drawerAnimation: false,       // не подставлять slide автоматически
    boxAnimationOpen: 'fade-in',
    boxAnimationClose: 'fade-out'
});
```

Анимации отключаются при `boxAnimation: false` и при системной настройке `prefers-reduced-motion: reduce`.

## Доступность и мобильные {#drawer-a11y}

- Фокус удерживается внутри активной панели (`focusTrap`), фон страницы получает `inert`, а после закрытия фокус возвращается на триггер.
- Для drawer-позиций автоматическая кнопка закрытия (`closeBtnType: 'auto'`) размещается **внутри** панели, чтобы не оказаться за пределами экрана.
- На мобильных устройствах блокировка прокрутки фона работает через фиксированную позицию `body` (включая iOS Safari), а при появлении экранной клавиатуры размеры пересчитываются по `visualViewport`.
- В RTL-интерфейсе (`dir: 'rtl'`) панели и их элементы управления зеркалируются.

@partial('drawer/raw-1')

@partial('drawer/raw-2')
