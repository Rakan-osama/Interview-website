import { el, button, modal, request } from './ui';
import { render } from './render';
import { studyControls } from './study';
const root = document.querySelector('.nw-reader'),
    body = root.querySelector('.nw-reading'),
    outline = root.querySelector('.nw-outline'),
    nav = outline.querySelector('nav');
const data = JSON.parse(root.dataset.note),
    id = root.dataset.id,
    revision = +root.dataset.revision;
const isSmall = () => innerWidth < 1080;
matchMedia('(max-width:1079px)').addEventListener('change', () => {
    outline.hidden = isSmall();
});
if (isSmall()) outline.hidden = true;
root.querySelector('[data-contents]').onclick = () => (outline.hidden = !outline.hidden);
root.querySelector('[data-hide-contents]').onclick = () => (outline.hidden = true);
const update = async (patch) => {
    try {
        await request(id + '/document', 'PUT', { ...data, ...patch, manual: true, revision });
        location.reload();
    } catch (e) {
        alert(e.message);
    }
};
const fav = root.querySelector('[data-favorite]');
if (data.content) {
    fav.onclick = () => update({ favorite: !data.favorite });
    const states = request(id + '/reviews');
    render(body, data.content, id, {
        lazy: true,
        review: async (node, dom) => studyControls(dom, id, node.attrs.id, (await states)[node.attrs.id]),
    });
} else fav.hidden = true;
const headings = [...body.querySelectorAll('h1,h2,h3,h4,h5,h6')].filter((n) => !n.closest('.nw-rich'));
const links = [],
    groups = [];
