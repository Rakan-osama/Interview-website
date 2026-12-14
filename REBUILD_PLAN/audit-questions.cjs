const assert = require('node:assert/strict')
const fs = require('node:fs')
const {inventory, read, save} = require('./curriculum.cjs')

const questions = read('lesson_questions')
const options = read('question_options')
const optionsByQuestion = Object.groupBy(options, option => option.lesson_question_id)
const questionsByLesson = Object.groupBy(questions, question => question.lesson_id)
const choiceTypes = new Set(['single_choice', 'multiple_choice'])
const normalize = value => String(value ?? '').normalize('NFKC').toLowerCase().replace(/\s+/g, ' ').trim()
const tokens = value => new Set(normalize(value).match(/[\p{L}\p{N}_]+/gu) ?? [])
const artifactContent = row => row.artifact ? JSON.parse(row.artifact).content ?? '' : ''
const answers = new Map(questions.map(row => [row.id, JSON.parse(row.answer)]))
const nearPairs = []

assert.equal(questions.length, 15404)
assert.equal(options.length, 27048)
assert.equal(new Set(questions.map(row => row.id)).size, questions.length)

const summary = inventory.map(lesson => {
    const rows = questionsByLesson[lesson.source] ?? []
    const prompts = new Map()
    const responseSignatures = new Set()
    const directAnswers = new Map()
    const choiceRationales = new Set()
    const repeatedRationaleOptions = new Set()
    let choiceCount = 0
    let invalidChoiceKeys = 0
    let duplicateOptionSets = 0
    let emptyAnswers = 0
    let nearPromptPairs = 0

    const evidence = rows.map(row => {
        const prompt = normalize(row.prompt)
        const context = normalize(row.context)
        const artifact = normalize(artifactContent(row))
        const signature = JSON.stringify([row.type, prompt, context, artifact])
        const answer = normalize(answers.get(row.id).direct)
        prompts.set(signature, (prompts.get(signature) ?? 0) + 1)
        directAnswers.set(answer, (directAnswers.get(answer) ?? 0) + 1)
        if (!answer) emptyAnswers++

        const choices = optionsByQuestion[row.id] ?? []
        const optionSignature = choices.map(option => JSON.stringify([
            normalize(option.text), option.is_correct, normalize(option.rationale),
        ])).sort()
        responseSignatures.add(JSON.stringify([signature, row.artifact, row.answer, optionSignature]))
        if (choiceTypes.has(row.type)) {
            choiceCount++
            const correctCount = choices.filter(option => option.is_correct === 1).length
            if (choices.length < 2 || correctCount < 1 || correctCount >= choices.length
                || (row.type === 'single_choice' && correctCount !== 1)) invalidChoiceKeys++
            if (new Set(choices.map(option => normalize(option.text))).size !== choices.length) duplicateOptionSets++
            for (const option of choices) {
                const rationale = normalize(option.rationale)
                if (choiceRationales.has(rationale)) repeatedRationaleOptions.add(option.id)
                choiceRationales.add(rationale)
            }
        } else {
            assert.equal(choices.length, 0, row.id)
        }
        return {id: row.id, type: row.type, prompt, context, artifact, terms: tokens(prompt)}
    })

    for (const [index, first] of evidence.entries()) {
        for (const second of evidence.slice(index + 1)) {
            if (first.type !== second.type || first.context !== second.context || first.artifact !== second.artifact
                || first.prompt === second.prompt) continue
            const shared = first.terms.intersection(second.terms).size
            const total = first.terms.union(second.terms).size
            if (shared >= 8 && shared / total >= 0.8) {
                nearPromptPairs++
                if (lesson.disposition === 'Pending review') {
                    nearPairs.push({
                        lesson: lesson.slug, type: first.type,
                        first_source_key: first.id, second_source_key: second.id,
                        first_prompt: first.prompt, second_prompt: second.prompt,
                    })
                }
            }
        }
    }

    return {
        source_key: lesson.source,
        slug: lesson.slug,
        source_state: lesson.disposition === 'Pending review' ? 'Active' : 'Archived',
        questions: rows.length,
        choice_questions: choiceCount,
        duplicate_prompt_rows: rows.length - prompts.size,
        duplicate_content_rows: rows.length - responseSignatures.size,
        near_prompt_pairs: nearPromptPairs,
        repeated_direct_answer_rows: rows.length - directAnswers.size,
        empty_direct_answers: emptyAnswers,
        invalid_choice_keys: invalidChoiceKeys,
        duplicate_option_sets: duplicateOptionSets,
        repeated_rationale_options: repeatedRationaleOptions.size,
    }
})

