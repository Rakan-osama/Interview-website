export function el(tag = 'div', cls = '', text = '') {
    const n = document.createElement(tag);
    n.className = cls;
    if (text) n.textContent = text;
    return n;
}
export function button(title, icon, action, show = false) {
    const b = el('button');
    b.type = 'button';
    b.title = title;
    b.ariaLabel = title;
    if (icon) b.append(el('i', 'bi bi-' + icon));
    if (show || !icon) b.append(document.createTextNode((icon ? ' ' : '') + title));
    b.onclick = (e) => {
        e.preventDefault();
        action(e);
    };
    return b;
}
export function field(label, value, change, options = null) {
    const wrap = el('label', 'nw-field', label);
    const input = el(Array.isArray(options) ? 'select' : options === 'area' ? 'textarea' : 'input');
    if (Array.isArray(options))
        for (let choice of options)
            input.append(new Option(...(Array.isArray(choice) ? choice : [choice, choice])));
    else if (options && options !== 'area') input.type = options;
    input.value = value ?? '';
    input.oninput = () => change(input.value);
    wrap.append(input);
    return wrap;
}
export function modal(title, wide = false) {
    const box = el('dialog', 'nw nw-modal' + (wide ? ' wide' : ''));
    const top = el('div', 'nw-modal-top');
    top.append(
        el('strong', '', title),
        button('Close', 'x-lg', () => box.close()),
    );
    const body = el('div', 'nw-modal-body');
    box.append(top, body);
    box.onclose = () => box.remove();
    document.body.append(box);
    box.showModal();
    return { box, body, top };
}
export async function request(path, method = 'GET', data = null) {
    const headers = {
        Accept: 'application/json',
        'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value,
    };
    if (data && !(data instanceof FormData)) {
        headers['Content-Type'] = 'application/json';
        data = JSON.stringify(data);
    }
    const result = await fetch('/notes/' + path, { headers, method, body: data });
    const response = await result.json().catch(() => ({}));
    if (!result.ok)
        throw Object.assign(Error(response.message || 'Request failed (' + result.status + ')'), {
            status: result.status,
            response,
        });
    return response;
}
export function download(name, value, type = 'text/plain') {
    const a = el('a');
    a.download = name;
    a.href = URL.createObjectURL(new Blob([value], { type }));
    a.click();
    setTimeout(() => URL.revokeObjectURL(a.href), 5000);
}
export function fullscreen(dom) {
    if (document.fullscreenElement) document.exitFullscreen();
    else dom.requestFullscreen().catch(() => dom.classList.toggle('nw-full'));
}
export function choose(accept, callback, multiple = false) {
    const i = el('input');
    i.type = 'file';
    i.multiple = multiple;
    i.accept = accept;
    i.onchange = () => callback([...i.files]);
    i.click();
}
export const languages =
    'php blade javascript typescript sql html css json yaml xml python java bash powershell dockerfile text'.split(
        ' ',
    );
export const colors = [
    '#ffffff',
    '#e7ddff',
    '#d7eaff',
    '#cef8ea',
    '#ffefca',
    '#ffdee5',
    '#fce0f7',
    '#daf3fa',
];
export const tones = {
    Definition: ['book', '#2563eb'],
    'Key Idea': ['lightbulb', '#2563eb'],
    Information: ['info-circle', '#2563eb'],
    Important: ['star', '#b45309'],
    Warning: ['exclamation-circle', '#b45309'],
    'Common Mistake': ['x-octagon', '#dc2626'],
    'Best Practice': ['check-circle', '#15803d'],
    'Pro Tip': ['lightbulb', '#15803d'],
    'Real-world Example': ['diagram-3', '#7144ce'],
    'Interview Question': ['question-circle', '#be185d'],
    'Performance Note': ['speedometer2', '#7144ce'],
    'Security Note': ['shield-lock', '#dc2626'],
    'Database Note': ['database', '#0f766e'],
    Summary: ['list-check', '#7144ce'],
};
export const safeColor = (v, fallback = '#5942ea') => (/^#[a-f0-9]{6}$/i.test(v) ? v : fallback);
export function calloutHeader(dom, d) {
    const [icon, c] = tones[d.kind] || tones.Information;
    dom.style.setProperty('--tone', safeColor(d.color, c));
    const title = el('strong', 'nw-call-title');
    title.append(
        el('i', 'bi bi-' + (d.icon || icon)),
        document.createTextNode(d.title || d.kind || 'Information'),
    );
    return title;
}
export const atoms = [
    'codePanel',
    'diagram',
    'mermaid',
    'api',
    'jsonView',
    'terminal',
    'question',
    'flashcard',
    'hiddenAnswer',
    'media',
    'attachment',
    'comparison',
];
export const names = {
    codePanel: 'Code',
    diagram: 'Flowchart',
    mermaid: 'Mermaid',
    api: 'API endpoint',
    jsonView: 'JSON viewer',
    terminal: 'Terminal output',
    question: 'Interview question',
    flashcard: 'Flashcard',
    hiddenAnswer: 'Hidden answer',
    media: 'Image',
    attachment: 'File attachment',
    comparison: 'Comparison',
};
export const uid = () => crypto.randomUUID();
