document.querySelectorAll('textarea[data-code]').forEach(field => {
    CodeMirror.fromTextArea(field, {
        mode: field.dataset.code,
        lineNumbers: true,
        screenReaderLabel: field.getAttribute('aria-label') || 'Code',
        extraKeys: { Esc: editor => editor.getInputField().blur() }
    });
});
