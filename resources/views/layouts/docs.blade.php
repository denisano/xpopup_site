<!doctype html>
<html lang="ru">

<head>
    <title>{{ $metaTitle }}</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="shortcut icon" href="/favicon.ico" />
    <link rel="icon" type="image/png" href="/favicons/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="/favicons/favicon.svg" />
    <link rel="apple-touch-icon" sizes="180x180" href="/favicons/apple-touch-icon.png" />
    <meta name="apple-mobile-web-app-title" content="xPopup" />
    <link rel="manifest" href="/site.webmanifest" />

    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="/vendor/bootstrap/bootstrap.min.css">

    <!-- Prism.js CSS -->
    <link rel="stylesheet" href="/vendor/prism/prism.css">
    <link rel="stylesheet" href="/vendor/font-awesome/css/font-awesome.min.css">

    <!-- Xpopup CSS -->
    <link rel="stylesheet" href="/assets/xpopup/src/css/xpopup.css">
    <link rel="stylesheet" href="/assets/xpopup/src/css/xpopup-icons.css">
    <link rel="stylesheet" href="/assets/xpopup/src/css/xpopup-skins.css">

    <!-- Стили сайта -->
    <link rel="stylesheet" href="/assets/css/common.css">
    <link rel="stylesheet" href="/css/site.css">
    <link rel="stylesheet" href="/assets/css/top-settings-pane.css">
    <link rel="stylesheet" href="/assets/css/sidebar-nav.css">
    <link rel="stylesheet" href="/assets/css/lang-switch.css">
    <link rel="stylesheet" href="/css/site-search.css">
    <link rel="stylesheet" href="/assets/css/pages/home.css">
    <link rel="stylesheet" href="/assets/css/pages/skins.css">
    <link rel="stylesheet" href="/assets/css/pages/custom-skins.css">
    <link rel="stylesheet" href="/assets/css/pages/loading.css">
    <link rel="stylesheet" href="/assets/css/pages/ajax-placeholder.css">

    <script src="/vendor/jquery/jquery.min.js"></script>
    <script src="/vendor/bootstrap/bootstrap.min.js"></script>
    <script src="/vendor/prism/prism.js"></script>

    <!-- Xpopup JS -->
    <script src="/assets/xpopup/src/js/jquery.xpopup.js"></script>
    <script src="/assets/xpopup/src/js/xpopup_utils.js"></script>
    <script src="/assets/xpopup/src/js/xpopup_storage.js"></script>
    <script src="/assets/xpopup/src/js/xpopup_window_image.js"></script>
    <script src="/assets/xpopup/src/js/xpopup_window_ui.js"></script>
    <script src="/assets/xpopup/src/js/xpopup_window_size.js"></script>
    <script src="/assets/xpopup/src/js/xpopup_window_anim.js"></script>
    <script src="/assets/xpopup/src/js/xpopup_window_ctrl.js"></script>
    <script src="/assets/xpopup/src/js/xpopup_gallery.js"></script>
    <script src="/assets/xpopup/src/js/xpopup_types.js"></script>
    <script src="/assets/xpopup/src/js/xpopup_autorun.js"></script>

    <script src="/assets/js/common.js"></script>
    <script src="/assets/js/site-init.js"></script>
    <script src="/assets/js/lang-switch.js"></script>
</head>

<body style="padding-top: 0;">

    @include('partials.top-settings-pane')
    @include('partials.lang-switch')
    @include('partials.search')

    <br />
    <main class="container-fluid">
        <div class="row">
            <div class="col-lg-3 col-xl-2 d-lg-block">
                @include('partials.sidebar')
            </div>
            <div class="col-lg-9 col-xl-10">
                @yield('content')
            </div>
        </div>
    </main>

    <script src="/assets/js/top-settings-pane.js"></script>
    <script src="/js/site-search.js"></script>
</body>

</html>
