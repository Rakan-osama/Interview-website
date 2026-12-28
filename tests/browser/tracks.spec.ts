import { test, expect } from "@playwright/test";
import AxeBuilder from "@axe-core/playwright";

test("browse tracks, combine filters, search lessons and switch layout", async ({
    page,
}) => {
    if (!process.env.NOTES_TEST_URL || !process.env.NOTES_TEST_PASSWORD)
        throw Error("Use an isolated learner and seeded curriculum.");
    await page.goto("/login");
    await page.fill("#email", process.env.NOTES_TEST_EMAIL!);
    await page.fill("#password", process.env.NOTES_TEST_PASSWORD!);
    await Promise.all([
        page.waitForURL((url) => url.pathname != "/login"),
        page.locator("form button").click(),
    ]);
    await page.goto("/tracks");
    const cards = page.locator(".tc-card");
    const grid = page.locator(".tc-grid").first();
    const filters = page.locator("#track-filters");
    // Reproduce a reload with the secondary styles and font unavailable.
    await page.route(
        /\/assets\/(css\/(tracks|brand)\.css|vendor\/bootstrap-icons@)/,
        (route) => route.abort(),
    );
    await page.addInitScript(() => {
        const inspect = () => {
            const grid = document.querySelector<HTMLElement>(".tc-grid");
            if (!grid) return requestAnimationFrame(inspect);
            grid.dataset.initialDisplay = getComputedStyle(grid).display;
        };
        requestAnimationFrame(inspect);
    });
    for (const width of [1900, 390, 1487]) {
        await page.setViewportSize({ width, height: 900 });
        await page.reload();
        await expect(grid).toHaveAttribute("data-initial-display", "grid");
        await expect(page.locator(".tc-card").first()).toHaveCSS(
            "display",
            "flex",
        );
        expect(
            await page
                .locator(".tc-icon i")
                .first()
                .evaluate(async (el) => {
                    const icon = getComputedStyle(el, "::before");
                    if (!icon.content || icon.content === "none") return false;
                    const fonts = await document.fonts.load(
                        '16px "bootstrap-icons"',
                    );
                    return fonts.some((font) => font.status === "loaded");
                }),
        ).toBe(true);
    }
    const count = await cards.count();
    expect(count).toBeGreaterThan(1);
    await expect(filters).toBeHidden();
    await expect(page.locator(".tc-results details:not([open])")).toHaveCount(
        0,
    );
    const first = page.locator(".tc-strip a").nth(1);
    const size = parseInt(await first.locator("small").innerText());
    await first.click();
    await expect(cards).toHaveCount(size);
    await page.locator(".tc-results summary").first().click();
    await expect(grid).toBeHidden();
    await page.locator(".tc-results summary").first().click();
    await expect(grid).toBeVisible();
    await page.click(".tc-filter");
    await filters.locator("[name=level]").selectOption("Mid-Level");
    await filters.locator("[name=status]").selectOption("unvisited");
    await filters.locator("[name=completion]").selectOption("new");
    await filters.getByText("Apply filters").click();
    await expect(page.locator(".tc-filter b")).toHaveText("4");
    await page.locator('.tc-chips a[title="Remove Difficulty"]').click();
    await expect(page.locator(".tc-filter b")).toHaveText("3");
    await page.click(".tc-filter");
    await filters.getByText("Reset filters").click();
    await expect(cards).toHaveCount(count);
    for (const sort of [
        "recent",
        "progress",
        "difficulty",
        "title",
        "curriculum",
    ]) {
        await page.selectOption("select[name=sort]", sort);
        await expect
            .poll(() => new URL(page.url()).searchParams.get("sort"))
            .toBe(sort === "curriculum" ? null : sort);
    }
    await page.click(".tc-views [value=list]");
    await page.reload();
    await expect(page.locator("#track-browser")).toHaveClass(/tc-list/);
    await page.click(".tc-views [value=grid]");
    await page.fill("[name=q]", "Inheritance");
    await expect(
        page.locator(".tc-hits a").filter({ hasText: "Inheritance" }).first(),
    ).toBeVisible();
    await expect(page.locator(".tc-hits a").first()).toHaveAttribute(
        "href",
        /\/lessons\//,
    );
    await page.fill("[name=q]", "no match xzzxyy");
    await expect(page.getByText("No matching tracks or lessons")).toBeVisible();
    await page.getByText("Clear all", { exact: true }).click();
    await expect(cards).toHaveCount(count);
    const audit = await new AxeBuilder({ page })
        .include("#track-browser")
        .analyze();
    expect(
        audit.violations
            .filter((v) => ["serious", "critical"].includes(v.impact || ""))
            .map((v) => [v.id, v.nodes[0].target]),
    ).toEqual([]);
    for (const [width, columns] of [
        [1568, 4],
        [1024, 3],
        [768, 2],
        [390, 1],
        [320, 1],
    ]) {
        await page.setViewportSize({ width, height: 800 });
        await expect
            .poll(() =>
                page.evaluate(() => document.documentElement.scrollWidth),
            )
            .toBeLessThanOrEqual(width);
        expect(
            await grid.evaluate(
                (el) =>
                    getComputedStyle(el).gridTemplateColumns.split(" ").length,
            ),
        ).toBe(columns);
    }
    await page.click(".tc-filter");
    await expect(filters).toBeInViewport({ ratio: 0.99 });
    await page.keyboard.press("Escape");
    await expect(filters).toBeHidden();
    const card = cards.first();
    const url = await card.locator(".tc-action").getAttribute("href");
    await card.click({ position: { x: 12, y: 12 } });
    await expect(page).toHaveURL(url!);
    await page.goBack();
    const overview = card.locator("h3 a");
    const path = await overview.getAttribute("href");
    await overview.click();
    await expect(page).toHaveURL(path!);
});
