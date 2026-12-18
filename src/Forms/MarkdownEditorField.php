<?php

declare(strict_types=1);

namespace Clesson\Silverstripe\Markdown\Forms;

use Clesson\Silverstripe\Markdown\FieldTypes\DBMarkdown;
use SilverStripe\Forms\FormField;
use SilverStripe\ORM\DataObjectInterface;

/**
 * Markdown editor form field for the Silverstripe CMS.
 *
 * Renders a hidden textarea and a container div. The bundled JavaScript
 * uses jQuery Entwine to detect the container and mounts a React-based
 * Markdown editor (react-markdown-editor-lite) into it, syncing its
 * value back to the hidden textarea for form submission.
 *
 * Works with the DBMarkdown composite field: reads/writes the Markdown sub-field.
 *
 * @package Clesson\Silverstripe\Markdown
 * @subpackage Forms
 */
class MarkdownEditorField extends FormField
{
    /** Height of the editor in textarea rows unless setRows() is used. */
    private const DEFAULT_ROWS = 15;

    /**
     * Casting for template accessors.
     *
     * ValueForTextarea must be cast as HTMLFragment so the template engine
     * does not apply nl2br() which would inject <br /> into the Markdown source.
     *
     * @inheritdoc
     */
    private static array $casting = [
        'ValueForTextarea' => 'HTMLFragment',
        'InitialValueJSON' => 'HTMLFragment',
        'EditorTranslationsJSON' => 'HTMLFragment',
    ];

    /**
     * Number of textarea rows (used to calculate editor height).
     */
    protected int $rows = self::DEFAULT_ROWS;

    /**
     * Whether to show the editor in preview-only mode (no editing, no toolbar).
     */
    protected bool $previewOnly = false;

    /**
     * List of toolbar buttons to display (plugin names for react-markdown-editor-lite).
     *
     * When empty (default), all buttons are shown. Pass an array of
     * {@see \Clesson\Silverstripe\Markdown\Constants\MarkdownToolbarButton} constants
     * to restrict and order the toolbar.
     *
     * @var array<string>
     */
    protected array $toolbarButtons = [];

    /**
     * Set the number of visible rows.
     *
     * @param int $rows
     * @return static
     */
    public function setRows(int $rows): static
    {
        $this->rows = $rows;

        return $this;
    }

    /**
     * Get the number of visible rows.
     *
     * @return int
     */
    public function getRows(): int
    {
        return $this->rows;
    }

    /**
     * Set preview-only mode.
     *
     * In this mode the editor shows only the rendered HTML preview
     * with the toolbar collapsed. The user cannot edit the content.
     *
     * @param bool $previewOnly
     * @return static
     */
    public function setPreviewOnly(bool $previewOnly): static
    {
        $this->previewOnly = $previewOnly;

        return $this;
    }

    /**
     * Whether preview-only mode is enabled.
     *
     * @return bool
     */
    public function getPreviewOnly(): bool
    {
        return $this->previewOnly;
    }

    /**
     * Set the toolbar buttons to display.
     *
     * Pass an array of {@see \Clesson\Silverstripe\Markdown\Constants\MarkdownToolbarButton}
     * constants. The buttons will appear in the given order.
     * An empty array (default) shows all buttons.
     *
     * @param array<string> $buttons
     * @return static
     */
    public function setToolbarButtons(array $buttons): static
    {
        $this->toolbarButtons = $buttons;

        return $this;
    }

    /**
     * Get the configured toolbar buttons.
     *
     * @return array<string>
     */
    public function getToolbarButtons(): array
    {
        return $this->toolbarButtons;
    }

    /**
     * Returns the toolbar buttons as a JSON-encoded string for use in templates.
     *
     * @return string
     */
    public function getToolbarButtonsJSON(): string
    {
        if (empty($this->toolbarButtons)) {
            return '';
        }

        return json_encode($this->toolbarButtons, JSON_UNESCAPED_SLASHES);
    }

    /**
     * Sets the value from the submitted form data or from the record.
     *
     * When loaded from a record, the value is a DBMarkdown object — extract
     * the raw Markdown string. When submitted from a form, it may be a plain
     * string or an array with a Markdown key.
     *
     * @param mixed $value
     * @param mixed $data
     * @return static
     */
    public function setValue(mixed $value, mixed $data = null): static
    {
        if ($value instanceof DBMarkdown) {
            $value = $value->getMarkdown() ?? '';
        } elseif (is_array($value) && isset($value['Markdown'])) {
            $value = $value['Markdown'];
        }

        return parent::setValue($value, $data);
    }

