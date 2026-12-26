import { el, button, download, fullscreen, names, safeColor, modal } from './ui';
export function codeBlock(dom, d) {
    const card = el('div', 'snippet nw-code');
    card.dataset.snippet = '';
    card.dataset.language = d.language === 'text' ? 'plaintext' : d.language || 'php';
    const tools = el('div', 'code-tools'),
        status = el('span');
    status.setAttribute('role', 'status');
    const copy = button('Copy code', 'copy', () => {}, true);
    copy.dataset.copy = '';
    tools.append(
        el('b', 'nw-lang', (d.language || 'text').toUpperCase()),
        el('span', 'me-auto', d.filename || d.title || 'Code'),
        status,
        copy,
        button('Download', 'download', () => download(d.filename || 'code.txt', d.source || '')),
        button('Fullscreen code', 'arrows-fullscreen', () => fullscreen(card)),
    );
    const pre = el('pre'),
        code = el('code', '', d.source);
    pre.append(code);
    card.append(tools, pre);
    dom.append(card);
    if (d.description) dom.append(el('p', '', d.description));
}
function jsonTree(v, key = '', depth = 0) {
    if (depth > 30) return el('div', 'nw-value', key + 'Expand in raw view');
    if (!v || typeof v !== 'object') return el('div', 'nw-value', key + JSON.stringify(v));
    const tree = el('details');
    tree.open = depth < 2;
    tree.append(
        el('summary', '', key + (Array.isArray(v) ? 'Array' : 'Object') + ' (' + Object.keys(v).length + ')'),
    );
    const fill = () => {
        if (tree.childElementCount > 1) return;
        const entries = Object.entries(v);
        for (const [k, child] of entries.slice(0, 1000)) tree.append(jsonTree(child, k + ': ', depth + 1));
        if (entries.length > 1000)
            tree.append(el('small', '', 'Additional entries are available in raw view.'));
    };
    if (tree.open) fill();
    else
        tree.ontoggle = () => {
            if (tree.open) fill();
        };
    return tree;
}
export function paint(dom, type, d, id) {
    dom.replaceChildren();
    if (type === 'codePanel') return codeBlock(dom, d);
    if (d.title) dom.append(el('strong', 'nw-label', d.title));
    if (type === 'media') {
        const img = el('img');
        img.loading = 'lazy';
        img.alt = d.alt || d.name || '';
        img.referrerPolicy = 'no-referrer';
        if (d.file) img.src = '/notes/' + id + '/files/' + d.file;
        else if (/^https:\/\//.test(d.url)) img.src = d.url;
        img.style.width = Math.max(5, Math.min(+d.width || 100, 100)) + '%';
        dom.style.textAlign = d.alignment || 'center';
        const expand = () => {
            const { body } = modal(img.alt || 'Image', true);
            const clone = img.cloneNode();
            clone.style.width = '100%';
            body.append(clone);
        };
        img.onclick = expand;
        img.tabIndex = 0;
        img.onkeydown = (e) => {
            if (e.key === 'Enter') expand();
        };
        dom.append(img, el('figcaption', '', d.caption));
    } else if (type === 'attachment') {
        const link = el('a', '', d.name);
        link.href = '/notes/' + id + '/files/' + d.file + '?download=1';
        link.download = d.name;
        dom.append(link);
    } else if (type === 'jsonView') {
        const area = el('div', 'nw-json');
        let json;
        try {
            json = JSON.parse(d.source);
        } catch (e) {
            dom.append(el('p', 'nw-validation', e.message));
            return;
        }
        const raw = () => {
            area.replaceChildren();
            codeBlock(area, { language: 'json', source: d.source });
        };
        const pretty = () => area.replaceChildren(jsonTree(json));
        dom.append(
            button('Tree', 'diagram-3', pretty, true),
            button('Raw', 'code', raw, true),
            button('Copy JSON', 'copy', () => navigator.clipboard.writeText(d.source), true),
            area,
        );
        pretty();
    } else if (type === 'terminal')
        codeBlock(dom, { language: 'bash', filename: 'Terminal', source: d.source });
    else if (type === 'api') {
        dom.append(el('b', 'nw-http ' + d.method, (d.method || 'GET') + ' ' + (d.url || '')));
        for (const [k, l] of Object.entries({
            description: 'Description',
            auth: 'Authentication',
            headers: 'Request headers',
            request: 'Request body',
            response: 'Response example',
            codes: 'Status codes',
        }))
            if (d[k]) dom.append(el('strong', 'd-block', l), el('pre', '', d[k]));
    } else if (type === 'comparison') {
        const row = el('div', 'nw-columns');
        for (const k of ['left', 'right']) {
            const col = el('div', 'nw-column');
            col.append(el('strong', '', d[k + 'Title']), el('p', '', d[k]));
            row.append(col);
        }
        dom.append(row);
    } else if (['question', 'hiddenAnswer', 'flashcard'].includes(type)) {
        if (d.topic || d.difficulty)
            dom.append(el('small', 'nw-label', [d.topic, d.difficulty].filter(Boolean).join(' · ')));
        dom.append(el('h4', '', d.front || d.question || d.title || names[type]));
        const answer = el('div', 'nw-answer', d.back || d.answer || '');
        answer.hidden = true;
        if (d.explanation) answer.append(el('p', '', d.explanation));
        const toggle = button(
            type === 'flashcard' ? 'Flip card' : 'Reveal answer',
            'eye',
            () => {
                answer.hidden = !answer.hidden;
                toggle.textContent = answer.hidden ? 'Reveal answer' : 'Hide answer';
            },
            true,
        );
        dom.append(toggle, answer);
    }
}
