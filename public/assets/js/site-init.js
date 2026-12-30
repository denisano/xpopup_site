onReady(function() {
    $('.b-xpopup-trigger').xpopup();
    if (typeof Prism !== 'undefined') {
        Prism.highlightAll();

        // Отладочный режим включается только по явному запросу (URL-параметр
        // ?xpopup_debug=1), чтобы посетители документации не видели шум в консоли.
        const debug = new URLSearchParams(window.location.search).has('xpopup_debug');
        XPopup.setGlobalSettings({
            'common': {
                'debug': debug,
                // 'lang': 'en',
                // 'darkMode': 'dark',
            },
        });
    }
});
