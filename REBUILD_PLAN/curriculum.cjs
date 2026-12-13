// Run at repository root. No app writes, no learner tables.
const fs = require('node:fs')
const assert = require('node:assert/strict')
const crypto = require('node:crypto')
const base = 'backups/P00-20261213/'
const manifest = JSON.parse(fs.readFileSync(base+'manifest.json'))
function read(table) {
    const key = 'interview_platform.'+table
    const bytes = fs.readFileSync(base+key+'.ndjson')
    assert.equal(crypto.createHash('sha256').update(bytes).digest('hex'), manifest[key][2])
    return bytes.toString().trim().split('\n').map(JSON.parse)
}
function save(name, rows) {
    const keys = Object.keys(rows[0])
    const quote = s => '"'+String(s??'').replaceAll('"','""')+'"'
    fs.writeFileSync('REBUILD_PLAN/'+name+'.csv', [keys,...rows.map(r=>keys.map(k=>r[k]))]
        .map(row=>row.map(quote).join(',')).join('\n')+'\n')
}
const index = table => new Map(read(table).map(row=>[row.id,row]))
const domains = index('categories'), tracks = index('tracks'), lessons = index('lessons')
const references = Object.groupBy(read('content_source_links').filter(r=>r.resource_type==='lesson'), r=>r.resource_id)
const questions = Object.groupBy(read('lesson_questions'), r=>r.lesson_id)
const objectives = Object.groupBy([...lessons.values()], r=>r.objective.trim().toLowerCase())
const inventory = [...lessons.values()].sort((a,b)=>a.track_id.localeCompare(b.track_id)||a.position-b.position||a.id.localeCompare(b.id)).map(l=>{
    const t = tracks.get(l.track_id), domain = domains.get(t.category_id)
    const article = JSON.parse(l.learning_content)
    const refs = references[l.id]?.length || 0
    const issues = []
    if (!refs) issues.push('missing source')
    if (!article?.sections?.length || !l.objective.trim() || !l.model_answer.trim()) issues.push('incomplete core')
    if (objectives[l.objective.trim().toLowerCase()].length>1) issues.push('repeated objective')
    if (!article?.workedExample?.scenario) issues.push('missing scenario')
    if (article?.artifacts?.some(x=>/\bTODO\b|implement here|your code here/i.test(x.content))) issues.push('possible unfinished example')
    const advanced = /distributed|internals|scaling|capacity|settlement|reconciliation|race conditions|consistency|isolation|ledger|reliable payment|architecture & domain|reliability|billing|privacy/i
    const basic = /fundamentals|object-oriented|abstraction and interfaces|laravel (routing|blade|validation|request validation|configuration|collections)|relational data modeling|problem solving with php|data structures/i
    const level = advanced.test(t.title+' '+l.title) ? 'Senior' : basic.test(t.title) ? 'Junior' : 'Mid-Level'
    return {source:l.id,domain:domain.name,track:t.title,track_key:t.id,slug:l.slug,title:l.title,
        objective:l.objective,proposed_level:level,quality:issues.length?'Flagged':'Structurally complete',
        flags:issues.join(' | '),references:refs,questions:questions[l.id].length,
        disposition:l.retired_at?(l.superseded_by_lesson_id?'Retired with successor':'Retired without successor'):'Pending review',
        successor:l.superseded_by_lesson_id,editorial:'Unreviewed'}
})
assert.equal(inventory.length,523)
assert.equal(inventory.filter(r=>r.disposition==='Pending review').length,498)
assert.equal(inventory.reduce((n,r)=>n+r.questions,0),15404)
assert.ok(inventory.every(r=>r.domain && r.objective && (!r.successor || lessons.has(r.successor))))
save('lesson-inventory',inventory)
for(const k of ['quality','proposed_level','disposition'])console.log(k,Object.fromEntries(Object.entries(Object.groupBy(inventory,r=>r[k])).map(([key,list])=>[key,list.length])))
module.exports={inventory,lessons,save,read}
