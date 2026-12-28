import { test, expect } from '@playwright/test';
import AxeBuilder from '@axe-core/playwright';
let cookies: Awaited<ReturnType<import('@playwright/test').BrowserContext['cookies']>> = [];
test.beforeEach(async ({ page }) => {
    if (!process.env.NOTES_TEST_URL || !process.env.NOTES_TEST_PASSWORD)
        throw Error('Configure an isolated test app and a test user.');
    await page.context().addCookies(cookies);
    await page.goto('/notes/create');
    if (page.url().includes('/login')) {
        await page.fill('#email', process.env.NOTES_TEST_EMAIL!);
        await page.fill('#password', process.env.NOTES_TEST_PASSWORD!);
        await page.locator('form button').click();
    }
    await page.waitForSelector('.tiptap');
    cookies = await page.context().cookies();
    await page.fill('#note-title', 'Workspace check');
});
const click = (p, t) => p.getByRole('button', { name: t, exact: true }).first().click();
async function insert(p, name) {
    await click(p, 'Insert');
    await p.locator('.nw-pop').getByRole('button', { name, exact: true }).click();
}
async function save(p) {
    await click(p, 'Save note');
    await expect(p.locator('.nw-status')).toContainText('✓ Saved');
    await p.waitForURL('**/edit');
}
test('table changes and resized merged cells persist', async ({ page: p }) => {
    await insert(p, 'Table');
    await click(p, '3 columns, 4 rows');
    const cells = p.locator('.tiptap td');
    await expect(cells).toHaveCount(9);
    await cells.first().click();
    await p.keyboard.type('Abstraction');
    await click(p, 'Add column after');
    await expect(cells).toHaveCount(12);
    const a = await cells.nth(0).boundingBox(),
        b = await cells.nth(1).boundingBox();
    await p.mouse.move(a.x + 10, a.y + 16);
    await p.mouse.down();
    await p.mouse.move(b.x + 18, b.y + 18, { steps: 8 });
    await p.mouse.up();
    await click(p, 'Merge cells');
    await click(p, 'Cell #d7eaff');
    const head = p.locator('th').first(),
        rect = await head.boundingBox();
    await p.mouse.move(rect.x + rect.width - 2, rect.y + 15);
    await p.mouse.down();
    await p.mouse.move(rect.x + rect.width + 38, rect.y + 15, { steps: 8 });
    await p.mouse.up();
    await save(p);
    await p.reload();
    await expect(cells.first()).toHaveAttribute('colspan', '2');
    await expect(cells.first()).toHaveCSS('background-color', 'rgb(215, 234, 255)');
    await expect(cells.first()).toContainText('Abstraction');
    await expect(p.locator('.tiptap col').first()).toHaveAttribute('style', /width: \d+px/);
});
test('create, connect and edit flowchart shapes without a template', async ({ page: p }) => {
    await p.setViewportSize({ width: 1366, height: 768 });
    await insert(p, 'Flowchart');
    await click(p, 'Edit diagram');
    const box = p.locator('.nw-builder');
    const nodes = box.locator('.x6-node');
    const inline = box.getByLabel('Shape text', { exact: true });
    await click(box, 'Start');
    await expect(inline).toBeFocused();
    await p.keyboard.insertText('Request');
    await inline.press('Enter');
    await box.getByLabel('Shape', { exact: true }).selectOption('Decision');
    await click(box, 'Add node');
    await inline.fill('Valid?');
    await inline.press('Enter');
    await expect(nodes.nth(1)).toHaveText('Valid?');
    const first = await nodes.first().boundingBox();
    const second = await nodes.nth(1).boundingBox();
    expect(first.x + first.width).toBeLessThan(second.x);
    await nodes.first().locator('[port="right"]').dragTo(nodes.nth(1).locator('[port="left"]'));
    await expect(box.locator('.x6-edge')).toHaveCount(1);
    await box.getByRole('button', { name: 'End', exact: true }).dragTo(box.locator('.nw-graph'), {
        targetPosition: { x: 720, y: 110 },
    });
    await inline.fill('Done');
    await inline.press('Enter');
    await nodes.nth(1).dblclick();
    await inline.fill('Discard');
    await inline.press('Escape');
    await expect(nodes.nth(1)).toHaveText('Valid?');
    await box.getByLabel('Label', { exact: true }).fill('Authenticated?');
    await expect(nodes.nth(1)).toHaveText('Authenticated?');
    await nodes.first().dblclick();
    await inline.fill('Login');
    await click(box, 'Apply diagram');
    await save(p);
    await p.reload();
    await p.locator('.nw-widget .nw-viewport img').dblclick();
    await expect(nodes).toHaveText(['Login', 'Authenticated?', 'Done']);
    await expect(box.locator('.x6-edge')).toHaveCount(1);
    await p.setViewportSize({ width: 390, height: 844 });
    await click(box, 'Fit');
    await click(box, 'Process');
    await inline.fill('Check');
    await inline.press('Shift+Enter');
    await p.keyboard.insertText('token');
    await inline.press('Enter');
    await expect(box.getByLabel('Label', { exact: true })).toHaveValue('Check\ntoken');
    await click(box, 'Apply diagram');
    await save(p);
    await p.reload();
    await click(p, 'Edit diagram');
    await expect(nodes).toHaveCount(4);
    await nodes.last().dblclick();
    await expect(inline).toHaveValue('Check\ntoken');
});
test('code, graph, Mermaid, review and reader', async ({ page: p }) => {
    await p.locator('.tiptap').click();
    await p.keyboard.type('/code');
    await p.keyboard.press('Enter');
    await click(p, 'Edit source');
    const code = '<?php\n    echo "ok";  \n';
    await p.locator('.cm-content').first().click();
    await p.keyboard.insertText(code);
    await click(p, 'Block settings');
    await p.getByLabel('Filename', { exact: true }).fill('Example.php');
    await p.locator('.tiptap>p').last().click();
    await insert(p, 'Flowchart');
    await click(p, 'Edit diagram');
    await p.getByLabel('Diagram template').selectOption('Caching strategies');
    await click(p, 'Apply diagram');
    await p.locator('.tiptap>p').last().click();
    await insert(p, 'Mermaid');
    await p.getByRole('button', { name: 'Edit source' }).last().click();
    const source = p.locator('.cm-content').nth(1);
    await source.click();
    await p.keyboard.insertText('incorrect source');
    await expect(p.locator('.nw-validation')).toBeVisible({ timeout: 15000 });
    await source.click();
    await p.keyboard.press('Control+a');
    await p.keyboard.insertText('flowchart LR\nA --> B');
    await expect(p.locator('.nw-figure')).toHaveCount(2, { timeout: 15000 });
    await p.locator('.tiptap>p').last().click();
    await insert(p, 'Interview question');
    await p.locator('.nw-widget').last().getByRole('button', { name: 'Block settings' }).click();
    await p.getByLabel('Question', { exact: true }).fill('What is an API?');
    await p.getByLabel('Answer', { exact: true }).fill('A contract.');
    await save(p);
    await p.reload();
    await expect(p.getByText('Example.php')).toBeVisible();
    await click(p, 'Edit diagram');
    await expect(p.locator('.x6-node')).toHaveCount(4);
    await expect(p.locator('.x6-edge')).toHaveCount(3);
    await expect(p.locator('.nw-graph')).toContainText('Cache hit?');
    await click(p, 'Apply diagram');
    await save(p);
    await p.goto(p.url().replace('/edit', ''));
    await expect(p.locator('.nw-figure')).toHaveCount(2, { timeout: 15000 });
    await click(p, 'Copy code');
    await expect(p.locator('.nw-codePanel pre code')).toHaveJSProperty('textContent', code);
    // The Windows clipboard translates newline delimiters to CRLF.
    expect((await p.evaluate(() => navigator.clipboard.readText())).replaceAll('\r\n', '\n')).toBe(code);
    await expect(p.locator('.code-lines')).toBeVisible();
    await expect(p.locator('pre code .hljs-keyword').first()).toBeVisible();
    await click(p, 'Reveal answer');
    await expect(p.locator('.nw-answer')).toHaveText('A contract.');
    await click(p, 'Understood');
    await expect(p.locator('.nw-review span')).toHaveText('Understood');
    await p.reload();
    await expect(p.locator('.nw-review span')).toHaveText('Understood');
});
test('retry, refresh recovery, stale tab', async ({ page: p, context }) => {
    await p.locator('.tiptap').click();
    await p.keyboard.type('First');
    await save(p);
    const old = await context.newPage();
    await old.goto(p.url());
    await old.waitForSelector('.tiptap');
    await p.route('**/document', (route) => route.abort());
    await p.fill('#note-title', 'Retained title');
    await click(p, 'Save note');
    await expect(p.locator('.nw-error')).toBeVisible();
    await p.unroute('**/document');
    await p.waitForTimeout(200);
    await p.reload();
    await click(p, 'Recover');
    await expect(p.locator('#note-title')).toHaveValue('Retained title');
    await save(p);
    await old.fill('#note-title', 'Stale change');
    await click(old, 'Save note');
    await expect(old.locator('.nw-error')).toContainText('newer version');
    await old.close();
});