function expand(group, show) {
    group.classList.toggle('collapsed', !show);
    group.querySelector(':scope>header>button')?.setAttribute('aria-expanded', String(show));
}
function openTo(h) {
    let p = h.parentElement;
    while (p && p !== body) {
        if (p.matches('section')) expand(p, true);
        if (p.matches('details')) p.open = true;
        p = p.parentElement;
    }
}
const level = (h) => Number(h.tagName[1]);
for (const [i, h] of headings.entries()) {
    if (!h.id) h.id = 'section-' + i;
    const a = el('a', '', h.textContent || 'Section ' + (i + 1));
    a.href = '#' + h.id;
    a.style.paddingLeft = 12 + 12 * (level(h) - Math.min(...headings.map(level))) + 'px';
    a.onclick = () => {
        openTo(h);
        if (isSmall()) outline.hidden = true;
    };
    nav.append(a);
    links.push(a);
    if (h.parentNode !== body && !h.parentNode.matches('section')) continue;
    const group = el('section'),
        header = el('header', 'nw-section-title');
    h.before(group);
    let next = h.nextElementSibling;
    const collapse = button('Toggle section', 'chevron-down', () =>
        expand(group, group.classList.contains('collapsed')),
    );
    collapse.setAttribute('aria-expanded', 'true');
    header.append(
        collapse,
        h,
        button('Copy section link', 'link-45deg', async (ev) => {
            const b = ev.currentTarget;
            await navigator.clipboard.writeText(a.href);
            b.textContent = 'Copied';
            setTimeout(() => b.replaceChildren(el('i', 'bi bi-link-45deg')), 1200);
        }),
    );
    group.append(header);
    groups.push(group);
    while (next && (!headings.includes(next) || level(next) > level(h))) {
        const temp = next.nextElementSibling;
        group.append(next);
        next = temp;
    }
}
if (!headings.length) nav.append(el('small', '', 'Add headings to create an outline.'));
function highlight() {
    let active = 0;
    headings.forEach((h, i) => {
        if (h.getClientRects().length && h.getBoundingClientRect().top < 150) active = i;
    });
    links.forEach((l, i) => l.classList.toggle('active', i === active));
}
window.addEventListener('scroll', highlight, { passive: true });
highlight();
document.addEventListener('fullscreenchange', () => {
    if (!document.fullscreenElement) highlight();
});
if (location.hash) {
    const target = document.getElementById(location.hash.slice(1));
    if (target && body.contains(target)) {
        openTo(target);
        target.scrollIntoView();
    }
}
function search() {
    const bar = el('div', 'nw-search'),
        input = el('input'),
        count = el('span');
    input.placeholder = 'Find in note';
    input.type = 'search';
    input.ariaLabel = 'Find in note';
    let matches = [],
        index = 0;
    function clear() {
        for (const m of matches) m.replaceWith(document.createTextNode(m.textContent));
        body.normalize();
        matches = [];
    }
    function show() {
        count.textContent = matches.length ? index + 1 + ' / ' + matches.length : 'No results';
        if (!matches.length) return;
        for (const m of matches) m.classList.remove('current');
        const m = matches[index];
        openTo(m);
        m.classList.add('current');
        m.scrollIntoView({ block: 'center' });
    }
    function move(dir) {
        if (matches.length) {
            index = (index + dir + matches.length) % matches.length;
            show();
        }
    }
    input.oninput = () => {
        clear();
        index = 0;
        const q = input.value.toLowerCase();
        if (!q) {
            count.textContent = '';
            return;
        }
        const walker = document.createTreeWalker(body, NodeFilter.SHOW_TEXT);
        const texts = [];
        while (walker.nextNode())
            if (!walker.currentNode.parentElement.closest('button,[hidden],.code-lines'))
                texts.push(walker.currentNode);
        for (let n of texts) {
            let at;
            while ((at = n.data.toLowerCase().indexOf(q)) >= 0 && matches.length < 1000) {
                const match = n.splitText(at);
                n = match.splitText(q.length);
                const mark = el('mark', 'nw-match', match.data);
                match.replaceWith(mark);
                matches.push(mark);
            }
        }
        show();
    };
    const close = () => {
        clear();
        bar.remove();
    };
    input.onkeydown = (e) => {
        if (e.key === 'Enter') move(e.shiftKey ? -1 : 1);
        if (e.key === 'Escape') close();
    };
    bar.append(
        input,
        count,
        button('Previous result', 'arrow-up', () => move(-1)),
        button('Next result', 'arrow-down', () => move(1)),
        button('Close search', 'x', close),
    );
    body.before(bar);
    input.focus();
}
const focus = () => document.body.classList.toggle('nw-focus');
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') document.body.classList.remove('nw-focus');
});
root.querySelector('[data-more]').onclick = () => {
    const { box, body: menu } = modal('Note actions');
    const add = (title, icon, fn) =>
        menu.append(
            button(
                title,
                icon,
                () => {
                    box.close();
                    fn();
                },
                true,
            ),
        );
    add('Focus mode', 'arrows-fullscreen', focus);
    add('Find in note', 'search', search);
    for (const flag of [true, false])
        add(flag ? 'Expand all' : 'Collapse all', flag ? 'arrows-expand' : 'arrows-collapse', () => {
            groups.forEach((g) => expand(g, flag));
            body.querySelectorAll('details').forEach((d) => (d.open = flag));
        });
    if (data.content) {
        add(data.pinned ? 'Unpin' : 'Pin', 'pin-angle', () => update({ pinned: !data.pinned }));
        add(data.archived ? 'Unarchive' : 'Archive', 'archive', () => update({ archived: !data.archived }));
        add('Duplicate', 'copy', async () => {
            try {
                const n = await request(id + '/duplicate', 'POST');
                location.assign('/notes/' + n.id + '/edit');
            } catch (e) {
                alert(e.message);
            }
        });
        add('History and export', 'clock-history', async () => {
            (await import('./portability')).actions({ store: { id, snapshot: () => data }, revision });
        });
    }
    add('Print or save PDF', 'printer', async () => {
        if (data.content) {
            const printable = el('div', 'nw-print');
            await render(printable, data.content, id);
            printable.querySelectorAll('details').forEach((n) => (n.open = true));
            printable.querySelectorAll('.nw-answer').forEach((n) => (n.hidden = false));
            body.after(printable);
            await Promise.all(
                [...printable.querySelectorAll('img')].map((img) => {
                    img.loading = 'eager';
                    return img.decode().catch(() => {});
                }),
            );
            window.print();
            printable.remove();
        } else window.print();
    });
    add('Delete note', 'trash', () => {
        if (confirm('Delete this note?')) document.querySelector('#nw-delete').submit();
    });
};
