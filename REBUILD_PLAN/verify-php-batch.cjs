const assert = require('node:assert/strict')
const fs = require('node:fs')
const path = require('node:path')
const {spawnSync} = require('node:child_process')
const {inventory} = require('./curriculum.cjs')

const [batchId, first, last] = process.argv.slice(2)
assert.match(batchId ?? '', /^P05-B[0-9]{3}$/)
const batch = JSON.parse(fs.readFileSync('backend-lab/database/content/'+batchId+'.json', 'utf8'))
const supplemental = first === undefined && last === undefined
let source = []
let active = []
if (supplemental) {
    const tracks = new Set(inventory.map(row => row.track_key))
    assert.ok(batch.length >= 10 && batch.length <= 20)
    assert.equal(new Set(batch.map(entry => entry.source_key)).size, batch.length)
    assert.equal(new Set(batch.map(entry => entry.slug)).size, batch.length)
    for (const entry of batch) {
        assert.equal(entry.source_key, 'supplemental:' + entry.slug)
        assert.ok(tracks.has(entry.track_source_key))
        assert.ok(!inventory.some(row => row.slug === entry.slug))
        for (const field of ['title', 'objective', 'explanation', 'question', 'answer', 'code', 'expected']) {
            assert.ok(entry[field]?.trim(), entry.slug + ' ' + field)
        }
    }
} else {
    assert.match(first ?? '', /^[1-9][0-9]*$/)
    assert.match(last ?? '', /^[1-9][0-9]*$/)
    assert.ok(Number(first) <= Number(last) && Number(last) <= inventory.length)
    source = inventory.slice(Number(first) - 1, Number(last))
    active = source.filter(row => row.disposition === 'Pending review')
    assert.deepEqual(batch.map(entry => entry.source_key), active.map(row => row.source))
}
for (const [index, entry] of batch.entries()) {
    if (!supplemental) {
        assert.equal(entry.slug, active[index].slug)
        assert.equal(entry.archived_questions, active[index].questions)
    }
    assert.equal(new URL(entry.reference).protocol, 'https:')
    if (['text', 'sql'].includes(entry.language)) {
        assert.ok(entry.code.trim() && entry.expected.trim())
        console.log('DESIGN EXERCISE', entry.slug)
        continue
    }
    assert.equal(entry.language ?? 'php', 'php')
    const args = ['-n', '-d', 'display_errors=stderr', '-d', 'error_reporting=-1']
    const extensions = entry.extensions ?? []
    if (extensions.length) {
        const config = spawnSync('php', ['-r', 'echo ini_get("extension_dir");'], {encoding: 'utf8'})
        assert.equal(config.status, 0)
        for (const extension of extensions) {
            assert.ok(['mbstring', 'pdo_sqlite'].includes(extension))
            args.push('-d', 'extension='+path.join(config.stdout.trim(), 'php_'+extension+'.dll'))
        }
    }
    const result = spawnSync('php', args, {
        cwd: 'backend-lab', input: entry.code, encoding: 'utf8', timeout: 10000,
    })
    assert.ifError(result.error)
    assert.equal(result.status, 0, entry.slug+' '+result.stderr)
    assert.equal(result.stderr, '', entry.slug)
    assert.equal(result.stdout.replace(/\r\n/g, '\n').trimEnd(), entry.expected, entry.slug)
    console.log('PASS', entry.slug)
}
const designCount = batch.filter(entry => ['text', 'sql'].includes(entry.language)).length
console.log(batch.length - designCount, 'PHP examples;', designCount, 'design exercises;', source.length - active.length, 'archived source rows')
