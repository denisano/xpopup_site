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
        ]);
    }
}
