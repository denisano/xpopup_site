import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'astro/config';
import starlight from '@astrojs/starlight';

const projectRoot = path.dirname(fileURLToPath(import.meta.url));
const xpopupPkg = JSON.parse(
  fs.readFileSync(path.join(projectRoot, '..', 'assets', 'xpopup', 'package.json'), 'utf8')
);

const xpopupScripts = [
  'jquery.xpopup.js',
  'xpopup_utils.js',
  'xpopup_storage.js',
  'xpopup_window_image.js',
  'xpopup_window_ui.js',
  'xpopup_window_size.js',
  'xpopup_window_anim.js',
  'xpopup_window_ctrl.js',
  'xpopup_gallery.js',
  'xpopup_types.js',
  'xpopup_autorun.js',
];

export default defineConfig({
  site: 'https://xpopup.site',
  vite: {
    define: {
      __XPOPUP_VERSION__: JSON.stringify(xpopupPkg.version),
    },
    server: {
      // В dev-режиме PHP-эндпоинты демо (/data/*.php) берём со старого сайта,
      // запущенного на 127.0.0.1:8123. Для сборки data/ копируется в dist/data.
      proxy: {
        '/data': 'http://127.0.0.1:8123',
      },
    },
  },
  integrations: [
    starlight({
      title: 'XPopup',
      logo: { src: './src/assets/logo.svg' },
      favicon: '/favicon.ico',
      defaultLocale: 'root',
      locales: {
        root: { label: 'Русский', lang: 'ru' },
      },
      credits: false,
      components: {
        Footer: './src/components/Footer.astro',
        PageTitle: './src/components/PageTitle.astro',
        SiteTitle: './src/components/SiteTitle.astro',
      },
      customCss: [
        './src/styles/demo.css',
        './src/styles/pages/home.css',
        './src/styles/pages/skins.css',
        './src/styles/pages/custom-skins.css',
        './src/styles/pages/loading.css',
        './src/styles/pages/ajax-placeholder.css',
        './src/styles/top-settings-pane.css',
        './src/styles/site.css',
      ],
      head: [
        { tag: 'link', attrs: { rel: 'stylesheet', href: '/vendor/prism/prism.css' } },
        { tag: 'link', attrs: { rel: 'stylesheet', href: '/vendor/font-awesome/css/font-awesome.min.css' } },
        { tag: 'link', attrs: { rel: 'stylesheet', href: '/assets/xpopup/src/css/xpopup.css' } },
        { tag: 'link', attrs: { rel: 'stylesheet', href: '/assets/xpopup/src/css/xpopup-icons.css' } },
        { tag: 'link', attrs: { rel: 'stylesheet', href: '/assets/xpopup/src/css/xpopup-skins.css' } },
        { tag: 'script', attrs: { src: '/vendor/jquery/jquery.min.js' } },
        { tag: 'script', attrs: { src: '/vendor/prism/prism.js' } },
        ...xpopupScripts.map((file) => ({
          tag: 'script',
          attrs: { src: '/assets/xpopup/src/js/' + file },
        })),
        { tag: 'script', attrs: { src: '/assets/js/common.js' } },
        { tag: 'script', attrs: { src: '/assets/js/site-init.js' } },
        { tag: 'script', attrs: { src: '/assets/js/top-settings-pane.js' } },
      ],
      sidebar: [
        {
          label: '📦 Типы контента',
          items: [
            { label: 'Inline, формы', link: '/examples/inline-content/' },
            { label: 'AJAX (базовый)', link: '/examples/ajax/' },
            { label: 'AJAX (продвинутый)', link: '/examples/ajax-advanced/' },
            { label: 'AJAX со скелетоном', link: '/examples/ajax-placeholder/' },
            { label: 'Iframe', link: '/examples/iframe/' },
            { label: 'Фото, галереи и действия', link: '/examples/media/' },
          ],
        },
        {
          label: '🎨 Интерфейс',
          items: [
            { label: 'Скины', link: '/examples/skins/' },
            { label: 'Свои скины и модификаторы', link: '/examples/custom-skins/' },
            { label: 'Шапки, подвалы, действия', link: '/examples/headers-footers-actions/' },
            { label: 'Действия в шапке: action, AJAX', link: '/examples/header-actions/' },
            { label: 'Система иконок', link: '/examples/icons/' },
            { label: 'Кнопка закрытия', link: '/examples/close-button/' },
          ],
        },
        {
          label: '⚙️ Поведение',
          items: [
            { label: 'Анимации, размытие фона', link: '/examples/animations/' },
            { label: 'Индикаторы загрузки', link: '/examples/loading/' },
            { label: 'Несколько окон', link: '/examples/multiple-windows/' },
            { label: 'Формы и модальные цепочки', link: '/examples/forms-modal-chains/' },
            { label: 'Доступность (ARIA, фокус)', link: '/examples/accessibility/' },
          ],
        },
        {
          label: '🚀 Дополнительно',
          items: [
            { label: 'Конструктор опций', link: '/examples/options/' },
            { label: 'Кастомизация', link: '/examples/customization/' },
            { label: 'Адаптивный режим', link: '/examples/responsive/' },
            { label: 'History API', link: '/examples/history-api/' },
            { label: 'Управление из контента', link: '/examples/data-container/' },
            { label: 'Без JS: data-атрибуты', link: '/examples/data-attributes/' },
            { label: 'Интернационализация (i18n)', link: '/examples/i18n/' },
          ],
        },
        {
          label: '🔌 API и события',
          items: [
            { label: 'API справочник', link: '/examples/api/' },
            { label: 'События', link: '/examples/events/' },
            { label: 'Плагины и свой контент', link: '/examples/plugins/' },
          ],
        },
      ],
    }),
  ],
});
