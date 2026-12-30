<?php
/**
 * Конвертер старого PHP-сайта документации в Laravel-контент:
 *  - Markdown-страницы (content/docs/...) с настоящим Markdown-текстом;
 *  - интерактивные демо-карточки и «сырые» HTML-блоки выносятся в
 *    content/demos/<page>/<id>.html и content/raw/<page>/<id>.html,
 *    а в Markdown остаются читаемые директивы @demo('page/id') и @partial('page/id').
 *
 * Запуск: php scripts/convert-legacy.php (из каталога laravel/).
 */

require __DIR__ . '/../vendor/autoload.php';

use League\HTMLToMarkdown\HtmlConverter;

$laravelRoot = dirname(__DIR__);
$legacyRoot = dirname($laravelRoot);

chdir($legacyRoot);
include_once $legacyRoot . '/utils.php';

$docsDir = $laravelRoot . '/content/docs';
$examplesDir = $docsDir . '/examples';
$demosDir = $laravelRoot . '/content/demos';
$rawDir = $laravelRoot . '/content/raw';

foreach ([$docsDir, $examplesDir, $demosDir, $rawDir] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

$pages = ['home' => 'pages/home.php'];
foreach (glob('pages/examples/*.php') as $file) {
    $pages[basename($file, '.php')] = $file;
}
ksort($pages);

function render_legacy_page(string $file): array
{
    $runner = static function () use ($file) {
        include $file;
        return [
            'title' => $pageTitle ?? '',
            'body' => $pageBody ?? '',
        ];
    };
    return $runner();
}

function rewrite_urls(string $html): string
{
    $html = preg_replace_callback(
        '/index\.php\?page=([a-z0-9_\-\/]+)(#[^"\'\s<]*)?/i',
        static function ($m) {
            $page = $m[1];
            $hash = $m[2] ?? '';
            if ($page === 'home') {
                return '/' . $hash;
            }
            return '/' . $page . $hash;
        },
        $html
    );
    $html = preg_replace('/(["\'`])index\.php(["\'])/', '$1/$2', $html);
    $html = preg_replace('/(["\'`])(assets|data|favicons)\//', '$1/$2/', $html);
    $html = preg_replace('/url\((["\']?)(assets|data|favicons)\//', 'url($1/$2/', $html);
    $html = preg_replace(
        '/(["\'`])(logo\.svg|favicon\.ico|site\.webmanifest)(["\'?])/',
        '$1/$2$3',
        $html
    );
    return $html;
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

function restore_scripts(string $html, array $scripts): string
{
    return preg_replace_callback(
        '/<xp-script[^>]*data-id=["\']?(\d+)["\']?[^>]*>\s*<\/xp-script>/i',
        static function ($m) use ($scripts) {
            return $scripts[(int) $m[1]] ?? '';
        },
        $html
    );
}

function unwrap_node(DOMNode $node): void
{
    $parent = $node->parentNode;
    if (!$parent) {
        return;
    }
    while ($node->firstChild) {
        $parent->insertBefore($node->firstChild, $node);
    }
    $parent->removeChild($node);
}

$stats = [];

foreach ($pages as $slug => $file) {
    $isHome = $slug === 'home';
    $rendered = render_legacy_page($file);
    $body = rewrite_urls($rendered['body']);
    $body = add_anchor_ids($body);

    // 1. Защищаем все <script> до разбора DOMDocument: libxml может
    // некорректно парсить JS, содержащий HTML-теги в шаблонных строках.
    $scripts = [];
    $body = preg_replace_callback('/<script\b[^>]*>[\s\S]*?<\/script>/i', static function ($m) use (&$scripts) {
        $id = count($scripts);
        $scripts[] = $m[0];
        return '<xp-script data-id="' . $id . '"></xp-script>';
    }, $body);

    $dom = new DOMDocument('1.0', 'UTF-8');
    libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="UTF-8"><div id="__root__">' . $body . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();
    foreach (iterator_to_array($dom->childNodes) as $n) {
        if ($n->nodeType === XML_PI_NODE) {
            $dom->removeChild($n);
        }
    }
    $xp = new DOMXPath($dom);
    $root = $dom->getElementById('__root__');

    // Удаляем HTML-комментарии.
    foreach (iterator_to_array($xp->query('.//comment()', $root)) as $comment) {
        $comment->parentNode->removeChild($comment);
    }

    // Заголовок страницы: из <h1>, сам h1 убираем (кроме главной — там он в hero).
    $title = trim((string) $rendered['title']);
    $h1s = iterator_to_array($xp->query('.//h1', $root));
    if (count($h1s)) {
        $h1Text = trim(preg_replace('/\s+/u', ' ', $h1s[0]->textContent));
        if ($h1Text !== '') {
            $title = $h1Text;
        }
        if (!$isHome) {
            $h1s[0]->parentNode->removeChild($h1s[0]);
        }
    }

    $pageKey = $isHome ? 'home' : $slug;
    @mkdir($demosDir . '/' . $pageKey, 0777, true);
    @mkdir($rawDir . '/' . $pageKey, 0777, true);

    $demoTokens = [];
    $rawTokens = [];

    $saveDemo = static function (DOMElement $node, string $id, string $sourceHtml = null) use ($dom, $scripts, $demosDir, $pageKey, &$demoTokens) {
        $html = $sourceHtml !== null ? $sourceHtml : $dom->saveHTML($node);
        $html = restore_scripts($html, $scripts);
        file_put_contents($demosDir . '/' . $pageKey . '/' . $id . '.html', trim($html));
        $token = 'XPDM' . count($demoTokens) . 'X';
        $demoTokens[$token] = '@demo(\'' . $pageKey . '/' . $id . '\')';
        return $token;
    };

    $saveRaw = static function (string $html) use ($rawDir, $pageKey, &$rawTokens) {
        $id = 'raw-' . (count($rawTokens) + 1);
        file_put_contents($rawDir . '/' . $pageKey . '/' . $id . '.html', trim($html));
        $token = 'XPRW' . count($rawTokens) . 'X';
        $rawTokens[$token] = '@partial(\'' . $pageKey . '/' . $id . '\')';
        return $token;
    };

    $replaceNodeWithToken = static function (DOMNode $node, string $token) use ($dom) {
        $p = $dom->createElement('p');
        $p->appendChild($dom->createTextNode($token));
        $node->parentNode->replaceChild($p, $node);
    };

    // 2. Главная: hero, блок быстрых примеров и демо-кнопки выносим в partials.
    if ($isHome) {
        foreach (['hero' => 'xpopup-hero', 'quick-examples' => 'quick-examples'] as $id => $class) {
            $nodes = iterator_to_array($xp->query('.//*[contains(concat(" ", normalize-space(@class), " "), " ' . $class . ' ")]', $root));
            foreach ($nodes as $node) {
                if (!($node instanceof DOMElement)) {
                    continue;
                }
                $token = $saveDemo($node, $id);
                $replaceNodeWithToken($node, $token);
            }
        }
        $demoSections = iterator_to_array($xp->query('.//*[contains(concat(" ", normalize-space(@class), " "), " doc-demo ")]', $root));
        foreach ($demoSections as $i => $node) {
            if (!($node instanceof DOMElement)) {
                continue;
            }
            $token = $saveDemo($node, 'doc-demo-' . ($i + 1));
            $replaceNodeWithToken($node, $token);
        }
    }

    // 3. Карточки демо (.card) -> @demo(...)
    $cards = iterator_to_array($xp->query('.//div[contains(concat(" ", normalize-space(@class), " "), " card ")]', $root));
    foreach ($cards as $i => $card) {
        if (!($card instanceof DOMElement)) {
            continue;
        }
        $token = $saveDemo($card, 'card-' . ($i + 1));
        $replaceNodeWithToken($card, $token);
    }

    // 4. Алерты и готовые <pre class="code"> сохраняем как raw partials.
    $rawSelectors = [
        './/div[contains(concat(" ", normalize-space(@class), " "), " alert ")]',
        './/pre[contains(concat(" ", normalize-space(@class), " "), " code ")]',
    ];
    foreach ($rawSelectors as $query) {
        foreach (iterator_to_array($xp->query($query, $root)) as $node) {
            if (!($node instanceof DOMElement)) {
                continue;
            }
            $html = restore_scripts($dom->saveHTML($node), $scripts);
            $token = $saveRaw($html);
            $replaceNodeWithToken($node, $token);
        }
    }

    // 5. Скрытые inline-блоки (display:none) — raw partial (их открывают демо).
    $hiddenCandidates = iterator_to_array($xp->query(
        './/*[@style and contains(translate(@style, "ABCDEFGHIJKLMNOPQRSTUVWXYZ ", "abcdefghijklmnopqrstuvwxyz"), "display:none")]',
        $root
    ));
    foreach ($hiddenCandidates as $node) {
        if (!($node instanceof DOMElement) || !$node->parentNode) {
            continue;
        }
        $ancestor = $node->parentNode;
        $nestedHidden = false;
        while ($ancestor && $ancestor !== $root) {
            if ($ancestor instanceof DOMElement) {
                $st = strtolower(str_replace(' ', '', $ancestor->getAttribute('style')));
                if (strpos($st, 'display:none') !== false) {
                    $nestedHidden = true;
                    break;
                }
            }
            $ancestor = $ancestor->parentNode;
        }
        if ($nestedHidden) {
            continue;
        }
        $html = restore_scripts($dom->saveHTML($node), $scripts);
        $token = $saveRaw($html);
        $replaceNodeWithToken($node, $token);
    }

    // 6. Таблицы сохраняем как raw partials (Bootstrap-разметка, colspan и т.п.).
    foreach (iterator_to_array($xp->query('.//table', $root)) as $table) {
        if (!($table instanceof DOMElement) || !$table->parentNode) {
            continue;
        }
        $html = restore_scripts($dom->saveHTML($table), $scripts);
        $token = $saveRaw($html);
        $replaceNodeWithToken($table, $token);
    }

    // 7. Оставшиеся вне карточек скрипты — raw partial на своём месте.
    foreach (iterator_to_array($xp->query('.//xp-script', $root)) as $scriptNode) {
        if (!($scriptNode instanceof DOMElement)) {
            continue;
        }
        $id = (int) $scriptNode->getAttribute('data-id');
        $html = $scripts[$id] ?? '';
        $token = $saveRaw($html);
        $replaceNodeWithToken($scriptNode, $token);
    }

    // 8. Разворачиваем служебные обёртки, чтобы Markdown был чистым.
    foreach (iterator_to_array($xp->query('.//div[contains(concat(" ", normalize-space(@class), " "), " table-responsive ")]', $root)) as $wrapper) {
        unwrap_node($wrapper);
    }
    foreach (iterator_to_array($xp->query('.//div[contains(concat(" ", normalize-space(@class), " "), " cards ")]', $root)) as $wrapper) {
        unwrap_node($wrapper);
    }
    foreach (iterator_to_array($xp->query('.//div[contains(concat(" ", normalize-space(@class), " "), " doc-section ")]', $root)) as $wrapper) {
        unwrap_node($wrapper);
    }
    foreach (iterator_to_array($xp->query('.//div[contains(concat(" ", normalize-space(@class), " "), " row ")]', $root)) as $wrapper) {
        unwrap_node($wrapper);
    }
    foreach (iterator_to_array($xp->query('.//div[starts-with(normalize-space(@class), "col")]', $root)) as $wrapper) {
        unwrap_node($wrapper);
    }
    // Корневые обёртки <div> (страницы обычно обёрнуты в <div>...</div>).
    foreach (iterator_to_array($root->childNodes) as $child) {
        if ($child instanceof DOMElement && $child->tagName === 'div') {
            $inner = trim($dom->saveHTML($child));
            // разворачиваем только если внутри есть контент
            unwrap_node($child);
        }
    }

    $html = '';
    foreach ($root->childNodes as $child) {
        $html .= $dom->saveHTML($child);
    }

    $converter = new HtmlConverter([
        'strip_tags' => false,
        'remove_nodes' => 'script style',
        'hard_break' => false,
    ]);
    $markdown = $converter->convert($html);

    // Токены -> человекочитаемые директивы.
    foreach ($demoTokens as $token => $directive) {
        $markdown = str_replace($token, $directive, $markdown);
    }
    foreach ($rawTokens as $token => $directive) {
        $markdown = str_replace($token, $directive, $markdown);
    }

    $markdown = preg_replace("/[ \t]+\n/u", "\n", $markdown);
    $markdown = preg_replace("/\n{3,}/u", "\n\n", $markdown);
    $markdown = trim($markdown) . "\n";

    $front = "---\n"
        . 'title: ' . json_encode($title, JSON_UNESCAPED_UNICODE) . "\n"
        . 'metaTitle: ' . json_encode(trim((string) $rendered['title']), JSON_UNESCAPED_UNICODE) . "\n"
        . "---\n\n";

    if ($isHome) {
        $target = $docsDir . '/index.md';
    } else {
        $target = $examplesDir . '/' . $slug . '.md';
    }
    file_put_contents($target, $front . $markdown);

    $stats[$slug] = [
        'title' => $title,
        'demos' => count($demoTokens),
        'raw' => count($rawTokens),
        'md_bytes' => strlen($markdown),
    ];
}

echo "Converted " . count($stats) . " pages\n";
foreach ($stats as $slug => $s) {
    echo sprintf("  %-24s demos=%d raw=%d md=%dB  %s\n", $slug, $s['demos'], $s['raw'], $s['md_bytes'], $s['title']);
}
