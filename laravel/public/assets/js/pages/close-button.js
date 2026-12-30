$(document).ready(function() {
    $(".b-xpopup-trigger-close-inside").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Кнопка inside',
            closeBtnType: 'inside',
            content: '#close-content'
        }, this);
    });
    $(".b-xpopup-trigger-close-inside-noheader").click(function() {
        XPopup.open({
            type: 'inline',
            closeBtnType: 'inside',
            content: '#close-content-noheader'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-close-outside").click(function() {
        XPopup.open({
            type: 'inline',
            closeBtnType: 'outside',
            width: 400,
            content: '#close-content-outside'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-close-outside-adaptive").click(function() {
        XPopup.open({
            type: 'inline',
            closeBtnType: 'outside',
            width: '90%',
            height: '80%',
            content: '#close-content-adaptive'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-close-screen").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Кнопка screen',
            closeBtnType: 'screen',
            sizeMode: 'screen',
            content: '#close-content-screen'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-close-image").xpopup();
});

$(document).ready(function() {
    $(".b-xpopup-trigger-close-none").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Без кнопки закрытия',
            closeBtnType: 'none',
            footerActions: [{
                xtype: 'close',
                text: 'Закрыть',
                classes: 'btn btn-primary',
                position: 'center'
            }],
            content: '#close-content-none'
        }, this);
    });
});
