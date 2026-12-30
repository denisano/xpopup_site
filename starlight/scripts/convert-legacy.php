<?php
/**
 * Конвертер старого PHP-сайта документации в Markdown-страницы Starlight.
 *
 * Запуск: php scripts/convert-legacy.php
 * Исходники читаются из родительского каталога (старый сайт остаётся нетронутым).
 * Результат пишется в src/content/docs/.
 *
 * Каждая старая страница рендерится в изолированном include (она сама собирает
 * $pageTitle / $pageBody), после чего:
 *  - убирается дублирующий <h1> (заголовок задаётся frontmatter'ом Starlight);
 *  - заголовкам с якорной ссылкой .anchor-link проставляется id;
 *  - ссылки index.php?page=... переводятся на роуты Starlight;
 *  - пути assets/, data/, favicons/ становятся абсолютными от корня;
 *  - блоки <script>/<style>/<pre>/<textarea> защищаются от Markdown-разбора,
 *    остальная HTML-разметка дедетится и склеивается в единый HTML-блок,
 *    чтобы Markdown-парсер не превращал отступы в code blocks.
 */

$starlightRoot = dirname(__DIR__);
$legacyRoot = dirname($starlightRoot);

chdir($legacyRoot);
include_once $legacyRoot . '/utils.php';

$docsDir = $starlightRoot . '/src/content/docs';
$examplesDir = $docsDir . '/examples';
if (!is_dir($examplesDir)) {
    mkdir($examplesDir, 0777, true);
}

$pages = ['home' => 'pages/home.php'];
foreach (glob('pages/examples/*.php') as $file) {
    $pages[basename($file, '.php')] = $file;
}
ksort($pages);

/**
 * Рендерит старую PHP-страницу в изолированной области видимости.
 */
function render_legacy_page(string $file, string $pageSlug): array
{
    $runner = static function () use ($file) {
        include $file;
        return [
            'title' => $pageTitle ?? '',
            'body' => $pageBody ?? '',
        ];
    };
    $result = $runner();
    return $result;
}

function extract_h1_and_strip(string $html): array
{
    $title = '';
    if (preg_match('/<h1[^>]*>([\s\S]*?)<\/h1>/i', $html, $m)) {
        $title = trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $html = preg_replace('/<h1[^>]*>[\s\S]*?<\/h1>/i', '', $html, 1);
    }
    return [$title, $html];
}

function add_anchor_ids(string $html): string
{
    return preg_replace_callback(
        '/<(h[1-6])(\b[^>]*)>([\s\S]*?)<\/\1>/i',
        static function ($m) {
            if (stripos($m[2], 'id=') !== false) {
                return $m[0];
            }
            $inner = $m[3];
            $anchor = null;
            if (
                preg_match('/<a\b[^>]*class=["\'][^"\']*anchor-link[^"\']*["\'][^>]*href=["\']#([^"\']+)["\']/i', $inner, $am) ||
                preg_match('/<a\b[^>]*href=["\']#([^"\']+)["\'][^>]*class=["\'][^"\']*anchor-link[^"\']*["\']/i', $inner, $am)
            ) {
                $anchor = $am[1];
            }
            if ($anchor === null || $anchor === '') {
                return $m[0];
            }
            $id = htmlspecialchars($anchor, ENT_QUOTES, 'UTF-8');
            return '<' . $m[1] . ' id="' . $id . '"' . $m[2] . '>' . $inner . '</' . $m[1] . '>';
        },
        $html
    );
}

function rewrite_urls(string $html): string
{
    // index.php?page=examples/foo#hash -> /examples/foo/#hash
    $html = preg_replace_callback(
        '/index\.php\?page=([a-z0-9_\-\/]+)(#[^"\'\s<]*)?/i',
        static function ($m) {
            $page = $m[1];
            $hash = $m[2] ?? '';
            if ($page === 'home') {
                return '/' . $hash;
            }
            return '/' . $page . '/' . $hash;
        },
        $html
    );

    // Отдельный index.php (ссылка на главную) -> /
    $html = preg_replace('/(["\'`])index\.php(["\'])/', '$1/$2', $html);

    // Корневые ассеты и служебные файлы
    $html = preg_replace(
        '/(["\'`])(assets|data|favicons)\//',
        '$1/$2/',
        $html
    );
    $html = preg_replace(
        '/url\((["\']?)(assets|data|favicons)\//',
        'url($1/$2/',
        $html
    );
    $html = preg_replace(
        '/(["\'`])(logo\.svg|favicon\.ico|site\.webmanifest)(["\'?])/',
        '$1/$2$3',
        $html
    );

    return $html;
}

/**
 * Убирает отступы/пустые строки из HTML-фрагментов вне защищённых блоков,
 * чтобы Markdown не превращал отступы в код-блоки.
 */
function normalize_html_for_markdown(string $html): string
{
    $blocks = [];
    $html = preg_replace_callback(
        '/<(script|style|pre|textarea)\b[\s\S]*?<\/\1>/i',
        static function ($m) use (&$blocks) {
            $token = '@@XPOPUP_BLOCK_' . count($blocks) . '@@';
            $blocks[] = $m[0];
            return "\n\n" . $token . "\n\n";
        },
        $html
    );

    $parts = preg_split('/(@@XPOPUP_BLOCK_\d+@@)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
    $out = '';
    foreach ($parts as $part) {
        if (preg_match('/^@@XPOPUP_BLOCK_\d+@@$/', $part)) {
            $out .= "\n\n" . $part . "\n\n";
            continue;
        }
        // Дедентим и склеиваем строки, сохраняя одиночные переводы строк.
        $part = preg_replace('/^[ \t]+/m', '', $part);
        $part = preg_replace('/\n[ \t]*\n+/', "\n", $part);
        $out .= $part;
    }

    $out = preg_replace_callback(
        '/@@XPOPUP_BLOCK_(\d+)@@/',
        static function ($m) use ($blocks) {
            return $blocks[(int)$m[1]];
        },
        $out
    );

    return trim($out);
}

$generated = [];
foreach ($pages as $slug => $file) {
    $rendered = render_legacy_page($file, $slug === 'home' ? 'home' : 'examples/' . $slug);
    $body = $rendered['body'];
    $isHome = $slug === 'home';

    [$h1Title, $bodyWithoutH1] = extract_h1_and_strip($body);
    $title = $h1Title !== '' ? $h1Title : $rendered['title'];
    // На главной hero-заголовок (<h1>) оставляем в разметке, а штатный
    // заголовок Starlight скрывается в PageTitle.astro.
    if (!$isHome) {
        $body = $bodyWithoutH1;
    }

    $body = add_anchor_ids($body);
    $body = rewrite_urls($body);
    $body = normalize_html_for_markdown($body);

    $front = "---\n" . 'title: ' . json_encode($title, JSON_UNESCAPED_UNICODE) . "\n";
    if ($isHome) {
        $front .= "tableOfContents: false\n";
    } else {
        $front .= "tableOfContents: false\n";
    }
    $front .= "---\n\n";

    if ($isHome) {
        $target = $docsDir . '/index.md';
        $route = '/';
    } else {
        $target = $examplesDir . '/' . $slug . '.md';
        $route = '/examples/' . $slug . '/';
    }

    file_put_contents($target, $front . $body . "\n");
    $generated[$slug] = ['route' => $route, 'title' => $title, 'file' => $target];
}

echo "Generated " . count($generated) . " pages:\n";
foreach ($generated as $slug => $info) {
    echo "  {$info['route']}  {$info['title']}\n";
}
