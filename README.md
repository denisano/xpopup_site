# XPopup Docs

Сайт документации и интерактивных примеров для jQuery-плагина [XPopup](https://github.com/denisano/xpopup).

🌐 **[xpopup.site](https://xpopup.site)**

## Стек

- **Laravel 12** (PHP 8.2+): Blade-шаблоны, контроллеры, сервис рендера документации
- **Markdown** для текстов страниц (`laravel/content/docs`) + HTML-партиалы для демо и сырых блоков
- **Bootstrap 4 / Prism / XPopup** для оформления и живых примеров
- **PHP-only**: без Node.js/Vite и без базы данных; клиентский поиск с индексом на PHP

## Структура

```text
.
├── LICENSE
├── README.md
└── laravel/
    ├── app/                  # DocsService, контроллеры страниц и поиска
    ├── config/docs.php       # структура бокового меню
    ├── content/
    │   ├── docs/             # Markdown-страницы (главная + examples)
    │   ├── demos/            # интерактивные демо-карточки (HTML)
    │   └── raw/              # алерты, таблицы, скрытые блоки, скрипты (HTML)
    ├── public/               # DocumentRoot: index.php, assets, data, css, js
    ├── resources/views/      # Blade layout и partials
    ├── routes/web.php
    ├── tests/
    ├── DEPLOY.md             # инструкция по развёртыванию на сервере
    └── README.md
```

## Быстрый старт

```bash
cd laravel
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Подробнее — в [laravel/README.md](laravel/README.md).
Инструкция по развёртыванию на рабочем сервере — в [laravel/DEPLOY.md](laravel/DEPLOY.md).
