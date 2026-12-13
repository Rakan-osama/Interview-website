document.querySelectorAll('textarea[data-code]').forEach(field => {
    const editor = CodeMirror.fromTextArea(field, {
        mode: field.dataset.code,
        lineNumbers: true,
        screenReaderLabel: field.getAttribute('aria-label') || 'Code',
        extraKeys: { Esc: editor => editor.getInputField().blur() }
    });
    const details = field.closest('details');
    details?.addEventListener('toggle', () => {
        if (details.open) editor.refresh();
    });
});
