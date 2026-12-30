# XPopup Docs — Laravel

Сайт документации XPopup на **Laravel 12** (Blade + Markdown). Внешний вид и демо
сохранены со старой версии сайта (Bootstrap 4, Prism, XPopup), контент переведён на
Markdown, добавлен полнотекстовый поиск.

## Требования

- PHP **8.2+** с расширениями `dom`, `mbstring`, `openssl`, `ctype`, `fileinfo`,
  `tokenizer`, `xml`, `session`, `json` (стандартный набор Laravel)
- Composer 2
- Node.js и база данных **не требуются** (сессии и кэш — файловые)

## Локальный запуск

```bash
cd laravel
composer install
cp .env.example .env
php artisan key:generate
php artisan serve      # http://127.0.0.1:8000
```

## Структура

- `content/docs/index.md` — главная;
- `content/docs/examples/<slug>.md` — страницы примеров (настоящий Markdown);
- `content/demos/<page>/<id>.html` — интерактивные демо-карточки;
- `content/raw/<page>/<id>.html` — сырые HTML-блоки (алерты, таблицы, скрытые блоки, скрипты);
- `app/Services/Docs.php` — разбор Markdown, директив и сборка поискового индекса;
- `app/Http/Controllers/DocsController.php` — страницы;
- `app/Http/Controllers/SearchController.php` — `/search-index.json`;
- `config/docs.php` — структура бокового меню;
- `resources/views/` — Blade-шаблоны (layout, страница, partials);
- `public/assets/` — статические ассеты сайта и XPopup (`public/assets/xpopup`);
- `public/data/` — PHP-эндпоинты для AJAX-демо;
- `public/css/site.css`, `public/css/site-search.css`, `public/js/site-search.js` — стили и поиск.

### Формат страниц

Markdown-страницы подключают интерактивные и сырые блоки директивами:

```md
@partial('media/raw-1')

@demo('media/card-1')
```

Заголовки с якорями используют атрибуты CommonMark: `## Раздел {#anchor}`.
Поисковый индекс (`/search-index.json`) кэшируется в `storage/app/docs-search.json`
и пересобирается автоматически при изменении файлов в `content/`.

## Тесты

```bash
php artisan test
```

## Развёртывание на рабочем сервере

См. [DEPLOY.md](DEPLOY.md).
