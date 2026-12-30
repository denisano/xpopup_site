<?php

namespace Tests\Feature;

use App\Http\Middleware\NormalizeTrailingSlash;
use App\Services\Docs;
use DOMDocument;
use DOMXPath;
use Illuminate\Http\Request;
use Tests\TestCase;

class DocsTest extends TestCase
{
    public function test_home_page_renders_markdown_and_demos(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('xpopup-hero', false)
            ->assertSee('xpopup-hero__title', false)
            ->assertSee('xpopup-hero__version', false)
            ->assertDontSee('{{xpopup_version}}', false)
            ->assertSee('Лёгкие')
            ->assertSee('всплывающие окна')
            // Блок «Особенности» и «Быстрые примеры» остаются в одной строке-колонке.
            ->assertSee('col-md-8', false)
            ->assertSee('col-md-4', false)
            ->assertSee('quick-examples', false)
            ->assertSee('class="doc-section"', false)
            ->assertSee('<h2>📐 Настройка размера окна</h2>', false)
            ->assertSee('/assets/js/pages/home.js', false)
            ->assertDontSee('@demo(', false)
            ->assertDontSee('@partial(', false);
    }

    public function test_example_page_renders_cards_and_scripts(): void
    {
        $this->get('/examples/media')
            ->assertOk()
            ->assertSee('Фото, галереи и действия с изображениями')
            ->assertSee('class="card"', false)
            ->assertSee('b-xpopup-trigger-photos1', false)
            ->assertSee('/assets/js/pages/media.js', false)
            ->assertDontSee('@demo(', false)
            ->assertDontSee('@partial(', false);
    }

    public function test_inline_content_page_loads_inline_scripts(): void
    {
        $this->get('/examples/inline-content')
            ->assertOk()
            ->assertSee('b-xpopup-trigger-example1', false)
            ->assertSee('/assets/js/pages/inline-content.js', false)
            ->assertSee('example1_example-text', false);
    }

    public function test_custom_skins_toc_links_have_target_ids(): void
    {
        $this->get('/examples/custom-skins')
            ->assertOk()
            ->assertSee('href="#how-skins-work"', false)
            ->assertSee('id="how-skins-work"', false)
            ->assertSee('id="faq"', false);
    }

    public function test_ajax_placeholder_comparison_row_has_buttons_and_no_border_class(): void
    {
        $response = $this->get('/examples/ajax-placeholder')->assertOk();
        $html = $response->getContent();
        $this->assertStringContainsString('b-xpopup-trigger-compare-spinner', $html);
        $this->assertStringContainsString('b-xpopup-trigger-compare-skeleton', $html);
        $this->assertStringNotContainsString('border-primary', $html);
        $this->assertStringContainsString('/assets/js/pages/ajax-placeholder.js', $html);
    }

    public function test_unknown_example_returns_404(): void
    {
        $this->get('/examples/does-not-exist')
            ->assertNotFound()
            ->assertSee('404 — страница не найдена')
            ->assertSee('На главную')
            ->assertSee('class="docs-content"', false);
    }

    public function test_legacy_index_php_links_redirect(): void
    {
        $this->get('/index.php?page=examples/media')->assertRedirect('/examples/media');
        $this->get('/index.php?page=home')->assertRedirect('/');
    }

    public function test_trailing_slash_is_normalized(): void
    {
        $middleware = new NormalizeTrailingSlash;
        $next = static fn () => response('ok');

        $response = $middleware->handle(Request::create('/examples/media/', 'GET'), $next);
        $this->assertSame(301, $response->getStatusCode());
        $this->assertSame(url('/examples/media'), $response->headers->get('Location'));

        $response = $middleware->handle(Request::create('/examples/media/?foo=1', 'GET'), $next);
        $this->assertSame(301, $response->getStatusCode());
        $this->assertSame(url('/examples/media').'?foo=1', $response->headers->get('Location'));

        $response = $middleware->handle(Request::create('/', 'GET'), $next);
        $this->assertSame(200, $response->getStatusCode());
    }

    public function test_sitemap_contains_all_documentation_pages(): void
    {
        $response = $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('content-type', 'application/xml; charset=UTF-8');

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml, 'sitemap.xml должен быть валидным XML');

        $xml->registerXPathNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $locs = array_map('strval', $xml->xpath('//s:url/s:loc') ?: []);

