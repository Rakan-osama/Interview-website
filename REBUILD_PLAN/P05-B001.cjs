// Verify curated examples against PHP CLI before staging the batch.
const assert = require('node:assert/strict')
const fs = require('node:fs')
const {spawnSync} = require('node:child_process')
const {inventory,lessons} = require('./curriculum.cjs')

const edits = [
    ['strict-typing-0', 'functions.arguments',
        'The calling file controls scalar parameter coercion. Validate the request value before calling typed pricing code.',
        [
            ["    try {\n        return totalCents($quantity, 250).' cents';\n    } catch (TypeError $error) {\n        return (string) $error;\n    }",
             "    if (is_string($quantity) && preg_match('/\\A[1-9][0-9]{0,2}\\z/', $quantity) === 1) {\n        $quantity = (int) $quantity;\n    }\n    if (!is_int($quantity) || $quantity < 1 || $quantity > 999) {\n        return 'Invalid quantity';\n    }\n    return totalCents($quantity, 250).' cents';"],
            ["echo receipt(['quantity' => '3']), PHP_EOL;", "foreach (['3', '3.5', '03', 999, 1000] as $input) {\n    echo receipt(['quantity' => $input]), PHP_EOL;\n}"],
        ], '750 cents\nInvalid quantity\nInvalid quantity\n249750 cents\nInvalid quantity'],
    ['comparison-pitfalls-1', 'types.comparisons',
        'The string "0" is empty according to empty(). Validate the accepted type and compare with an empty string.',
        [['empty($value)', "!is_string($value) || $value === ''"]],
        '"0"\n"paid"\nStatus is required.'],
    ['exceptions-at-the-boundary-2', 'https://www.rfc-editor.org/rfc/rfc9110.html#name-status-codes',
        'Give stock conflicts and dependency outages distinct exception types. Translate known failures at the HTTP boundary.',
        [['function reserve', 'final class StoreUnavailable extends RuntimeException {}\n\nfunction reserve'],
         ["new RuntimeException('Inventory", "new StoreUnavailable('Inventory"],
         ['catch (RuntimeException $problem)', 'catch (SoldOut $problem)'],
         ['        return 409;', '        return 409;\n    } catch (StoreUnavailable $problem) {\n        return 503;']],
        'Available: 201\nSold out: 409\nOffline: 503'],
    ['arrays-and-key-coercion-3', 'language.types.array',
        'PHP coerces integer strings such as "7" to integer array keys. Use explicit namespaces when integer and text IDs represent different customers.',
        [["$index[$row['id']] = $row['name'];", "$id = $row['id'];\n        $key = (is_int($id) ? 'integer:' : 'text:').$id;\n        $index[$key] = $row['name'];"]],
        '{"integer:7":"Sam","text:7":"Nora","text:07":"Mina"}'],
    ['array-merge-versus-union-4', 'function.array-replace',
        'Use array_replace to retain numeric product IDs and apply updates on collisions. array_merge renumbers numeric keys. Array union takes the left value on collisions.',
        [['array_merge(', 'array_replace(']], '{"42":1500,"57":800,"93":900}'],
    ['references-in-foreach-5', 'control-structures.foreach',
        'Unset the loop variable after iteration by reference. A later assignment through that variable can otherwise overwrite the last price.',
        [['    foreach ($prices as $price)', '    unset($price);\n    foreach ($prices as $price)']], '[90,190,290]'],
    ['value-semantics-and-objects-6', 'language.oop5.cloning',
        'Clone the cart line before editing a preview quantity. The clone is shallow and shares nested objects unless they are explicitly copied.',
        [['$preview = $line;', '$preview = clone $line;']], 'Cart: 2, preview: 5'],
    ['closures-and-arrow-functions-7', 'functions.arrow',
        'Arrow functions capture variables by value. Pass the fee explicitly to evaluate each quote with the current input.',
        [['buildQuotes(int $baseFee, array $feeChanges)', 'buildQuotes(array $feeChanges)'],
         ['fn (int $subtotal)', 'fn (int $subtotal, int $baseFee)'], ['$quote(1000)', '$quote(1000, $baseFee)'],
         ['buildQuotes(100, [', 'buildQuotes([']], '[1200,1350]'],
    ['generators-and-memory-8', 'language.generators.overview',
        'Iterate the generator directly so a consumer can stop after the first match. Materializing it before searching reads all ten rows.',
        [['iterator_to_array($rows, false)', '$rows']], 'Found 2; read 2 rows'],
    ['null-handling-9', 'function.array-key-exists',
        'For a PATCH request, omission retains the value, null clears it, and zero requests an immediate reminder. Check for the key before validating its value.',
        [["return $patch['reminderMinutes'] ?? $current;",
          "if (!array_key_exists('reminderMinutes', $patch)) {\n        return $current;\n    }\n    $minutes = $patch['reminderMinutes'];\n    if ($minutes !== null && (!is_int($minutes) || $minutes < 0)) {\n        throw new InvalidArgumentException('Use null or a nonnegative integer');\n    }\n    return $minutes;"],
         ["echo json_encode(reminderMinutes(['reminderMinutes' => null], 15)), PHP_EOL;", "foreach ([['reminderMinutes' => null], [], ['reminderMinutes' => 0]] as $patch) {\n    echo json_encode(reminderMinutes($patch, 15)), PHP_EOL;\n}"]],
        'null\n15\n0'],
]