test('mixed document with upload, portable backup and restore', async ({ page: p }) => {
    const file = {
        name: 'screen.png',
        mimeType: 'image/png',
        buffer: await p.screenshot({ clip: { x: 0, y: 0, width: 100, height: 70 } }),
    };
    const chooser = p.waitForEvent('filechooser');
    await insert(p, 'Image');
    await (await chooser).setFiles(file);
    await expect(p.locator('.nw-widget img')).toBeVisible();
    await p.locator('.tiptap>p').last().click();
    await insert(p, 'Callout');
    await p.locator('.nw-callout p').click();
    await p.keyboard.type('Key idea');
    await p.locator('.tiptap>p').last().click();
    await insert(p, 'Table');
    await click(p, '3 columns, 4 rows');
    await save(p);
    const id = p.url().split('/').at(-2);
    await click(p, 'Note actions');
    const download = p.waitForEvent('download');
    await click(p, 'Backup with files (ZIP)');
    const bundle = await download;
    await p.locator('dialog button[aria-label="Close"]').click();
    await p.goto('/notes/create');
    await click(p, 'Note actions');
    const restore = p.waitForEvent('filechooser');
    await click(p, 'Restore JSON or ZIP as copy');
    const fs = await import('node:fs');
    await (
        await restore
    ).setFiles({
        name: 'note.zip',
        mimeType: 'application/zip',
        buffer: fs.readFileSync(await bundle.path()),
    });
    await p.waitForURL('**/edit', { timeout: 12000 });
    expect(p.url().split('/').at(-2)).not.toBe(id);
    await expect(p.locator('.nw-widget img')).toHaveJSProperty('complete', true);
    expect(await p.locator('.nw-widget img').evaluate((img) => img.naturalWidth)).toBe(100);
    await expect(p.locator('.nw-callout')).toContainText('Key idea');
    await expect(p.locator('tr')).toHaveCount(4);
});
test('long document with multiple code and diagram blocks, navigation and themes', async ({ page: p }) => {
    const result = await p.evaluate(async () => {
        const block = (type: string, attrs = {}, content = []) => ({
            type,
            attrs: { id: crypto.randomUUID(), ...attrs },
            ...(content.length ? { content } : {}),
        });
        const nodes = [];
        for (let i = 0; i < 30; i++) {
            nodes.push(block('heading', { level: 2 }, [{ type: 'text', text: 'Section ' + i }]));
            nodes.push(
                block('paragraph', {}, [{ type: 'text', text: 'Notes about persistence. '.repeat(50) }]),
            );
            nodes.push(
                block('codePanel', { data: { language: 'php', source: '<?php\n    echo 42;\n'.repeat(12) } }),
            );
            if (i % 5 === 0)
                nodes.push(
                    block('diagram', {
                        data: {
                            kind: 'Flowchart',
                            graph: {
                                nodes: [
                                    {
                                        id: crypto.randomUUID(),
                                        x: 10,
                                        y: 15,
                                        width: 120,
                                        height: 60,
                                        label: 'Client',
                                        color: '#abcdef',
                                        stroke: '#123456',
                                        shape: 'Client',
                                    },
                                ],
                                edges: [],
                            },
                        },
                    }),
                );
        }
        const response = await fetch('/notes/draft', {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('[name=_token]').value,
            },
            body: JSON.stringify({
                title: 'Long note',
                draft_key: crypto.randomUUID(),
                version: 1,
                revision: 0,
                manual: true,
                content: { type: 'doc', content: nodes },
            }),
        });
        return response.json();
    });
    const start = Date.now();
    await p.goto('/notes/' + result.id);
    await expect(p.locator('.nw-codePanel')).toHaveCount(30);
    await expect(p.locator('.nw-outline nav a')).toHaveCount(30);
    await expect(p.locator('.cm-editor')).toHaveCount(0);
    console.log('Long reader ready in', Date.now() - start, 'ms');
    await p.locator('.nw-outline nav a').last().click();
    await expect(p.locator('h2.nw-heading').last()).toBeInViewport();
    await p.locator('[data-theme-toggle]').first().click();
    await p.goto('/notes/' + result.id + '/edit');
    await expect(p.locator('.nw-widget')).toHaveCount(36);
    await expect(p.locator('.cm-editor')).toHaveCount(0);
    await p.locator('.nw-code-rest').first().click();
    await expect(p.locator('.cm-editor')).toHaveCount(1);
});

