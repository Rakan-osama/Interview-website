const {inventory,lessons,save,read} = require('./curriculum.cjs')
const fs = require('node:fs')
const assert = require('node:assert/strict')
const active = inventory.filter(r=>r.disposition==='Pending review')
const normalize = s => s.toLowerCase().replace(/[^a-z0-9+#]+/g,' ').trim()
const evidence = active.map(row=>{
    const article = JSON.parse(lessons.get(row.source).learning_content)
    const text = normalize([row.title,row.objective,article.definition,...article.sections.map(s=>s.title),...(article.topicKeywords||[])].join(' '))
    return {...row,text:' '+text+' ',body:' '+normalize(JSON.stringify(article))+' '}
})
const rows=[]
for(const line of fs.readFileSync('REBUILD_PLAN/04_CURRICULUM_STANDARD.md','utf8').split(/\r?\n/)){
    if(!line.startsWith('- '))continue
    const [area,terms] = line.slice(2).replace(/\.$/,'').split(': ')
    for(const topic of terms.split(', ')){
        const words = topic.split('/').map(normalize)
        const candidates = evidence.filter(l=>words.every(w=>l.text.includes(' '+w+' '))).map(l=>l.source)
        rows.push({area,topic,triage:candidates.length?'Candidate only':'No exact match',candidates:candidates.join(' '),verified:0})
    }
}
assert.equal(new Set(rows.map(x=>x.area)).size,14)
save('coverage',rows)
const aliases = {
    regex:['regexp','regular expressions','preg_match','preg_split','preg_replace'],
    iterators:['iterator','traversable','iteratoraggregate','arrayiterator'],
    cli:['command line'],gc:['garbage collection'],ddd:['domain driven design'],
    tdd:['test driven development'],mvc:['model view controller'],e2e:['end to end'],
    di:['dependency injection'], 'rpc basics':['rpc'], 'verified owasp version':['owasp top 10'],
    'db optimization':['query optimization'], 'multi tenancy':['multi tenant'],
}
const gaps = rows.filter(r=>!r.candidates).flatMap(row=>row.topic.split('/').map(term=>{
    const key=normalize(term)
    const terms=[key,...(aliases[key]||[])]
    const ids=evidence.filter(r=>terms.some(s=>r.body.includes(' '+normalize(s)+' '))).map(r=>r.source)
    return {area:row.area,topic:row.topic,term,matched:ids.length,ids:ids.join(' '),verified:0}
}))
save('gap-screen',gaps)
const additionalTerms = {
    regex:['regular expression','pcre'],
    'load balancing':['load balancer'],
    nosql:['document database','key value store'],
    'rpc basics':['remote procedure call','grpc'],
    mvc:['model view controller'],
    hexagonal:['ports and adapters'],
    ddd:['domain driven design'],
    tdd:['test driven development','red green refactor'],
    'bottlenecks and measurement':['bottleneck','profiling'],
    'fault tolerance':['fault tolerant','failover'],
    'distributed transactions':['two phase commit','saga'],
    cd:['continuous delivery','continuous deployment'],
    'production migrations':['expand contract','online schema change'],
    rbac:['role based access control','role based authorization'],
    'payments concepts':['payment authorization','payment capture','settlement'],
    'jobs and production bugs':['failed job','queue failure','production incident'],
}
const questionBodies = Object.groupBy(read('lesson_questions'), question => question.lesson_id)
const fullEvidence = active.map(row=>{
    const lesson = lessons.get(row.source)
    const fields = ['explanation','plain_explanation','practical_example','code','reference_solution','interview_question','model_answer']
    const prose = fields.map(field=>lesson[field]).join(' ')
    const questions = questionBodies[row.source].flatMap(question=>[question.title,question.prompt,question.context,question.answer]).join(' ')
    return {id:row.source, prose:' '+normalize(prose)+' ', questions:' '+normalize(questions)+' '}
})
const expanded = gaps.filter(gap=>!gap.matched).map(gap=>{
    const term = normalize(gap.term)
    const terms = [term,...(aliases[term]||[]),...(additionalTerms[term]||[])].map(normalize)
    const matches = field => fullEvidence.filter(row=>terms.some(term=>row[field].includes(' '+term+' '))).map(row=>row.id)
    const lessonIds = matches('prose')
    const questionIds = matches('questions')
    return {topic:gap.topic,component:gap.term,terms:terms.join(' | '),lesson_count:lessonIds.length,
        lesson_ids:lessonIds.join(' '),question_lesson_count:questionIds.length,question_lesson_ids:questionIds.join(' '),
        review:lessonIds.length||questionIds.length?'Candidate only':'No indexed match'}
})
save('gap-expanded',expanded)
console.log('Component checks',gaps.length,'unmatched',gaps.filter(g=>!g.matched).map(g=>g.term))
const tokens = s=>new Set(normalize(s).split(' ').filter(w=>w.length>2))
const pairs=[]
for(const [i,a] of inventory.entries()){
    const left=tokens(a.objective)
    for(const b of inventory.slice(i+1)){
        const right=tokens(b.objective)
        const ratio=left.intersection(right).size/left.union(right).size
        if(ratio>=0.7)pairs.push({first:a.source,second:b.source,similarity:ratio.toFixed(3),exact:a.objective===b.objective})
    }
}
save('duplicate-objectives',pairs)
const versioned=[]
for(const row of inventory){
    const l=lessons.get(row.source)
    const versions=new Set(l.learning_content.match(/(?:Laravel|PHP|MySQL|OWASP Top 10)[: ]+\d+(?:\.\d+)?/gi)||[])
    if(versions.size)versioned.push({source:l.id,title:l.title,versions:[...versions].join(' | '),review:'Check version scope and behavior before reuse'})
}
save('version-review',versioned)
console.log(rows.length,rows.filter(r=>!r.candidates).length,pairs.length,versioned.length)
console.log(rows.filter(r=>!r.candidates).map(r=>r.topic).join(', '))
