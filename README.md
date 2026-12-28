# XPopup Site — сайт документации и примеров

Сайт документации для jQuery-плагина [XPopup](https://github.com/denisano/xpopup). Содержит интерактивные примеры использования всех возможностей плагина: типы контента, цепочки окон, галереи изображений, скины, API и события.

🌐 **[xpopup.site](https://xpopup.site)**

---

## О сайте

Сайт написан на PHP и представляет собой живую документацию по плагину XPopup. Каждый раздел содержит не только описание и примеры кода, но и работающие кнопки, открывающие попапы — можно сразу увидеть результат.

### Что есть на сайте

- **Примеры для каждого типа контента** — изображения, AJAX, inline, iframe
- **Цепочки окон** — пошаговые мастера, кнопка «Назад», модальные подтверждения
- **Независимые боксы** — несколько параллельных попапов с разными скинами
- **Галереи изображений** — свайпы, предзагрузка, зум, карусель
- **Скины и модификаторы** — 11 светлых и 11 тёмных скинов (22 всего), `skin: 'auto'`, `darkMode: 'light' | 'dark' | 'auto'` с живым переключением по системной теме, `skinMod`, CSS-переменные; отдельное руководство по своим скинам и модификаторам
- **Встроенные иконки** — 40+ SVG-иконок на CSS `mask-image` без внешних шрифтов, включая стрелки, галочки, кружочки, информацию, предупреждение, ошибку, корзину, обновление, сообщение, профиль, группу, лайк и настройки
- **API и события** — программное управление через глобальный `XPopup` (`$.xpopup` — deprecated-алиас), события жизненного цикла с контекстом `{ winData, elements }`, `emit(eventName, data, context)` и привязанные к окну `eventsCommands`
- **Плагины** — свой тип контента, хуки, `pluginGet`/`pluginInvoke`
- **i18n** — языки `ru`/`en`, `t()`, свой словарь и переводы
- **Лоадеры** — встроенные спиннеры, skeleton screens, кастомные загрузчики
- **Настройки** — размеры, позиционирование, кнопка закрытия, History API

### Плагин XPopup

Сам плагин находится в отдельном репозитории: **[XPopup](https://github.com/denisano/xpopup)**

Сайт подключает плагин как Git submodule, поэтому в репозитории сайта нет дублирования кода плагина.


---

## 📂 Структура

```text
xpopup_site/
├── index.php                # Роутер: ?page=home | examples/<slug>
├── utils.php                # Хелперы printCodeSnippet(), pageUrl()
├── includes/
│   ├── sidebar-nav.php      # Боковая навигация по разделам
│   └── top-settings-pane.php # Верхняя панель глобальных настроек (язык, тема)
├── pages/
│   ├── home.php             # Главная: возможности и таблица опций
│   └── examples/            # Живые примеры
│       ├── inline-content.php
│       ├── ajax.php
│       ├── ajax-advanced.php
│       ├── ajax-placeholder.php
│       ├── iframe.php
│       ├── media.php
│       ├── skins.php
│       ├── headers-footers-actions.php
│       ├── icons.php
│       ├── close-button.php
│       ├── animations.php
│       ├── loading.php
│       ├── multiple-windows.php
│       ├── forms-modal-chains.php
│       ├── options.php
│       ├── customization.php
│       ├── responsive.php
│       ├── history-api.php
│       ├── data-container.php
│       ├── data-attributes.php
│       ├── header-actions.php
│       ├── i18n.php
│       ├── api.php
│       ├── events.php
│       └── plugins.php
├── data/                    # Ответы для AJAX-примеров
├── assets/
│   ├── css/                 # Стили сайта (pages/ — стили отдельных страниц)
│   ├── js/                  # Скрипты сайта (pages/ — логика отдельных страниц)
│   ├── images/              # Картинки сайта
│   └── xpopup/              # Git submodule — плагин XPopup
├── vendor/                  # Bootstrap, jQuery, Prism, Font Awesome
├── .gitmodules
└── README.md
```

---

## 🚀 Установка

```bash
# Клонирование вместе с плагином (submodule)
git clone --recursive https://github.com/denisano/xpopup_site.git

# Если клонировали без --recursive
cd xpopup_site
git submodule init
git submodule update
```

## Требования

- PHP 7.4+ (без Composer и сборки)
- Любой веб-сервер (Apache, Nginx) или встроенный сервер PHP:

```bash
php -S 127.0.0.1:8123
# затем открыть http://127.0.0.1:8123/?page=home
```

Плагин XPopup подключается автоматически через submodule (`assets/xpopup/src`).

## 🔗 Связанные проекты

[XPopup — плагин](https://github.com/denisano/xpopup) 

## 📄 Лицензия

MIT License.

