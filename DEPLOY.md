# Развёртывание XPopup Docs (Laravel) на рабочем сервере

Инструкция для production-сервера (Linux, PHP 8.2+, Nginx или Apache).
Сайт самодостаточен: Node.js, Vite и база данных не нужны, кроме PHP-эндпоинтов
демо (`public/data/*.php`).

## 1. Требования к серверу

- **PHP 8.2+** (CLI и PHP-FPM/Apache-модуль одной версии)
- Расширения PHP: `ctype`, `curl`, `dom`, `fileinfo`, `json`, `mbstring`, `openssl`,
  `pcre`, `session`, `tokenizer`, `xml`, `pdo`
- **Composer 2** (можно выполнить сборку локально/в CI и загрузить `vendor/` на сервер —
  тогда Composer на сервере не обязателен)
- Веб-сервер с передачей `.php` в PHP (Nginx + PHP-FPM или Apache + `mod_php`/PHP-FPM)
- Корень сайта (DocumentRoot) должен указывать на каталог **`public`**
  внутри проекта, а не на корень проекта
- Права на запись для пользователя веб-сервера (`www-data`, `nginx`, `apache` и т.п.)
  на каталоги `storage/` и `bootstrap/cache/`
- Git (для получения submodule плагина `public/assets/xpopup`)

## 2. Загрузка и подготовка файлов

Скопируйте/склонируйте проект на сервер, например в `/var/www/xpopup`. Затем:

```bash
cd /var/www/xpopup

# Если клонировали без submodule — подтянуть плагин XPopup
git submodule update --init --recursive

# Если Composer доступен на сервере (иначе см. примечание ниже)
composer install --no-dev --optimize-autoloader --no-interaction

# Файл окружения
cp .env.example .env
php artisan key:generate

# Собрать поисковый индекс заранее (чтобы не делать это на первом запросе)
php artisan docs:warm
```

Отредактируйте `.env`:

