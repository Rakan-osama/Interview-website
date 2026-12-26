import { button, el, field, colors, download } from './ui';
export function picker(editor) {
    const p = el('div', 'nw-picker'),
        grid = el('div', 'nw-grid'),
        label = el('strong', '', 'Choose columns × rows');
    let rows = 4,
        cols = 3;
    function insert(c, r) {
        editor.chain().focus().insertTable({ rows: r, cols: c, withHeaderRow: true }).run();
    }
    for (let y = 1; y <= 8; y++)
        for (let x = 1; x <= 8; x++) {
            const b = button(x + ' columns, ' + y + ' rows', '', () => insert(x, y));
            b.textContent = '';
            b.onfocus = b.onmouseenter = () => {
                label.textContent = x + ' columns × ' + y + ' rows';
                [...grid.children].forEach((c, i) => c.classList.toggle('lit', i % 8 < x && i < y * 8));
            };
            grid.append(b);
        }
    p.append(
        label,
        grid,
        field('Columns', cols, (v) => (cols = +v), 'number'),
        field('Rows', rows, (v) => (rows = +v), 'number'),
        button(
            'Insert table',
            'table',
            () => insert(Math.max(1, Math.min(cols, 50)), Math.max(1, Math.min(rows, 200))),
            true,
        ),
    );
    return p;
}
export function tableText(table, csv = false) {
    const rows = [...table.rows].map((row) => [...row.cells].map((c) => c.innerText));
    if (!csv)
        rows.splice(
            1,
            0,
            rows[0].map(() => '---'),
        );
    return rows
        .map((row) =>
            csv
                ? row
                      .map((v) => '"' + (/^[=+@-]/.test(v) ? "'" : '') + v.replaceAll('"', '""') + '"')
                      .join(',')
                : '| ' + row.map((v) => v.replaceAll('|', '\\|').replaceAll('\n', '<br>')).join(' | ') + ' |',
        )
        .join('\n');
}
export function tableSettings(panel, ctx, block) {
    const { editor: e } = ctx;
    const run = (cmd, ...args) => {
        e.chain()
            .focus()
            [cmd](...args)
            .run();
        ctx.inspect(true);
    };
    const group = (label, items) => {
        const g = el('div', 'nw-group');
        g.append(el('strong', '', label));
        for (const [title, icon, cmd] of items) {
            const b = button(title, icon, () => run(cmd), true);
            b.disabled = !e.can()[cmd]();
            g.append(b);
        }
        panel.append(g);
    };
    const table = e.view.nodeDOM(block.pos).querySelector('table') || e.view.nodeDOM(block.pos);
    const headers = el('div', 'nw-group');
    for (const [text, cmd, active] of [
        ['Header row', 'toggleHeaderRow', [...table.rows[0].cells].every((c) => c.tagName === 'TH')],
        ['Header column', 'toggleHeaderColumn', [...table.rows].every((r) => r.cells[0]?.tagName === 'TH')],
    ]) {
        const l = el('label', 'nw-switch', text),
            cb = el('input', 'form-check-input');
        cb.type = 'checkbox';
        cb.checked = active;
        cb.onchange = () => run(cmd);
        l.append(cb);
        headers.append(l);
    }
    panel.append(headers);
    const attr = (k, v) => run('setCellAttribute', k, v);
    const sw = el('div', 'nw-group');
    sw.append(el('strong', '', 'Cell color'));
    const palette = el('div', 'nw-swatches');
    for (const c of colors) {
        const b = button('Cell ' + c, '', () => attr('background', c));
        b.style.background = c;
        b.textContent =
            e.isActive('tableCell', { background: c }) || e.isActive('tableHeader', { background: c })
                ? '✓'
                : '';
        palette.append(b);
    }
    sw.append(
        palette,
        field('Custom background', '#e7ddff', (v) => attr('background', v), 'color'),
        field('Text color', '#152137', (v) => attr('foreground', v), 'color'),
    );
    panel.append(sw);
    const align = el('div', 'nw-group');
    align.append(el('strong', '', 'Alignment'));
    for (const v of ['left', 'center', 'right'])
        align.append(button('Align ' + v, 'text-' + v, () => run('setTextAlign', v)));
    for (const v of ['top', 'middle', 'bottom'])
        align.append(button('Vertical ' + v, 'align-' + v, () => attr('vertical', v)));
    panel.append(align);
    group('Rows', [
        ['Add row above', 'arrow-up', 'addRowBefore'],
        ['Add row below', 'plus-lg', 'addRowAfter'],
        ['Delete row', 'trash', 'deleteRow'],
    ]);
    group('Columns', [
        ['Add column before', 'arrow-left', 'addColumnBefore'],
        ['Add column after', 'plus-lg', 'addColumnAfter'],
        ['Delete column', 'trash', 'deleteColumn'],
    ]);
    group('Selection', [
        ['Merge cells', 'arrows-collapse-vertical', 'mergeCells'],
        ['Split cell', 'arrows-expand-vertical', 'splitCell'],
    ]);
    for (const k of ['title', 'caption'])
        panel.append(
            field(k === 'title' ? 'Title' : 'Caption', block.node.attrs.data[k], (v) =>
                ctx.setData(block.pos, { [k]: v }),
            ),
        );
    for (const ext of ['csv', 'md'])
        panel.append(
            button(
                'Download ' + ext.toUpperCase(),
                'download',
                () => download('table.' + ext, tableText(table, ext === 'csv')),
                true,
            ),
        );
}
