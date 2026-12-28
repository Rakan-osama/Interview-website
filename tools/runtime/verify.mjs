// Run against an isolated copy with a synthetic account and PERFORMANCE_TRACING=true.
import { request } from '@playwright/test';
import assert from 'node:assert/strict';

const { NOTES_TEST_URL: baseURL, NOTES_TEST_EMAIL: email, NOTES_TEST_PASSWORD: password } = process.env;
assert.equal(baseURL, 'http://127.0.0.1:18181', 'Use the private trial port.');
assert(email && password, 'Provide the test account in NOTES_TEST_EMAIL and NOTES_TEST_PASSWORD.');
const api = await request.newContext({ baseURL, maxRedirects: 0, timeout: 20000 });
const routes = ['/', '/tracks', '/tracks/oop-solid-1', '/tracks/oop-solid-1/lessons/what-is-abstraction-0',
    '/tasks', '/search?q=abstract', '/notes'];
function percentile(input, q) {
    const sorted = [...input].sort((a, b) => a - b);
    return sorted[Math.ceil(sorted.length * q) - 1];
}
async function measure(path) {
    const start = performance.now();
    const response = await api.get(path);
    try {
        const elapsed = Math.round(performance.now() - start);
        assert.equal(response.status(), 200, path);
        const h = response.headers();
        assert.match(h['x-request-id'] ?? '', /^[a-f0-9]{24}$/);
        const delay = h['server-timing']?.match(/dispatch;dur=([0-9.]+)/);
        assert(delay, 'Missing dispatch metric. Check tracing and the Apache template.');
        return { elapsed, dispatch: Number(delay[1]) };
    } finally {
        await response.dispose();
    }
}
try {
    for (const path of ['/.env', '/composer.json', '/__lab_ready.php', '/phpmyadmin', '/storage/logs/laravel.log']) {
        const result = await api.get(path);
        assert([403, 404].includes(result.status()), path);
    }
    const manifest = await api.get('/manifest.webmanifest');
    assert.equal(manifest.status(), 200);
    assert.match(manifest.headers()['content-type'], /^application\/manifest\+json/);
    const login = await (await api.get('/login')).text();
    const token = login.match(/name="_token"[^>]*value="([^"]+)"/)?.[1];
    assert(token, 'Login token missing.');
    const auth = await api.post('/login', { form: { _token: token, email, password } });
    assert.equal(auth.status(), 302, 'Test login failed.');
    await measure('/');
    for (const count of [1, 2, 3, 4, 6, 8, 12]) {
        const samples = [];
        for (let i = 0; i < 10; ++i) {
            const batch = Array.from({ length: count }, (_, j) => measure(routes[(i + j) % routes.length]));
            samples.push(...await Promise.all(batch));
        }
        const waits = samples.map(s => s.dispatch);
        const times = samples.map(s => s.elapsed);
        console.table([{ count, requests: samples.length, medianMs: percentile(times, .5),
            p95Ms: percentile(times, .95), p99Ms: percentile(times, .99),
            dispatchP95Ms: percentile(waits, .95), dispatchMaxMs: Math.max(...waits) }]);
        if (count <= 4) assert(percentile(waits, .95) < 900, 'Repeated worker dispatch delay detected.');
    }
} finally {
    await api.dispose();
}