assert.equal(summary.reduce((total, row) => total + row.questions, 0), questions.length)
save('question-audit', summary)

const duplicateVariants = {}
const equivalentChoiceVariants = {}
for (const lesson of inventory.filter(row => row.disposition === 'Pending review')) {
    const representatives = new Map()
    const assessments = new Map()
    const rows = [...(questionsByLesson[lesson.source] ?? [])]
        .sort((left, right) => left.position - right.position || left.id.localeCompare(right.id))
    for (const row of rows) {
        const options = (optionsByQuestion[row.id] ?? [])
            .map(option => JSON.stringify([option.text, option.is_correct, option.rationale])).sort()
        const signature = JSON.stringify([row.type, row.title, row.prompt, row.context, row.artifact, row.answer, options])
        if (representatives.has(signature)) {
            duplicateVariants[row.id] = representatives.get(signature)
        } else {
            representatives.set(signature, row.id)
            if (choiceTypes.has(row.type)) {
                const assessment = JSON.stringify([row.type, row.title, row.prompt, row.context, row.artifact, options])
                if (assessments.has(assessment)) {
                    equivalentChoiceVariants[row.id] = assessments.get(assessment)
                } else {
                    assessments.set(assessment, row.id)
                }
            }
        }
    }
}
fs.writeFileSync('backend-lab/database/content/question-duplicates.json', JSON.stringify(duplicateVariants, null, 2) + '\n')
fs.writeFileSync('backend-lab/database/content/question-choice-equivalents.json', JSON.stringify(equivalentChoiceVariants, null, 2) + '\n')
console.log('Byte-identical active practice variants to omit by default:', Object.keys(duplicateVariants).length)
console.log('Equivalent choice variants with different feedback:', Object.keys(equivalentChoiceVariants).length)

