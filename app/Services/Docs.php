<?php

namespace App\Services;

use Illuminate\Support\Str;
use League\CommonMark\Extension\Attributes\AttributesExtension;

/**
 * Рендер Markdown-документации с поддержкой директив @demo('page/id')
 * и @partial('page/id'), содержимое которых лежит в content/demos и content/raw.
 * Markdown остаётся чистым текстом; интерактивные демо и сырые HTML-блоки
 * подставляются после парсинга Markdown.
 */
class Docs
{
    private string $contentPath;

    public function __construct()
    {
        $this->contentPath = base_path('content');
    }

    /**
     * Возвращает отрендеренную страницу: title, metaTitle, html, isHome.
     */
    public function render(string $slug): array
    {
        $isHome = $slug === 'home';
        $file = $isHome
            ? $this->contentPath . '/docs/index.md'
            : $this->contentPath . '/docs/' . $slug . '.md';

        if (!is_file($file)) {
            abort(404);
        }

        [$meta, $markdown] = $this->parseFile($file);
        $html = $this->renderMarkdown($markdown);
        $html = str_replace('{{xpopup_version}}', e($this->version()), $html);

        if (!$isHome) {
            $html = '<h1>' . e($meta['title']) . '</h1>' . "\n" . $html;
        }

        return [
            'title' => $meta['title'] ?? '',
            'metaTitle' => ($meta['metaTitle'] ?? '') !== '' ? $meta['metaTitle'] : ($meta['title'] ?? ''),
            'html' => $html,
            'isHome' => $isHome,
        ];
    }

    public function version(): string
    {
        $file = public_path('assets/xpopup/package.json');
        if (is_file($file)) {
            $json = json_decode((string) file_get_contents($file), true);
            if (is_array($json) && !empty($json['version'])) {
                return 'v' . $json['version'];
            }
        }
        return '';
    }

    /**
     * Список Markdown-страниц для поиска/оглавления.
     */
    public function sourceFiles(): array
    {
        $files = [];
        $index = $this->contentPath . '/docs/index.md';
        if (is_file($index)) {
            $files['home'] = $index;
        }
        foreach (glob($this->contentPath . '/docs/examples/*.md') ?: [] as $file) {
            $files['examples/' . basename($file, '.md')] = $file;
        }
        return $files;
    }

    public function rawMarkdown(string $slug): array
    {
        $files = $this->sourceFiles();
        $file = $files[$slug] ?? null;
        if (!$file || !is_file($file)) {
            return ['meta' => [], 'markdown' => ''];
        }
        return $this->parseFile($file);
    }

    /**
     * Возвращает JSON поискового индекса (кэшируется в storage/app).
     */
    public function searchIndexJson(): string
    {
        $cacheFile = storage_path('app/docs-search.json');
        $maxMtime = $this->contentMaxMtime();

        if (is_file($cacheFile) && filemtime($cacheFile) >= $maxMtime) {
            return (string) file_get_contents($cacheFile);
        }

        $json = json_encode($this->buildSearchIndex(), JSON_UNESCAPED_UNICODE);
        @file_put_contents($cacheFile, $json);
        return $json;
    }

