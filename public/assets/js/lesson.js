(() => {
    document.querySelectorAll('[data-finance-lab]').forEach(lab => {
        const choice = lab.querySelector('select');
        const run = lab.querySelector('[data-run-fixture]');
        const output = lab.querySelector('output');
        choice.onchange = () => output.textContent = 'Run the selected case.';
        run.onclick = async () => {
            run.disabled = choice.disabled = true;
            output.textContent = 'Running…';
            try {
                const response = await fetch(choice.value, {headers:{Accept:'application/json'}});
                if (!response.ok) throw Error();
                const {result,expected} = await response.json();
                output.textContent = 'Result ' + result + ' · Expected ' + expected + (result === expected ? ' · Match' : ' · Check the discrepancy');
            } catch {
                output.textContent = 'Query unavailable. Check your session and try again.';
            } finally {
                run.disabled = choice.disabled = false;
            }
        };
    });
    let assets;
    let running;
    for (const button of document.querySelectorAll('[data-check]')) {
        const box = button.closest('.quick-check');
        const message = box.querySelector('[data-feedback-message]');
        const solution = box.querySelector('[data-solution]');
        button.hidden = false;
        box.addEventListener('input', () => {
            message.textContent = '';
            solution.open = false;
        });
        button.onclick = () => {
            const selected = box.querySelector(':checked');
            const field = box.querySelector('[data-answer]');
            if (selected) {
                message.textContent = (selected.value === 'yes' ? 'Correct. ' : 'Try again. ') + selected.dataset.feedback;
            } else if (!field?.value.trim()) {
                message.textContent = 'Try an answer or open the hint first.';
            } else if (field.dataset.answer) {
                message.textContent = field.value.trim().replace(/(\d),(?=\d{3}\b)/g,'$1') === field.dataset.answer
                    ? 'Correct. Review the reasoning below.' : 'Try again. Check the input sizes in the hint.';
            } else {
                solution.open = true;
                message.textContent = 'Compare your reasoning with the solution. Revise your answer to try again.';
            }
        };
    }
    const folder = '/assets/vendor/php-wasm@3.1.54/';
    async function load(name, type) {
        const response = await fetch(folder + name, {credentials:'omit'});
        if (!response.ok) throw Error('Local PHP assets unavailable.');
        return response[type]();
    }
    async function php(source, signal) {
        if (!window.WebAssembly || !window.Worker) throw Error('Browser execution unavailable.');
        // Run untagged snippets as PHP, preserving editor line numbers and saved text.
        if (!/^\s*<\?(?:php(?:\s|$)|=)/i.test(source)) source = '<?php ' + source;
        assets ??= Promise.all([load('worker.js','text'),load('php.wasm','arrayBuffer'),load('../../js/lesson-frame.html','text')])
            .catch(error => { assets = null; throw error; });
        const [script,bytes,documentSource] = await assets;
        signal.throwIfAborted();
        const frame = document.createElement('iframe');
        frame.hidden = true;
        frame.sandbox = 'allow-scripts';
        frame.srcdoc = documentSource;
        const {port1,port2} = new MessageChannel();
        const binary = bytes.slice(0);
        try {
            return await new Promise((resolve,reject) => {
                signal.addEventListener('abort', () => reject(signal.reason), {once:true});
                port1.onmessage = e => resolve(e.data);
                frame.onload = () => frame.contentWindow.postMessage({script,source,binary},'*',[port2,binary]);
                document.body.append(frame);
            });
        } finally {
            port1.close();
            frame.remove();
        }
    }
    async function sql(query, signal) {
        const response = await fetch('/tracks/labs', {
            signal, method:'POST',
            headers:{'Content-Type':'application/json',Accept:'application/json',
                'X-CSRF-TOKEN':document.querySelector('#lesson-actions [name=_token]').value},
            body:JSON.stringify({query,action:'select'}),
        });
        const data = await response.json();
        if (!response.ok) throw Error(data.message || 'Query unavailable.');
        return {output:JSON.stringify(data.rows)};
    }
    const sheet = document.querySelector('#practice[data-sheet]');
    if (sheet) new MutationObserver(() => initializeRunners(sheet)).observe(sheet, {childList:true});
    initializeRunners(document);
    function initializeRunners(root) {
    for (const box of root.querySelectorAll('[data-runner]')) {
        if (box.dataset.runnerReady) continue;
        box.dataset.runnerReady = 'true';
        const start = box.querySelector('[data-run]');
        const stop = box.querySelector('[data-stop]');
        const field = box.querySelector('textarea[data-code]');
        const status = box.querySelector('[data-result]');
        const output = box.querySelector('[data-output]');
        const normalize = value => value.replace(/\r\n/g,'\n').trimEnd();
        let version = 0;
        start.hidden = false;
        field.addEventListener('input', () => {
            version++;
            if (!output.hidden) status.textContent = 'Code changed. Run again to refresh this result.';
        });
        start.onclick = async () => {
            running?.abort(Error('Stopped.'));
            const controller = running = new AbortController();
            const timer = setTimeout(() => controller.abort(Error('Execution timed out.')), 6000);
            const revision = version;
            start.hidden = true;
            stop.hidden = false;
            stop.onclick = () => controller.abort(Error('Stopped.'));
            status.textContent = 'Running…';
            output.hidden = true;
            try {
                const execute = box.dataset.runner === 'php' ? php : sql;
                const result = await execute(field.value, controller.signal);
                const text = [result.output,result.error].filter(Boolean).join('\n');
                output.textContent = text.slice(0,131072) || (result.failed ? 'PHP execution failed.'
                    : 'No output. Use echo, print_r() or var_dump() to display a result.');
                output.hidden = false;
                status.textContent = revision !== version ? 'Code changed. Run again to refresh this result.'
                    : result.failed || result.error ? 'Execution error'
                    : !text ? 'Execution finished without output.'
                    : !box.dataset.expected ? 'Execution finished. Review the output below.'
                    : normalize(text) === normalize(box.dataset.expected) ? 'Output matches this example.'
                    : 'Output differs from the expected result.';
            } catch (error) {
                status.textContent = error.message || 'Execution unavailable. See the expected result.';
            } finally {
                clearTimeout(timer);
                if (running === controller) running = null;
                stop.hidden = true;
                start.hidden = false;
            }
        };
    }
    }
})();
