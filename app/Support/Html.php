<?php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class Html
{
    private static ?HtmlSanitizer $sanitizer = null;

    /** Membuang skrip dan atribut berbahaya dari isi editor sebelum disimpan. */
    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        if (! self::$sanitizer) {
            $config = (new HtmlSanitizerConfig)
                ->allowRelativeLinks()
                ->allowRelativeMedias()
                ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
                ->allowMediaSchemes(['http', 'https'])
                ->withMaxInputLength(500_000);

            foreach (['h2', 'h3', 'h4', 'p', 'br', 'hr', 'strong', 'b', 'em', 'i', 'u', 's', 'sub', 'sup', 'ul', 'ol', 'li', 'blockquote', 'figure', 'figcaption', 'table', 'thead', 'tbody', 'tr'] as $tag) {
                $config = $config->allowElement($tag);
            }
            foreach (['div', 'span', 'section', 'article', 'font', 'h1', 'h5', 'h6'] as $tag) {
                $config = $config->blockElement($tag);
            }
            $config = $config
                ->allowElement('a', ['href', 'title', 'target', 'rel'])
                ->allowElement('img', ['src', 'alt', 'width', 'height', 'loading'])
                ->allowElement('th', ['colspan', 'rowspan'])
                ->allowElement('td', ['colspan', 'rowspan']);

            self::$sanitizer = new HtmlSanitizer($config);
        }

        return trim(self::$sanitizer->sanitize($html));
    }

    /** Hanya menerima URL http(s), mailto, tel, jangkar, atau path relatif. */
    public static function url(?string $url): string
    {
        $url = trim((string) $url);

        return preg_match('~^(https?://|mailto:|tel:|/(?!/)|#)~i', $url) ? $url : ($url === '' || str_contains($url, ':') ? '' : '/'.ltrim($url, '/'));
    }
}
