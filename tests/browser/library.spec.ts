import { test, expect } from '@playwright/test';
import AxeBuilder from '@axe-core/playwright';
test('organize a private note in nested collections, search, open and export', async ({ page: p }) => {
    if (!process.env.NOTES_TEST_PASSWORD || !process.env.NOTES_TEST_URL)
        throw Error('Set up an isolated test learner.');
    const key = String(Date.now());
    const click = async (label: string) =>
        p.getByRole('button', { name: label, exact: true }).first().click();
    const dialog = p.locator('.nl-dialog[open]');
    const submit = async (label: string) => {
        await dialog.getByRole('button', { name: label, exact: true }).click();
        await expect(dialog).toHaveCount(0);
        await expect(p.locator('#catalog')).not.toHaveAttribute('aria-busy', 'true');
    };
    await p.goto('/notes/create');
    if (p.url().includes('/login')) {
        await p.fill('#email', process.env.NOTES_TEST_EMAIL!);
        await p.fill('#password', process.env.NOTES_TEST_PASSWORD!);
        await p.locator('form button').click();
    }
    await p.waitForSelector('.tiptap');
    await p.fill('#note-title', 'Concurrency ' + key);
    await p.locator('.tiptap').click();
    await p.keyboard.insertText('semaphore' + key);
    await click('Save note');
    await p.waitForURL('**/edit');
    await p.goto('/notes');
    await click('New collection');
    const name = 'Database ' + key;
    await dialog.getByLabel('Collection name').fill(name);
    await submit('Create');
    const root = p.locator('.nl-row').filter({ hasText: name }).first();
    await root.hover();
    await root.getByRole('button', { name: 'Manage ' + name, exact: true }).click();
    await click('Create subfolder');
    const child = 'Race ' + key;
    await dialog.getByLabel('Collection name').fill(child);
    await submit('Create');
    const link = p.locator('.nl-link').filter({ hasText: child }).first();
    await expect(link).toBeVisible();
    const search = p.getByLabel('Search notes', { exact: true });
    await search.fill('semaphore' + key);
    await expect(p.locator('.nl-card mark')).toHaveText('semaphore' + key);
    const card = p.locator('.nl-card').first();
    await expect(p.locator("#nl-side")).not.toContainText(/Smart collections|Recently viewed|Needs review|Recently edited|Mastered/);
    await expect(p.locator("[data-types], .nl-state, [data-do=smart]")).toHaveCount(0);
    await expect(card).not.toHaveAttribute("draggable", "true");
    await card.locator("[data-do=menu]").click();
    await click("Move to collection");
    await dialog.getByLabel("Destination").selectOption(new URL((await link.getAttribute("href"))!, p.url()).searchParams.get("collection")!);
    await submit("Move");
    await expect(card).toHaveAttribute('data-folder', /^[1-9]/);
    await root.locator('a').click();
    await expect(p.locator('.nl-heading h2')).toHaveText(name);
    await expect(p.locator('.nl-title')).toHaveText('Concurrency ' + key);
    await p.locator('[data-do=direct]').click();
    await expect(p.locator('.nl-empty')).toBeVisible();
    await link.click();
    await expect(card).toBeVisible();
    await card.locator('[data-do=pinned]').click();
    await expect(p.locator('.is-pinned .nl-card')).toHaveCount(1);
    await p.locator('[data-do=select]').click();
    await p.locator('[data-do=all]').click();
    await p.locator('[data-do=batch]').click();
    await expect(dialog).not.toContainText("Change review status");
    await p.keyboard.press("Escape");
    await click("Cancel");
    const target = await card.locator(".nl-title").getAttribute("href");
    await card.click({ position: { x: 9, y: 12 } });
    await expect(p).toHaveURL(target!);
    await p.goBack();
    await click("List view");
    await expect(p.locator('.is-list')).toBeVisible();
    await p.goto('/notes');
    await expect(p.locator('.is-list').first()).toBeVisible();
    await link.click();
    await expect(p.locator('.nl-heading h2')).toHaveText(child);
    await click('Grid view');
    await expect(p.locator('.is-list')).toHaveCount(0);
    await card.locator('[data-do=menu]').click();
    await click('Quick preview');
    await expect(p.frameLocator('iframe').locator('.nw-reading')).toContainText('semaphore' + key);
    await dialog.getByLabel('Close').click();
    await card.locator('[data-do=menu]').click();
    const download = p.waitForEvent('download');
    await click('Export ZIP');
    expect((await download).suggestedFilename()).toMatch(/\.zip$/);
    await p.keyboard.press('Control+k');
    await p.locator('#global-query').fill('semaphore' + key);
    await expect(p.locator('#global-search mark')).toHaveText('semaphore' + key);
    await p.keyboard.press('Escape');
    await expect(p.locator('#global-search')).toBeHidden();
    const scan = await new AxeBuilder({ page: p }).include('#catalog').analyze();
    expect(
        scan.violations
            .filter((v) => ['critical', 'serious'].includes(v.impact || ''))
            .map((v) => [v.id, v.nodes[0].target]),
    ).toEqual([]);
    await p.setViewportSize({ width: 390, height: 844 });
    expect(await p.evaluate(() => document.body.scrollWidth)).toBeLessThanOrEqual(390);
    await card.click({ position: { x: 35, y: 35 } });
    await expect(p).toHaveURL(target!);
    await p.goBack();
    await click('Toggle notes sidebar');
    await expect(p.locator('#nl-side')).toBeVisible();
    await click('Close');
});

