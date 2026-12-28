document.querySelectorAll('[data-view-switch]').forEach(group => {
    const key = group.dataset.viewSwitch;
    const target = document.getElementById(key);
    function display(list) {
        target.classList.toggle('list-view', list);
        for (const button of group.children) button.setAttribute('aria-pressed', String((button.value === 'list') === list));
    }
    try { display(localStorage.getItem(key) === 'list'); } catch {}
    group.addEventListener('click', event => {
        const button = event.target.closest('button');
        if (!button) return;
        display(button.value === 'list');
        try { localStorage.setItem(key, button.value); } catch {}
    });
    group.hidden = false;
});

document.querySelectorAll('[data-task-check]').forEach(box => {
    box.hidden = false;
    box.addEventListener('change', () => {
        const form = box.closest('[data-task-id]').querySelector('[data-task-move]');
        form.elements.status.value = box.checked ? 'done' : 'todo';
        form.requestSubmit();
    });
});

const daySlider = document.querySelector('[data-day-slider]');
if (daySlider) {
    const cells = Array.from(document.querySelectorAll('.heatmap span'));
    const showDay = index => {
        cells.forEach((cell,i) => cell.classList.toggle('active-day', i === index));
        daySlider.value = index;
        daySlider.setAttribute('aria-valuetext', cells[index].title);
        document.querySelector('[data-day-output]').textContent = cells[index].title;
    };
    daySlider.addEventListener('input', () => showDay(daySlider.valueAsNumber));
    cells.forEach((cell,i) => cell.addEventListener('click', () => showDay(i)));
    showDay(daySlider.valueAsNumber);
}

