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
    public const HEADER = 'header';
    public const BOLD = 'font-bold';
    public const ITALIC = 'font-italic';
    public const UNDERLINE = 'font-underline';
    public const STRIKETHROUGH = 'font-strikethrough';
    public const LIST_UNORDERED = 'list-unordered';
    public const LIST_ORDERED = 'list-ordered';
    public const BLOCK_QUOTE = 'block-quote';
    public const BLOCK_WRAP = 'block-wrap';
    public const BLOCK_CODE_INLINE = 'block-code-inline';
    public const BLOCK_CODE_BLOCK = 'block-code-block';
    public const TABLE = 'table';
    public const IMAGE = 'image';
    public const LINK = 'link';
    public const CLEAR = 'clear';
    public const LOGGER = 'logger';
    public const MODE_TOGGLE = 'mode-toggle';
    public const FULL_SCREEN = 'full-screen';
    public const TAB_INSERT = 'tab-insert';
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

