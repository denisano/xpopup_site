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
            ->assertSee('Лёгкие')
            ->assertSee('всплывающие окна')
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