    private function contentMaxMtime(): int
    {
        $max = 0;
        $it = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->contentPath, \FilesystemIterator::SKIP_DOTS)
        );
        foreach ($it as $item) {
            if ($item->isFile()) {
                $max = max($max, $item->getMTime());
            }
        }
        return $max;
    }

    private function buildSearchIndex(): array
    {
        $pages = [];

        foreach ($this->sourceFiles() as $slug => $file) {
            $page = $this->render($slug);
            $dom = new \DOMDocument('1.0', 'UTF-8');
            libxml_use_internal_errors(true);
            $dom->loadHTML(
                '<?xml encoding="UTF-8"><div id="__search_root__">' . $page['html'] . '</div>',
                LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
            );
            libxml_clear_errors();
            $root = $dom->getElementById('__search_root__');
            if (!$root) {
                continue;
            }

            $sections = [];
            $current = ['id' => '', 'title' => '', 'text' => ''];

            $walk = static function (\DOMNode $node) use (&$walk, &$sections, &$current): void {
                foreach ($node->childNodes as $child) {
                    if ($child instanceof \DOMElement) {
                        $tag = strtolower($child->tagName);
                        if (in_array($tag, ['script', 'style', 'pre', 'noscript', 'template'], true)) {
                            continue;
                        }
                        $style = strtolower(str_replace(' ', '', $child->getAttribute('style')));
                        if (strpos($style, 'display:none') !== false) {
                            continue;
                        }
                        if (preg_match('/^h[1-3]$/', $tag)) {
                            $text = trim((string) preg_replace('/\s+/u', ' ', $child->textContent));
                            if ($text !== '') {
                                if (trim($current['text']) !== '' || $current['title'] !== '') {
                                    $sections[] = $current;
                                }
                                $current = [
                                    'id' => $child->getAttribute('id'),
                                    'title' => $text,
                                    'text' => '',
                                ];
                            }
                            continue;
                        }
                        $walk($child);
                    } elseif ($child->nodeType === XML_TEXT_NODE) {
                        $text = trim((string) preg_replace('/\s+/u', ' ', $child->textContent));
                        if ($text !== '') {
                            $current['text'] .= ' ' . $text;
                        }
                    }
                }
            };
            $walk($root);

            if (trim($current['text']) !== '' || $current['title'] !== '') {
                $sections[] = $current;
            }

            $clean = [];
            foreach ($sections as $section) {
                $text = trim($section['text']);
                if ($text === '' && $section['title'] === '') {
                    continue;
                }
                $clean[] = [
                    'id' => $section['id'],
                    'title' => $section['title'],
                    'text' => mb_substr($text, 0, 4000),
                ];
            }

            $pages[] = [
                'url' => $slug === 'home' ? '/' : '/' . $slug,
                'title' => $page['title'],
                'sections' => $clean,
            ];
        }

        return ['version' => 1, 'pages' => $pages];
    }

    private function parseFile(string $file): array
    {
        $raw = (string) file_get_contents($file);
        $meta = [];

        if (preg_match('/^---\s*\n(.*?)\n---\s*\n/s', $raw, $m)) {
            foreach (explode("\n", $m[1]) as $line) {
                if (!preg_match('/^([a-zA-Z0-9_]+):\s*(.*)$/', trim($line), $kv)) {
                    continue;
                }
                $key = $kv[1];
                $value = trim($kv[2]);
                if (str_starts_with($value, '"')) {
                    $decoded = json_decode($value, true);
                    if (is_string($decoded)) {
                        $value = $decoded;
                    }
                }
                $meta[$key] = $value;
            }
            $raw = (string) preg_replace('/^---\s*\n.*?\n---\s*\n/s', '', $raw, 1);
        }

        return [$meta, $raw];
    }

    private function renderMarkdown(string $markdown): string
    {
        $partials = [];
        $sections = [];

        // Контейнеры :::section ... ::: — оборачивают фрагмент Markdown в
        // <div class="doc-section"> (заголовок, текст, демо и скрипты секции).
        $markdown = preg_replace_callback(
            "/^:::section[ \t]*\n([\s\S]*?)^:::[ \t]*$/m",
            function ($m) use (&$sections) {
                $inner = $this->renderMarkdown($m[1]);
                $token = 'XPOPUPSECTION' . count($sections) . 'X';
                $sections[] = '<div class="doc-section">' . $inner . '</div>';
                return "\n\n" . $token . "\n\n";
            },
            $markdown
        );

        $replaceDirective = function (string $type, string $key) use (&$partials): string {
            if (!preg_match('#^[a-z0-9-]+/[a-z0-9-]+$#', $key)) {
                return '';
            }
            $dir = $type === 'demo' ? 'demos' : 'raw';
            $file = $this->contentPath . '/' . $dir . '/' . $key . '.html';
            $html = is_file($file) ? (string) file_get_contents($file) : '';
            $token = 'XPOPUPDIRECTIVE' . count($partials) . 'X';
            $partials[] = $html;
            return $token;
        };

        // Директивы на отдельной строке.
        $markdown = preg_replace_callback(
            "/^[ \t]*@(demo|partial)\(\s*'([^']+)'\s*\)[ \t]*$/m",
            static function ($m) use ($replaceDirective) {
                return "\n\n" . $replaceDirective($m[1], $m[2]) . "\n\n";
            },
            $markdown
        );

        // Директивы внутри строки.
        $markdown = preg_replace_callback(
            "/@(demo|partial)\(\s*'([^']+)'\s*\)/",
            static function ($m) use ($replaceDirective) {
                return $replaceDirective($m[1], $m[2]);
            },
            $markdown
        );

        $html = Str::markdown(
            $markdown,
            [
                'html_input' => 'allow',
                'allow_unsafe_links' => false,
            ],
            [new AttributesExtension()]
        );

        // Токены, обёрнутые Markdown в <p>...</p>, заменяем на блок целиком.
        foreach ($partials as $index => $partialHtml) {
            $token = 'XPOPUPDIRECTIVE' . $index . 'X';
            $html = str_replace("<p>{$token}</p>", $partialHtml, $html);
            $html = str_replace($token, $partialHtml, $html);
        }

        foreach ($sections as $index => $sectionHtml) {
            $token = 'XPOPUPSECTION' . $index . 'X';
            $html = str_replace("<p>{$token}</p>", $sectionHtml, $html);
            $html = str_replace($token, $sectionHtml, $html);
        }

        return $html;
    }
}
