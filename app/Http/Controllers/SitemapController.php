<?php

namespace App\Http\Controllers;

use App\Services\Docs;

class SitemapController extends Controller
{
    public function index(Docs $docs)
    {
        $urls = [];

        foreach ($docs->sourceFiles() as $slug => $file) {
            $urls[] = [
                'loc' => $slug === 'home' ? url('/') : url('/'.$slug),
                'lastmod' => date(DATE_ATOM, filemtime($file) ?: time()),
            ];
        }

        $xml = view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