test('lesson keeps the code canvas full width and opens the same private draft', async ({ page: p }) => {
    await p.evaluate(() => localStorage.setItem('lessonRail', '0'));
    await p.setViewportSize({ width: 1520, height: 726 });
    await p.goto(process.env.NOTES_TEST_LESSON || '/tracks/oop-solid-1/lessons/what-is-abstraction-0#notes');
    const quick = p.locator('#quick-note');
    await expect(quick.locator('.tiptap')).toBeVisible();
    await insert(quick, 'Code');
    await quick.locator('.nw-widget-body').first().click();
    const cm = quick.locator('.cm-content');
    await expect(cm).toBeVisible();
    await p.keyboard.insertText('<?php\n    echo 42;');
    const settings = quick.locator('.nw-inspector');
    await expect(settings).toBeHidden();
    const width = async (sel) => quick.locator(sel).evaluate((n) => n.getBoundingClientRect().width);
    const layout = await width('.nw-layout');
    expect(await width('.nw-card')).toBe(layout);
    expect(await width('.nw-widget')).toBeGreaterThan(layout * 0.8);
    expect(await quick.locator('.nw-tools').evaluate((n) => n.clientHeight)).toBeLessThan(68);
    await click(quick, 'Block settings');
    await expect(settings).toBeVisible();
    expect(await width('.nw-card')).toBe(layout);
    const panel = await settings.boundingBox(),
        canvas = await quick.locator('.nw-card').boundingBox();
    expect(panel.x >= canvas.x + canvas.width || panel.x + panel.width <= canvas.x).toBeTruthy();
    await quick.getByLabel('Filename', { exact: true }).fill('Example.php');
    await p.keyboard.press('Escape');
    await expect(settings).toBeHidden();
    await click(quick, 'Fullscreen');
    await expect(quick.locator('.nw-full')).toBeVisible();
    await expect(quick.getByRole('button', { name: 'Save note' })).toBeInViewport();
    await p.keyboard.press('Escape');
    await expect(quick.locator('.nw-full')).toHaveCount(0);
    for (const width of [1366, 768, 390]) {
        await p.setViewportSize({ width, height: 844 });
        await expect
            .poll(() => p.evaluate(() => document.documentElement.scrollWidth))
            .toBeLessThanOrEqual(width);
    }
    await expect(quick.locator('.nw-status')).toHaveText('Draft saved');
    await quick.locator('[data-expand-note]').click();
    await p.waitForURL('**/edit');
    await expect(p.locator('.nw-code-rest')).toContainText('echo 42;');
    await expect(p.locator('.nw-widget-bar')).toContainText('Example.php');
    await save(p);
});

