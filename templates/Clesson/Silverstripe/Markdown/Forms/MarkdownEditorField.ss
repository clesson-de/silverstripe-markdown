<div class="field markdown-editor $extraClass" id="$ID">
    <% if $Title %><label class="left" for="{$ID}_textarea">$Title</label><% end_if %>
    <div class="middleColumn">
        <% if $isReadonly %>
            <div class="markdown-editor__preview readonly">$Value.RAW</div>
        <% else %>
            <textarea
                name="$Name"
                id="{$ID}_textarea"
                class="markdown-editor__textarea"
                rows="$Rows"
                style="display:none"
                $AttributesHTML
            ></textarea>
            <div
                class="markdown-editor__mount"
                data-editor-id="{$ID}"
                data-rows="$Rows"
                data-preview-only="$PreviewOnly"
                data-initial-value="$InitialValueJSON.ATT"
                data-translations="$EditorTranslationsJSON.ATT"
                <% if $ToolbarButtonsJSON %>data-toolbar-buttons="$ToolbarButtonsJSON.ATT"<% end_if %>
            ></div>
        <% end_if %>
    </div>
</div>

