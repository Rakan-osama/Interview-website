<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$ports = ['Alistair Cockburn on ports and adapters' => 'https://alistair.cockburn.us/hexagonal-architecture/'];
$aggregate = ['Martin Fowler on DDD aggregates' => 'https://martinfowler.com/bliki/DDD_Aggregate.html'];

return [
    '31-0' => $review(
        'Architecture defines responsibilities and dependency direction. Moving functions into a folder can improve navigation, but any caller that knows another module’s private tables or provider API still depends on those details.',
        'Find the actual ownership issue in a checkout service after a folder refactor.',
        "CheckoutService calls a delivery vendor SDK directly and writes shipment tables owned by Shipping.\nA CLI import duplicates the same vendor calls and writes.\nShipping may change carrier next quarter; order checkout should retain a stable contract.",
        ['Identify architecture dependencies that survive moving either caller into a services folder.', 'Introduce an application-owned shipment operation with a defined result.', 'Choose behavior tests that would still pass if Shipping changed provider.'],
        'Shipping owns its storage and provider adapter; checkout and CLI depend on a stable operation and observe business outcomes.',
        'Follow imports and writes to learn who has to change when the provider changes.',
        'Move vendor and persistence details behind the shipping capability. Define a typed request and useful outcomes, then let callers depend on the public contract. Use tests that exercise the feature and the adapter boundary.',
        ['Run checkout with a fake carrier adapter and verify the same public outcome.', 'Resolve the same shipment policy when called by the CLI.', 'Assert a provider error is translated at the adapter/application boundary.'],
        $ports,
        'Three Laravel controllers now call a PaymentsService, but each still constructs vendor payment requests and reads internal payment retry tables.',
        [
            ['What evidence shows payment internals still leak?', 'Controllers know vendor request shapes and private persistence details', 'They must change when implementation contracts change.', 'The service file has a descriptive name', 'Names do not establish dependency direction.', 'Several routes use one controller base class', 'That is unrelated to the shown coupling.'],
            ['Which boundary would reduce this coupling?', 'A payment operation that accepts application data and returns defined business outcomes', 'Vendor details can stay in the payment module.', 'A service getter returning the vendor client to every caller', 'The callers would still know the vendor API.', 'A new folder for shared SQL fragments', 'The private schema still leaks.'],
            ['What should a carrier or payment adapter handle?', 'Translation between application concepts and provider-specific protocol', 'This isolates third-party shape and failure mapping.', 'Decide every caller’s authorization and UI layout', 'The adapter owns the provider integration boundary.', 'Expose provider credentials to HTTP views', 'Credentials belong at the integration boundary.'],
            ['What regression gives confidence after a provider swap?', 'Run the same application checkout contract against the new adapter and representative fake outcomes', 'The user-visible flow should preserve required behavior.', 'Only check a namespace import compiles', 'Compilation cannot establish behavioral compatibility.', 'Check the new folder contains as many files as the old one', 'That does not measure behavior.'],
        ],
        ['Redesign responsibility for payment requests and retries.', 'Expose an application-owned payment operation. Keep vendor data translation and retry storage within Payments, and map expected outcomes for callers without revealing internals.'],
        ['Which test should survive changes to the provider SDK?', 'A checkout or CLI contract test where successful payment leads to the same app result, and defined refusal or timeout still maps correctly.'],
        label: 'Reveal dependencies that folder names cannot show',
    ),
    '31-1' => $lab(
        'An entity has continuity through changes to its fields, usually expressed by an identity. A value object is equal to another when their relevant values match. Comparing PHP object identity with `===` does not compare business values.',
        'Give a price value object equality that accounts for amount and currency.',
        ['Run two separate objects holding equal prices.', 'Compare both amount and currency in the equality method.', 'Check equal amounts in different currencies and different amounts in the same currency.'],
        'Starter says separately created equal prices differ. Fixed compares their relevant values.',
        'The price does not need a generated identity. Its amount and currency together define equivalence.',
        <<<'PHP'
final readonly class Price
{
    public function __construct(public int $minorUnits, public string $currency) {}

    public function sameAs(self $other): bool
    {
        return $this === $other;
    }
}
$base = new Price(1200, 'EUR');
$equal = new Price(1200, 'EUR');
echo $base->sameAs($equal) ? 'same' : 'different', PHP_EOL;
PHP,
        'return $this === $other;',
        'return $this->minorUnits === $other->minorUnits && $this->currency === $other->currency;',
        ['Distinct equal prices compare equal' => '$base->sameAs($equal)', 'Same instance compares equal' => '$base->sameAs($base)', 'Currency contributes to equality' => '!$base->sameAs(new Price(1200, "USD"))', 'Amount contributes to equality' => '!$base->sameAs(new Price(1300, "EUR"))'],
        ['Martin Fowler on value objects' => 'https://martinfowler.com/bliki/ValueObject.html', 'PHP object comparison' => 'https://www.php.net/manual/en/language.oop5.object-comparison.php'],
        'A trip reservation retains the same reservation ID after the departure date is rescheduled. The reservation contains a date range whose equality should compare its start and end.',
        [
            ['Which concept identifies the reservation across the edit?', 'Entity identity through the reservation ID', 'Other attributes can change without creating a different reservation.', 'The original departure date alone', 'Rescheduling would change that field.', 'Equality of every field', 'An entity can stay the same while its fields change.'],
            ['Which fields define range equality in the scenario?', 'Start and end, interpreted under the specified date policy', 'The two values define the range.', 'The distinct memory location of each object', 'Separate equivalent values can compare equal.', 'The associated reservation identity only', 'A range can occur in several reservations.'],
            ['What helps prevent invalid changes to an existing range?', 'Validate at construction and create a new valid range when dates change', 'Callers cannot mutate one endpoint and leave invalid state.', 'Let every caller modify fields independently', 'Intermediate changes can violate ordering.', 'Use a generated UUID to skip date bounds', 'Identity does not enforce date validity.'],
            ['Which test exercises range value equality?', 'Compare distinct instances with the same start and end', 'It detects accidental memory-identity comparison.', 'Compare one instance to itself only', 'Both comparison strategies pass.', 'Compare a reservation to a date range', 'They express different concepts.'],
        ],
        ['Separate identity and equality across reservation and range.', 'Reservations use stable IDs across edits. A date range uses validated field values for equality and can be replaced with a new equivalent or changed range without altering reservation identity.'],
        ['Give one lifecycle and one equivalence regression.', 'Reschedule an existing reservation and assert its ID stays the same. Construct two range objects with equal bounds and verify value equality, then vary each bound.'],
    ),
    '31-2' => $review(
        'An aggregate groups state that must stay consistent through an operation. Its boundary should protect business invariants while keeping independently changing data out of the same contention scope.',
        'Draw a reservation aggregate that prevents assigning the last seat twice.',
        "Flight F has one remaining seat.\nA and B request the last seat concurrently.\nPassenger profile preferences can change independently.\nRequirement: availability never goes negative and only one matching reservation becomes confirmed.",
        ['Identify which state must change together to confirm a reservation.', 'Leave independent profile updates outside the allocation lock.', 'Choose mediation through a conditional update, appropriate lock, or equivalent storage guarantee.'],
        'Exactly one request confirms the last seat. Passenger profile changes do not contend with flight allocation.',
        'Define the invariant first, then choose the narrowest boundary that can enforce it.',
        'Keep the authoritative seat or capacity transition within a consistent scope. Apply reservation changes atomically or under an appropriate conditional transaction. Integrate independent modules through explicit outcomes.',
        ['Force two independent requests to contend for the last seat.', 'Verify one confirmation and capacity zero after both finish.', 'Confirm independent edits do not require the reservation lock.'],
        $aggregate + ['PostgreSQL transaction isolation' => 'https://www.postgresql.org/docs/current/transaction-iso.html'],
        'A training session has one remaining slot. Enrollment and remaining capacity must agree after concurrent calls. Updating contact information is an independent activity.',
        [
            ['Which fact defines the consistency boundary?', 'A confirmed enrollment must have a matching allocated slot', 'Related records must stay consistent after writes and retries.', 'All participant profile edits occur alongside enrollment', 'Profiles change independently in the stated model.', 'Any data visible on the same page belongs together', 'Presentation does not define transactional invariants.'],
            ['What should two callers competing for the last slot observe?', 'One accepted effect and one defined refusal or conflict', 'The capacity invariant can permit only one.', 'Both accepted with negative capacity', 'That violates the contract.', 'Both replace the participant profile', 'Profiles do not decide allocation.'],
            ['Why keep the aggregate reasonably small?', 'It reduces contention for state that need not change atomically', 'The boundary should follow the business rule.', 'Small aggregates automatically share one global lock', 'They can have independent scopes.', 'Small aggregates remove the need to test races', 'Concurrency still needs verification.'],
            ['Which persistence mechanism can enforce the remaining-slot guard?', 'A conditional update under the relevant transaction', 'Only a write satisfying the current guard should apply.', 'Two unconditional writes following separate reads', 'Both can act on the same stale snapshot.', 'A controller message saying “no overbooking”', 'The message does not prevent conflicting commits.'],
        ],
        ['Define the aggregate root policy and a conflict outcome.', 'The Session allocation operation checks currently available slots and commits allocation with enrolled state. A conflict or unavailable result preserves the invariant when the competing request loses.'],
        ['Give a test proving the consistency rule rather than just a response code.', 'Force overlap for one remaining slot and inspect final capacity and committed enrollments. Verify exactly one enrollment with no negative capacity.'],
        label: 'Draw a consistency boundary around contested capacity',
    ),
    '31-3' => $review(
        'Shared code is useful when callers depend on the same concept and change for similar reasons. Two calculators can share formulas today yet need different inputs, timing, and rounding later. Extract the stable operation and keep distinct policies visible.',
        'Untangle a shared fee function whose boolean switches represent distinct rules.',
        "Shared function handles late fees and import fees with useLegacy, isImport, and ignoreWeekend flags.\nLate fee uses local date and grace period.\nImport fee uses weight and origin.\nBoth round a final amount to minor currency units.",
        ['Identify which behavior is a genuinely shared operation.', 'Move policy-specific inputs and decisions into named calculators.', 'Test that changing a late-fee rule does not alter import fees.'],
        'Separate calculators express different policies. They may share a well-defined rounding primitive if both truly use the same rule.',
        'Look for reasons the code will change, rather than only similar-looking lines.',
        'Recover separate domain functions from flag-driven branching, preserve their observable behavior, and extract shared helpers only for clear stable semantics.',
        ['Write examples for each fee before restructuring.', 'Change one calculator’s grace period and verify the other policy stays unchanged.', 'Use boundary inputs to verify any shared rounding behavior.'],
        ['Sandi Metz on the wrong abstraction' => 'https://sandimetz.com/blog/2016/1/20/the-wrong-abstraction'],
        'Two export formats share a formatting function with switches for locale, format version, and confidential fields. New PDF and CSV requirements now diverge.',
        [
            ['What suggests the abstraction no longer fits?', 'Unrelated policy flags and changes affect callers with different needs', 'The helper couples independent reasons for change.', 'Both outputs contain letters', 'Text output alone does not establish a shared policy.', 'Both implementations live in the same language', 'Language choice does not define a shared operation.'],
            ['Which extraction may still make sense?', 'A stable primitive whose semantics really are the same in both formats', 'A narrow common operation can still reduce meaningful duplication.', 'One new giant formatter with more flags', 'That compounds the observed coupling.', 'An abstract base class that knows every export variant', 'It forces unrelated policies under one shape.'],
            ['What should the refactor protect before changing structure?', 'Existing behavior of both export types through observable examples', 'Behavior checks distinguish intentional changes from regressions.', 'Current private method call counts', 'Those may change during a legitimate refactor.', 'The exact number of lines of shared code', 'Line count is not a user contract.'],
            ['Which test demonstrates independent policy changes?', 'Change a PDF-specific rule and verify the known CSV outputs stay the same', 'The independence claim is observable.', 'Only test the newly changed PDF method in isolation', 'It leaves possible CSV regressions unchecked.', 'Delete every previously failing fixture', 'That discards behavior evidence.'],
        ],
        ['Propose independent responsibilities and one shared primitive.', 'Give each exporter its own confidentiality and format decisions. Share a common escaping or normalization helper only if its contract is equivalent in both contexts.'],
        ['Design a regression sequence for the split.', 'Capture expected outputs for both categories and their boundaries. Split the implementation against the same tests. Then change only one policy and assert the other remains correct.'],
        label: 'Split a flag-driven abstraction by policy',
    ),
    '31-4' => $review(
        'An architecture decision record keeps the context, decision, alternatives, consequences, and evidence together. Include the assumptions that made the decision reasonable and the signal that would justify revisiting it.',
        'Draft a decision for a report generator with a small team and growing workloads.',
        "Option A: synchronous endpoint. At 1,000 rows p95 180 ms; at 100,000 rows p95 9 s.\nOption B: queued export. Adds worker operations and a status flow.\nGateway timeout: 5 s. Most reports today are small, but large operational reports are explicitly required.",
        ['Write the deciding context and compare at least two feasible choices.', 'State the chosen path and its visible consequences for users and operations.', 'Name evidence to collect and a condition to revisit the decision.'],
        'The record connects the larger report requirement and timeout measurements to a defensible delivery design that includes status, failure, and operating ownership.',
        'Use the tail of required workloads and the gateway limit to explain why the choice matters.',
        'Record the problem, workload and constraints, decision, and trade-offs. Include concrete follow-up evidence such as completion time, queue depth, and stability under retries.',
        ['Reproduce measured behavior for small and large representative reports.', 'Verify asynchronous success, failure, and status retrieval through the user flow.', 'Track queue age and completion rate after release and review against a stated threshold.'],
        ['Michael Nygard on documenting architecture decisions' => 'https://www.cognitect.com/blog/2011/11/15/documenting-architecture-decisions'],
        'A team chooses periodic polling for a low-change status dashboard with a 30-second freshness target. Two-way collaboration is a plausible future feature, but current measurements show polling meets the workload and capacity budget.',
        [
            ['What evidence belongs in the decision context?', 'Current freshness needs, traffic measurements, and operational constraints', 'These explain why the choice fits today.', 'Only the winning technology’s name', 'The reader cannot see why it was selected.', 'The initials of the person who preferred polling', 'Preference alone does not show trade-offs.'],
            ['Which consequence should be recorded?', 'Polling adds recurring requests and limits update speed by interval', 'Operational and user costs are part of the decision.', 'Polling automatically supports all future collaboration features', 'A new requirement can change the choice.', 'The decision has no costs because it is documented', 'Documentation does not change runtime costs.'],
            ['Which could trigger revisiting the choice?', 'A tighter update target, bidirectional requirements, or measured polling load outside budget', 'Each changes a decision assumption.', 'A file relocation with the same behavior', 'That does not necessarily change the transport decision.', 'Someone renames the metric dashboard', 'Naming is not evidence of a changed constraint.'],
            ['What should a reader be able to reconstruct later?', 'Why the decision was made and what known trade-offs the team accepted', 'The record preserves context as well as outcome.', 'Only which commit first added the document', 'Version history alone does not show the reasoning.', 'Every possible future architecture plan', 'A focused decision need not enumerate all hypothetical designs.'],
        ],
        ['Write a short decision record for the current dashboard.', 'State the acceptable update delay and current measured cost. Choose polling under this evidence. Document recurring request cost, the alternative push approach, and measurable triggers to reconsider.'],
        ['Give evidence that would validate or overturn the decision after rollout.', 'Measure achieved update delay and request load under actual usage. Revisit if capacity, freshness, or collaboration requirements exceed what the design supports.'],
        label: 'Record an architecture decision and its evidence',
    ),
];
