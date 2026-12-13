const assert = require('node:assert/strict')
const fs = require('node:fs')
const path = require('node:path')
const {spawnSync} = require('node:child_process')
const {inventory} = require('./curriculum.cjs')

const source = inventory.slice(70, 80)
const active = source.filter(row => row.disposition === 'Pending review')
const batch = JSON.parse(fs.readFileSync('backend-lab/database/content/P05-B008.json', 'utf8'))
assert.equal(batch.length, 9)
assert.deepEqual(batch.map(entry => entry.source_key), active.map(row => row.source))
assert.equal(source[9].disposition, 'Retired with successor')

const config = spawnSync('php', ['-r', 'echo ini_get("extension_dir");'], {encoding: 'utf8'})
assert.equal(config.status, 0)
const sqlite = path.join(config.stdout.trim(), 'php_pdo_sqlite.dll')
const expectedSqlite = new Set(['duplicate-webhooks-0', 'last-item-in-stock-1'])

for (const [index, entry] of batch.entries()) {
    assert.equal(entry.slug, active[index].slug)
    assert.equal(entry.archived_questions, active[index].questions)
    if (entry.language === 'text') {
        assert.ok(entry.code && entry.expected)
        console.log('MANUAL REVIEW', entry.slug)
        continue
    }
    assert.equal(entry.language, 'php')
    const args = ['-n', '-d', 'display_errors=stderr', '-d', 'error_reporting=-1']
    if (expectedSqlite.has(entry.slug)) args.push('-d', 'extension='+sqlite)
    const run = spawnSync('php', args, {input: entry.code, encoding: 'utf8', timeout: 10000})
    assert.ifError(run.error)
    assert.equal(run.status, 0, run.stderr)
    assert.equal(run.stderr, '', entry.slug)
    assert.equal(run.stdout.replace(/\r\n/g, '\n').trimEnd(), entry.expected, entry.slug)
    console.log('PASS', entry.slug)
}
