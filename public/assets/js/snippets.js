(() => {
    if (window.hljs) {
        hljs.registerLanguage('blade', () => ({
            subLanguage: 'xml',
            contains: [
                {className:'comment', begin:/{{--/, end:/--}}/},
                {className:'keyword', begin:/@\w+/},
                {begin:/{{|{!!/, end:/}}|!!}/, subLanguage:'php'},
            ],
        }));
    }

    function init(block) {
        if (block.dataset.ready) return;
        const code = block.querySelector('pre code');
        if (!code) return;
        const source = code.textContent;
        const language = block.dataset.language;
        block.dataset.ready = 'true';
        if (window.hljs && hljs.getLanguage(language)) {
            // Highlight.js escapes source text. Never treat raw source as HTML.
            code.innerHTML = hljs.highlight(source, {language, ignoreIllegals:true}).value;
            if (['php','javascript','sql'].includes(language)) {
                // The bundled grammars leave many operators as plain text.
                const walker = document.createTreeWalker(code, NodeFilter.SHOW_TEXT);
                const nodes = [];
                while (walker.nextNode()) {
                    if (!walker.currentNode.parentElement.closest('.hljs-string,.hljs-comment,.hljs-meta,.hljs-regexp')) nodes.push(walker.currentNode);
                }
                for (const node of nodes) {
                    const parts = node.data.split(/([=<>!+*/%&|?-]+)/g);
                    if (parts.length < 2) continue;
                    node.replaceWith(...parts.map((text,i) => {
                        if (!(i % 2)) return text;
                        const span = document.createElement('span');
                        span.className = 'hljs-operator';
                        span.textContent = text;
                        return span;
                    }));
                }
            }
        }
        const gutter = document.createElement('span');
        gutter.className = 'code-lines';
        gutter.setAttribute('aria-hidden', 'true');
        gutter.textContent = source.split('\n').map((_,i) => i+1).join('\n');
        code.before(gutter);
        block.querySelector('[data-copy]').addEventListener('click', async () => {
            const status = block.querySelector('[role=status]');
            try {
                await navigator.clipboard.writeText(source);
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
    }
    const scan = root => {
        if (root.matches?.('[data-snippet]')) init(root);
        root.querySelectorAll?.('[data-snippet]').forEach(init);
    };
    scan(document);
    new MutationObserver(records => {
        for (const record of records) record.addedNodes.forEach(scan);
    }).observe(document.body, {childList:true, subtree:true});
})();
