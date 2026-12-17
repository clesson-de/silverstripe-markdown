import React from 'react';
import ReactDOM from 'react-dom/client';
import MdEditor from 'react-markdown-editor-lite';
import MarkdownEditorField from './components/MarkdownEditor';
import './styles/markdown-editor.scss';

/** Locale name under which the CMS translations are registered in the editor. */
const EDITOR_LOCALE = 'silverstripe';

/**
 * Registers the translated editor texts delivered by the PHP field and activates them.
 *
 * The editor's locale is global, so every field on the page shares the same texts.
 *
 * @param {object} translations - Editor locale keys mapped to translated texts.
 */
const applyEditorTranslations = (translations) => {
    MdEditor.addLocale(EDITOR_LOCALE, translations);
    MdEditor.useLocale(EDITOR_LOCALE);
};

/**
 * Mounts a React MarkdownEditorField into every .markdown-editor__mount
 * container that appears in the DOM, using jQuery Entwine.
 */
jQuery.entwine('ss', ($) => {
    $('.markdown-editor__mount').entwine({
        /**
         * Called when the mount container is added to the DOM.
         * Creates a React root and renders the Markdown editor.
         */
        onmatch() {
            const container = this[0];
            const editorId = container.dataset.editorId;
            const rows = parseInt(container.dataset.rows, 10) || 15;
            const previewOnly = container.dataset.previewOnly === '1' || container.dataset.previewOnly === 'true';
            const toolbarButtons = container.dataset.toolbarButtons
                ? JSON.parse(container.dataset.toolbarButtons)
                : null;
            const textarea = document.getElementById(editorId + '_textarea');
            const initialValue = container.dataset.initialValue
                ? JSON.parse(container.dataset.initialValue)
                : '';

            if (container.dataset.translations) {
                applyEditorTranslations(JSON.parse(container.dataset.translations));
            }

            const root = ReactDOM.createRoot(container);
            container._reactRoot = root;

            root.render(
                React.createElement(MarkdownEditorField, {
                    initialValue: initialValue,
                    rows: rows,
                    previewOnly: previewOnly,
                    toolbarButtons: toolbarButtons,
                    onChange: (text) => {
                        if (textarea) {
                            textarea.value = text;
                        }
                    },
                })
            );

            this._super();
        },

        /**
         * Called when the mount container is removed from the DOM.
         * Cleans up the React root.
         */
        onunmatch() {
            const container = this[0];

            if (container._reactRoot) {
                container._reactRoot.unmount();
                delete container._reactRoot;
            }

            this._super();
        },
    });
});

