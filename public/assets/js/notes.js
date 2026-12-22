(() => {
    const init = editor => {
        const form = editor.closest('form');
        const body = editor.querySelector('[name=body]');
        const tags = editor.querySelector('[name=tags]');
        const chips = editor.querySelector('[data-tag-preview]');
        const tools = editor.querySelector('.note-tools');
        const preview = editor.querySelector('[data-preview]');
        const toggle = editor.querySelector('[data-preview-toggle]');
        const error = editor.querySelector('[data-editor-error]');
        const language = editor.querySelector('[data-language-select]');
        const counter = editor.querySelector('[data-counter]');
        const expand = form.querySelector('[data-expand-note]');
        if (expand) {
            const rows = body.rows;
            expand.textContent = 'Expand editor';
            expand.addEventListener('click', event => {
                event.preventDefault();
                const expanded = body.rows === rows;
                body.rows = expanded ? 22 : rows;
                expand.textContent = expanded ? 'Compact editor' : 'Expand editor';
                if (preview.hidden) body.focus({preventScroll:true});
            });
        }
        const count = () => counter.textContent = body.value.length.toLocaleString() + ' / 20,000';
        const tick = String.fromCharCode(96);
        const labels = () => [...new Set(tags.value.split(',').map(s => s.trim().toLowerCase()).filter(Boolean))];
        function showTags() {
            chips.replaceChildren();
            for (const name of labels()) {
                const chip = document.createElement('button');
                chip.type = 'button';
                chip.className = 'note-tag';
                chip.textContent = name + ' ×';
                chip.setAttribute('aria-label', 'Remove tag ' + name);
                chip.onclick = () => {
                    tags.value = labels().filter(t => t !== name).join(', ');
                    showTags();
                    tags.focus();
                };
                chips.append(chip);
            }
        }
        tags.addEventListener('input', showTags);
        tags.addEventListener('keydown', event => {
            if (event.key !== 'Enter' || event.isComposing) return;
            event.preventDefault();
            if (labels().length) tags.value = labels().join(', ') + ', ';
            showTags();
        });
        showTags();
        count();
        tools.hidden = toggle.hidden = false;
        body.addEventListener('input', count);

        function replace(start, end, text, offset = text.length, length = 0) {
            if (body.value.length - end + start + text.length > body.maxLength) {
                error.textContent = 'The formatted note would exceed 20,000 characters.';
                return;
            }
            error.textContent = '';
            body.focus({preventScroll:true});
            body.setSelectionRange(start, end);
            // Keep toolbar edits in the native undo history where supported.
            if (!document.execCommand('insertText', false, text)) {
                body.setRangeText(text, start, end, 'end');
            }
            body.setSelectionRange(start + offset, start + offset + length);
            count();
        }
        function format(action) {
            const {value, selectionStart:start, selectionEnd:end} = body;
            const selected = value.slice(start, end);
            if (action === 'undo' || action === 'redo') {
                body.focus();
                document.execCommand(action);
                return;
            }
            const mark = {bold:'**', italic:'*', strike:'~~', inline:tick}[action];
            if (mark) {
                const word = selected || (action === 'inline' ? 'code' : 'text');
                if (start >= mark.length && value.slice(start-mark.length,start) === mark && value.startsWith(mark,end)) {
                    replace(start-mark.length, end+mark.length, selected, 0, selected.length);
                } else {
                    replace(start, end, mark+word+mark, mark.length, word.length);
                }
                return;
            }
            if (action === 'link') {
                const text = selected || 'Link text';
                replace(start, end, '['+text+'](https://)', text.length+3, 8);
                return;
            }
            const before = start && value[start-1] !== '\n' ? '\n\n' : '';
            const after = end < value.length && value[end] !== '\n' ? '\n\n' : '\n';
            if (action === 'block') {
                const fence = tick.repeat(Math.max(3, ...(selected.match(/\x60+/g) || []).map(s => s.length+1)));
                const lead = before + fence + language.value + '\n';
                replace(start, end, lead+selected+'\n'+fence+after, lead.length, selected.length);
                return;
            }
            if (action === 'table' || action === 'rule') {
                const block = action === 'table' ? '| Column | Value |\n| --- | --- |\n| Item | Detail |' : '---';
                replace(start, end, before+block+after);
                return;
            }
            const from = start ? value.lastIndexOf('\n', start-1)+1 : 0;
            const to = value.indexOf('\n', selected.endsWith('\n') ? end-1 : end);
            const lines = value.slice(from,to < 0 ? value.length : to).split('\n');
            const prefix = {heading:'## ', bullet:'- ', check:'- [ ] ', quote:'> '}[action];
            const marked = lines.every(s => action === 'number' ? /^\d+\. /.test(s) : s.startsWith(prefix));
            const next = lines.map((line,i) => marked
                ? line.replace(/^(?:## |> |- \[[x ]\] |- |\d+\. )/i,'')
                : (prefix || (i+1)+'. ')+line).join('\n');
            replace(from, to < 0 ? value.length : to, next, selected ? 0 : next.length, selected ? next.length : 0);
        }
        tools.addEventListener('click', event => {
            const button = event.target.closest('[data-format]');
            if (button) format(button.dataset.format);
        });
        body.addEventListener('keydown', event => {
            if (event.isComposing) return;
            const action = {b:'bold', i:'italic', k:'link'}[event.key.toLowerCase()];
            if ((event.ctrlKey || event.metaKey) && action) {
                event.preventDefault();
                format(action);
                return;
            }
            if (event.key !== 'Enter' || event.shiftKey || body.selectionStart !== body.selectionEnd) return;
            const pos = body.selectionStart;
            const line = body.value.slice(0, pos).split('\n').pop();
            const match = line.match(/^(\s*)(- \[[ x]\] |[-*] |(\d+)\. )(.*)$/i);
            if (!match || (body.value.slice(0,pos).match(/^\x60{3,}/gm) || []).length % 2) return;
            event.preventDefault();
            const next = match[3] ? (Number(match[3])+1)+'. ' : match[2].replace(/\[x\]/i,'[ ]');
            if (!match[4].trim()) replace(pos-line.length,pos,'');
            else replace(pos,pos,'\n'+match[1]+next);
        });

        toggle.addEventListener('click', async () => {
            if (!preview.hidden) {
                preview.hidden = true;
                body.hidden = tools.hidden = false;
                toggle.setAttribute('aria-pressed','false');
                toggle.querySelector('span').textContent = 'Preview';
                body.focus();
                return;
            }
            if (!body.value.trim()) {
                body.focus();
                error.textContent = 'Write something to preview it.';
                return;
            }
            const content = body.value;
            toggle.disabled = true;
            error.textContent = '';
            try {
                const response = await fetch(editor.dataset.previewUrl, {
                    method:'POST', headers:{Accept:'application/json'},
                    body:new URLSearchParams({_token:form.elements._token.value, body:content})
                });
                if (!response.ok || response.redirected) throw Error();
                const html = await response.text();
                if (content !== body.value) return;
                preview.innerHTML = html;
                body.hidden = tools.hidden = true;
                preview.hidden = false;
                toggle.setAttribute('aria-pressed','true');
                toggle.querySelector('span').textContent = 'Write';
            } catch {
                error.textContent = 'Preview unavailable. Your text is still here.';
            } finally {
                toggle.disabled = false;
            }
        });
    };
    document.querySelectorAll('[data-note-editor]').forEach(init);
    document.addEventListener('notes-refreshed', event => init(event.target.querySelector('[data-note-editor]')));

    const track = document.querySelector('#note-track');
    const lesson = document.querySelector('#note-lesson');
    if (track && lesson) {
        const filter = () => {
            const parent = lesson.selectedOptions[0]?.parentElement.dataset.track;
            if (track.value && parent && track.value !== parent) lesson.value = '';
            for (const group of lesson.querySelectorAll('optgroup')) {
                group.hidden = group.disabled = Boolean(track.value && group.dataset.track !== track.value);
            }
        };
        track.addEventListener('change', filter);
        lesson.addEventListener('change', () => {
            if (lesson.value) track.value = lesson.selectedOptions[0].parentElement.dataset.track;
            filter();
        });
        filter();
    }
})();
