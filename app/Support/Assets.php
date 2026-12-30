<?php

namespace App\Support;

use App\Services\Docs;

/**
 * Формирует URL статических ассетов с параметром версии (?v=...),
 * чтобы браузеры и CDN не держали старые файлы после обновлений.
 */
class Assets
{
    /**
     * Версия плагина XPopup (например, "v4.3.1") для cache-busting его файлов.
     */
    private static ?string $pluginVersion = null;

    public static function url(string $path): string
    {
        $path = '/'.ltrim($path, '/');
        $file = public_path(ltrim($path, '/'));

        if (! is_file($file)) {
            return $path;
        }

        if (str_starts_with($path, '/assets/xpopup/')) {
            $version = self::pluginVersion();
            if ($version !== '') {
                return $path.'?v='.rawurlencode($version);
            }
        }

        return $path.'?v='.filemtime($file);
    }

    /**
     * Добавляет ?v=... к локальным /assets/... ссылкам внутри HTML-разметки.
     */
    public static function versionHtml(string $html): string
    {
        return (string) preg_replace_callback(
            '/(?<=\s)(src|href)="(\/assets\/[^"?#]+)"/i',
            static function (array $m): string {
                $file = public_path(ltrim($m[2], '/'));
                if (! is_file($file)) {
                    return $m[0];
                }

                return $m[1].'="'.self::url($m[2]).'"';
            },
            $html
        );
    }

    private static function pluginVersion(): string
    {
        if (self::$pluginVersion === null) {
            self::$pluginVersion = app(Docs::class)->version();
        }

        return self::$pluginVersion;
    }
}
