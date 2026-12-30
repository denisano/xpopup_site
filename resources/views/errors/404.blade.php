@extends('layouts.docs')

@section('content')
    <div class="docs-content">
        <div class="doc-section error-404">
            <h1 class="error-404__title">404 — страница не найдена</h1>
            <p class="error-404__text">
                Возможно, страница была перемещена или удалена. Воспользуйтесь поиском
                по документации или перейдите в один из разделов.
            </p>
            <div class="error-404__actions">
                <a class="btn btn-primary" href="{{ url('/') }}">На главную</a>
                <button type="button" class="btn btn-outline-primary" id="error-404-search">
                    🔍 Поиск по документации
                </button>
            </div>
            <h2>Популярные разделы</h2>
            <ul class="error-404__links">
                @foreach (array_slice(config('docs.sidebar', []), 0, 3) as $section)
                    @foreach (array_slice($section['items'], 0, 2) as $item)
                        <li>
                            <a href="{{ url('/' . $item['slug']) }}">{{ $item['label'] }}</a>
                        </li>
                    @endforeach
                @endforeach
            </ul>
        </div>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('error-404-search');
            if (!btn) return;
            btn.addEventListener('click', function () {
                var trigger = document.getElementById('site-search-trigger');
                if (trigger) trigger.click();
            });
        })();
    </script>
@endsection
