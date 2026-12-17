<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;

class RichTextFormatter
{
    private const BLOCKED_ELEMENTS = [
        'script',
        'style',
        'iframe',
        'object',
        'embed',
        'svg',
        'math',
        'form',
        'input',
        'textarea',
        'select',
        'button',
        'noscript',
    ];

    private const CONTAINER_UNWRAP = [
        'html',
        'body',
        'span',
        'font',
        'section',
        'article',
        'header',
        'footer',
        'main',
        'aside',
        'figure',
        'figcaption',
    ];

    /**
     * Determine whether content already uses structured HTML tags.
     */
    public static function containsHtmlTags(string $content): bool
    {
        return preg_match('/<\/?(p|h[1-6]|div|br|strong|b|em|i|u|ul|ol|li|blockquote|a)\b[^>]*>/i', $content) === 1;
    }

    /**
     * Convert plain text, Markdown-formatted text, or rich HTML into clean safe HTML.
     */
    public static function toHtml(?string $content): string
    {
        $raw = trim((string) $content);
        if ($raw === '') {
            return '';
        }

        if (self::containsHtmlTags($raw)) {
            return self::sanitize($raw);
        }

        return self::markdownToHtml($raw);
    }

    /**
     * Extract clean plain text from stored article content (stripping tags and Markdown syntax).
     */
    public static function toPlainText(?string $content): string
    {
        $html = self::toHtml($content);
        $withSpaces = preg_replace('/<\/(p|h[1-6]|li|blockquote)>\s*/i', '$0 ', $html) ?? $html;

        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($withSpaces), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
    }

    /**
     * Sanitize rich HTML content using a strict editorial allowlist and safe URL validation.
     */
    public static function sanitize(string $html): string
    {
        $trimmed = trim($html);
        if ($trimmed === '') {
            return '';
        }

        $doc = new DOMDocument('1.0', 'UTF-8');
        $prevUseErrors = libxml_use_internal_errors(true);

        $doc->loadHTML(
            '<!DOCTYPE html><html><head><meta charset="utf-8"></head><body><div id="rt-root">'.$trimmed.'</div></body></html>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD,
        );

        libxml_clear_errors();
        libxml_use_internal_errors($prevUseErrors);

        $root = $doc->getElementById('rt-root');
        if (! $root instanceof DOMElement) {
            return '';
        }

        $outDoc = new DOMDocument('1.0', 'UTF-8');
        $outRoot = $outDoc->createElement('div');
        $outDoc->appendChild($outRoot);

        self::sanitizeNodeChildren($root, $outDoc, $outRoot, false);

        $output = '';
        foreach ($outRoot->childNodes as $child) {
            $output .= $outDoc->saveHTML($child);
        }

        return trim($output);
    }

