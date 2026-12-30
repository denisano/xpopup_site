$(document).ready(function() {
    $(".b-xpopup-trigger-custom-1").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'В кастомном контейнере',
            prependTo: '#custom-container',
            width: 400,
            content: '#custom-content-1'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-custom-2a").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'bodyScrollable: true',
            bodyScrollable: true,
            content: '#custom-content-2'
        }, this);
    });
    $(".b-xpopup-trigger-custom-2b").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'bodyScrollable: false',
            bodyScrollable: false,
            content: '#custom-content-2'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-custom-3").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Залипающая шапка',
            headerSubcaption: 'Прокрутите окно вниз',
            headerSticked: true,
            width: 600,
            content: '#custom-content-sticky-long'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-sticky-skin-footer").click(function() {
        XPopup.open({
            type: 'inline',
            skin: 'material3',
            headerCaption: 'Настройки уведомлений',
            headerSubcaption: 'Шапка залипает, футер остаётся внизу',
            headerSticked: true,
            width: 600,
            footerActions: [
                {
                    xtype: 'close',
                    text: 'Отмена',
                    classes: 'btn btn-secondary',
                    position: 'right'
                },
                {
                    xtype: 'close',
                    text: 'Понятно',
                    classes: 'btn btn-primary',
                    position: 'right'
                }
            ],
            content: '#custom-content-sticky-long'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-sticky-actions").click(function() {
        XPopup.open({
            type: 'inline',
            skin: 'vk',
            headerCaption: 'Список документов',
            headerSubcaption: 'Действия доступны при прокрутке',
            headerSticked: true,
            width: 600,
            headerActions: [{
                    url: 'javascript:void(0);',
                    title: 'Справка',
                    iconClass: 'b-xpopup-ico b-xpopup-ico_question'
                },
                {
                    type: 'separator'
                },
                {
                    url: 'javascript:void(0);',
                    title: 'Второе действие'
                }
            ],
            content: '#custom-content-sticky-long'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-custom-4").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Адаптивный режим',
            headerSubcaption: 'Работает на смартфонах < 480px',
            responsive: true,
            content: '#custom-content-4'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-responsive-sticky").click(function() {
        XPopup.open({
            type: 'inline',
            skin: 'ios',
            headerCaption: 'Инструкция',
            headerSubcaption: 'Шапка залипает при прокрутке',
            responsive: true,
            headerSticked: true,
            width: 600,
            content: '#custom-content-sticky-long'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-responsive-form").click(function() {
        XPopup.open({
            type: 'inline',
            skin: 'material3',
            headerCaption: 'Обратная связь',
            headerSubcaption: 'Адаптивная форма',
            responsive: true,
            width: 460,
            footerActions: [{
                    xtype: 'close',
                    text: 'Отмена',
                    classes: 'btn btn-secondary',
                    position: 'right'
                },
                {
                    xtype: 'close',
                    text: 'Отправить',
                    classes: 'btn btn-primary',
                    position: 'right'
                }
            ],
            content: '#custom-content-responsive-form'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-responsive-actions").click(function() {
        XPopup.open({
            type: 'inline',
            skin: 'vk',
            headerCaption: 'Настройки',
            headerSubcaption: 'Действия в шапке',
            responsive: true,
            headerActions: [{
                    url: 'javascript:void(0);',
                    title: 'Справка',
                    iconClass: 'b-xpopup-ico b-xpopup-ico_question'
                },
                {
                    type: 'separator'
                },
                {
                    url: 'javascript:void(0);',
                    title: 'Обновить'
                }
            ],
            content: '#custom-content-4'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-custom-5a").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'maxSize: screen',
            maxSize: 'screen',
            maxHeight: '100%',
            maxWidth: '100%',
            content: '#custom-content-5'
        }, this);
    });
    $(".b-xpopup-trigger-custom-5b").click(function() {
        XPopup.open({
            type: 'inline',
            headerCaption: 'Без maxSize',
            content: '#custom-content-5'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-custom-6").click(function() {
        XPopup.open({
            type: 'inline',
            skin: 'default',
            headerCaption: 'Полная кастомизация',
            headerSubcaption: 'sticked + responsive + maxSize',
            headerSticked: true,
            responsive: true,
            maxSize: 'screen',
            maxHeight: '90%',
            height: 400,
            content: '#custom-content-3'
        }, this);
    });
});
