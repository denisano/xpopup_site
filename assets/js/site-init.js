onReady(function() {
    $('.b-xpopup-trigger').xpopup();
    if (typeof Prism !== 'undefined') {
        Prism.highlightAll();

        XPopup.setGlobalSettings({
            'common': {
                'debug': true,
                // 'lang': 'en',
                // 'darkMode': 'dark',
            },
        });
    }
});
