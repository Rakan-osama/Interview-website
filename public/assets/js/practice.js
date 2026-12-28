(() => {
    const sheet = document.querySelector('#practice[data-sheet], [data-single-practice]');
    if (!sheet) return;
    const single = sheet.hasAttribute('data-single-practice');
    let loaded = false;
    function markLessonComplete() {
        const panel = document.querySelector('.track-panel');
        const badge = panel?.querySelector('[data-pending-lesson]');
        if (!badge) return;
        badge.dataset.lessonDone = badge.dataset.pendingLesson;
        delete badge.dataset.pendingLesson;
        badge.hidden = false;
        const progress = panel.querySelector('progress');
        const total = panel.querySelectorAll('nav a').length;
        progress.value = Math.floor(100 * panel.querySelectorAll('[data-lesson-done]').length / total);
        progress.textContent = progress.value + '%';
        const actions = document.querySelector('#lesson-actions');
        actions.querySelector('[name=completed]').value = '0';
        actions.querySelector('[data-completion-label]').hidden = false;
        actions.querySelector('[data-completion-toggle]').textContent = 'Undo completion';
        const advance = document.querySelector('[data-completion-advance]');
        advance.textContent = advance.dataset.completionAdvance;
    }
    const cards = () => [...sheet.querySelectorAll('.sheet-question')];
    function update() {
        if (single) return;
        const list = cards();
        const counts = {Correct:0,'Needs review':0,Answered:0,Unanswered:0};
        let drafts = 0;
        for (const card of list) {
            const {state,id,draft} = card.dataset;
            counts[state]++;
            drafts += Number(draft);
            const label = state + (draft === '1' ? ' · Draft' : '');
            card.querySelector('[data-state-label]').textContent = label;
            const jump = sheet.querySelector('[data-jump="'+id+'"]');
            jump.hidden = card.hidden;
            jump.dataset.state = state;
            jump.title = label;
            jump.setAttribute('aria-label',card.querySelector('h2').textContent+' · '+label);
        }
        sheet.querySelector('progress').value = list.length - counts.Unanswered;
        sheet.querySelector('[data-counts]').textContent = [
            list.length+(list.length === 1 ? ' question' : ' questions'), (list.length-counts.Unanswered)+' answered',
            counts.Unanswered+' remaining', counts.Correct+' correct',
            counts['Needs review']+' to review', drafts+' drafts',
        ].join(' · ');
    }
    let pending = Promise.resolve();
    function send(url,data) {
        // Keep simultaneous viewport updates and submissions in session order.
        const request = pending.then(() => post(url,data));
        pending = request.catch(() => {});
        return request;
    }
    async function post(url,data) {
        const response = await fetch(url,{method:'POST',body:data,headers:{Accept:'application/json'}});
        if (response.redirected) throw Error('Your session changed. Sign in again or check the interview timer.');
        const result = response.status===204 ? {} : await response.json();
        if (!response.ok) throw Error(result.message || 'Please retry.');
        return result;
    }
    function bind() {
        const observer = new IntersectionObserver(entries => {
            const visible = [];
            for (const entry of entries) {
                if (!entry.isIntersecting) continue;
                const card = entry.target;
                observer.unobserve(card);
                if (card.dataset.id==='lesson') continue;
                visible.push(card);
            }
            while (visible.length) {
                const batch = visible.splice(0, 100);
                const data = new FormData();
                data.set('_token',batch[0].querySelector('[name=_token]').value);
                for (const card of batch) data.append('ids[]',card.dataset.id);
                send(sheet.dataset.views,data).catch(() => {
                    sheet.querySelector('[data-counts]').textContent = 'Could not record viewed questions. Reload to retry.';
                });
            }
        });
        for (const card of cards()) observer.observe(card);
        sheet.dispatchEvent(new CustomEvent('practice-outline',{bubbles:true}));
        update();
    }
    async function load() {
        if (loaded || sheet.hidden) return;
        loaded = true;
        try {
            const response = await fetch(sheet.dataset.sheet);
            if (!response.ok || response.redirected) throw Error();
            sheet.innerHTML = await response.text();
            bind();
        } catch {
            loaded = false;
            sheet.innerHTML = '<p role="alert">Could not load practice. Check your session.</p><button class="btn btn-primary" data-reload>Retry</button>';
        }
    }
    function filterCards() {
        const type = sheet.querySelector('[data-filter][aria-pressed=true]')?.dataset.filter || 'All';
        const level = sheet.querySelector('[data-difficulty]')?.value;
        for (const card of cards()) card.hidden = (type!=='All' && card.dataset.kind!==type) || (!!level && card.dataset.level!==level);
        sheet.dispatchEvent(new CustomEvent('practice-outline',{bubbles:true}));
        update();
    }
    sheet.addEventListener('change', event => {
        if (event.target.matches('[data-difficulty]')) filterCards();
    });
    sheet.addEventListener('click', event => {
        const button = event.target.closest('button');
        if (!button) return;
        if (button.hasAttribute('data-reload')) load();
        if (button.dataset.filter) {
            for (const b of sheet.querySelectorAll('[data-filter]')) b.setAttribute('aria-pressed',String(button===b));
            filterCards();
        }
        if (button.dataset.jump) {
            const target = document.getElementById('question-'+button.dataset.jump);
            target.focus({preventScroll:true});
            target.scrollIntoView();
        }
        if (button.hasAttribute('data-retry')) {
            const card = button.closest('.sheet-question');
            const choices = card.querySelector('fieldset');
            if (choices) {
                choices.disabled = false;
                choices.querySelectorAll('input').forEach(input => input.checked = false);
                card.querySelector('[value=submit]').hidden = false;
            }
            card.querySelector('[data-feedback]').replaceChildren();
            card.querySelector('[data-message]').textContent = 'Previous submission saved. Try again.';
            button.hidden = true;
            card.querySelector('.CodeMirror')?.CodeMirror.focus();
            if (!card.querySelector('.CodeMirror')) card.querySelector('textarea,fieldset input')?.focus();
        }
    });
    sheet.addEventListener('submit', async event => {
        event.preventDefault();
        const form = event.target;
        if (form.dataset.busy) return;
        const card = form.closest('.sheet-question');
        const action = event.submitter?.value || 'submit';
        const message = form.querySelector('[data-message]');
        const data = new FormData(form);
        const choice = card.dataset.kind==='MCQ';
        if (choice && !data.has('options[]')) {
            message.textContent = 'Choose an answer first.';
            return;
        }
        if (!choice) {
            data.set('action',action);
            data.set('written_draft',form.querySelector('textarea[data-code], textarea[name=written_draft]').value);
        }
        form.dataset.busy='1';
        message.textContent = 'Saving…';
        const buttons = form.querySelectorAll('button[type=submit]');
        buttons.forEach(b=>b.disabled=true);
        if (choice) form.querySelector('fieldset').disabled = true;
        try {
            const result = await send(form.action,data);
            if (choice) {
                card.dataset.state = result.correct ? 'Correct' : 'Needs review';
                form.querySelector('[name=submission_id]').value = result.submission;
                form.querySelector('[value=submit]').hidden = true;
            } else {
                card.dataset.draft = action==='draft'?'1':'0';
                if (action==='submit') card.dataset.state = 'Answered';
            }
            if (!single && (choice || action === 'submit')) {
                card.dispatchEvent(new CustomEvent('practice-submitted', {bubbles:true}));
            }
            if (result.feedback) {
                card.querySelector('[data-feedback]').innerHTML = result.feedback;
                card.querySelector('[data-retry]').hidden = false;
            }
            message.textContent = choice ? (result.correct?'Correct':'Incorrect') :
                (action==='draft'?'Draft saved.':'Answer saved. Open the professional answer to compare.');
            update();
            if (result.lessonCompleted) {
                markLessonComplete();
                message.textContent += ' Lesson completed.';
            }
        } catch (error) {
            if (choice) form.querySelector('fieldset').disabled = false;
            message.textContent = error.message;
        } finally {
            buttons.forEach(b=>b.disabled=false);
            delete form.dataset.busy;
        }
    });
    if (!single) {
        window.addEventListener('hashchange',load);
        load();
    }
})();
