const assert = require('node:assert/strict')
const fs = require('node:fs')
const {spawnSync} = require('node:child_process')
const {inventory} = require('./curriculum.cjs')

const [batchId, first, last] = process.argv.slice(2)
assert.match(batchId ?? '', /^P05-B[0-9]{3}$/)
assert.match(first ?? '', /^[1-9][0-9]*$/)
assert.match(last ?? '', /^[1-9][0-9]*$/)
assert.ok(Number(first) <= Number(last) && Number(last) <= inventory.length)

const source = inventory.slice(Number(first) - 1, Number(last))
const active = source.filter(row => row.disposition === 'Pending review')
const batch = JSON.parse(fs.readFileSync('backend-lab/database/content/'+batchId+'.json', 'utf8'))
assert.deepEqual(batch.map(entry => entry.source_key), active.map(row => row.source))
for (const [index, entry] of batch.entries()) {
    assert.equal(entry.slug, active[index].slug)
    assert.equal(entry.archived_questions, active[index].questions)
    assert.equal(new URL(entry.reference).protocol, 'https:')
    const result = spawnSync('php', ['-n', '-d', 'display_errors=stderr', '-d', 'error_reporting=-1'], {
        input: entry.code, encoding: 'utf8', timeout: 10000,
    })
    assert.ifError(result.error)
    assert.equal(result.status, 0, entry.slug+' '+result.stderr)
    assert.equal(result.stderr, '', entry.slug)
    assert.equal(result.stdout.replace(/\r\n/g, '\n').trimEnd(), entry.expected, entry.slug)
    console.log('PASS', entry.slug)
}
console.log(batch.length, 'PHP examples;', source.length - active.length, 'archived source rows')
