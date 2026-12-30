<?php

namespace App\Http\Controllers;

use App\Services\Docs;

class SearchController extends Controller
{
    public function index(Docs $docs)
    {
        return response($docs->searchIndexJson(), 200, [
            'Content-Type' => 'application/json; charset=utf-8',
            'Cache-Control' => 'public, max-age=300',
        ]);
    }
}
