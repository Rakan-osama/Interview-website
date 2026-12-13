const assert = require('node:assert/strict')
const fs = require('node:fs')
const path = require('node:path')
const {spawnSync} = require('node:child_process')
const {inventory} = require('./curriculum.cjs')

const source = inventory.slice(40, 50).filter(row => row.disposition === 'Pending review')
const batch = JSON.parse(fs.readFileSync('backend-lab/database/content/P05-B005.json', 'utf8'))
assert.equal(batch.length, 7)
assert.deepEqual(batch.map(entry => entry.source_key), source.map(row => row.source))

for (const [index, entry] of batch.entries()) {
    assert.equal(entry.archived_questions, source[index].questions)
    const args = ['-n', '-d', 'display_errors=stderr', '-d', 'error_reporting=-1']
    const extensions = {
        'trace-a-request-0': ['mbstring'],
        'laravel-service-provider-lifecycle': ['mbstring'],
        'safe-updates-2': ['pdo_sqlite'],
    }[entry.slug] ?? []
    if (extensions.length) {
        const config = spawnSync('php', ['-r', 'echo ini_get("extension_dir");'], {encoding: 'utf8'})
        assert.equal(config.status, 0)
        for (const extension of extensions) {
            args.push('-d', 'extension='+path.join(config.stdout.trim(), 'php_'+extension+'.dll'))
        }
    }
    const run = spawnSync('php', args, {
        cwd: 'backend-lab', input: entry.code, encoding: 'utf8', timeout: 10000,
    })
    assert.ifError(run.error)
    assert.equal(run.status, 0, entry.slug+' '+run.stderr)
    assert.equal(run.stderr, '', entry.slug)
    assert.equal(run.stdout.replace(/\r\n/g, '\n').trimEnd(), entry.expected, entry.slug)
    console.log('PASS', entry.slug)
}
