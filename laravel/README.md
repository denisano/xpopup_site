# XPopup Docs — Laravel

Новая версия сайта документации XPopup на **Laravel 12** (Blade + настоящий Markdown).
Живёт в отдельной папке `laravel/`, старый PHP-сайт в корне репозитория пока не тронут —
оба можно запускать параллельно и сравнивать.

Внешний вид и все демо взяты со старого сайта (Bootstrap 4, Prism, XPopup), но контент
переведён в Markdown, добавлен полнотекстовый поиск и структура Laravel (роуты, контроллеры,
Blade-шаблоны, кэширование).

## Запуск

```bash
cd laravel
composer install
composer sync-assets   # копирует vendor/assets/css/js/images/xpopup/data из старого сайта в public/
cp .env.example .env && php artisan key:generate   # если ещё не сделано
php artisan serve      # http://127.0.0.1:8000
```

`composer sync-assets` (скрипт `scripts/sync-assets.php`) нужен, пока старый сайт и submodule
`assets/xpopup` живут рядом: он копирует ресурсы и PHP-эндпоинты демо (`data/*.php`) в `public/`
и переписывает относительные пути в старых page-JS на абсолютные. Сгенерированные папки
`public/assets`, `public/vendor`, `public/data`, `public/favicons` в git не попадают.

## Как устроен контент

- `content/docs/index.md` — главная;
- `content/docs/examples/<slug>.md` — страницы примеров. Это настоящий Markdown:
  заголовки, списки, параграфы, ссылки, код; никакой вёрстки карточек внутри `.md`;
- интерактивные демо-карточки вынесены в `content/demos/<page>/<id>.html`,
  «сырые» HTML-блоки (алерты, таблицы, скрытые inline-блоки, скрипты) — в `content/raw/<page>/<id>.html`;
- в Markdown они подключаются директивами на отдельной строке:

```md
@partial('media/raw-1')

@demo('media/card-1')
```

`App\Services\Docs` читает `.md` с frontmatter (`title`, `metaTitle`), заменяет директивы
на HTML-фрагменты и прогоняет текст через `Str::markdown()` (CommonMark, GFM).
Blade-шаблоны: `resources/views/layouts/docs.blade.php`, `resources/views/docs/page.blade.php`,
`resources/views/partials/{sidebar,top-settings-pane,lang-switch,search}.blade.php`.

### Конвертация старого контента

`content/` сгенерирован скриптом `scripts/convert-legacy.php` из старого PHP-сайта
(`../pages`): рендерит `$pageBody`, вырезает карточки `.card` в demos, алерты/таблицы/скрытые
блоки/скрипты — в raw partials, остальное конвертирует в Markdown (`league/html-to-markdown`),
проставляет `id` заголовкам по `.anchor-link`, переписывает ссылки на роуты Laravel и
абсолютные пути ассетов. Если правите старые PHP-страницы:

```bash
composer convert-docs
```

## Маршруты

- `/` — главная;
- `/examples/{slug}` — страница примера (роут `docs.example`);
- `/search-index.json` — JSON-индекс поиска (кэшируется в `storage/app/docs-search.json`);
- `/index.php?page=examples/...` — редирект со старых адресов.

## Поиск

Клиентский поиск (`public/js/site-search.js`, `public/css/site-search.css`): кнопка в правом
верхнем углу, `Ctrl+K` / `⌘K` и `/`. Индекс строится на PHP из отрендеренных страниц
(`App\Services\Docs::searchIndexJson()`), поддерживает русскую морфологию (нормализация ё→е,
простой стеммер окончаний, префиксный матчинг), подсветку совпадений и переход сразу к
разделу по якорю.

## Тесты

```bash
php artisan test
```

## Что дальше

- Сравнить со старым сайтом, поправить мелкие визуальные детали;
- i18n: Laravel `lang/` + отдельные Markdown-каталоги для `en`, заменить Google Translate;
- После полного удовлетворения — переключить деплой на `laravel/public` и удалить старый
  PHP-сайт из корня (ассеты и submodule перенести в `laravel/`).
