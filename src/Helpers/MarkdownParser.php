<?php

declare(strict_types=1);

namespace Clesson\Silverstripe\Markdown\Helpers;

/**
 * Converts Markdown source to HTML and plain text.
 *
 * Uses a regex-based approach for basic Markdown features.
 * For production, consider replacing with league/commonmark.
 *
 * @package Clesson\Silverstripe\Markdown
 * @subpackage Helpers
 */
class MarkdownParser
{
    /**
     * Converts Markdown to HTML.
     *
     * @param string $markdown
     * @return string
     */
    public static function toHtml(string $markdown): string
    {
        if (trim($markdown) === '') {
            return '';
        }

        $html = $markdown;

        // Code blocks (fenced)
        $html = preg_replace('/```(\w*)\n(.*?)```/s', '<pre><code>$2</code></pre>', $html);

        // Inline code
        $html = preg_replace('/`([^`]+)`/', '<code>$1</code>', $html);

        // Headings
        $html = preg_replace('/^######\s+(.+)$/m', '<h6>$1</h6>', $html);
        $html = preg_replace('/^#####\s+(.+)$/m', '<h5>$1</h5>', $html);
        $html = preg_replace('/^####\s+(.+)$/m', '<h4>$1</h4>', $html);
        $html = preg_replace('/^###\s+(.+)$/m', '<h3>$1</h3>', $html);
        $html = preg_replace('/^##\s+(.+)$/m', '<h2>$1</h2>', $html);
        $html = preg_replace('/^#\s+(.+)$/m', '<h1>$1</h1>', $html);

        // Horizontal rules
        $html = preg_replace('/^[-*_]{3,}$/m', '<hr>', $html);

        // Images
        $html = preg_replace('/!\[([^\]]*)\]\(([^)]+)\)/', '<img src="$2" alt="$1">', $html);

        // Links
        $html = preg_replace('/\[([^\]]+)\]\(([^)]+)\)/', '<a href="$2">$1</a>', $html);

        // Bold + italic
        $html = preg_replace('/\*\*\*(.+?)\*\*\*/', '<strong><em>$1</em></strong>', $html);
        $html = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $html);
        $html = preg_replace('/\*(.+?)\*/', '<em>$1</em>', $html);

        // Strikethrough
        $html = preg_replace('/~~(.+?)~~/', '<del>$1</del>', $html);

        // Unordered lists
        $html = preg_replace('/^[\-\*]\s+(.+)$/m', '<uli>$1</uli>', $html);
        $html = preg_replace('/(<uli>.*<\/uli>\n?)+/', '<ul>$0</ul>', $html);
        $html = str_replace(['<uli>', '</uli>'], ['<li>', '</li>'], $html);
        // Remove whitespace between list items to prevent extra spacing in renderers
        $html = preg_replace('/(<\/li>)\s*(<li>)/', '$1$2', $html);
        $html = preg_replace('/(<ul>)\s*(<li>)/', '$1$2', $html);
        $html = preg_replace('/(<\/li>)\s*(<\/ul>)/', '$1$2', $html);


        // Blockquotes
        $html = preg_replace('/^>\s+(.+)$/m', '<blockquote>$1</blockquote>', $html);

        // Paragraphs: wrap remaining text blocks
        $html = preg_replace('/\n{2,}/', "\n\n", $html);
        $blocks = preg_split('/\n\n/', $html);
        $blocks = array_map(static function (string $block): string {
            $block = trim($block);
            if ($block === '') {
                return '';
            }
            // Don't wrap block-level elements
            if (preg_match('/^<(h[1-6]|ul|ol|li|pre|blockquote|hr|div|table)/', $block)) {
                return $block;
            }

            // Convert single newlines to <br> for hard line breaks
            $block = nl2br($block, false);

            return '<p>' . $block . '</p>';
        }, $blocks);

        return implode("\n", array_filter($blocks));
    }

    /**
     * Converts Markdown to plain text by stripping all markup.
     *
     * @param string $markdown
     * @return string
     */
    public static function toPlain(string $markdown): string
    {
        if (trim($markdown) === '') {
            return '';
        }

        $text = $markdown;

        // Remove code blocks
        $text = preg_replace('/```(\w*)\n(.*?)```/s', '$2', $text);

        // Remove inline code
        $text = preg_replace('/`([^`]+)`/', '$1', $text);

        // Remove headings markers
        $text = preg_replace('/^#{1,6}\s+/m', '', $text);

        // Remove images (keep alt text)
        $text = preg_replace('/!\[([^\]]*)\]\([^)]+\)/', '$1', $text);

        // Remove links (keep link text)
        $text = preg_replace('/\[([^\]]+)\]\([^)]+\)/', '$1', $text);

        // Remove emphasis markers
        $text = preg_replace('/\*{1,3}(.+?)\*{1,3}/', '$1', $text);

        // Remove strikethrough
        $text = preg_replace('/~~(.+?)~~/', '$1', $text);

        // Remove horizontal rules
        $text = preg_replace('/^[-*_]{3,}$/m', '', $text);

        // Remove list markers
        $text = preg_replace('/^[\-\*]\s+/m', '', $text);

        // Remove blockquote markers
        $text = preg_replace('/^>\s+/m', '', $text);

        // Collapse whitespace
        $text = preg_replace('/\n{3,}/', "\n\n", $text);

        return trim($text);
    }
}