test('both sidebars remain clickable and keep their own state when the library resizes', async ({
    page: p,
}) => {
    if (!process.env.NOTES_TEST_PASSWORD || !process.env.NOTES_TEST_URL)
        throw Error('Set up an isolated test learner.');
    await p.goto('/notes');
    if (p.url().includes('/login')) {
        await p.fill('#email', process.env.NOTES_TEST_EMAIL!);
        await p.fill('#password', process.env.NOTES_TEST_PASSWORD!);
        await p.locator('form button').click();
    }
    await p.waitForSelector('#catalog');
    const rail = p.locator('[data-collapse-rail]'),
        folders = p.locator('[data-notes-toggle]'),
        panel = p.locator('#nl-side');
    const resize = async (width: number) => p.setViewportSize({ width, height: 765 });
    const toggle = async () => {
        const saved = p.waitForResponse(
            (r) =>
                r.url().endsWith('/library/preferences') &&
                r.request().postData()?.includes('collapsed') === true,
        );
        await folders.click();
        expect((await saved).ok()).toBeTruthy();
    };
    const layout = async () => {
        await expect
            .poll(() =>
                p.evaluate(() => {
                    const controls = document.querySelectorAll<HTMLElement>(
                        '.bar button,.bar a,.bar h1,.nl-tools button,.nl-tools select,.nl-search input',
                    );
                    return (
                        document.documentElement.scrollWidth <= innerWidth &&
                        Array.from(controls).every((el) => {
                            if (!el.getClientRects().length) return true;
                            const r = el.getBoundingClientRect();
                            return (
                                r.left >= 0 &&
                                r.right <= innerWidth &&
                                el.contains(
                                    document.elementFromPoint(r.left + r.width / 2, r.top + r.height / 2),
                                )
                            );
                        })
                    );
                }),
            )
            .toBe(true);
    };
    await resize(1147);
    if (!(await panel.isVisible())) await toggle();
    await layout();
    await toggle();
    await expect(panel).toBeHidden();
    await layout();
    await rail.click();
    await expect(rail).toHaveAttribute('aria-expanded', 'false');
    await p.reload();
    await expect(rail).toHaveAttribute('aria-expanded', 'false');
    await expect(folders).toHaveAttribute('aria-expanded', 'false');
    await layout();
    await rail.click();
    await expect(rail).toHaveAttribute('aria-expanded', 'true');
    for (const width of [1081, 1080, 992, 991, 768, 390, 320]) {
        await resize(width);
        await layout();
    }
    await folders.click();
    await expect(panel).toBeVisible();
    await p.keyboard.press('Escape');
    await expect(panel).toBeHidden();
    await expect(folders).toBeFocused();
    await folders.click();
    await resize(1487);
    await expect(panel).toBeHidden();
    await expect(folders).toHaveAttribute('aria-expanded', 'false');
    await toggle();
    await expect(panel).toBeVisible();
    await layout();
    await resize(390);
    await expect(panel).toBeHidden();
    await p.evaluate(() => window.scrollTo(0, document.body.scrollHeight));
    await expect(folders).toBeInViewport({ ratio: 1 });
    await p.getByRole('button', { name: 'Open menu' }).click();
    await expect(p.locator('#navigation')).toBeVisible();
    await expect(panel).toBeHidden();
});

test('Notes has its layout on the first frame of desktop and mobile reloads', async ({ page }) => {
    if (!process.env.NOTES_TEST_PASSWORD || !process.env.NOTES_TEST_URL)
        throw Error('Set up an isolated test learner.');
    await page.goto('/login');
    await page.fill('#email', process.env.NOTES_TEST_EMAIL!);
    await page.fill('#password', process.env.NOTES_TEST_PASSWORD!);
    await Promise.all([page.waitForURL(url => url.pathname !== '/login'), page.locator('form button').click()]);
    await page.addInitScript(() => {
        const inspect = () => {
            const library = document.querySelector('#catalog');
            if (!library) return requestAnimationFrame(inspect);
            library.setAttribute('data-first-layout', getComputedStyle(library).display);
        };
        requestAnimationFrame(inspect);
    });
    await page.goto('/notes');
    await expect(page.locator('#catalog')).toHaveCSS('display', 'grid');
    await page.route('**/assets/css/library.css*', route => route.abort());
    for (const width of [1440, 390, 960]) {
        await page.setViewportSize({ width, height: 800 });
        await page.reload();
        await expect(page.locator('#catalog')).toHaveAttribute('data-first-layout', 'grid');
        await expect(page.locator('#workspace > h1')).toBeHidden();
        await expect(page.locator('.nl-close')).toBeHidden();
    }
});
