<div class="xpopup-sidebar">
    <button type="button" class="xpopup-sidebar-toggle" id="xpopup-sidebar-toggle"
        aria-controls="xpopup-sidebar-content" aria-expanded="false">Меню</button>

    <div class="xpopup-sidebar-content" id="xpopup-sidebar-content">
        <div class="xpopup-sidebar-inner" @if($isHome) style="margin-top: 290px;" @endif>

            @if(!$isHome)
                <div class="xpopup-sidebar-logo">
                    <a href="{{ url('/') }}" class="xpopup-logo-link">
                        <div class="xpopup-hero__lodgo"><img src="/logo.svg" width="200" /></div>
                    </a>
                    <span class="xpopup-version">{{ $version }}</span>
                </div>
            @endif

            <div class="xpopup-sidebar-main">
                @foreach($sidebar as $section)
                    <div class="xpopup-sidebar-section">
                        <div class="xpopup-sidebar-title">{{ $section['title'] }}</div>
                        <ul>
                            @foreach($section['items'] as $item)
                                <li>
                                    <a href="{{ url('/' . $item['slug']) }}"
                                       class="{{ $pageKey === $item['slug'] ? 'active' : '' }}">{{ $item['label'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</div>

<script src="{{ \App\Support\Assets::url('/assets/js/sidebar-nav.js') }}"></script>
