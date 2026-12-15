const railToggle = document.querySelector('[data-collapse-rail]');
if (railToggle) {
    const setRail = collapsed => {
        document.body.classList.toggle('compact', collapsed);
        railToggle.setAttribute('aria-expanded', String(!collapsed));
    };
    try { setRail(localStorage.getItem('compactRail') === '1'); } catch {}
    railToggle.addEventListener('click', () => {
        setRail(!document.body.classList.contains('compact'));
        try { localStorage.setItem('compactRail', document.body.classList.contains('compact') ? '1' : '0'); } catch {}
    });
}

document.querySelectorAll('[data-snippet]').forEach(block => {
    const code = block.querySelector('code');
    block.querySelector('[data-copy]').addEventListener('click', async () => {
        const status = block.querySelector('[role=status]');
        try {
            await navigator.clipboard.writeText(code.textContent);
            status.textContent = 'Copied';
        } catch {
            window.getSelection().selectAllChildren(code);
            status.textContent = 'Selected. Press Ctrl+C.';
        }
    });
    const expand = block.querySelector('[data-expand]');
    expand?.addEventListener('click', () => {
        const open = block.classList.toggle('expanded');
        expand.setAttribute('aria-expanded', String(open));
        expand.textContent = open ? 'Collapse' : 'Expand';
    });
});

document.querySelectorAll('[data-panel]').forEach(panel => {
    const desktop = matchMedia('(min-width:1200px)');
    const sync = () => panel.open = desktop.matches;
    desktop.addEventListener('change', sync);
    sync();
});

document.querySelector('.lesson-layout')?.addEventListener('submit', async event => {
    const form = event.target;
    if (!form.matches('#lesson-actions form,#quick-note')) return;
    event.preventDefault();
    const section = form.closest('#notes,#lesson-actions');
    const status = () => section.querySelector('[role=status]') || document.querySelector('#lesson-status');
    const button = form.querySelector('button');
    button.disabled = true;
    status().textContent = 'Saving…';
    try {
        const response = await fetch(form.action, { method:'POST', body:new FormData(form), headers:{Accept:'application/json'} });
        const html = new DOMParser().parseFromString(await response.text(),'text/html');
        const updated = html.getElementById(section.id);
        if (!response.ok || !updated) throw Error();
        const index = Array.from(section.querySelectorAll('form')).indexOf(form);
        section.replaceChildren(...updated.childNodes);
        section.querySelectorAll('form')[index].querySelector('button').focus({preventScroll:true});
        status().textContent = 'Saved.';
    } catch {
        button.disabled = false;
        status().textContent = 'Could not confirm the save. Check your input and session.';
    }
});

const roundMode = document.querySelector('[data-round-field] #mode');
if (roundMode) {
    const showFilters = () => {
        document.querySelector('[data-round-field=track]').hidden = roundMode.value !== 'topic';
        document.querySelector('[data-round-field=role]').hidden = roundMode.value !== 'role';
    };
    showFilters();
    roundMode.addEventListener('change', showFilters);
}
