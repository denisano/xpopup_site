<?php
/**
 * Копирует статические ресурсы старого сайта и PHP-эндпоинты демо в public/.
 * Пока старый сайт и submodule assets/xpopup живут рядом — это единый источник
 * ассетов; public/assets, public/vendor, public/data не коммитятся.
 *
 * Запуск: php scripts/sync-assets.php (или composer sync-assets).
 */

$laravelRoot = dirname(__DIR__);
$legacyRoot = dirname($laravelRoot);
$public = $laravelRoot . '/public';

function copy_dir(string $src, string $dest): void
{
    if (!is_dir($src)) {
        fwrite(STDERR, "Missing legacy asset directory: $src\n");
        exit(1);
    }
    if (!is_dir(dirname($dest))) {
        mkdir(dirname($dest), 0777, true);
    }
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    if (!is_dir($dest)) {
        mkdir($dest, 0777, true);
    }
    foreach ($it as $item) {
        $target = $dest . '/' . $it->getSubPathName();
        if ($item->isDir()) {
            if (!is_dir($target)) {
                mkdir($target, 0777, true);
            }
        } else {
            if (!is_dir(dirname($target))) {
                mkdir(dirname($target), 0777, true);
            }
            copy($item->getPathname(), $target);
        }
    }
}

function copy_file(string $src, string $dest): void
{
    if (!is_file($src)) {
        return;
    }
    if (!is_dir(dirname($dest))) {
        mkdir(dirname($dest), 0777, true);
    }
    copy($src, $dest);
}

function rewrite_js_file(string $file): void
{
    $src = file_get_contents($file);
    $out = preg_replace('/(["\'`])(assets|data|favicons)\//', '$1/$2/', $src);
    $out = preg_replace('/(["\'`])(logo\.svg|favicon\.ico|site\.webmanifest)/', '$1/$2', $out);
    $out = preg_replace_callback(
        '/index\.php\?page=([a-z0-9_\-\/]+)(#[^"\'\s<]*)?/i',
        static function ($m) {
            return $m[1] === 'home' ? '/' . ($m[2] ?? '') : '/' . $m[1] . ($m[2] ?? '');
        },
        $out
    );
    if ($out !== $src) {
        file_put_contents($file, $out);
    }
}

$assetDirs = [
    ['vendor', 'vendor'],
    ['assets/css', 'assets/css'],
    ['assets/js', 'assets/js'],
    ['assets/images', 'assets/images'],
    ['assets/resources', 'assets/resources'],
    ['assets/xpopup/src', 'assets/xpopup/src'],
    ['assets/xpopup/dist', 'assets/xpopup/dist'],
    ['favicons', 'favicons'],
];

foreach ($assetDirs as [$srcRel, $destRel]) {
    copy_dir($legacyRoot . '/' . $srcRel, $public . '/' . $destRel);
}

foreach (['favicon.ico', 'logo.svg', 'site.webmanifest'] as $file) {
    copy_file($legacyRoot . '/' . $file, $public . '/' . $file);
}

// PHP-эндпоинты демо (AJAX/JSON) остаются как есть.
copy_dir($legacyRoot . '/data', $public . '/data');

// В старых page-JS пути относительные — переписываем на абсолютные.
$it = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($public . '/assets/js', FilesystemIterator::SKIP_DOTS)
);
foreach ($it as $item) {
    if ($item->isFile() && $item->getExtension() === 'js') {
        rewrite_js_file($item->getPathname());
    }
}

echo "Synced legacy assets to public/.\n";