        $this->assertCount(31, $locs);
        $this->assertContains(url('/'), $locs);
        $this->assertContains(url('/examples/media'), $locs);
    }

    public function test_robots_points_to_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('User-agent: *')
            ->assertSee('Sitemap: '.url('/sitemap.xml'));
    }

    public function test_search_index_is_valid_json_and_supports_etag(): void
    {
        $response = $this->get('/search-index.json');
        $response->assertOk();
        $response->assertHeader('content-type', 'application/json; charset=utf-8');

        $data = json_decode($response->getContent(), true);
        $this->assertIsArray($data);
        $this->assertSame(1, $data['version']);
        $this->assertCount(31, $data['pages']);

        $media = collect($data['pages'])->firstWhere('url', '/examples/media');
        $this->assertNotNull($media);
        $this->assertNotEmpty($media['sections']);

        $etag = $response->headers->get('ETag');
        $this->assertNotEmpty($etag);
        $this->withHeader('If-None-Match', $etag)
            ->get('/search-index.json')
            ->assertStatus(304);
    }

    public function test_docs_warm_command_builds_search_index(): void
    {
        $this->artisan('docs:warm')->assertSuccessful();

        $file = storage_path('app/docs-search.json');
        $this->assertFileExists($file);
        $data = json_decode((string) file_get_contents($file), true);
        $this->assertIsArray($data);
        $this->assertCount(31, $data['pages']);
    }

    public function test_all_documentation_pages_pass_full_audit(): void
    {
        $docs = app(Docs::class);
        $expectedPageCss = [
            'home' => ['home.css'],
            'examples/skins' => ['skins.css'],
            'examples/custom-skins' => ['custom-skins.css'],
            'examples/loading' => ['loading.css'],
            'examples/ajax-placeholder' => ['ajax-placeholder.css'],
            'examples/drawer' => ['drawer.css'],
        ];
        $expectedPageJs = [
            'home' => ['home.js'],
            'examples/media' => ['media.js'],
            'examples/inline-content' => ['inline-content.js'],
            'examples/ajax-placeholder' => ['ajax-placeholder.js'],
        ];
        // Намеренно битый URL из демо обработки ошибок загрузки изображения.
        $knownMissingAssets = ['/assets/images/example1/5.jpg', '/assets/images/example1/missing.jpg'];

        foreach ($docs->sourceFiles() as $slug => $file) {
            $url = $slug === 'home' ? '/' : '/'.$slug;
            $response = $this->get($url);
            $response->assertOk();
            $html = $response->getContent();

            $this->assertStringNotContainsString('@demo(', $html, "$url: незаменённая директива @demo");
            $this->assertStringNotContainsString('@partial(', $html, "$url: незаменённая директива @partial");
            $this->assertStringNotContainsString('{{xpopup_version}}', $html, "$url: незаменённый плейсхолдер версии");
            $this->assertStringContainsString('class="docs-content"', $html, $url);

            // Мета-теги и dist-сборка XPopup.
            $this->assertMatchesRegularExpression('/<meta name="description" content="[^"]{20,}"/u', $html, "$url: нет meta description");
            $canonical = $slug === 'home' ? url('/') : url('/'.$slug);
            $this->assertStringContainsString('<link rel="canonical" href="'.$canonical.'">', $html, "$url: нет canonical");
            $this->assertStringContainsString('property="og:title"', $html, $url);
            $this->assertStringContainsString('/assets/xpopup/dist/css/xpopup.min.css', $html, $url);
            $this->assertStringContainsString('/assets/xpopup/dist/js/jquery.xpopup.min.js', $html, $url);

            // Стили страницы подключаются только на нужных страницах.
            preg_match_all('/\/assets\/css\/pages\/([a-z0-9-]+\.css)/', $html, $cssMatches);
            $actualCss = array_values(array_unique($cssMatches[1]));
            $expected = $expectedPageCss[$slug] ?? [];
            sort($actualCss);
            sort($expected);
            $this->assertSame($expected, $actualCss, "$url: неверный набор page CSS");

            if (isset($expectedPageJs[$slug])) {
                foreach ($expectedPageJs[$slug] as $js) {
                    $this->assertStringContainsString('/assets/js/pages/'.$js, $html, "$url: нет $js");
                }
            }

            $xpath = $this->domXPath($html);

            // В layout подключена dist-сборка XPopup, а не отдельные исходники.
            foreach ($xpath->query('//script[@src]') as $script) {
                $src = $script->getAttribute('src');
                $this->assertStringNotContainsString('/assets/xpopup/src/js/', $src, "$url: подключены исходники JS вместо dist");
            }
            foreach ($xpath->query('//link[@href]') as $link) {
                $href = $link->getAttribute('href');
                $this->assertStringNotContainsString('/assets/xpopup/src/css/', $href, "$url: подключены исходники CSS вместо dist");
            }

            // Уникальность id.
            $ids = [];
            foreach ($xpath->query('//*[@id]') as $element) {
                $id = $element->getAttribute('id');
                if ($id === '') {
                    continue;
                }
                $this->assertArrayNotHasKey($id, $ids, "$url: дублирующийся id=\"$id\"");
                $ids[$id] = true;
            }

            // Якорные ссылки должны вести на существующие id.
            foreach ($xpath->query('//a[starts-with(@href, "#")]') as $link) {
                $href = $link->getAttribute('href');
                if ($href === '#' || $href === '') {
                    continue;
                }
                $target = ltrim(rawurldecode($href), '#');
                $this->assertArrayHasKey($target, $ids, "$url: битый якорь $href");
            }

            // Внутренние ссылки на примеры должны существовать.
            foreach ($xpath->query('//a[starts-with(@href, "/")]') as $link) {
                $href = $link->getAttribute('href');
                if (str_starts_with($href, '//')) {
                    continue;
                }
                $path = (string) parse_url($href, PHP_URL_PATH);
                if (str_starts_with($path, '/examples/')) {
                    $targetFile = base_path('content/docs'.$path.'.md');
                    $this->assertFileExists($targetFile, "$url: битая ссылка $href");
                }
            }

            // Локальные ассеты существуют и версионированы.
            foreach ($xpath->query('//*[@src] | //link[@href] | //a[@href]') as $element) {
                $attr = $element->hasAttribute('src') ? 'src' : 'href';
                $rawUrl = $element->getAttribute($attr);
                if ($rawUrl === '' || str_starts_with($rawUrl, '//') || str_starts_with($rawUrl, 'http')) {
                    continue;
                }
                $path = (string) parse_url($rawUrl, PHP_URL_PATH);
                if ($path === '' || ! str_starts_with($path, '/')) {
                    continue;
                }
                if (! preg_match('#^/(assets|css|js|vendor|favicons|data)/#', $path) && ! preg_match('/\.(js|css|png|jpe?g|gif|svg|ico|webp|php)$/i', $path)) {
                    continue;
                }
                $localFile = public_path(ltrim(rawurldecode($path), '/'));
                if (! in_array($path, $knownMissingAssets, true)) {
                    $this->assertFileExists($localFile, "$url: не найден ассет $rawUrl");
                }
                if (preg_match('#^/(assets|css|js)/#', $path) && ! in_array($path, $knownMissingAssets, true)) {
                    $this->assertStringContainsString('?v=', $rawUrl, "$url: ассет без версии $rawUrl");
                }

                if ($attr === 'src' && str_starts_with($path, '/assets/js/pages/')) {
                    $this->assertStringContainsString('?v=', $rawUrl, "$url: page JS без версии $rawUrl");
                }
            }
        }
    }

    public function test_auto_toc_is_generated_for_long_pages(): void
    {
        $this->get('/examples/media')
            ->assertOk()
            ->assertSee('<details class="docs-toc" open>', false)
            ->assertSee('<summary class="docs-toc__title">Содержание</summary>', false)
            ->assertSee('href="#example-2"', false);

        $this->get('/examples/animations')
            ->assertOk()
            ->assertSee('<details class="docs-toc" open>', false)
            ->assertSee('href="#example-1"', false);

        // На custom-skins теперь то же автоматическое содержание, что и везде.
        $this->get('/examples/custom-skins')
            ->assertOk()
            ->assertSee('<details class="docs-toc" open>', false)
            ->assertSee('href="#how-skins-work"', false)
            ->assertSee('href="#faq"', false)
            ->assertDontSee('<strong>Содержание:</strong>', false);

        // accessibility: заголовки получили id, оглавление строится автоматически.
        $html = $this->get('/examples/accessibility')->assertOk()->getContent();
        $this->assertStringContainsString('<details class="docs-toc" open>', $html);
        $this->assertStringContainsString('href="#aria-markup"', $html);
        $this->assertStringContainsString('href="#focus-management"', $html);
        $this->assertStringContainsString('href="#keyboard"', $html);
        $this->assertStringContainsString('id="aria-markup"', $html);
    }

    public function test_pager_links_follow_sidebar_order(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('class="docs-pager"', false)
            ->assertSee('href="'.url('/examples/inline-content').'" rel="next"', false)
            ->assertDontSee('docs-pager__link--prev', false);

        $this->get('/examples/media')
            ->assertOk()
            ->assertSee('href="'.url('/examples/iframe').'" rel="prev"', false)
            ->assertSee('href="'.url('/examples/skins').'" rel="next"', false);

        $this->get('/examples/plugins')
            ->assertOk()
            ->assertSee('rel="prev"', false)
            ->assertDontSee('rel="next"', false);
    }

    public function test_accessibility_and_ux_markup_is_present(): void
    {
        $html = $this->get('/examples/media')->assertOk()->getContent();

        $this->assertStringContainsString('class="skip-link" href="#main-content"', $html);
        $this->assertStringContainsString('id="main-content"', $html);
        $this->assertStringContainsString('id="docs-back-to-top"', $html);
        $this->assertStringContainsString('/assets/js/site-ui.js', $html);
        $this->assertStringContainsString('aria-controls="xpopup-sidebar-content"', $html);
        $this->assertStringContainsString('aria-expanded="false"', $html);
        $this->assertStringContainsString('<button type="button" class="xpopup-settings-trigger"', $html);
        $this->assertStringContainsString('id="xpopup-lang-notice"', $html);
        $this->assertStringContainsString('aria-live="polite"', $html);
        $this->assertStringContainsString('aria-haspopup="dialog"', $html);
    }

    private function domXPath(string $html): DOMXPath
    {
        // Убираем тела <script>, чтобы шаблоны кода внутри JS не парсились как HTML.
        $html = preg_replace('#(<script\b[^>]*>).*?</script>#is', '$1</script>', $html) ?? $html;

        $dom = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8">'.$html);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return new DOMXPath($dom);
    }
}
