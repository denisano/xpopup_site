<?php

/**
 * Выводит отформатированный блок с кодом с поддержкой подсветки Prism.js.
 *
 * @param string $lang  Язык кода: 'html', 'javascript', 'bash', 'css', 'php', 'text'
 * @param string $label Заголовок блока (опционально, HTML не экранируется)
 * @param string $code  Сам код (экранируется)
 */
function printCodeSnippet($lang, $label, $code) {
    $langMap = [
        'html'       => 'language-html',
        'javascript' => 'language-javascript',
        'js'         => 'language-javascript',
        'bash'       => 'language-bash',
        'sh'         => 'language-bash',
        'css'        => 'language-css',
        'php'        => 'language-php',
        'text'       => 'language-none',
    ];
    
    $langClass = isset($langMap[$lang]) ? $langMap[$lang] : 'language-none';
    $labelHtml = $label ? "<label>".htmlspecialchars($label)."</label>\n" : "";
    $codeEscaped = htmlspecialchars(trim($code), ENT_QUOTES, 'UTF-8');
    
    echo <<<HTML
    <pre class="code">{$labelHtml}<code class="{$langClass}">{$codeEscaped}</code></pre>
    HTML;
}


function dataContentUrl(string $relPath): string
{
    return "data/$relPath";
}

function assetUrl(string $relPath): string
{
    return "assets/$relPath";
}

function pageUrl(string $page = ''): string
{
    if (empty($page)) {
        return "index.php";
    }
    return "index.php?page=$page";
}

function buildLink(string $page, string $text): string
{
    $url = pageUrl($page);
    return "<a href='$url'>$text</a>";
}

function getVersion(): string 
{
    return  "v3.6.3";
}

function buildContentHeader(bool $isHome = false): string
{
    $v = getVersion();
    $hTag = $isHome ? 'h1': 'h2';
    ob_start();
    ?>
<div style="position: relative;">
    <<?php print $hTag; ?> class="header">
        <?php print buildLink("", "XPOPUP"); ?> — лёгкие всплывающие окна для любого контента
    </<?php print $hTag; ?>>
    <span style="position: absolute; top: -8px; right: 0; font-size: 0.7rem; background: #e9ecef; color: #495057; padding: 2px 8px; border-radius: 20px; font-family: monospace;"><?php print $v; ?></span>
</div>
    <?php
    return ob_get_clean();
}

function buildContentBreadcrumb(): string
{
    $homeLink =  buildLink('home', 'Главная');
    return
        "		
        <nav aria-label='breadcrumb'>
			<ol class='breadcrumb'>
				<li class='breadcrumb-item'>$homeLink</li>
				<li class='breadcrumb-item active' aria-current='page'>Примеры</li>
			</ol>
		</nav>
";
}


function builFooter(string $page): string
{
    return '';
}