    private static function markdownToHtml(string $markdown): string
    {
        $normalized = str_replace(["\r\n", "\r"], "\n", $markdown);
        $blocks = preg_split('/\R{2,}/', trim($normalized)) ?: [];
        $htmlParts = [];

        foreach ($blocks as $block) {
            $block = trim($block);
            if ($block === '') {
                continue;
            }

            $lines = array_values(array_filter(
                array_map('trim', explode("\n", $block)),
                static fn (string $line): bool => $line !== '',
            ));

            if ($lines === []) {
                continue;
            }

            if (count($lines) === 1 && preg_match('/^(#{1,3})\s+(.+)$/u', $lines[0], $headingMatch) === 1) {
                $tag = strlen($headingMatch[1]) >= 3 ? 'h3' : 'h2';
                $htmlParts[] = '<'.$tag.'>'.self::formatInlineMarkdown(trim($headingMatch[2])).'</'.$tag.'>';

                continue;
            }

            if (self::allLinesMatch($lines, '/^[-*•]\s+(.+)$/u')) {
                $items = array_map(
                    static fn (string $line): string => '<li>'.self::formatInlineMarkdown((string) preg_replace('/^[-*•]\s+/u', '', $line)).'</li>',
                    $lines,
                );
                $htmlParts[] = '<ul>'.implode('', $items).'</ul>';

                continue;
            }

            if (count($lines) > 1 && self::allLinesMatch($lines, '/^\d+\.\s+(.+)$/u')) {
                $items = array_map(
                    static fn (string $line): string => '<li>'.self::formatInlineMarkdown((string) preg_replace('/^\d+\.\s+/u', '', $line)).'</li>',
                    $lines,
                );
                $htmlParts[] = '<ol>'.implode('', $items).'</ol>';

                continue;
            }

            if (self::allLinesMatch($lines, '/^>\s?(.*)$/u')) {
                $quoteLines = array_map(
                    static fn (string $line): string => self::formatInlineMarkdown((string) preg_replace('/^>\s?/u', '', $line)),
                    $lines,
                );
                $htmlParts[] = '<blockquote><p>'.implode("<br>\n", $quoteLines).'</p></blockquote>';

                continue;
            }

            if (
                count($lines) === 1
                && mb_strlen($lines[0]) < 75
                && ! preg_match('/[.!?:”"\d]/u', mb_substr($lines[0], -1))
                && ! str_contains($lines[0], ':')
                && ! preg_match('/[*_#>\-\[\]]/u', $lines[0])
            ) {
                $htmlParts[] = '<h2>'.self::escapeText($lines[0]).'</h2>';

                continue;
            }

            $formattedLines = array_map(
                static fn (string $line): string => self::formatInlineMarkdown($line),
                $lines,
            );
            $htmlParts[] = '<p>'.implode("<br>\n", $formattedLines).'</p>';
        }

        return implode("\n", $htmlParts);
    }

    /**
     * @param  list<string>  $lines
     */
    private static function allLinesMatch(array $lines, string $pattern): bool
    {
        foreach ($lines as $line) {
            if (preg_match($pattern, $line) !== 1) {
                return false;
            }
        }

        return true;
    }

    private static function formatInlineMarkdown(string $plainText): string
    {
        $escaped = self::escapeText($plainText);

        $escaped = (string) preg_replace_callback(
            '/\[([^\[\]]+)\]\(((?:https?:\/\/|mailto:|tel:|\/)[^\s)]+)\)/iu',
            static function (array $matches): string {
                $rawUrl = html_entity_decode($matches[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $safeUrl = self::sanitizeUrl($rawUrl);
                if ($safeUrl === null) {
                    return $matches[1];
                }

                $attrs = ' href="'.self::escapeText($safeUrl).'"';
                if (preg_match('/^https?:\/\//i', $safeUrl) === 1) {
                    $attrs .= ' target="_blank" rel="noopener noreferrer"';
                }

                return '<a'.$attrs.'>'.$matches[1].'</a>';
            },
            $escaped,
        );

        $escaped = (string) preg_replace('/\*\*(\S(?:.*?\S)?)\*\*/u', '<strong>$1</strong>', $escaped);
        $escaped = (string) preg_replace('/(?<!\*)\*(\S(?:[^*\n]*?\S)?)\*(?!\*)/u', '<em>$1</em>', $escaped);

        return $escaped;
    }

    private static function sanitizeNodeChildren(DOMNode $source, DOMDocument $outDoc, DOMNode $target, bool $insideLink): void
    {
        foreach ($source->childNodes as $child) {
            if ($child instanceof DOMText) {
                self::appendSanitizedText($child->textContent, $outDoc, $target, $insideLink);

                continue;
            }

            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, self::BLOCKED_ELEMENTS, true)) {
                continue;
            }

            if (in_array($tag, self::CONTAINER_UNWRAP, true)) {
                self::sanitizeNodeChildren($child, $outDoc, $target, $insideLink);

                continue;
            }

            if ($tag === 'div') {
                if (self::containsBlockChildren($child)) {
                    self::sanitizeNodeChildren($child, $outDoc, $target, $insideLink);
                } else {
                    $paragraph = $outDoc->createElement('p');
                    self::sanitizeNodeChildren($child, $outDoc, $paragraph, $insideLink);
                    if (self::hasRenderableContent($paragraph)) {
                        $target->appendChild($paragraph);
                    }
                }

                continue;
            }

            if ($tag === 'br') {
                $target->appendChild($outDoc->createElement('br'));

                continue;
            }

            if ($tag === 'a') {
                $safeHref = self::sanitizeUrl($child->getAttribute('href'));
                if ($safeHref === null) {
                    self::sanitizeNodeChildren($child, $outDoc, $target, $insideLink);

                    continue;
                }

                $link = $outDoc->createElement('a');
                $link->setAttribute('href', $safeHref);
                if (preg_match('/^https?:\/\//i', $safeHref) === 1) {
                    $link->setAttribute('target', '_blank');
                    $link->setAttribute('rel', 'noopener noreferrer');
                }
                self::sanitizeNodeChildren($child, $outDoc, $link, true);

                if (self::hasRenderableContent($link)) {
                    $target->appendChild($link);
                }

                continue;
            }

            $mappedTag = match ($tag) {
                'b' => 'strong',
                'i' => 'em',
                'h1', 'h2' => 'h2',
                'h3', 'h4', 'h5', 'h6' => 'h3',
                'p', 'strong', 'em', 'u', 'ul', 'ol', 'li', 'blockquote' => $tag,
                default => null,
            };

            if ($mappedTag === null) {
                self::sanitizeNodeChildren($child, $outDoc, $target, $insideLink);

                continue;
            }

            $element = $outDoc->createElement($mappedTag);
            self::sanitizeNodeChildren($child, $outDoc, $element, $insideLink);

            if (self::hasRenderableContent($element)) {
                $target->appendChild($element);
            }
        }
    }

