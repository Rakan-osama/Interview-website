const assert = require('node:assert/strict')
const fs = require('node:fs')
const {spawnSync} = require('node:child_process')
const {inventory} = require('./curriculum.cjs')

const source = inventory.slice(20, 30)
const batch = JSON.parse(fs.readFileSync('backend-lab/database/content/P05-B003.json', 'utf8'))
const active = source.filter(row => row.disposition === 'Pending review')
assert.deepEqual(batch.map(entry => entry.source_key), active.map(row => row.source))
assert.equal(source.length - active.length, 5)

for (const [index, entry] of batch.entries()) {
    const original = active[index]
    assert.equal(entry.slug, original.slug)
    assert.equal(entry.title, original.title)
    assert.equal(entry.archived_questions, original.questions)
    const run = spawnSync('php', ['-n', '-d', 'display_errors=stderr', '-d', 'error_reporting=-1'], {
        input: entry.code, encoding: 'utf8', timeout: 5000,
    })
    assert.ifError(run.error)
    assert.equal(run.status, 0, entry.slug + ' ' + run.stderr)
    assert.equal(run.stderr, '', entry.slug)
    assert.equal(run.stdout.replace(/\r\n/g, '\n').trimEnd(), entry.expected, entry.slug)
    console.log('PASS', entry.slug)
}