    /**
     * Saves the field value into the DataObject.
     *
     * Sets the composite DBMarkdown field directly so that HTML and Plain
     * sub-fields are regenerated automatically.
     *
     * @param DataObjectInterface $record
     * @return void
     */
    public function saveInto(DataObjectInterface $record): void
    {
        $name = $this->getName();
        $value = $this->dataValue();

        // Strip any <br /> or <br> tags that may have been injected by
        // browser paste handling or template rendering.
        if (is_string($value)) {
            $value = preg_replace('#<br\s*/?>#i', '', $value);
        }

        $record->setField($name, $value);
    }

    /**
     * Return a readonly version of this field.
     *
     * @return FormField
     */
    public function performReadonlyTransformation(): FormField
    {
        $field = clone $this;
        $field->setReadonly(true);

        return $field;
    }

    /**
     * Returns the field value HTML-encoded for use inside a textarea element.
     *
     * Uses htmlspecialchars() instead of the default template casting which
     * applies nl2br() and would inject <br /> tags into the Markdown source.
     *
     * @return string
     */
    public function getValueForTextarea(): string
    {
        return htmlspecialchars((string) $this->dataValue(), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Returns the raw Markdown value as a JSON-encoded string.
     *
     * JSON encoding preserves newlines as \n escape sequences and is immune
     * to Silverstripe's template casting which would apply nl2br().
     *
     * @return string
     */
    public function getInitialValueJSON(): string
    {
        return json_encode((string) $this->dataValue(), JSON_UNESCAPED_UNICODE);
    }

    /**
     * Returns the translated editor texts, keyed by the locale keys of react-markdown-editor-lite.
     *
     * The editor ships English and Chinese texts only. These translations come from the
     * module's language files, so the toolbar follows the CMS user's locale.
     *
     * @return array<string, string>
     */
    public function getEditorTranslations(): array
    {
        return [
            'clearTip' => _t(__CLASS__ . '.CLEAR_TIP', 'Clear all content?'),
            'btnHeader' => _t(__CLASS__ . '.BTN_HEADER', 'Heading'),
            'btnClear' => _t(__CLASS__ . '.BTN_CLEAR', 'Clear'),
            'btnBold' => _t(__CLASS__ . '.BTN_BOLD', 'Bold'),
            'btnItalic' => _t(__CLASS__ . '.BTN_ITALIC', 'Italic'),
            'btnUnderline' => _t(__CLASS__ . '.BTN_UNDERLINE', 'Underline'),
            'btnStrikethrough' => _t(__CLASS__ . '.BTN_STRIKETHROUGH', 'Strikethrough'),
            'btnUnordered' => _t(__CLASS__ . '.BTN_UNORDERED', 'Bulleted list'),
            'btnOrdered' => _t(__CLASS__ . '.BTN_ORDERED', 'Numbered list'),
            'btnQuote' => _t(__CLASS__ . '.BTN_QUOTE', 'Quote'),
            'btnLineBreak' => _t(__CLASS__ . '.BTN_LINE_BREAK', 'Horizontal line'),
            'btnInlineCode' => _t(__CLASS__ . '.BTN_INLINE_CODE', 'Inline code'),
            'btnCode' => _t(__CLASS__ . '.BTN_CODE', 'Code block'),
            'btnTable' => _t(__CLASS__ . '.BTN_TABLE', 'Table'),
            'btnImage' => _t(__CLASS__ . '.BTN_IMAGE', 'Image'),
            'btnLink' => _t(__CLASS__ . '.BTN_LINK', 'Link'),
            'btnUndo' => _t(__CLASS__ . '.BTN_UNDO', 'Undo'),
            'btnRedo' => _t(__CLASS__ . '.BTN_REDO', 'Redo'),
            'btnFullScreen' => _t(__CLASS__ . '.BTN_FULL_SCREEN', 'Full screen'),
            'btnExitFullScreen' => _t(__CLASS__ . '.BTN_EXIT_FULL_SCREEN', 'Exit full screen'),
            'btnModeEditor' => _t(__CLASS__ . '.BTN_MODE_EDITOR', 'Show editor only'),
            'btnModePreview' => _t(__CLASS__ . '.BTN_MODE_PREVIEW', 'Show preview only'),
            'btnModeAll' => _t(__CLASS__ . '.BTN_MODE_ALL', 'Show editor and preview'),
            'selectTabMap' => _t(__CLASS__ . '.SELECT_TAB_MAP', 'Input when pressing the Tab key'),
            'tab' => _t(__CLASS__ . '.TAB', 'Tab'),
            'spaces' => _t(__CLASS__ . '.SPACES', 'Spaces'),
        ];
    }

    /**
     * Returns the translated editor texts as a JSON-encoded string for use in templates.
     *
     * @return string
     */
    public function getEditorTranslationsJSON(): string
    {
        return json_encode($this->getEditorTranslations(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Field type identifier used in templates.
     *
     * @return string
     */
    public function Type(): string
    {
        return 'markdown-editor';
    }
}



