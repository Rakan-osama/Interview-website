const assert = require('node:assert/strict')
const fs = require('node:fs')
const {inventory} = require('./curriculum.cjs')

const contentPath = 'backend-lab/database/content/'
const batches = JSON.parse(fs.readFileSync(contentPath + 'reviewed-batches.json', 'utf8'))
const lessons = batches.flatMap(batch => JSON.parse(fs.readFileSync(contentPath + batch + '.json', 'utf8'))
    .map(lesson => ({...lesson, batch})))
const bySource = new Map(lessons.map(lesson => [lesson.source_key, lesson]))
assert.equal(bySource.size, lessons.length)

const active = inventory.filter(lesson => lesson.disposition === 'Pending review')
const archived = inventory.filter(lesson => lesson.disposition.startsWith('Retired '))
const original = lessons.filter(lesson => !lesson.track_source_key)
assert.deepEqual(original.map(lesson => lesson.source_key).sort(), active.map(lesson => lesson.source).sort())
assert.equal(archived.length, 25)
assert.equal(archived.filter(lesson => lesson.successor).length, 8)
const dispositions = fs.readFileSync('REBUILD_PLAN/P05.md', 'utf8')
for (const lesson of active) {
    assert.equal(bySource.get(lesson.source).archived_questions, lesson.questions)
}
for (const lesson of archived) {
    assert.ok(dispositions.includes(lesson.slug), `Missing disposition for ${lesson.slug}`)
}

const references = new Set(lessons.map(lesson => lesson.batch + '/' + lesson.slug))
for (const lesson of lessons) {
    for (const field of ['title', 'objective', 'explanation', 'question', 'answer', 'code', 'expected']) {
        assert.ok(lesson[field]?.trim(), `${lesson.slug} is missing ${field}`)
    }
    const teachingMaterial = [lesson.explanation, lesson.answer, lesson.code].join(' ')
    assert.doesNotMatch(teachingMaterial, /\b(?:TODO|TBD|lorem ipsum|implement here|your code here)\b/i, lesson.slug)
    assert.equal(new URL(lesson.reference).protocol, 'https:')
}

function csvRows(file) {
    return fs.readFileSync(file, 'utf8').trim().split(/\r?\n/).slice(1).map(line =>
        Array.from(line.matchAll(/"(?:[^"]|"")*"/g), ([field]) => field.slice(1, -1).replaceAll('""', '"')))
}

const baseline = csvRows('REBUILD_PLAN/coverage.csv').map(([area, topic]) => [area, topic])
const matrix = csvRows('REBUILD_PLAN/published-coverage.csv')
assert.equal(baseline.length, 204)
assert.deepEqual(matrix.map(([area, topic]) => [area, topic]), baseline)
for (const [area, topic, status, evidence, nextAction] of matrix) {
    assert.equal(status, 'Covered', `${area}: ${topic}`)
    assert.equal(nextAction, '')
    for (const ref of evidence.split(' ')) assert.ok(references.has(ref), `${area}: ${topic} → ${ref}`)
}
console.log(`${baseline.length} topics mapped to published lessons; ${active.length} active originals, ${archived.length} archived and ${lessons.length - original.length} supplemental lesson keys reconciled.`)
