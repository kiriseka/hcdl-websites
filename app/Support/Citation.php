<?php

namespace App\Support;

/**
 * Splits a reference written as "Authors (Year). Title. Venue, volume, pages." into the parts the
 * publication list shows separately. Conference references keep their place and dates in "location".
 */
class Citation
{
    /**
     * @return array{authors: string, title: string, venue: string, volume: ?string, pages: ?string, location: ?string}|null
     */
    public static function parse(?string $citation): ?array
    {
        $text = self::normalize((string) $citation);

        if (! preg_match('/^(?<authors>.+?)\s*\(\d{4}[a-z]?\)\.?\s*(?<rest>.+)$/u', $text, $match)) {
            return null;
        }

        // A trailing period belongs to the author list unless it ends an initial ("Bahn, S.").
        $authors = rtrim((string) preg_replace('/(?<![A-Z])\.$/u', '', trim($match['authors'])), ', ');
        $parts = self::splitTitle(rtrim(trim($match['rest']), '. '));

        if ($parts === null || $authors === '') {
            return null;
        }

        [$title, $tail, $isProceedings] = $parts;
        $details = $isProceedings ? self::proceedingsDetails($tail) : self::journalDetails($tail);

        if ($title === '' || $details['venue'] === '') {
            return null;
        }

        return ['authors' => $authors, 'title' => $title, ...$details];
    }

    /**
     * Separate the title from the rest of the reference.
     *
     * @return array{0: string, 1: string, 2: bool}|null The title, the remaining text, and whether it is a proceedings reference.
     */
    private static function splitTitle(string $rest): ?array
    {
        if (preg_match('/^(?<title>.+?)[,.]\s*(?<tail>Proceedings\b.*)$/u', $rest, $match)) {
            return [trim($match['title']), $match['tail'], true];
        }

        // The title ends at the first ". " that does not close an initial.
        if (preg_match('/^(?<title>.+?(?<![\s.][A-Z]))\.\s+(?<tail>.+)$/u', $rest, $match)) {
            return [trim($match['title']), $match['tail'], false];
        }

        // Older references separate everything with commas: "Title, Journal, 53(3), 511-521".
        $segments = preg_split('/,\s+/u', $rest);
        $numbers = [];

        while (count($segments) > 2 && self::looksLikeNumber(end($segments))) {
            array_unshift($numbers, array_pop($segments));
        }

        if (count($segments) < 2) {
            return null;
        }

        $venue = array_pop($segments);

        return [implode(', ', $segments), implode(', ', [$venue, ...$numbers]), false];
    }

    /**
     * @return array{venue: string, volume: ?string, pages: ?string, location: ?string}
     */
    private static function proceedingsDetails(string $tail): array
    {
        $parts = preg_split('/[,.]\s+/u', $tail, 2);

        return [
            'venue' => trim($parts[0]),
            'volume' => null,
            'pages' => null,
            'location' => self::nullIfBlank($parts[1] ?? null),
        ];
    }

    /**
     * @return array{venue: string, volume: ?string, pages: ?string, location: ?string}
     */
    private static function journalDetails(string $tail): array
    {
        $parts = preg_split('/,\s+|\.\s+(?=\d)/u', $tail);
        $venue = trim(array_shift($parts));
        $numbers = array_values(array_filter($parts, self::looksLikeNumber(...)));
        $others = array_values(array_filter($parts, fn (string $part): bool => ! self::looksLikeNumber($part)));

        [$volume, $pages] = match (count($numbers)) {
            0 => [null, null],
            // A lone number is a volume ("14(9)", "56") or an article number ("113551").
            1 => str_contains($numbers[0], '(') || strlen($numbers[0]) <= 3 ? [$numbers[0], null] : [null, $numbers[0]],
            default => [$numbers[0], $numbers[1]],
        };

        return [
            'venue' => $venue,
            'volume' => $volume,
            'pages' => $pages,
            'location' => self::nullIfBlank(implode(', ', $others)),
        ];
    }

    /**
     * Volume, issue, page range or article number: "128", "44(5)", "671-684", "e-25276", "521.e1-10".
     */
    private static function looksLikeNumber(string $value): bool
    {
        return (bool) preg_match('/^[a-z]?[-–]?\d[\w().–-]*$/iu', trim($value));
    }

    private static function normalize(string $citation): string
    {
        $text = html_entity_decode(strip_tags($citation), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim((string) preg_replace('/[\s\x{00A0}]+/u', ' ', $text));
    }

    private static function nullIfBlank(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}
