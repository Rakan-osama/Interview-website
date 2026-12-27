import { el, button, request, field } from './ui';
export function studyControls(dom, id, block, state = {}, next = null) {
    const actions = el('div', 'nw-review'),
        status = el('span', 'small');
    let personal = state?.personal || '';
    const show = (v) =>
        (status.textContent = { new: 'New', understood: 'Understood', revision: 'Needs revision' }[v]);
    show(state?.status || 'new');
    let current = state?.status || 'new';
    async function save(v, advance = false) {
        try {
            await request(id + '/reviews/' + block, 'PUT', { status: v, personal, answer_only: !advance });
            current = v;
            show(v);
            if (advance) next?.({ status: v, personal });
        } catch (e) {
            alert(e.message);
        }
    }
    const input = field('Personal answer or notes', personal, (v) => (personal = v), 'area');
    const details = el('details');
    details.append(
        el('summary', '', 'My notes'),
        input,
        button('Save answer', 'floppy', () => save(current), true),
    );
    actions.append(
        status,
        button('Understood', 'check-circle', () => save('understood', true), true),
        button('Needs revision', 'arrow-repeat', () => save('revision', true), true),
        details,
    );
    dom.append(actions);
}
