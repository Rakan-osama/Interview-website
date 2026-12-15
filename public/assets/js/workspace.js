const railToggle = document.querySelector('[data-collapse-rail]');
if (railToggle) {
    const lessonPage = !!document.querySelector('.lesson-layout');
    const setRail = collapsed => {
        document.body.classList.toggle('compact', collapsed);
        railToggle.setAttribute('aria-expanded', String(!collapsed));
    };
    try { setRail(lessonPage ? localStorage.getItem('lessonRail') !== '0' : localStorage.getItem('compactRail') === '1'); } catch {}
    railToggle.addEventListener('click', () => {
        setRail(!document.body.classList.contains('compact'));
        try { localStorage.setItem(lessonPage ? 'lessonRail' : 'compactRail', document.body.classList.contains('compact') ? '1' : '0'); } catch {}
    });
}

document.querySelectorAll('[data-panel]').forEach(panel => {
    const desktop = matchMedia(panel.matches('.outline') ? '(min-width:1200px)' : '(min-width:992px)');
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
        if (section.id === 'lesson-actions') {
            document.querySelector('.track-panel').replaceChildren(...html.querySelector('.track-panel').childNodes);
        }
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

document.addEventListener('submit', event => {
    if (event.defaultPrevented) return;
    const form = event.target;
    const deleting = form.querySelector('[name="_method"][value="DELETE"]');
    const reset = event.submitter?.matches('[name=action][value=reset]');
    const clear = form.elements.written_draft?.value.trim() === '';
    const message = deleting ? 'Permanently delete this item?' :
        reset ? 'Restore the shared training rows to their initial values?' :
        clear ? 'Clear the saved draft for this question?' : null;
    if (message && !window.confirm(message)) {
        event.preventDefault();
        return;
    }
    form.setAttribute('aria-busy', 'true');
    event.submitter?.classList.add('pending');
});
window.addEventListener('pageshow', () => {
    document.querySelectorAll('form[aria-busy]').forEach(form => form.removeAttribute('aria-busy'));
    document.querySelectorAll('.pending').forEach(button => button.classList.remove('pending'));
});

document.addEventListener('click', event => {
    const button = event.target.closest('[data-full]');
    if (!button) return;
    const panel = button.closest('.snippet') || button.closest('.code-editor');
    const active = panel.closest('dialog.code-full');
    if (active) return active.close();
    const modal = document.createElement('dialog');
    modal.setAttribute('aria-label', 'Fullscreen code');
    modal.addEventListener('cancel', () => modal.close());
    modal.className = 'code-full';
    panel.before(modal);
    modal.append(panel);
    modal.addEventListener('close', () => {
        modal.replaceWith(panel);
        button.setAttribute('aria-pressed', 'false');
        button.focus({preventScroll:true});
        panel.querySelector('.CodeMirror')?.CodeMirror.refresh();
    }, {once:true});
    modal.showModal();
    button.setAttribute('aria-pressed', 'true');
    button.focus();
    panel.querySelector('.CodeMirror')?.CodeMirror.refresh();
});

document.addEventListener('click', event => {
    const button = event.target.closest('[data-edit-copy]');
    if (!button) return;
    const snippet = button.closest('.snippet');
    const scratch = snippet.querySelector('.scratch');
    const editing = scratch.hidden;
    scratch.hidden = !editing;
    snippet.querySelector('pre').hidden = editing;
    for (const control of snippet.querySelectorAll('[data-copy],[data-expand]')) control.hidden = editing;
    button.textContent = editing ? 'Original' : 'Edit';
    button.setAttribute('aria-pressed', String(editing));
    scratch.querySelector('.CodeMirror')?.CodeMirror.refresh();
});

const lessonLayout = document.querySelector('.lesson-layout');
if (lessonLayout) {
    const focus = lessonLayout.querySelector('[data-focus-mode]');
    function focusMode(on) {
        document.body.classList.toggle('reading-focus',on);
        focus.setAttribute('aria-pressed',String(on));
        focus.textContent = on ? 'Exit focus' : 'Focus mode';
    }
    focus.addEventListener('click', () => focusMode(!document.body.classList.contains('reading-focus')));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !document.querySelector('dialog[open]')) focusMode(false);
    });
    const tabs = lessonLayout.querySelector('.lesson-tabs');
    const outline = lessonLayout.querySelector('.outline nav');
    const panes = [...lessonLayout.querySelectorAll('[data-pane]')];
    let headings = [];
    function markActive() {
        const active = headings.filter(h => h.getBoundingClientRect().top <= 132).at(-1) || headings[0];
        for (const link of outline.children) {
            if (link.hash === '#'+active?.id) link.setAttribute('aria-current','location');
            else link.removeAttribute('aria-current');
        }
    }
    function showSection() {
        const target = document.getElementById(location.hash.slice(1));
        const pane = target?.closest('[data-pane]') || panes[0];
        for (const item of panes) item.hidden = item !== pane;
        for (const tab of tabs.children) {
            if (tab.hash === '#'+pane.id) tab.setAttribute('aria-current','page');
            else tab.removeAttribute('aria-current');
        }
        headings = [...pane.querySelectorAll('h2,h3')].filter(h => !h.closest('details'));
        outline.replaceChildren();
        headings.forEach((heading,index) => {
            heading.id ||= pane.id+'-heading-'+index;
            const link = document.createElement('a');
            link.href = '#'+heading.id;
            link.textContent = heading.textContent;
            outline.append(link);
        });
        if (target && target !== pane) target.scrollIntoView();
        else if (target) tabs.scrollIntoView({block:'nearest'});
        pane.querySelectorAll('.CodeMirror').forEach(el => el.CodeMirror.refresh());
        markActive();
    }
    window.addEventListener('hashchange',showSection);
    window.addEventListener('scroll',markActive,{passive:true});
    showSection();
}