const railToggle = document.querySelector('[data-collapse-rail]');
if (railToggle) {
    const lessonPage = !!document.querySelector('.lesson-layout');
    const tracksPage = !!document.querySelector('[data-track-library]');
    const railKey = tracksPage ? 'tracksRail' : lessonPage ? 'lessonRail' : 'compactRail';
    const setRail = collapsed => {
        document.body.classList.toggle('compact', collapsed);
        railToggle.setAttribute('aria-expanded', String(!collapsed));
    };
    try { setRail((lessonPage || tracksPage) ? localStorage.getItem(railKey) !== '0' : localStorage.getItem(railKey) === '1'); } catch {}
    railToggle.addEventListener('click', () => {
        setRail(!document.body.classList.contains('compact'));
        try { localStorage.setItem(railKey, document.body.classList.contains('compact') ? '1' : '0'); } catch {}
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
    const status = () => section.querySelector('[data-save-status]') || section.querySelector('[role=status]') || document.querySelector('#lesson-status');
    const button = event.submitter || form.querySelector('button[type=submit]');
    button.disabled = true;
    status().textContent = 'Saving…';
    try {
        const response = await fetch(form.action, { method:'POST', body:new FormData(form), headers:{Accept:'application/json'} });
        if (response.status === 422 && form.id === 'quick-note') {
            const validation = await response.json();
            status().textContent = Object.values(validation.errors || {}).flat().join(' ') || validation.message;
            button.disabled = false;
            return;
        }
        const html = new DOMParser().parseFromString(await response.text(),'text/html');
        const updated = html.getElementById(section.id);
        if (!response.ok || !updated) throw Error();
        const index = Array.from(section.querySelectorAll('form')).indexOf(form);
        section.replaceChildren(...updated.childNodes);
        if (section.id === 'lesson-actions') {
            document.querySelector('.track-panel').replaceChildren(...html.querySelector('.track-panel').childNodes);
        }
        if (section.id === 'notes') section.dispatchEvent(new Event('notes-refreshed', {bubbles:true}));
        section.querySelectorAll('form')[index].querySelector(section.id === 'notes' ? '#note-title' : 'button').focus({preventScroll:true});
        status().textContent = 'Saved.';
        notifyWorkspace(section.id === 'notes' ? 'Note saved' : 'Lesson updated');
    } catch {
        button.disabled = false;
        status().textContent = 'Could not confirm the save. Check your input and session.';
    }
});

const roundMode = document.querySelector('[data-round-field] #mode');
if (roundMode) {
    const showFilters = () => {
        for (const field of ['module','topic','format','status']) {
            const wrapper = document.querySelector('[data-round-field='+field+']');
            wrapper.hidden = roundMode.value !== 'fintech';
            wrapper.querySelector('select').disabled = wrapper.hidden;
        }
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
    const learn = lessonLayout.querySelector('#learn');
    const meter = lessonLayout.querySelector('.reading-meter');
    const prose = [...learn.querySelectorAll('p, li')].filter(el => !el.closest('nav,pre,form,li li'));
    const words = prose.reduce((count, el) => count + el.textContent.trim().split(/\s+/).length, 0);
    meter.querySelector('span').textContent = 'About ' + Math.max(1, Math.ceil(words / 200)) + ' min read';
    let headings = [];
    function markActive() {
        meter.hidden = learn.hidden || !words;
        if (!meter.hidden) {
            const bounds = learn.getBoundingClientRect();
            meter.querySelector('progress').value = Math.min(100, Math.max(0, 100 * (innerHeight - bounds.top) / bounds.height));
        }
        const active = headings.filter(h => h.getBoundingClientRect().top <= 132).at(-1) || headings[0];
        for (const link of outline.children) {
            if (link.hash === '#'+active?.id) link.setAttribute('aria-current','location');
            else link.removeAttribute('aria-current');
        }
    }
    function showQuestionStatus(link, state) {
        const done = state !== 'Unanswered';
        const status = document.createElement('small');
        status.className = 'd-flex align-items-center gap-1 fw-medium ' +
            (done ? 'text-success-emphasis' : 'text-body-secondary');
        const icon = document.createElement('i');
        icon.className = done ? 'bi bi-check-circle-fill' : 'bi bi-circle';
        icon.setAttribute('aria-hidden', 'true');
        status.append(icon, done ? 'Done' : 'Unanswered');
        link.querySelector('small')?.remove();
        link.append(status);
    }
    function showSection() {
        const target = document.getElementById(location.hash.slice(1));
        const pane = target?.closest('[data-pane]') ||
            (location.hash.startsWith('#practice-question-') ? lessonLayout.querySelector('#practice') : panes[0]);
        for (const item of panes) item.hidden = item !== pane;
        for (const tab of tabs.children) {
            if (tab.hash === '#'+pane.id) tab.setAttribute('aria-current','page');
            else tab.removeAttribute('aria-current');
        }
        const selector = pane.id === 'practice' ? '.sheet-question:not([hidden]) > h2' :
            (pane.querySelector('.guide-overview') ? 'h2' : 'h2,h3');
        headings = [...pane.querySelectorAll(selector)]
            .filter(h => !h.closest('details'));
        outline.replaceChildren();
        headings.forEach((heading,index) => {
            heading.id ||= pane.id+'-heading-'+index;
            const link = document.createElement('a');
            link.href = '#'+heading.id;
            link.textContent = heading.textContent + (heading.parentElement.dataset.kind ? ' · '+heading.parentElement.dataset.kind : '');
            if (pane.id === 'practice') showQuestionStatus(link, heading.parentElement.dataset.state);
            outline.append(link);
        });
        if (target && target !== pane) target.scrollIntoView();
        else if (target) tabs.scrollIntoView({block:'nearest'});
        pane.querySelectorAll('.CodeMirror').forEach(el => el.CodeMirror.refresh());
        markActive();
    }
    lessonLayout.addEventListener('practice-outline', () => {
        if (!lessonLayout.querySelector('#practice').hidden) showSection();
    });
    lessonLayout.addEventListener('practice-submitted', event => {
        const card = event.target;
        const link = outline.querySelector('a[href="#practice-question-'+card.dataset.id+'"]');
        if (link) showQuestionStatus(link, card.dataset.state);
    });
    window.addEventListener('hashchange',showSection);
    window.addEventListener('resize',markActive);
    window.addEventListener('scroll',markActive,{passive:true});
    showSection();
}

const searchDialog = document.querySelector('#global-search');
if (searchDialog) {
    const input = searchDialog.querySelector('input');
    const status = searchDialog.querySelector('[role=status]');
    const results = searchDialog.querySelector('[data-results]');
    let handle, controller;
    let returnFocus;
    const open = event => {
        if (document.querySelector('dialog[open]')) return;
        returnFocus = event?.currentTarget || (document.activeElement === document.body
            ? document.querySelector('[data-open-search]') : document.activeElement);
        searchDialog.showModal();
        input.select();
    };
    const clear = () => {
        clearTimeout(handle);
        controller?.abort();
        results.removeAttribute('aria-busy');
        results.replaceChildren();
        status.textContent = 'Enter at least two characters.';
    };
    document.querySelector('[data-open-search]').addEventListener('click',open);
    searchDialog.querySelector('button').addEventListener('click', () => searchDialog.close());
    searchDialog.addEventListener('close', () => {
        clear();
        input.value = '';
        returnFocus?.focus({preventScroll:true});
    });
    document.addEventListener('keydown', event => {
        if (!event.defaultPrevented && !event.target.closest('[data-note-root]') && (event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            open();
        }
    });
    input.addEventListener('input', () => {
        clear();
        const q = input.value.trim();
        if (q.length < 2) return;
        status.textContent = 'Searching…';
        results.setAttribute('aria-busy','true');
        handle = setTimeout(async () => {
            controller = new AbortController();
            const signal = controller.signal;
            try {
                const response = await fetch('/search?'+new URLSearchParams({q}), {signal,headers:{Accept:'application/json'}});
                if (!response.ok) throw Error();
                const groups = await response.json();
                if (signal.aborted) return;
                for (const [title,items] of Object.entries(groups)) {
                    const heading = document.createElement('h3');
                    heading.textContent = title;
                    results.append(heading);
                    for (const item of items) {
                        const link = document.createElement('a');
                        link.href = item.url;
                        for(const text of [item.title,item.snippet].filter(Boolean)){
                            const part=document.createElement(text===item.title?'span':'small');
                            part.style.display='block';
                            const i=text.toLowerCase().indexOf(q.toLowerCase());
                            if(i<0)part.textContent=text;
                            else {
                                const mark=document.createElement('mark');
                                mark.textContent=text.slice(i,i+q.length);
                                part.append(text.slice(0,i),mark,text.slice(i+q.length));
                            }
                            link.append(part);
                        }
                        results.append(link);
                    }
                }
                status.textContent = results.childElementCount ? 'Use ↑ and ↓ to navigate, Enter to open.' : 'No matches. Try another title.';
            } catch {
                if (!signal.aborted) status.textContent = 'Unable to search. Check your session and try again.';
            } finally {
                if (!signal.aborted) results.removeAttribute('aria-busy');
            }
        },220);
    });
    searchDialog.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            event.preventDefault();
            searchDialog.close();
            return;
        }
        const links = Array.from(results.querySelectorAll('a'));
        if (!links.length) return;
        if (event.key === 'Enter' && event.target === input) {
            event.preventDefault();
            links[0].click();
        }
        if (['ArrowDown','ArrowUp'].includes(event.key)) {
            event.preventDefault();
            const index = links.indexOf(document.activeElement);
            const next = index < 0 ? (event.key === 'ArrowDown' ? 0 : links.length-1) :
                (index+(event.key === 'ArrowDown'?1:-1)+links.length)%links.length;
            links[next].focus();
        }
    });
}

function notifyWorkspace(message) {
    const notices = document.querySelector('#notifications');
    notices.textContent = message;
    clearTimeout(notifyWorkspace.timer);
    notifyWorkspace.timer = setTimeout(() => notices.replaceChildren(),3500);
}
const savedNotice = document.querySelector('.alert-success[role=status],.alert-success[role=alert]');
if (savedNotice && !savedNotice.closest('#results')) notifyWorkspace(savedNotice.textContent.trim());
