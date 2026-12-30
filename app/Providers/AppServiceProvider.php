<?php

namespace App\Providers;

use App\Services\Docs;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Общие переменные layout для всех страниц, включая 404.
        View::composer('layouts.docs', function ($view): void {
            $data = $view->getData();
            $view->with([
                'sidebar' => $data['sidebar'] ?? config('docs.sidebar', []),
                'version' => $data['version'] ?? app(Docs::class)->version(),
                'isHome' => $data['isHome'] ?? false,
                'pageKey' => $data['pageKey'] ?? null,
                'metaTitle' => $data['metaTitle'] ?? 'Страница не найдена — XPopup',
                'metaDescription' => $data['metaDescription'] ?? 'Страница не найдена. Воспользуйтесь поиском по документации XPopup.',
                'canonical' => $data['canonical'] ?? null,
                'pageStyles' => $data['pageStyles'] ?? [],
            ]);
        });
    }
}
