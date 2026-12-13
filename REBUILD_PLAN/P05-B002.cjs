const assert = require('node:assert/strict')
const fs = require('node:fs')
const path = require('node:path')
const {spawnSync} = require('node:child_process')
const {inventory} = require('./curriculum.cjs')

const batch = JSON.parse(fs.readFileSync('backend-lab/database/content/P05-B002.json', 'utf8'))
assert.equal(batch.length, 10)
let questionCount = 0
for (const [index, entry] of batch.entries()) {
    const {slug, expected, code} = entry
    const source = inventory[index + 10]
    assert.equal(entry.source_key, source.source)
    assert.equal(slug, source.slug)
    assert.equal(entry.objective, source.objective)
    assert.equal(entry.archived_questions, source.questions)
    questionCount += source.questions
    const args = ['-n', '-d', 'display_errors=stderr', '-d', 'error_reporting=-1']
    if (slug === 'string-encoding-17') {
        const extensionDir = spawnSync('php', ['-r', 'echo ini_get("extension_dir");'], {encoding:'utf8'})
        assert.equal(extensionDir.status, 0)
        args.push('-d', 'extension=' + path.join(extensionDir.stdout.trim(), 'php_mbstring.dll'))
    }
    const run = spawnSync('php', args, {input:code, encoding:'utf8', timeout:5000})
    assert.ifError(run.error)
    assert.equal(run.status, 0, slug + ' ' + run.stderr)
    assert.equal(run.stderr, '', slug)
    assert.equal(run.stdout.replace(/\r\n/g, '\n').trimEnd(), expected, slug)
    console.log('PASS', slug)
}
console.log(batch.length, "lessons and", questionCount, "related archived questions")
