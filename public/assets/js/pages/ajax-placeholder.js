$(document).ready(function() {

    // Пример 1: Диалог
    $(".b-xpopup-trigger-dialog").click(function() {
        XPopup.open({
            headerCaption: 'Алексей Иванов',
            headerSubcaption: 'Был(а) 5 мин назад',
            content: '#dialog-skeleton',
            width: 480,
            minHeight: 400,
            skin: 'default',
            skinMod: 'no-border'
        });
        XPopup.open({
            type: 'ajax',
            content: '/data/ajax-dialog-content.php',
            // loaderPlaceholder: '#dialog-skeleton',
            headerCaption: 'Алексей Иванов',
            headerSubcaption: 'Был(а) 5 мин назад',
            replaceAnimation: true,
            // minLoadingTimeout: 1800,
            width: 480,
            minHeight: 500,
            skin: 'default',
            skinMod: 'no-border'
        }, this);
    });

    // Пример 2: Товар
    $(".b-xpopup-trigger-product").click(function() {
        XPopup.open({
            type: 'ajax',
            content: '/data/ajax-product-content.php',
            placeholder: '#product-skeleton',
            headerCaption: 'Информация о товаре',
            replaceAnimation: true,
            width: 600,
            skin: 'default'
        }, this);
    });

    // Пример 3: Сравнение — обычный AJAX (спиннер)
    $(".b-xpopup-trigger-compare-spinner").click(function() {
        XPopup.open({
            type: 'ajax',
            content: '/data/ajax-slow-content.php?delay=1500',
            headerCaption: 'Обычная загрузка...',
            width: 480,
            minHeight: 400
        }, this);
    });

    // Пример 3: Сравнение — AJAX со скелетоном
    $(".b-xpopup-trigger-compare-skeleton").click(function() {
        XPopup.open({
            type: 'ajax',
            content: '/data/ajax-slow-content.php?delay=1500',
            placeholder: '#dialog-skeleton',
            headerCaption: 'Диалог (мгновенное открытие)',
            headerSubcaption: 'Контент загружается...',
            replaceAnimation: true,
            width: 480,
            minHeight: 500,
            skin: 'default',
            skinMod: 'no-border'
        }, this);
    });

    // Пример 4: Без анимации замены
    $(".b-xpopup-trigger-no-animation").click(function() {
        XPopup.open({
            type: 'ajax',
            content: '/data/ajax-dialog-content.php',
            placeholder: '#dialog-skeleton',
            replaceAnimation: false,
            headerCaption: 'Диалог (мгновенная замена)',
            width: 480,
            minHeight: 500
        }, this);
    });

    // Пример 5: С задержкой замены
    $(".b-xpopup-trigger-delay").click(function() {
        XPopup.open({
            type: 'ajax',
            content: '/data/ajax-dialog-content.php',
            placeholder: '#dialog-skeleton',
            replaceDelay: 1000,
            // minLoadingTimeout: 2000,
            replaceAnimation: true,
            headerCaption: 'Диалог (замена через 1 сек)',
            width: 480,
            minHeight: 500
        }, this);
    });

});
