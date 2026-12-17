<?php

declare(strict_types=1);

namespace SWinde\CookieConsent\Core;

use OxidEsales\Eshop\Core\Registry;

/**
 * Ersetzt YouTube- und Google-Maps-iframes durch einen Platzhalter mit "Inhalt laden"-Button.
 * Das Original-iframe steckt Base64-kodiert im Platzhalter und wird per JavaScript
 * erst nach Einwilligung eingesetzt.
 */
class EmbedFilter
{
    public static function filter(string $html): string
    {
        if (stripos($html, '<iframe') === false) {
            return $html;
        }

        $config = Registry::getConfig();
        if ($config->isAdmin() || !$config->getConfigParam('ccActive') || !$config->getConfigParam('ccMedia')) {
            return $html;
        }

        $result = preg_replace_callback(
            '#<iframe\b([^>]*)>(.*?)</iframe>#is',
            static function (array $match): string {
                return self::replaceIframe($match[0], $match[1]);
            },
            $html
        );

        return is_string($result) ? $result : $html;
    }

    private static function replaceIframe(string $iframe, string $attributes): string
    {
        $src = self::attribute($attributes, 'src');
        if ($src === null || $src === '') {
            $src = self::attribute($attributes, 'data-src');
        }
        if ($src === null) {
            return $iframe;
        }

        $provider = self::detectProvider(html_entity_decode($src, ENT_QUOTES));
        if ($provider === null) {
            return $iframe;
        }

        $lang = Registry::getLang();
        $key = $provider === 'youtube' ? 'YOUTUBE' : 'MAPS';
        $title = self::text($lang->translateString('CC_EMBED_' . $key));
        $description = self::text($lang->translateString('CC_EMBED_' . $key . '_DESC'));
        $load = self::text($lang->translateString('CC_EMBED_LOAD'));
        $always = self::text($lang->translateString('CC_EMBED_ALWAYS'));
        $noscript = self::text($lang->translateString('CC_EMBED_NOSCRIPT'));
        $more = self::text($lang->translateString('CC_INFO_MORE'));

        $privacyUrl = trim((string) Registry::getConfig()->getConfigParam('ccPrivacyUrl'));
        $link = $privacyUrl !== ''
            ? ' <a href="' . self::text($privacyUrl) . '">' . $more . '</a>'
            : '';

        return '<div class="o3-cc-embed" data-o3-embed="' . $provider . '"'
            . ' data-o3-embed-html="' . base64_encode($iframe) . '"'
            . ' style="' . self::text(self::style($attributes)) . '">'
            . '<strong class="o3-cc-embed__title">' . $title . '</strong>'
            . '<p class="o3-cc-embed__text">' . $description . $link . '</p>'
            . '<button type="button" class="o3-cc__btn o3-cc__btn--primary" data-o3-embed-load>' . $load . '</button>'
            . '<label class="o3-cc-embed__always"><input type="checkbox" data-o3-embed-always> ' . $always . '</label>'
            . '<noscript><p>' . $noscript . '</p></noscript>'
            . '</div>';
    }

    private static function detectProvider(string $src): ?string
    {
        $parts = parse_url($src);
        if (!is_array($parts) || empty($parts['host'])) {
            return null;
        }

        $host = strtolower($parts['host']);
        $path = $parts['path'] ?? '';

        if (preg_match('/^(www\.)?youtube(-nocookie)?\.com$/', $host) === 1) {
            return 'youtube';
        }

        if (
            preg_match('/^(www\.|maps\.)?google\.[a-z]{2,3}(\.[a-z]{2})?$/', $host) === 1
            && (strpos($host, 'maps.') === 0 || strpos($path, '/maps') === 0)
        ) {
            return 'maps';
        }

        return null;
    }

    private static function attribute(string $attributes, string $name): ?string
    {
        $pattern = '#(?<![\w-])' . preg_quote($name, '#') . '\s*=\s*(["\'])(.*?)\1#is';

        return preg_match($pattern, $attributes, $match) === 1 ? $match[2] : null;
    }

    private static function dimension(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim($value);
        if (preg_match('/^\d{1,4}$/', $value) === 1) {
            return $value . 'px';
        }

        return preg_match('/^\d{1,4}(px|%)$/', $value) === 1 ? $value : null;
    }

    /**
     * Größe des Platzhalters aus width/height des iframes und Primärfarbe des Themes.
     */
    private static function style(string $attributes): string
    {
        $view = Registry::get(\OxidEsales\Eshop\Core\ViewConfig::class);
        $primary = method_exists($view, 'getCookieConsentPrimaryColor') ? $view->getCookieConsentPrimaryColor() : '#00aa55';
        $onPrimary = method_exists($view, 'getCookieConsentPrimaryTextColor') ? $view->getCookieConsentPrimaryTextColor() : '#ffffff';

        $width = self::dimension(self::attribute($attributes, 'width'));
        $height = self::dimension(self::attribute($attributes, 'height'));

        $style = '--o3-cc-primary:' . $primary . ';--o3-cc-on-primary:' . $onPrimary . ';max-width:100%;';
        if ($width !== null) {
            $style .= 'width:' . $width . ';';
        }
        $style .= 'min-height:' . ($height !== null && substr($height, -1) !== '%' ? $height : '200px') . ';';

        return $style;
    }

    private static function text(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES);
    }
}
