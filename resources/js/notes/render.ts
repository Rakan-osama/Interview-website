import { el, button, atoms, calloutHeader, safeColor } from './ui';
import { paint } from './blocks';
import { tableText } from './table';
export function render(body, doc, id, options = {}) {
    body.classList.add('nw-content');
    const jobs = [];
    function draw(node) {
        const { type: t, attrs: a = {}, content: children = [] } = node,
            d = a.data || {};
        if (t === 'text') {
            let text = document.createTextNode(node.text);
            for (const mark of node.marks || []) {
                const m = mark.attrs || {},
                    tag =
                        {
                            bold: 'strong',
                            italic: 'em',
                            code: 'code',
                            underline: 'u',
                            strike: 's',
                            highlight: 'mark',
                            link: 'a',
                        }[mark.type] || 'span';
                const wrap = el(tag);
                if (tag === 'a' && /^(https?:\/\/|mailto:|\/notes\/\d+$)/i.test(m.href)) {
                    wrap.href = m.href;
                    wrap.rel = 'noopener noreferrer';
                }
                if (m.color) wrap.style[tag === 'mark' ? 'backgroundColor' : 'color'] = safeColor(m.color);
                if (m.fontSize) wrap.style.fontSize = m.fontSize;
                wrap.append(text);
                text = wrap;
            }
            return text;
        }
        const tag =
            {
                heading: 'h' + a.level,
                paragraph: 'p',
                blockquote: 'blockquote',
                hardBreak: 'br',
                bulletList: 'ul',
                orderedList: 'ol',
                taskList: 'ul',
                taskItem: 'li',
                listItem: 'li',
                horizontalRule: 'hr',
                table: 'table',
                tableRow: 'tr',
                tableCell: 'td',
                tableHeader: 'th',
                toggle: 'details',
            }[t] || 'div';
        const dom = el(tag, t === 'table' ? 'nw-data-table' : 'nw-' + t);
        if (a.id) dom.id = 'block-' + a.id;
        if (a.indent) dom.style.marginInlineStart = a.indent * 1.5 + 'em';
        if (a.textAlign) dom.style.textAlign = a.textAlign;
        if (t === 'orderedList') dom.start = a.start || 1;
        if (t === 'taskList') dom.dataset.type = t;
        if (t === 'taskItem') {
            const cb = el('input');
            cb.type = 'checkbox';
            cb.checked = a.checked;
            cb.disabled = true;
            dom.append(cb);
        }
        if (t === 'toggle') dom.append(el('summary', '', d.title || 'Details'));
        if (t === 'callout') {
            dom.append(calloutHeader(dom, d));
            const content = el();
            children.forEach((c) => content.append(draw(c)));
            dom.append(content);
            if (d.kind === 'Definition') options.review?.(node, dom);
            return dom;
        }
        if (t === 'tableCell' || t === 'tableHeader') {
            dom.colSpan = a.colspan || 1;
            dom.rowSpan = a.rowspan || 1;
            if (a.background) dom.style.backgroundColor = safeColor(a.background);
            if (a.foreground) dom.style.color = safeColor(a.foreground);
            dom.style.verticalAlign = a.vertical || 'top';
        }
        if (t === 'table') {
            const box = el('figure', 'nw-table');
            if (d.title) dom.append(el('caption', '', d.title));
            const cols = el('colgroup');
            let width = 0;
            for (const c of children[0].content) {
                for (let i = 0; i < (c.attrs?.colspan || 1); i++) {
                    const col = el('col');
                    const w = c.attrs?.colwidth?.[i];
                    if (w) col.style.width = w + 'px';
                    width += w || 110;
                    cols.append(col);
                }
            }
            dom.style.minWidth = width + 'px';
            dom.append(cols);
            const rows = el('tbody');
            children.forEach((c) => rows.append(draw(c)));
            dom.append(rows);
            box.append(dom);
            if (d.caption) box.append(el('figcaption', '', d.caption));
            return box;
        }
        if (atoms.includes(t)) {
            if (['mermaid', 'diagram'].includes(t)) {
                const job = () => import('./diagrams').then((m) => m.diagramView(dom, d, t === 'mermaid'));
                if (options.lazy) {
                    const io = new IntersectionObserver(
                        (entries) => {
                            if (entries[0].isIntersecting) {
                                io.disconnect();
                                job();
                            }
                        },
                        { rootMargin: '400px' },
                    );
                    io.observe(dom);
                } else jobs.push(job());
            } else {
                if (!['codePanel', 'media', 'terminal'].includes(t)) dom.classList.add('nw-rich');
                paint(dom, t, d, id);
                if (['question', 'flashcard', 'hiddenAnswer'].includes(t)) options.review?.(node, dom);
            }
            return dom;
        }
        for (const c of children) dom.append(draw(c));
        return dom;
    }
    body.replaceChildren(...doc.content.map(draw));
    return Promise.all(jobs);
}