    private static function appendSanitizedText(string $text, DOMDocument $outDoc, DOMNode $target, bool $insideLink): void
    {
        if ($text === '') {
            return;
        }

        if ($insideLink || ! str_contains($text, '*')) {
            $target->appendChild($outDoc->createTextNode($text));

            return;
        }

        $pattern = '/(\*\*\S(?:.*?\S)?\*\*|(?<!\*)\*\S(?:[^*\n]*?\S)?\*(?!\*))/u';
        $segments = preg_split($pattern, $text, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (! is_array($segments)) {
            $target->appendChild($outDoc->createTextNode($text));

            return;
        }

        foreach ($segments as $segment) {
            if ($segment === '') {
                continue;
            }

            if (preg_match('/^\*\*(\S(?:.*?\S)?)\*\*$/u', $segment, $boldMatch) === 1) {
                $strong = $outDoc->createElement('strong');
                $strong->appendChild($outDoc->createTextNode($boldMatch[1]));
                $target->appendChild($strong);

                continue;
            }

            if (preg_match('/^\*(\S(?:[^*\n]*?\S)?)\*$/u', $segment, $italicMatch) === 1) {
                $em = $outDoc->createElement('em');
                $em->appendChild($outDoc->createTextNode($italicMatch[1]));
                $target->appendChild($em);

                continue;
            }

            $target->appendChild($outDoc->createTextNode($segment));
        }
    }

    private static function containsBlockChildren(DOMElement $element): bool
    {
        foreach ($element->childNodes as $child) {
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);
                if (in_array($tag, ['p', 'div', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'ul', 'ol', 'blockquote'], true)) {
                    return true;
                }
            }
        }

        return false;
    }

    private static function hasRenderableContent(DOMElement $element): bool
    {
        if (trim(str_replace("\xc2\xa0", '', $element->textContent)) !== '') {
            return true;
        }

        foreach ($element->getElementsByTagName('*') as $descendant) {
            if (strtolower($descendant->tagName) !== 'br') {
                return true;
            }
        }

        return false;
    }

    private static function sanitizeUrl(string $url): ?string
    {
        $trimmed = trim($url);
        if ($trimmed === '') {
            return null;
        }

        if (str_starts_with($trimmed, '/')) {
            return $trimmed;
        }

        if (preg_match('/^(https?:\/\/|mailto:|tel:)/i', $trimmed) === 1) {
            return $trimmed;
        }

        return null;
    }

    private static function escapeText(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
