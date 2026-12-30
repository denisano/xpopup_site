$(document).ready(function() {
    $(".b-xpopup-trigger-resp-1a").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Адаптивное окно',
            responsive: true,
            content: '#resp-content-long'
        }, this);
    });
    $(".b-xpopup-trigger-resp-1b").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Обычное окно',
            responsive: false,
            content: '#resp-content-long'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-resp-2").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Вход в систему',
            responsive: true,
            maxWidth: 400,
            content: '#resp-content-form'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-resp-3").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Длинный контент',
            headerSubcaption: 'Шапка залипает',
            responsive: true,
            headerSticked: true,
            content: '#resp-content-long'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-resp-4").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Подтверждение',
            responsive: true,
            modal: true,
            footerActions: [{
                    xtype: 'close',
                    text: 'Отмена',
                    classes: 'btn btn-secondary',
                    position: 'right'
                },
                {
                    text: 'OK',
                    href: '#',
                    classes: 'btn btn-primary',
                    position: 'right'
                }
            ],
            content: '#resp-content-modal'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-resp-5").xpopup();
});
