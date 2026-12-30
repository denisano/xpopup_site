# XPopup Docs

Сайт документации и интерактивных примеров для jQuery-плагина [XPopup](https://github.com/denisano/xpopup).

🌐 **[xpopup.site](https://xpopup.site)**

## Стек

- **Laravel 12** (PHP 8.2+): Blade-шаблоны, контроллеры, сервис рендера документации
- **Markdown** для текстов страниц (`content/docs`) + HTML-партиалы для демо и сырых блоков
- **Bootstrap 4 / Prism / XPopup** для оформления и живых примеров
- **PHP-only**: без Node.js/Vite и без базы данных; клиентский поиск с индексом на PHP
- **SEO**: meta description, canonical, Open Graph, `sitemap.xml`, `robots.txt`, оформленная 404
- **UX и доступность**: авто-оглавление страниц, ссылки «Предыдущая/Следующая», кнопка «Наверх»,
  skip-link, focus-trap в поиске и мобильном меню, scrollable-таблицы на мобильных
- EN-перевод — через Google Translate с аккуратным fallback-уведомлением при недоступности сервиса
- Плагин XPopup подключён как git submodule в `public/assets/xpopup` и подключается из dist-сборки

## Структура

```text
.
├── app/                  # Docs service, контроллеры страниц и поиска
├── config/docs.php       # структура бокового меню
├── content/
│   ├── docs/             # Markdown-страницы (главная + examples)
│   ├── demos/            # интерактивные демо-карточки (HTML)
│   └── raw/              # алерты, таблицы, скрытые блоки, скрипты (HTML)
├── public/               # DocumentRoot: index.php, assets, data, css, js
│   └── assets/xpopup/    # git submodule плагина XPopup
├── resources/views/      # Blade layout и partials
├── routes/web.php
├── tests/
├── DEPLOY.md             # инструкция по развёртыванию на сервере
└── README.md
```

## Быстрый старт

```bash
git clone --recurse-submodules <repo-url> xpopup_site
cd xpopup_site

composer install
cp .env.example .env
php artisan key:generate
php artisan docs:warm
php artisan serve
```

Если репозиторий уже склонирован без submodule:

```bash
git submodule update --init --recursive
```

Подробнее о контенте и поиске см. ниже; инструкция по развёртыванию на рабочем сервере — в [DEPLOY.md](DEPLOY.md).

## Контент

- `content/docs/index.md` — главная;
- `content/docs/examples/<slug>.md` — страницы примеров (настоящий Markdown);
- `content/demos/<page>/<id>.html` — интерактивные демо-карточки;
- `content/raw/<page>/<id>.html` — сырые HTML-блоки (алерты, таблицы, скрытые блоки, скрипты);
- `public/assets/xpopup/` — плагин XPopup (submodule), версия в бейдже читается из `public/assets/xpopup/package.json`;
- `public/data/` — PHP-эндпоинты для AJAX-демо.

Markdown-страницы подключают интерактивные и сырые блоки директивами:

```md
@partial('media/raw-1')

@demo('media/card-1')
```

У каждой страницы можно задать `description` во frontmatter — он попадает в
`meta description` и Open Graph (если не задан, берётся первый абзац текста).
Заголовки с якорями используют атрибуты CommonMark: `## Раздел {#anchor}`.

Поисковый индекс (`/search-index.json`) кэшируется в `storage/app/docs-search.json`
и пересобирается автоматически при изменении файлов в `content/`. Для сборки на
этапе деплоя есть команда `php artisan docs:warm` (пишет индекс атомарно).
Статические ассеты подключаются с параметром `?v=...` для сброса кэша браузера;
стили конкретных страниц подключаются только на нужных страницах
(`config/docs.php` → `page_styles`).

## Тесты и стиль кода

```bash
php artisan test
vendor/bin/pint --test
```

GitHub Actions (`.github/workflows/tests.yml`) запускает тесты и Pint на PHP 8.2 и 8.3.
