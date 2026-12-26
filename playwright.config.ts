import { defineConfig } from '@playwright/test';
export default defineConfig({
    testDir: 'tests/browser',
    timeout: 90000,
    workers: 1,
    use: {
        actionTimeout: 12000,
        baseURL: process.env.NOTES_TEST_URL,
        viewport: { width: 1487, height: 1058 },
        permissions: ['clipboard-read', 'clipboard-write'],
        launchOptions: { executablePath: process.env.BROWSER || undefined },
    },
    reporter: 'list',
});
