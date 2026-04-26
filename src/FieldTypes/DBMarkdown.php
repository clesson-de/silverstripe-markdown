<?php

declare(strict_types=1);

namespace Clesson\Silverstripe\Markdown\FieldTypes;

use Clesson\Silverstripe\Markdown\Forms\MarkdownEditorField;
use Clesson\Silverstripe\Markdown\Helpers\MarkdownParser;
use SilverStripe\Forms\FormField;
use SilverStripe\Model\ModelData;
use SilverStripe\ORM\FieldType\DBComposite;

/**
 * Composite database field for Markdown content.
 *
 * Stores three columns:
 * - Markdown: the raw Markdown source
 * - HTML: the rendered HTML output
 * - Plain: a plain-text representation (stripped of all markup)
 *
 * When the Markdown value is set, HTML and Plain are automatically generated.
 *
 * Usage in $db: 'Content' => 'Markdown'
 *
 * @package Clesson\Silverstripe\Markdown
 * @subpackage FieldTypes
 */
class DBMarkdown extends DBComposite
{
    /**
     * @inheritdoc
     */
    private static array $composite_db = [
        'Markdown' => 'Text',
        'HTML' => 'Text',
        'Plain' => 'Text',
    ];

    /**
     * Returns the raw Markdown source.
     *
     * @return string|null
     */
    public function getMarkdown(): ?string
    {
        return $this->getField('Markdown');
    }

    /**
     * Returns the rendered HTML.
     *
     * @return string|null
     */
    public function getHTML(): ?string
    {
        return $this->getField('HTML');
    }

    /**
     * Returns the plain-text representation.
     *
     * @return string|null
     */
    public function getPlain(): ?string
    {
        return $this->getField('Plain');
    }

    /**
     * Sets the Markdown source and regenerates HTML and Plain.
     *
     * @param string|null $markdown
     * @return static
     */
    public function setMarkdown(?string $markdown): static
    {
        $this->setField('Markdown', $markdown);

        return $this;
    }

    /**
     * Intercepts field writes to regenerate HTML/Plain when Markdown changes.
     *
     * @param string $field
     * @param mixed $value
     * @return static
     */
    public function setField(string $fieldName, mixed $value, bool $markChanged = true): static
    {
        parent::setField($fieldName, $value, $markChanged);

        if ($fieldName === 'Markdown') {
            $this->regenerate($value);
        }

        return $this;
    }

    /**
     * Sets the value from form input or database.
     *
     * Accepts a string (raw Markdown) or an array with Markdown/HTML/Plain keys.
     *
     * @param mixed $value
     * @param array|null $record
     * @param bool $markChanged
     * @return static
     */
    public function setValue(mixed $value, ModelData|array|null $record = null, bool $markChanged = true): static
    {
        if (is_string($value)) {
            parent::setValue(
                ['Markdown' => $value, 'HTML' => '', 'Plain' => ''],
                $record,
                $markChanged
            );
            $this->regenerate($value);

            return $this;
        }

        parent::setValue($value, $record, $markChanged);

        return $this;
    }

    /**
     * Renders the HTML representation for template output.
     *
     * @return string
     */
    public function forTemplate(): string
    {
        return $this->getHTML() ?? '';
    }

    /**
     * Returns a MarkdownEditorField for CMS form scaffolding.
     *
     * @param string|null $title
     * @param array $params
     * @return FormField
     */
    public function scaffoldFormField(?string $title = null, array $params = []): FormField
    {
        return MarkdownEditorField::create($this->name, $title);
    }

    /**
     * Checks whether the field has a non-empty value.
     *
     * @return bool
     */
    public function exists(): bool
    {
        $md = $this->getMarkdown();

        return $md !== null && trim($md) !== '';
    }

    /**
     * Regenerates HTML and Plain from the given Markdown source.
     *
     * @param string|null $markdown
     * @return void
     */
    private function regenerate(?string $markdown): void
    {
        if ($markdown === null || trim($markdown) === '') {
            parent::setField('HTML', '');
            parent::setField('Plain', '');

            return;
        }

        parent::setField('HTML', MarkdownParser::toHtml($markdown));
        parent::setField('Plain', MarkdownParser::toPlain($markdown));
    }
}




