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
