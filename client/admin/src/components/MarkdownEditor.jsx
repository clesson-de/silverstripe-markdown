import React, { useState } from 'react';
import MdEditor from 'react-markdown-editor-lite';
import MarkdownIt from 'markdown-it';
import 'react-markdown-editor-lite/lib/index.css';

const mdParser = new MarkdownIt();

/**
 * MarkdownEditorField React component for Silverstripe CMS.
 *
 * Renders a Markdown editor with live preview using
 * react-markdown-editor-lite and markdown-it.
 *
 * @param {object} props
 * @param {string} props.initialValue - The initial Markdown content.
 * @param {number} props.rows - Number of rows (controls editor height).
 * @param {boolean} props.previewOnly - Show only the rendered preview (no editing, no toolbar).
 * @param {string[]|null} props.toolbarButtons - List of plugin names to show in the toolbar. Null = all.
 * @param {function} props.onChange - Callback fired with the new Markdown text.
 */
const MarkdownEditorField = ({ initialValue = '', rows = 15, previewOnly = false, toolbarButtons = null, onChange }) => {
    const [value, setValue] = useState(initialValue);

    const handleEditorChange = ({ text }) => {
        // Strip any <br> / <br /> tags that may have been injected by
        // browser paste handling or internal HTML-to-text conversion.
        const cleaned = text.replace(/<br\s*\/?>/gi, '');
        setValue(cleaned);

        if (typeof onChange === 'function') {
            onChange(cleaned);
        }
    };

    const editorHeight = `${rows * 24}px`;

    const viewConfig = previewOnly
        ? { menu: false, md: false, html: true }
        : { menu: true, md: true, html: true };

    const editorProps = {
        value,
        style: { height: editorHeight },
        renderHTML: (text) => mdParser.render(text),
        onChange: handleEditorChange,
        readOnly: previewOnly,
        config: { view: viewConfig },
    };

    if (toolbarButtons) {
        editorProps.plugins = toolbarButtons;
    }

    return (
        <div className="markdown-editor__wrapper">
            <MdEditor {...editorProps} />
        </div>
    );
};


export default MarkdownEditorField;

