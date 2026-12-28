$(document).ready(function() {
    $(".b-xpopup-trigger-icons-default").click(function() {
        XPopup.open({
            type: 'inline',
            skin: 'default',
            headerCaption: 'Default скин',
            headerSubcaption: 'Иконки наследуют цвет шапки',
            backBtn: true,
            headerActions: [{
                    url: '#',
                    title: 'Действие 1',
                    iconClass: 'b-xpopup-ico b-xpopup-ico_question'
                },
                {
                    type: 'separator'
                },
                {
                    url: '#',
                    title: 'Действие 2'
                }
            ],
            content: '#icons-content'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-icons-vk").click(function() {
        XPopup.open({
            type: 'inline',
            skin: 'vk',
            headerCaption: 'VK скин',
            headerSubcaption: 'Белые иконки на синей шапке',
            backBtn: true,
            headerActions: [{
                    url: '#',
                    title: 'Действие 1',
                    iconClass: 'b-xpopup-ico b-xpopup-ico_question'
                },
                {
                    type: 'separator'
                },
                {
                    url: '#',
                    title: 'Действие 2'
                }
            ],
            content: '#icons-content'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-icons-strong").click(function() {
        XPopup.open({
            type: 'inline',
            skin: 'strong',
            headerCaption: 'Strong скин',
            headerSubcaption: 'Чёрные иконки, строгий стиль',
            backBtn: true,
            headerActions: [{
                    url: '#',
                    title: 'Действие 1',
                    iconClass: 'b-xpopup-ico b-xpopup-ico_question'
                },
                {
                    type: 'separator'
                },
                {
                    url: '#',
                    title: 'Действие 2'
                }
            ],
            content: '#icons-content'
        }, this);
    });
});

$(document).ready(function() {
    $(".b-xpopup-trigger-icons-lite").click(function() {
        XPopup.open({
            type: 'inline',
            skin: 'lite',
            headerCaption: 'Lite скин',
            headerSubcaption: 'Белые иконки для тёмного фона',
            backBtn: true,
            content: '#icons-content'
        }, this);
    });
});
