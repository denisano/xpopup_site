$(document).ready(function() {
    $(".js-custom-skin-demo").click(function() {
        var $btn = $(this);
        XPopup.open({
            type: 'inline',
            skin: 'mybrand',
            darkMode: $btn.attr("data-dark"),
            skinMod: $btn.data("skinmod") || "",
            headerCaption: $btn.data("caption"),
            headerSubcaption: 'Скин mybrand из руководства',
            content: '#custom-skins-demo-content',
            footerActions: [
                { xtype: 'close', text: 'Закрыть', classes: 'btn btn-sm btn-primary' }
            ]
        }, this);
    });
});
