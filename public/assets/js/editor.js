function initializeCodeEditor(container) {
    if (container.querySelector('.CodeMirror')) return;
    const field = container.querySelector('textarea[data-code]');
    const toolbar = container.querySelector('[data-editor-toolbar]');
    const copy = container.querySelector('[data-editor-copy]');
    const edit = container.querySelector('[data-editor-edit]');
    const reset = container.querySelector('[data-editor-reset]');
    const status = container.querySelector('[data-editor-status]');
    const initialValue = field.value;
    const focused = document.activeElement === field;
    const cursor = field.selectionStart;
    const selection = field.selectionEnd;
    const php = container.dataset.language === 'php';
    const indent = instance => {
        if (instance.somethingSelected()) {
            instance.indentSelection('add');
        } else {
            instance.replaceSelection(' '.repeat(instance.getOption('indentUnit')), 'end', '+input');
        }
    };
    const phpKeys = {Tab: indent, 'Shift-Tab': instance => instance.indentSelection('subtract')};
    const editor = CodeMirror.fromTextArea(field, {
        mode: field.dataset.code,
        lineNumbers: true,
        smartIndent: true,
        matchBrackets: true,
        theme: 'workspace-code',
        readOnly: field.readOnly,
        indentUnit: 4,
        tabSize: 4,
        screenReaderLabel: field.getAttribute('aria-label'),
        extraKeys: {
            Tab: false,
            'Shift-Tab': false,
            ...(php && !field.readOnly ? phpKeys : {}),
            Esc: instance => {
                const dialog = container.closest('dialog');
                if (dialog) dialog.close();
                else instance.getInputField().blur();
            },
        },
    });

    editor.setSize(null, Math.min(420, Math.max(112, editor.lineCount() * 23 + 24)));
    if (focused) {
        editor.setSelection(editor.posFromIndex(cursor), editor.posFromIndex(selection));
        editor.focus();
    }
    field.form?.addEventListener('reset', () => {
        requestAnimationFrame(() => editor.setValue(field.value));
    });
    edit?.addEventListener('click', () => {
        editor.setOption('readOnly', false);
        if (php) editor.addKeyMap(phpKeys);
        editor.focus();
        edit.hidden = true;
    });
    reset.addEventListener('click', () => {
        if (!confirm('Discard your edits and restore the original code?')) return;
        editor.setValue(initialValue);
        editor.focus();
        status.textContent = 'Original code restored.';
    });
    const commands = toolbar.querySelectorAll('[data-command]');
    for (const button of commands) {
        button.addEventListener('click', () => {
            editor.execCommand(button.dataset.command);
            editor.focus();
        });
    }
    new ResizeObserver(() => editor.refresh()).observe(editor.getWrapperElement());
    editor.on('change', () => {
        editor.save();
        field.dispatchEvent(new Event('input', {bubbles:true}));
        const history = editor.historySize();
        for (const button of commands) button.disabled = history[button.dataset.command] === 0;
        reset.disabled = editor.getValue() === initialValue;
        status.textContent = '';
    });
    copy.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(editor.getValue());
            status.textContent = 'Code copied.';
        } catch {
            editor.execCommand('selectAll');
            editor.focus();
            status.textContent = 'Code selected. Press Ctrl+C to copy.';
        }
    });
    toolbar.hidden = false;
}

(() => {
    const scripts = new Map();
    function script(path) {
        if (!scripts.has(path)) {
            scripts.set(path, new Promise((resolve, reject) => {
                const el = document.createElement('script');
                el.src = '/assets/vendor/codemirror@5.65.20/' + path + '.js';
                el.onload = resolve;
                el.onerror = reject;
                document.head.append(el);
            }));
        }
        return scripts.get(path);
    }
    const modes = {
        php: 'php', html: 'htmlmixed', blade: 'htmlmixed', json: 'javascript', javascript: 'javascript',
        sql: 'sql', css: 'css', xml: 'xml', bash: 'shell', yaml: 'yaml', powershell: 'powershell', dockerfile: 'dockerfile',
    };
    async function mode(name) {
        if (!name) return;
        if (name === 'php') await Promise.all([mode('htmlmixed'), mode('clike')]);
        if (name === 'htmlmixed') await Promise.all(['xml', 'javascript', 'css'].map(mode));
        if (name === 'dockerfile') await script('addon/mode/simple.min');
        await script('mode/' + name + '/' + name + '.min');
    }
    const blade = () => CodeMirror.defineMode('blade', config => CodeMirror.overlayMode(CodeMirror.getMode(config, 'text/html'), {
        token(stream) {
            if (stream.match(/@\w+/)) return 'keyword';
            if (stream.match(/\$\w+/)) return 'variable';
            if (stream.match(/{{|}}|{!!|!!}/)) return 'bracket';
            stream.next();
            return null;
        }
    }));
    async function prepare(container) {
        const language = container.dataset.language;
        try {
            await script('lib/codemirror.min');
            await Promise.all([script('addon/edit/matchbrackets'), mode(modes[language])]);
            if (language === 'blade') {
                await script('addon/mode/overlay');
                blade();
            }
            if (container.isConnected) initializeCodeEditor(container);
        } catch (error) {
            // Preserve the plain textarea (including its original read-only state).
            console.warn('Code editor could not initialize.', error);
        }
    }
    const observer = new IntersectionObserver(entries => {
        for (const entry of entries) {
            if (entry.isIntersecting) {
                observer.unobserve(entry.target);
                prepare(entry.target);
            }
        }
    });
    function attachEditors(root) {
        for (const container of root.querySelectorAll('[data-editor]')) {
            observer.observe(container);
        }
    }
    attachEditors(document);
    const sheet = document.querySelector('#practice[data-sheet]');
    if (sheet) new MutationObserver(() => attachEditors(sheet)).observe(sheet, {childList:true});
})();
