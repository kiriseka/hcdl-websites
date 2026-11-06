<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Turns phrases editors wrap in ==double equals== into highlighted <mark> elements,
 * e.g. "인지과학과 공학을 통해 ==더 나은 경험==을 창조합니다."
 */
class Highlight
{
    /**
     * A marked phrase starts and ends with a non-space character and stays on one line.
     */
    private const PATTERN = '/==(?=\S)(.+?)(?<=\S)==/u';

    /**
     * Escape plain text and highlight its marked phrases.
     */
    public static function text(?string $text, string $class = 'highlight'): ?HtmlString
    {
        if (blank($text)) {
            return null;
        }

        return new HtmlString(self::markPhrases(e($text), $class));
    }

    /**
     * Highlight the marked phrases in HTML. Only text between tags is changed, so attribute values are
     * never touched and a phrase cannot span tags. Sanitize the result afterwards: the sanitizer encodes
     * "=" in text, so markers no longer match once it has run.
     */
    public static function html(string $html, string $class = 'highlight'): string
    {
        $parts = preg_split('/(<[^>]*>)/u', $html, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$html];

        return implode('', array_map(
            fn (string $part, int $index): string => $index % 2 === 0 ? self::markPhrases($part, $class) : $part,
            $parts,
            array_keys($parts),
        ));
    }

    /**
     * @param  string  $escaped  Text that is already HTML-escaped.
     */
    private static function markPhrases(string $escaped, string $class): string
    {
        return (string) preg_replace(self::PATTERN, '<mark class="'.e($class).'">$1</mark>', $escaped);
    }
}
