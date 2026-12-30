<!doctype html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    @if (!empty($canonical))
        <link rel="canonical" href="{{ $canonical }}">
    @endif

    <meta property="og:site_name" content="XPopup">
    <meta property="og:locale" content="ru_RU">
    <meta property="og:type" content="{{ $isHome ? 'website' : 'article' }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    @if (!empty($canonical))
        <meta property="og:url" content="{{ $canonical }}">
    @endif
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">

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

    <!-- Xpopup CSS (dist-сборка плагина) -->
    <link rel="stylesheet" href="{{ \App\Support\Assets::url('/assets/xpopup/dist/css/xpopup.min.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Assets::url('/assets/xpopup/dist/css/xpopup-icons.min.css') }}">

    <!-- Стили сайта -->
    <link rel="stylesheet" href="{{ \App\Support\Assets::url('/assets/css/common.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Assets::url('/css/site.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Assets::url('/assets/css/top-settings-pane.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Assets::url('/assets/css/sidebar-nav.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Assets::url('/assets/css/lang-switch.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Assets::url('/css/site-search.css') }}">
    @foreach ($pageStyles as $style)
        <link rel="stylesheet" href="{{ \App\Support\Assets::url($style) }}">
    @endforeach

    <script src="/vendor/jquery/jquery.min.js"></script>
    <script src="/vendor/bootstrap/bootstrap.min.js"></script>
    <script src="/vendor/prism/prism.js"></script>

    <!-- Xpopup JS (dist-сборка плагина) -->
    <script src="{{ \App\Support\Assets::url('/assets/xpopup/dist/js/jquery.xpopup.min.js') }}"></script>

    <script src="{{ \App\Support\Assets::url('/assets/js/common.js') }}"></script>
    <script src="{{ \App\Support\Assets::url('/assets/js/site-init.js') }}"></script>
    <script src="{{ \App\Support\Assets::url('/assets/js/lang-switch.js') }}"></script>
</head>

<body style="padding-top: 0;">

    <a class="skip-link" href="#main-content">Перейти к содержимому</a>

    @include('partials.top-settings-pane')
    @include('partials.lang-switch')
    @include('partials.search')

    <br />
    <main class="container-fluid" id="main-content" tabindex="-1">
        <div class="row">
            <div class="col-lg-3 col-xl-2 d-lg-block">
                @include('partials.sidebar')
            </div>
            <div class="col-lg-9 col-xl-10">
                @yield('content')
            </div>
        </div>
    </main>

    <button type="button" class="docs-back-to-top" id="docs-back-to-top" aria-label="Наверх" title="Наверх" hidden>
        <span aria-hidden="true">↑</span>
    </button>

    <script src="{{ \App\Support\Assets::url('/assets/js/top-settings-pane.js') }}"></script>
    <script src="{{ \App\Support\Assets::url('/assets/js/site-ui.js') }}"></script>
    <script src="{{ \App\Support\Assets::url('/js/site-search.js') }}"></script>
</body>

</html>
