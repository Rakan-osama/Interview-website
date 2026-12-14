const assert = require('node:assert/strict')
const fs = require('node:fs')
const path = require('node:path')
const {spawnSync} = require('node:child_process')
const {read} = require('./curriculum.cjs')

const batch = process.argv[2]
assert.match(batch ?? '', /^P06-B[0-9]{3}$/)
const originals = new Map(read('lesson_questions').map(row => [row.id, row]))
const originalPrompts = new Set([...originals.values()].map(row => normalize(row.prompt)))
const variants = JSON.parse(fs.readFileSync('backend-lab/database/content/'+batch+'.json', 'utf8'))
const manifest = JSON.parse(fs.readFileSync('backend-lab/database/content/curated-question-batches.json', 'utf8'))
const otherVariants = manifest.filter(name => name !== batch)
    .flatMap(name => JSON.parse(fs.readFileSync('backend-lab/database/content/'+name+'.json', 'utf8')))
const keys = new Set(otherVariants.map(variant => variant.key))
const prompts = new Set(otherVariants.map(variant => normalize(variant.prompt)))
let fixtures = 0

function normalize(value) {
    return value.toLowerCase().replace(/\s+/g, ' ').trim()
}

function verifyPhp(code, expected, key, extensions = []) {
    const args = ['-n', '-d', 'display_errors=stderr', '-d', 'error_reporting=-1']
    if (extensions.length) {
        const config = spawnSync('php', ['-r', 'echo ini_get("extension_dir");'], {encoding: 'utf8'})
        assert.equal(config.status, 0)
        for (const extension of extensions) {
            assert.equal(extension, 'pdo_sqlite', key)
            args.push('-d', 'extension='+path.join(config.stdout.trim(), 'php_'+extension+'.dll'))
        }
    }
    const result = spawnSync('php', args, {
        cwd: 'backend-lab', input: code, encoding: 'utf8', timeout: 5000,
    })
    assert.ifError(result.error)
    assert.equal(result.status, 0, key + ' ' + result.stderr)
    assert.equal(result.stderr, '', key)
    assert.equal(result.stdout.replace(/\r\n/g, '\n').trimEnd(), expected, key)
    fixtures++
}

for (const variant of variants) {
    const original = originals.get(variant.question_source_key)
    assert.ok(original, variant.key)
    assert.equal(variant.type, original.type)
    assert.ok(!keys.has(variant.key), variant.key)
    keys.add(variant.key)
    assert.ok(variant.title.trim() && variant.prompt.trim() && variant.answer.direct.trim(), variant.key)
    assert.equal(new URL(variant.reference).protocol, 'https:')
    const prompt = normalize(variant.prompt)
    assert.ok(!originalPrompts.has(prompt) && !prompts.has(prompt), variant.key)
    prompts.add(prompt)

    const options = variant.options ?? []
    if (['single_choice', 'multiple_choice'].includes(variant.type)) {
        const correct = options.filter(option => option[1] === true).length
        assert.ok(correct > 0 && correct < options.length, variant.key)
        if (variant.type === 'single_choice') assert.equal(correct, 1, variant.key)
        assert.equal(new Set(options.map(option => normalize(option[0]))).size, options.length, variant.key)
        for (const [text, correct, rationale] of options) {
            assert.ok(text.trim() && rationale.trim(), variant.key)
            assert.equal(typeof correct, 'boolean', variant.key)
        }
    } else {
        assert.equal(options.length, 0, variant.key)
    }

    if (variant.verification) {
        const {observed, expected, extensions} = variant.verification
        verifyPhp(variant.details.artifact.content, observed, variant.key, extensions)
        if (variant.answer.code) verifyPhp(variant.answer.code, expected, variant.key, extensions)
    }
}
console.log(variants.length, 'curated variants validated,', fixtures, 'PHP cases executed')
