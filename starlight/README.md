# XPopup Docs — Astro Starlight

Новая версия сайта документации XPopup на [Astro Starlight](https://starlight.astro.build/).
Живёт в отдельной папке `starlight/`, старый PHP-сайт в корне репозитория пока не тронут —
оба можно запускать параллельно и сравнивать.

## Запуск

```bash
cd starlight
npm install
npm run dev        # http://localhost:4321 (ассеты синхронизируются из ../assets)
```

Для dev-режима AJAX-демо (`/data/*.php`) проксируются на старый PHP-сайт, запущенный на
`127.0.0.1:8123`:

```bash
# в корне репозитория (старый сайт)
php -S 127.0.0.1:8123
```

## Сборка

```bash
npm run build      # dist/ + копирование data/*.php в dist/data
php -S 127.0.0.1:4321 -t dist   # полноценный просмотр сборки с PHP-эндпоинтами
```

`npm run build`:
1. `scripts/sync-assets.mjs` — копирует `vendor/`, `assets/images`, `assets/resources`,
   `assets/js`, `assets/xpopup/{src,dist}`, `favicons/` и корневые файлы из старого сайта
   в `public/` (папка генерируется и не коммитится; пути в page-JS переписываются на абсолютные);
2. `astro build` — статические страницы + поисковый индекс Pagefind;
3. `scripts/copy-data.mjs` — копирует `../data/*.php` в `dist/data`.

## Структура

- `src/content/docs/index.md` — главная;
- `src/content/docs/examples/*.md` — страницы примеров (сконвертированы из старых PHP-страниц);
- `src/components/SettingsPane.astro` — панель глобальных настроек XPopup;
- `src/components/Footer.astro` — подключает SettingsPane на всех страницах;
- `src/components/PageTitle.astro` — скрывает штатный `<h1>` Starlight на главной (там свой hero);
- `src/styles/` — стили демо-блоков, перенесённые со старого сайта, и правки под тему Starlight;
- `src/content/i18n/ru.json` — русские строки поиска Pagefind;
- `astro.config.mjs` — сайдбар, подключение скриптов/стилей XPopup, i18n (`ru`, `en` — позже).

## Конвертация старого контента

Страницы в `src/content/docs/` сгенерированы скриптом `scripts/convert-legacy.php`
из старого PHP-сайта (`../pages`): он рендерит `$pageBody`, убирает дублирующий `<h1>`,
проставляет `id` заголовкам по `.anchor-link`, переписывает ссылки и пути ассетов и
защищает `<script>/<style>/<pre>` от Markdown-разбора. Если правите старые PHP-страницы,
перегенерируйте новые:

```bash
npm run convert
```

## Что дальше

- Сравнить со старым сайтом и при необходимости доработать стили/демо;
- i18n: добавить локаль `en` и английские переводы (`src/content/docs/en/...`),
  подключить `en` в `astro.config.mjs`;
- После полного удовлетворения — переключить деплой на статику `dist/` + `data/*.php`
  и удалить старый PHP-сайт.