```dotenv
APP_NAME=XPopup
APP_ENV=production
APP_DEBUG=false
APP_URL=https://xpopup.site

APP_LOCALE=ru
APP_FALLBACK_LOCALE=ru

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Ключ `APP_KEY` будет сгенерирован командой `key:generate` — не меняйте его после запуска.

Права на запись:

```bash
# пользователя веб-сервера подставьте своего (www-data / nginx / apache)
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R ug+rwX storage bootstrap/cache
```

> **Если Composer недоступен на сервере:** выполните
> `composer install --no-dev --optimize-autoloader` локально (или в CI), затем загрузите
> проект вместе с `vendor/` на сервер и всё равно выполните `key:generate`
> и настройку прав. Каталог `vendor/` в git не хранится.

Опционально (ускоряет работу на production):

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

После изменения `.env` или конфигов кэш нужно пересобрать (или сбросить):
`php artisan optimize:clear`, затем снова `config:cache` / `route:cache` / `view:cache`.

## 3. Настройка веб-сервера

### Nginx + PHP-FPM

```nginx
server {
    listen 80;
    server_name xpopup.site;
    root /var/www/xpopup/public;
    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock; # путь к вашему PHP-FPM
    }

    # Сжатие текстовых ответов
    gzip on;
    gzip_min_length 1024;
    gzip_types text/plain text/css application/json application/javascript text/xml application/xml image/svg+xml;

    # Заголовки безопасности
    add_header X-Content-Type-Options nosniff always;
    add_header Referrer-Policy strict-origin-when-cross-origin always;
    add_header X-Frame-Options SAMEORIGIN always;

    # Версионированные статические ассеты (?v=...) можно кэшировать надолго
    location /assets/ {
        try_files $uri =404;
        expires 1y;
        add_header Cache-Control "public, immutable";
        access_log off;
    }

    location /css/ {
        try_files $uri =404;
        expires 1y;
        add_header Cache-Control "public, immutable";
        access_log off;
    }

    location /js/ {
        try_files $uri =404;
        expires 1y;
        add_header Cache-Control "public, immutable";
        access_log off;
    }

    location /vendor/ {
        try_files $uri =404;
        expires 30d;
        access_log off;
    }

    location /favicons/ {
        try_files $uri =404;
        expires 30d;
        access_log off;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

> После изменения CSS/JS сайта (`public/css`, `public/js`, `public/assets/css`,
> `public/assets/js`) версия в `?v=...` пересчитается автоматически по mtime файла.
> При обновлении submodule XPopup версия берётся из `package.json` плагина.

Файлы `public/data/*.php` (PHP-эндпоинты AJAX-демо) обслуживаются тем же правилом
`location ~ \.php$` — отдельная настройка не нужна. `/search-index.json` отдаётся
Laravel с `Cache-Control: max-age=300` и `ETag`; `/sitemap.xml` и `/robots.txt`
формируются динамически.

После настройки получите HTTPS-сертификат (например, `certbot --nginx -d xpopup.site`).

### Apache

1. Включите `mod_rewrite` и обработчик PHP.
2. `DocumentRoot` (или `VirtualHost`) должен указывать на `/var/www/xpopup/public`.
3. Разрешите `.htaccess`:

```apache
<Directory /var/www/xpopup/public>
    AllowOverride All
    Require all granted
</Directory>
```

В `public/.htaccess` уже есть правила перенаправления на `index.php` (стандарт Laravel).

> **Важно:** сайт рассчитан на размещение в корне домена/поддомена: пути к ассетам и
> эндпоинтам в разметке и скриптах абсолютные (`/assets/...`, `/vendor/...`, `/data/...`,
> `/css/...`, `/js/...`). Если нужен подкаталог (например, `https://site.ru/docs/`),
> потребуется правка путей/базового URL.

## 4. Проверка после запуска

```bash
curl -I https://xpopup.site/                         # 200
curl -I https://xpopup.site/examples/media           # 200
curl -I https://xpopup.site/search-index.json        # 200, application/json
curl -I https://xpopup.site/sitemap.xml              # 200, application/xml
curl -I https://xpopup.site/robots.txt               # 200, text/plain
curl -I https://xpopup.site/data/ajax-content-1.php  # 200 (PHP-эндпоинт работает)
curl -I https://xpopup.site/examples/unknown-page    # 404
```

Проверьте также `https://xpopup.site/examples/media/` — должен быть 301-редирект
на `/examples/media` (без слеша в конце).

В браузере проверьте:

- главную и несколько страниц примеров (демо открываются, стили/скрипты загружены);
- поиск: кнопка «Поиск» или `Ctrl+K`, например запрос «галерея», переход по результату;
- панель настроек (шестерёнка в правом верхнем углу);
- консоль браузера без ошибок.

Если что-то не работает, смотрите лог: `storage/logs/laravel.log`.

## 5. Обновление контента и плагина

- **Тексты страниц:** редактируйте `content/docs/**/*.md`.
- **Интерактивные демо и сырые HTML-блоки:** `content/demos/...` и `content/raw/...`.
  На Markdown-страницах они подключаются директивами `@demo('page/id')` и `@partial('page/id')`.
- **Поисковый индекс** пересобирается автоматически при изменении файлов в `content/`
  (кэш лежит в `storage/app/docs-search.json`). После обновления контента на сервере
  можно выполнить `php artisan docs:warm`; при необходимости просто удалите этот файл.
- **Плагин XPopup:** подключён как git submodule `public/assets/xpopup`. Обновление:
  ```bash
  git submodule update --remote public/assets/xpopup
  ```
  (или зафиксировать нужный коммит в submodule). Версия в бейдже рядом с логотипом
  берётся из `public/assets/xpopup/package.json` (поле `version`).
- **Настройки сайта:** структура меню и стили страниц — `config/docs.php`; шаблоны —
  `resources/views/`; стили — `public/css/site.css`, `public/css/site-search.css`.
  Мета-описания страниц задаются полем `description` в frontmatter Markdown-файлов.
- После обновления шаблонов/конфигов при включённых кэшах выполните
  `php artisan view:clear` / `php artisan config:cache` (или `php artisan optimize:clear`).

## 6. Типичные проблемы

| Симптом | Причина / решение |
|---|---|
| 500 на всех страницах | нет `.env`/`APP_KEY`, нет прав на `storage/` и `bootstrap/cache/`, смотрите `storage/logs/laravel.log` |
| 404 на `/assets/...` или стили не грузятся | DocumentRoot указывает не на `public/` или не включён `mod_rewrite`/`try_files` |
| Не грузятся стили/скрипты XPopup | не инициализирован submodule: `git submodule update --init --recursive` |
| Страница открывается, но демо не работают | проверьте, что `/data/ajax-content-1.php` отдаёт 200 и PHP исполняется для `public/data/*.php` |
| Поиск пишет «Не удалось загрузить индекс» | проверьте `/search-index.json`; убедитесь, что `storage/app` доступен для записи (или хотя бы читается) |
| После смены `.env` настройки не применились | выполните `php artisan optimize:clear` и снова закэшируйте конфиг |
