$(document).ready(function() {

    // Пример 1: default
    $(".b-xpopup-trigger-loading-default").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'default',
            loader: 'default',
            minLoadingTimeout: 2000,
            content: '<div style="padding:20px;"><h3>Контент загружен!</h3><p>Лоадер: <strong>default</strong></p></div>'
        });
    });

    // Пример 2: circle
    $(".b-xpopup-trigger-loading-circle").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'circle',
            loader: 'circle',
            minLoadingTimeout: 2000,
            content: '<div style="padding:20px;"><h3>Контент загружен!</h3><p>Лоадер: <strong>circle</strong></p></div>'
        });
    });

    // Пример 4: line
    $(".b-xpopup-trigger-loading-line").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'line',
            loader: 'line',
            minLoadingTimeout: 2000,
            content: '<div style="padding:20px;"><h3>Контент загружен!</h3><p>Лоадер: <strong>line</strong></p></div>'
        });
    });

    // Пример 5: pulse
    $(".b-xpopup-trigger-loading-pulse").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'pulse',
            loader: 'pulse',
            minLoadingTimeout: 2000,
            content: '<div style="padding:20px;"><h3>Контент загружен!</h3><p>Лоадер: <strong>pulse</strong></p></div>'
        });
    });

    // Пример 6: none (без лоадера — но с задержкой)
    $(".b-xpopup-trigger-loading-none").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'none',
            loader: 'none',
            minLoadingTimeout: 2000,
            content: '<div style="padding:20px;"><h3>Контент загружен!</h3><p>Лоадер: <strong>none</strong> (без индикации)</p></div>'
        });
    });

    // Пример 7: кастомное сердце
    $(".b-xpopup-trigger-loading-heart").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Кастомный лоадер',
            loader: 'my-heart-loader',
            minLoadingTimeout: 2500,
            content: '<div style="padding:20px;"><h3>Контент загружен!</h3><p>Лоадер: <strong>my-heart-loader</strong> (сердечко)</p></div>'
        });
    });

    // Пример 8: раздельные лоадеры (без minLoadingTimeout — сразу готов)
    $(".b-xpopup-trigger-loading-separate").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Раздельные лоадеры',
            loader: 'circle',
            loaderIn: 'line',
            content: '#loading-content-separate'
        });
    });

    // Пример 9: placeholder (skeleton screen)
    $(".b-xpopup-trigger-loading-placeholder").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Диалог с заглушкой',
            loaderPlaceholder: '#skeleton-placeholder',
            minLoadingTimeout: 3000,
            content: '<div style="padding:20px;"><h3>Диалог загружен!</h3><p>Это реальный контент, который заменил skeleton-заглушку.</p><p>Пользователь увидел структуру окна мгновенно, а контент подгрузился через 3 секунды.</p></div>'
        });
    });

});
