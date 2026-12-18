<?php

declare(strict_types=1);

namespace Clesson\Silverstripe\Markdown\Constants;

/**
 * Constants for configuring which toolbar buttons appear in the MarkdownEditorField.
 *
 * Each constant maps to a plugin name in react-markdown-editor-lite.
 * Pass an array of these constants to {@see MarkdownEditorField::setToolbarButtons()}
 * to control which buttons are shown and in which order.
 *
 * @package Clesson\Silverstripe\Markdown
 * @subpackage Constants
 */
final class MarkdownToolbarButton
{
    /** Headings, opens a menu with the levels 1 to 6. */
    public const HEADER = 'header';
    /** Bold text. */
    public const BOLD = 'font-bold';
    /** Italic text. */
    public const ITALIC = 'font-italic';
    /** Underlined text. */
    public const UNDERLINE = 'font-underline';
    /** Struck-through text. */
    public const STRIKETHROUGH = 'font-strikethrough';
    /** Bulleted list. */
    public const LIST_UNORDERED = 'list-unordered';
    /** Numbered list. */
    public const LIST_ORDERED = 'list-ordered';
    /** Block quote. */
    public const BLOCK_QUOTE = 'block-quote';
    /** Horizontal rule. */
    public const BLOCK_WRAP = 'block-wrap';
    /** Code within a line. */
    public const BLOCK_CODE_INLINE = 'block-code-inline';
    /** Code block. */
    public const BLOCK_CODE_BLOCK = 'block-code-block';
    /** Table, its size is picked in a grid. */
    public const TABLE = 'table';
    /** Image. */
    public const IMAGE = 'image';
    /** Link. */
    public const LINK = 'link';
    /** Removes the entire content of the editor. */
    public const CLEAR = 'clear';
    /** Undo and redo. */
    public const LOGGER = 'logger';
    /** Switches between editor, preview and split view. */
    public const MODE_TOGGLE = 'mode-toggle';
    /** Switches the editor to full screen and back. */
    public const FULL_SCREEN = 'full-screen';
    /** Inserts a tab character or spaces. */
    public const TAB_INSERT = 'tab-insert';
    /** Visual separator between buttons, not a button itself and therefore not part of all(). */
    public const DIVIDER = 'divider';

    /**
     * Returns all available toolbar button constants.
     *
     * @return array<string>
     */
    public static function all(): array
    {
        return [
            self::HEADER,
            self::BOLD,
            self::ITALIC,
            self::UNDERLINE,
            self::STRIKETHROUGH,
            self::LIST_UNORDERED,
            self::LIST_ORDERED,
            self::BLOCK_QUOTE,
            self::BLOCK_WRAP,
            self::BLOCK_CODE_INLINE,
            self::BLOCK_CODE_BLOCK,
            self::TABLE,
            self::IMAGE,
            self::LINK,
            self::CLEAR,
            self::LOGGER,
            self::MODE_TOGGLE,
            self::FULL_SCREEN,
            self::TAB_INSERT,
        ];
    }
}

