<?php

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

function buildContentHeader(): string
{
    $url =  pageUrl('home');
    return "<div class='header'><a href='$url'>XPOPUP</a> &mdash; the lightbox library.</div>";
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