const activeLessons = new Set(inventory.filter(row => row.disposition === 'Pending review').map(row => row.source))
const activeChoices = questions.filter(row => activeLessons.has(row.lesson_id) && choiceTypes.has(row.type))
const activeWritten = questions.filter(row => activeLessons.has(row.lesson_id) && !choiceTypes.has(row.type))
const withdrawals = {}
for (const row of activeChoices.sort((left, right) => left.id.localeCompare(right.id))) {
    const options = optionsByQuestion[row.id]
    const wrong = options.filter(option => option.is_correct === 0).map(option => option.text)
    const topic = wrong.map(text => text.match(/^Use (.+) because mature systems use it, without documenting constraints\.$/))
        .find(Boolean)?.[1]
    if (options.some(option => /^Criterion(?:\s+\d+)?$/i.test(option.text.trim()))) {
        withdrawals[row.id] = 'rubric_placeholder'
    } else if (row.type === 'single_choice' && topic && wrong.length === 3
        && row.prompt.startsWith(`Which answer best demonstrates production-ready understanding of ${topic} in `)
        && wrong.includes(`Add ${topic} everywhere now so future scale is automatically handled.`)
        && wrong.includes(`Treat ${topic} as an implementation detail that requires no tests or operational signals.`)) {
        withdrawals[row.id] = 'generic_distractors'
    } else if (row.type === 'multiple_choice' && wrong.length === 2
        && /^For .+, select every action that makes the implementation defensible in production\.$/.test(row.prompt)
        && wrong.includes('Hide partial failures so the happy-path metric remains green.')
        && wrong.includes('Copy another system’s architecture without checking workload or ownership constraints.')) {
        withdrawals[row.id] = 'generic_distractors'
    }
}
const available = activeChoices.filter(row => !duplicateVariants[row.id] && !equivalentChoiceVariants[row.id])
const affected = new Set(available.filter(row => withdrawals[row.id]).map(row => row.lesson_id))
const remaining = new Set(available.filter(row => !withdrawals[row.id]).map(row => row.lesson_id))
for (const lesson of affected) assert.ok(remaining.has(lesson), `Withdrawal would remove all routine choice practice from ${lesson}`)
const scaffold = /^Topic: [^\r\n]+\nInput: untrusted or changing production state\nDecision: apply the mechanism\nOutput: success\nFailure handling: not specified\nVerification: not specified$/
for (const row of activeWritten) {
    const artifact = row.type === 'artifact_analysis' && row.artifact ? JSON.parse(row.artifact) : null
    if (artifact?.kind === 'engineering-contract' && artifact.language === 'plain-text'
        && Object.keys(artifact).length === 3 && scaffold.test(artifact.content)) {
        withdrawals[row.id] = 'scaffold_artifact'
    }
}
const routineWritten = activeWritten.filter(row => !duplicateVariants[row.id])
const affectedWritten = new Set(routineWritten.filter(row => withdrawals[row.id]).map(row => row.lesson_id))
const remainingWritten = new Set(routineWritten.filter(row => !withdrawals[row.id]).map(row => row.lesson_id))
for (const lesson of affectedWritten) assert.ok(remainingWritten.has(lesson), `Withdrawal would remove all routine written practice from ${lesson}`)
fs.writeFileSync('backend-lab/database/content/question-withdrawals.json', JSON.stringify(withdrawals, null, 2) + '\n')
console.log('Confirmed withdrawals:', Object.keys(withdrawals).length, 'source variants,',
    available.filter(row => withdrawals[row.id]).length, 'routine choice variants across', affected.size, 'lessons and',
    routineWritten.filter(row => withdrawals[row.id]).length, 'routine written variants across', affectedWritten.size, 'lessons')
const writtenByInput = new Map()
const equivalentWrittenVariants = {}
for (const row of routineWritten.filter(row => !withdrawals[row.id])
    .sort((left, right) => left.position - right.position || left.id.localeCompare(right.id))) {
    assert.equal((optionsByQuestion[row.id] ?? []).length, 0)
    const input = JSON.stringify([row.lesson_id, row.type, row.title, row.prompt, row.context, row.artifact])
    if (writtenByInput.has(input)) {
        equivalentWrittenVariants[row.id] = writtenByInput.get(input)
    } else {
        writtenByInput.set(input, row.id)
    }
}
fs.writeFileSync('backend-lab/database/content/question-written-equivalents.json', JSON.stringify(equivalentWrittenVariants, null, 2) + '\n')
console.log('Equivalent written inputs with different feedback:', Object.keys(equivalentWrittenVariants).length)
const suppressed = new Set(Object.keys({...duplicateVariants, ...equivalentChoiceVariants, ...equivalentWrittenVariants, ...withdrawals}))
const choiceKey = id => (optionsByQuestion[id] ?? [])
    .filter(option => option.is_correct === 1).map(option => option.text).sort().join(' | ')
const remainingPairs = nearPairs.filter(pair => !suppressed.has(pair.first_source_key) && !suppressed.has(pair.second_source_key))
    .map(pair => ({
        ...pair, first_keyed_answer: choiceKey(pair.first_source_key), second_keyed_answer: choiceKey(pair.second_source_key),
    }))
save('question-near-matches', remainingPairs)
console.log(remainingPairs.length, 'remaining routine near-match pairs across', new Set(remainingPairs.map(pair => pair.lesson)).size, 'lessons')
for (const [state, rows] of Object.entries(Object.groupBy(summary, row => row.source_state))) {
    const measures = Object.keys(rows[0]).slice(3)
    console.log(state, rows.length, Object.fromEntries(measures.map(name => [
        name, rows.reduce((total, row) => total + row[name], 0),
    ])))
}
