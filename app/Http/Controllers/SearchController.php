<?php

namespace App\Http\Controllers;

use App\Services\Docs;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Docs $docs, Request $request)
    {
        $json = $docs->searchIndexJson();
        $etag = '"'.md5($json).'"';

        if (trim((string) $request->header('If-None-Match')) === $etag) {
            return response('', 304, [
                'ETag' => $etag,
                'Cache-Control' => 'public, max-age=300',
            ]);
        }

        return response($json, 200, [
            'Content-Type' => 'application/json; charset=utf-8',
            'Cache-Control' => 'public, max-age=300',
            'ETag' => $etag,
        ]);
    }
}