test('responsive editor and reader', async ({ page: p }) => {
    await insert(p, 'Table');
    await click(p, '3 columns, 4 rows');
    await save(p);
    for (const width of [390, 768, 1366]) {
        await p.setViewportSize({ width, height: 844 });
        await expect
            .poll(() => p.evaluate(() => document.documentElement.scrollWidth))
            .toBeLessThanOrEqual(width);
    }
    await p.goto(p.url().replace('/edit', ''));
    for (const width of [390, 768, 1366]) {
        await p.setViewportSize({ width, height: 844 });
        await expect
            .poll(() => p.evaluate(() => document.documentElement.scrollWidth))
            .toBeLessThanOrEqual(width);
    }
    const violations = (await new AxeBuilder({ page: p }).withTags(['wcag2a', 'wcag2aa']).analyze())
        .violations;
    console.log(violations.map((v) => [v.id, v.nodes.map((n) => n.target)]));
    expect(violations.filter((v) => v.impact === 'critical')).toHaveLength(0);
});

test('lesson loads editors on demand and records visible practice questions', async ({ page }) => {
    const errors: string[] = [];
    const resources: string[] = [];
    page.on('pageerror', (error) => errors.push(error.message));
    page.on('console', (message) => {
        if (message.type() === 'error') errors.push(message.text());
    });
    page.on('requestfailed', (request) => errors.push(request.failure()?.errorText || 'failed request'));
    page.on('response', (response) => {
        resources.push(new URL(response.url()).pathname);
        if (response.status() >= 400) errors.push(String(response.status()));
    });
    const manifest = await page.request.get('/manifest.webmanifest');
    expect(manifest.ok()).toBeTruthy();
    for (const icon of (await manifest.json()).icons)
        expect((await page.request.get(icon.src)).ok()).toBeTruthy();
    const lesson = (process.env.NOTES_TEST_LESSON || '/tracks/oop-solid-1/lessons/what-is-abstraction-0').split('#')[0];
    await page.goto(lesson);
    expect(resources).not.toContain('/assets/notes/editor.js');
    expect(resources.some((path) => path.includes('/mode/dockerfile/'))).toBeFalsy();
    await page.locator('.lesson-tabs a[href="#notes"]').click();
    await expect(page.locator('#quick-note .tiptap')).toBeVisible();
    const view = page.waitForResponse((response) => response.url().endsWith('/practice/views'));
    await page.locator('.lesson-tabs a[href="#practice"]').click();
    await expect(page.locator('.sheet-question').first()).toBeVisible();
    expect((await view).status()).toBe(204);
    const editor = page.locator('#practice [data-editor]').first();
    if (await editor.count()) {
        await editor.scrollIntoViewIfNeeded();
        await expect(editor.locator('.CodeMirror')).toBeVisible();
    }
    expect(errors).toEqual([]);
});
