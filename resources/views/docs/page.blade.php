@extends('layouts.docs')

@section('content')
    <div class="docs-content">
        {!! $content !!}

        @if (!empty($prevPage) || !empty($nextPage))
            <nav class="docs-pager" aria-label="Навигация по разделам">
                @if (!empty($prevPage))
                    <a class="docs-pager__link docs-pager__link--prev" href="{{ url('/' . $prevPage['slug']) }}" rel="prev">
                        <span class="docs-pager__direction">← Предыдущая</span>
                        <span class="docs-pager__title">{{ $prevPage['label'] }}</span>
                    </a>
                @else
                    <span class="docs-pager__spacer"></span>
                @endif

                @if (!empty($nextPage))
                    <a class="docs-pager__link docs-pager__link--next" href="{{ url('/' . $nextPage['slug']) }}" rel="next">
                        <span class="docs-pager__direction">Следующая →</span>
                        <span class="docs-pager__title">{{ $nextPage['label'] }}</span>
                    </a>
                @endif
            </nav>
        @endif
    </div>
@endsection
