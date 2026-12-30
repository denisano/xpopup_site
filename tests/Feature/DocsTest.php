<?php

namespace Tests\Feature;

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
        $this->get('/examples/does-not-exist')->assertNotFound();
    }

    public function test_legacy_index_php_links_redirect(): void
    {
        $this->get('/index.php?page=examples/media')->assertRedirect('/examples/media');
        $this->get('/index.php?page=home')->assertRedirect('/');
    }

    public function test_search_index_is_valid_json(): void
    {
        $response = $this->get('/search-index.json');
        $response->assertOk();
        $response->assertHeader('content-type', 'application/json; charset=utf-8');

        $data = json_decode($response->getContent(), true);
        $this->assertIsArray($data);
        $this->assertSame(1, $data['version']);
        $this->assertCount(28, $data['pages']);

        $media = collect($data['pages'])->firstWhere('url', '/examples/media');
        $this->assertNotNull($media);
        $this->assertNotEmpty($media['sections']);
    }
}