const practice = [
    ['Why does a typed pricing function reject a form quantity of "3", and where should it be normalized?',
        'A strict caller rejects that string at the int parameter. Validate its decimal format and range at the input boundary, then convert it. Casting first could silently accept a fractional input.'],
    ['The status field can contain "0". How would you validate the field?',
        'Read the value and require a string other than the empty string. empty() would also reject "0". If the API distinguishes a missing key from null, check array_key_exists before reading it.'],
    ['How should the reservation endpoint respond to exhausted stock and an unavailable inventory store?',
        'Return 409 for the stock conflict and 503 for the temporary outage. Map known exception types and log sanitized context. Consider retrying only when the request has an idempotency guarantee.'],
    ['Two source systems send customer IDs 7 and "7". How do you keep both records in a PHP index?',
        'Keep the original type until you construct the index key. Use separate prefixes for integer and string IDs, or separate maps per source system.'],
    ['How can a price feed override an existing product ID without renumbering the index?',
        'Use array_replace for a flat product-to-price map. Validate ID and value types first. A nested configuration needs an explicit rule for replacing or merging each field.'],
    ['Why did a read-only receipt loop overwrite the last discounted price?',
        'The previous foreach by reference left its variable bound to the last element. Unset the variable after that loop. A value-based transform avoids retaining a reference.'],
    ['How do you generate a quantity preview without changing the original cart line?',
        'Clone the cart line before editing or construct a new value object. Check nested mutable members because cloning the outer object normally shares nested object identities.'],
    ['Why do all quotes use the same fee after the loop variable changes?',
        'The arrow function captured the original fee by value. Supply the current fee as a function argument. Clarify whether a production quote uses a fixed fee snapshot or the current fee at checkout.'],
    ['What can erase the memory benefit of a generator when searching a CSV?',
        'Materializing rows or accumulating results can consume memory proportional to the input. Read incrementally, close the input in finally, and keep the downstream search incremental.'],
    ['How should a reminder PATCH distinguish omission, null and zero?',
        'Use array_key_exists. Omission preserves the old value, null disables the reminder, and zero means immediate. Validate after checking presence and document any middleware that normalizes empty strings.'],
]

const batch = edits.map(([slug, reference, explanation, replacements, expected], index) => {
    const row = inventory[index]
    assert.equal(row.slug, slug)
    const source = lessons.get(row.source)
    let code = JSON.parse(source.learning_content).artifacts[0].content
    for (const [before, after] of replacements) {
        assert.ok(code.includes(before), slug)
        code = code.replace(before, () => after)
    }
    const result = spawnSync('php', ['-n', '-d', 'display_errors=stderr', '-d', 'error_reporting=-1'], {
        input: code, encoding: 'utf8', timeout: 5000,
    })
    assert.ifError(result.error)
    assert.equal(result.status, 0, slug + ' ' + result.stderr)
    assert.equal(result.stderr, '', slug)
    assert.equal(result.stdout.replace(/\r\n/g, '\n').trimEnd(), expected, slug)
    console.log('PASS', slug)
    return {
        source_key: row.source, slug, title: row.title, objective: row.objective, level: 'Junior',
        disposition: 'Rewrite', archived_questions: row.questions, explanation, code, expected,
        question: practice[index][0], answer: practice[index][1],
        reference: reference.startsWith('https://') ? reference : 'https://www.php.net/manual/en/' + reference + '.php',
    }
})

const output = 'backend-lab/database/content/P05-B001.json'
const serialized = JSON.stringify(batch, null, 2) + '\n'
if (process.argv.includes('--write')) fs.writeFileSync(output, serialized)
else assert.equal(fs.readFileSync(output, 'utf8'), serialized)
