(() => {
    const root = document.documentElement;
    try {
        if (localStorage.getItem('workspaceTheme') === 'dark') root.dataset.bsTheme = 'dark';
    } catch {}
    document.addEventListener('DOMContentLoaded', () => {
        const button = document.querySelector('[data-theme-toggle]');
        if (!button) return;
        const update = () => {
            const dark = root.dataset.bsTheme === 'dark';
            button.setAttribute('aria-pressed',String(dark));
            button.querySelector('i').className = dark ? 'bi bi-sun' : 'bi bi-moon-stars';
        };
        button.addEventListener('click', () => {
            root.dataset.bsTheme = root.dataset.bsTheme === 'dark' ? 'light' : 'dark';
            try { localStorage.setItem('workspaceTheme',root.dataset.bsTheme); } catch {}
            update();
        });
        update();
    });
})();
