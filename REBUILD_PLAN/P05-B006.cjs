const assert = require('node:assert/strict')
const fs = require('node:fs')
const path = require('node:path')
const {spawnSync} = require('node:child_process')
const {inventory} = require('./curriculum.cjs')

const source = inventory.slice(50, 60)
const batch = JSON.parse(fs.readFileSync('backend-lab/database/content/P05-B006.json', 'utf8'))
assert.equal(batch.length, 10)
assert.deepEqual(batch.map(entry => entry.source_key), source.map(row => row.source))

for (const [index, entry] of batch.entries()) {
    assert.equal(entry.slug, source[index].slug)
    assert.equal(entry.archived_questions, source[index].questions)
    assert.equal(new URL(entry.reference).protocol, 'https:')
    if (entry.language === 'text') {
        assert.ok(entry.code && entry.expected)
        console.log('MANUAL REVIEW', entry.slug)
        continue
    }
    assert.equal(entry.language, 'php')
    const args = ['-n', '-d', 'display_errors=stderr', '-d', 'error_reporting=-1']
    if (entry.slug === 'composite-indexes-1') {
        const config = spawnSync('php', ['-r', 'echo ini_get("extension_dir");'], {encoding: 'utf8'})
        assert.equal(config.status, 0)
        args.push('-d', 'extension='+path.join(config.stdout.trim(), 'php_pdo_sqlite.dll'))
    }
    const run = spawnSync('php', args, {input: entry.code, encoding: 'utf8', timeout: 10000})
    assert.ifError(run.error)
    assert.equal(run.status, 0, entry.slug+' '+run.stderr)
    assert.equal(run.stderr, '', entry.slug)
    assert.equal(run.stdout.replace(/\r\n/g, '\n').trimEnd(), entry.expected, entry.slug)
    console.log('PASS', entry.slug)
}
