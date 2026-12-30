<?php

use App\Http\Controllers\DocsController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [DocsController::class, 'home'])->name('home');
Route::get('/examples/{slug}', [DocsController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('docs.example');
Route::get('/search-index.json', [SearchController::class, 'index'])->name('docs.search-index');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('docs.sitemap');
Route::get('/robots.txt', function () {
    return response(
        "User-agent: *\nDisallow:\n\nSitemap: ".url('/sitemap.xml')."\n",
        200,
        ['Content-Type' => 'text/plain; charset=UTF-8']
    );
})->name('docs.robots');

// Совместимость со старыми адресами index.php?page=examples/...
Route::get('/index.php', function (Request $request) {
    $page = (string) $request->query('page', 'home');
    $page = preg_replace('/[^a-z0-9_\-\/]/i', '', $page);
    $page = trim($page, '/');
    if ($page === '' || $page === 'home') {
        return redirect('/', 302);
    }
    if (str_starts_with($page, 'examples/')) {
        return redirect('/'.$page, 302);
    }

    return redirect('/', 302);
});
