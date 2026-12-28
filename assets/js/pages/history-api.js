$(document).ready(function() {
    $(".b-xpopup-trigger-history-1").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'С changeUrl',
            changeUrl: true,
            content: '#history-content-1'
        }, this);
    });
    $(".b-xpopup-trigger-history-1b").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Без changeUrl',
            changeUrl: false,
            content: '#history-content-1'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-history-2").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Окно с историей',
            changeUrl: true,
            changeUrlHistory: true,
            content: '#history-content-2-step1'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-history-3").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Шаг 1: Начало',
            changeUrl: true,
            changeUrlHistory: true,
            content: '#history-content-3-step1'
        }, this);
    });
});

$(document).ready(function() {
    $("#direct-link-btn").click(function(e) {
        e.preventDefault();
        // Эмулируем переход по прямой ссылке
        window.location.hash = 'xpopup=type:inline,content:%23direct-link-content,headerCaption:Прямая ссылка';
    });
});
