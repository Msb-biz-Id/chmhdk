<?php

namespace App\Libraries;

class Sanitizer
{
    /**
     * Clean HTML content: allowlist tags, strip dangerous attributes/URLs.
     */
    public static function clean(string $html): string
    {
        if ($html === '') {
            return '';
        }

        // 1. Remove dangerous elements with their contents
        $html = preg_replace('/<(script|style|iframe|object|embed|svg|math|form|meta|link|base)\b[^>]*>(.*?)<\/\1>/is', '', $html);
        $html = preg_replace('/<(script|style|iframe|object|embed|svg|math|form|meta|link|base)\b[^>]*\/?>/is', '', $html);

        // 2. Remove comments
        $html = preg_replace('/<!--.*?-->/s', '', $html);

        // 3. Strip all event handler attributes (on*)
        $html = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);

        // 4. Strip dangerous attributes entirely
        $html = preg_replace('/\s+(style|srcdoc|formaction|background|dynsrc|lowsrc|xlink:href)\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);

        // 5. Validate href/src schemes; strip unsafe ones
        $html = preg_replace_callback(
            '/\s+(href|src)\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>]+))/i',
            static function ($m) {
                $attr = strtolower($m[1]);
                $value = $m[2] !== '' ? $m[2] : ($m[3] !== '' ? $m[3] : ($m[4] ?? ''));
                $trimmed = trim(html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

                // Strip control chars and whitespace used for obfuscation
                $normalized = preg_replace('/[\x00-\x20]+/', '', $trimmed);

                if ($normalized === '') {
                    return '';
                }

                $isRelative = str_starts_with($normalized, '/')
                    || str_starts_with($normalized, '#')
                    || str_starts_with($normalized, '?')
                    || str_starts_with($normalized, './');

                $isHttp = (bool) preg_match('/^https?:\/\//i', $normalized);
                $isMail = $attr === 'href' && (bool) preg_match('/^mailto:/i', $normalized);

                if ($isRelative || $isHttp || $isMail) {
                    return ' ' . $attr . '="' . esc($trimmed, 'attr') . '"';
                }

                return '';
            },
            $html
        );

        // 6. Allow only specific safe tags
        $allowedTags = '<div><p><span><br><b><strong><i><em><u><ul><ol><li><blockquote><h1><h2><h3><h4><h5><h6><table><thead><tbody><tr><th><td><a><img><hr><pre><code>';

        return strip_tags($html, $allowedTags);
    }
}
