<?php

namespace App\Http\Controllers;

use App\Services\Docs;

class DocsController extends Controller
{
    public function home(Docs $docs)
    {
        return $this->renderPage($docs, 'home');
    }

    public function show(Docs $docs, string $slug)
    {
        return $this->renderPage($docs, 'examples/'.$slug);
    }

    private function renderPage(Docs $docs, string $pageKey)
    {
        $page = $docs->render($pageKey);
        $pager = $this->pagerFor($pageKey);

        return response()->view('docs.page', [
            'title' => $page['title'],
            'metaTitle' => $page['metaTitle'],
            'metaDescription' => $page['description'],
            'canonical' => $page['isHome'] ? url('/') : url('/'.$pageKey),
            'content' => $page['html'],
            'pageKey' => $pageKey,
            'isHome' => $page['isHome'],
            'sidebar' => config('docs.sidebar', []),
            'version' => $docs->version(),
            'pageStyles' => config('docs.page_styles.'.$pageKey, []),
            'prevPage' => $pager['prev'],
            'nextPage' => $pager['next'],
        ]);
    }

    /**
     * Соседние страницы по порядку бокового меню.
     */
    private function pagerFor(string $pageKey): array
    {
        $items = [];
        foreach (config('docs.sidebar', []) as $section) {
            foreach ($section['items'] ?? [] as $item) {
                $items[] = $item;
            }
        }

        if ($pageKey === 'home') {
            return ['prev' => null, 'next' => $items[0] ?? null];
        }

        $index = null;
        foreach ($items as $i => $item) {
            if (($item['slug'] ?? '') === $pageKey) {
                $index = $i;
                break;
            }
        }

        if ($index === null) {
            return ['prev' => null, 'next' => null];
        }

        return [
            'prev' => $items[$index - 1] ?? null,
            'next' => $items[$index + 1] ?? null,
        ];
    }
}
