<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$idempotency = ['Stripe idempotent requests' => 'https://docs.stripe.com/api/idempotent_requests'];
$events = ['Stripe event delivery and verification' => 'https://docs.stripe.com/webhooks'];

return [
    '40-0' => $review(
        'A timeout is an observation about the response. The provider can accept a payment before the response is lost. Preserve the existing operation and resolve payment state through the provider’s documented lookup or safe replay mechanism.',
        'Recover an uncertain payment without initiating another charge.',
        "Local operation p-71 uses stable provider key pk-71.\nProvider receives charge request.\nThe client times out.\nOrder is still awaiting a definitive payment result.\nA customer clicks Pay again.",
        ['Identify what is unknown locally and which evidence can settle it.', 'Use the stored operation when the user retries.', 'Describe outcomes for provider success, definitive failure, and continued uncertainty.'],
        'The existing payment stays pending until verified. A repeat click resolves the same operation and cannot authorize a second logical charge.',
        'A missing HTTP response does not imply the provider rejected the charge.',
        'Keep a durable operation with a stable key and request fingerprint. Reconcile using the actual provider reference and documented idempotency window. Escalate an unresolved outcome according to policy.',
        ['Simulate an accepted charge followed by a lost reply.', 'Repeat the user action and inspect the original key and one provider effect.', 'Check that a definitive decline and an uncertain timeout remain distinct states.'],
        $idempotency,
        'A provider creates a payment, but a read timeout leaves the client without a response. The local attempt and provider key are persisted. Minutes later the same user submits the identical request.',
        [
            ['Which local transition fits the timeout?', 'Keep payment outcome unknown while reconciliation runs', 'The missing response does not establish a charge state.', 'Set definitively declined and allow a new charge', 'The original may already have succeeded.', 'Set captured based on connectivity alone', 'The app does not yet have evidence of the outcome.'],
            ['Which action best uses the preserved record?', 'Resolve the existing operation using its provider identity and compatible replay rules', 'Actual outcome can be confirmed without creating a new logical operation.', 'Create a second attempt with a new provider key, then compare results', 'That introduces another possible charge.', 'Reuse the original key with a changed payment amount', 'That changes the operation bound to the key.'],
            ['What if the provider’s idempotency window has elapsed and the result is unknown?', 'Use provider lookup or reconciliation under the policy before issuing a fresh charge', 'An old key may no longer prevent another effect.', 'Assume the provider retains every key forever', 'Retention is provider-specific and can be bounded.', 'Close the operation as failed solely because time passed', 'Time alone is not payment evidence.'],
            ['Which test distinguishes payment creation from response handling?', 'Make a fake accept the request, then lose its response and reconcile the original operation', 'This isolates the ambiguous after-acceptance window.', 'Return the same gateway 400 before every attempt', 'A known rejection exercises a different path.', 'Only simulate network delay before the provider receives anything', 'That never creates the committed-remote outcome.'],
        ],
        ['Describe what happens from the timeout through a second click.', 'Keep the saved operation pending. Match the repeated payload, query or safely replay using the existing provider reference, then publish a verified outcome once.'],
        ['What effect test would catch a race between callback and user retry?', 'Deliver a verified success callback while the same payment is being reconciled. Verify the one logical charge and one consistent order outcome survive both observations.'],
        label: 'Resolve a charge after losing the response',
    ),
    '40-1' => $review(
        'Webhook authenticity and business validity are separate checks. Verify the provider’s signature over the required original bytes, then validate the expected account, reference, currency, and amount. Record accepted delivery durably before acknowledging it.',
        'Design the payment webhook boundary for a multi-account shop.',
        "Expected provider account: acct_test_A.\nLocal operation: 824, EUR 29.00.\nEvents arrive with a provider delivery ID and report currency and amount.\nDuplicate and out-of-order deliveries are expected.\nThe provider signature is over the raw received body under its documented scheme.",
        ['Place signature and account checks before trusted processing.', 'Separate unique inbox persistence from the business effect.', 'Decide when to acknowledge and how the application handles wrong currency or a replay.'],
        'Only verified, scoped events can affect the matching payment. Accepted delivery is durable before acknowledgment and repeated effects are prevented.',
        'Signature success does not prove this event matches what your customer agreed to pay.',
        'Use the official provider verification tool over the raw body and correct endpoint secret. Persist an inbox record under unique delivery identity, then validate business facts and commit processing and domain effects consistently.',
        ['Use an official provider test fixture to verify the raw-body path.', 'Use a verified sandbox event with wrong account or amount and assert no business effect.', 'Acknowledge accepted delivery after durable capture and replay it to verify safety.'],
        $events,
        'A verified provider event arrives for order 43. It belongs to the right merchant but reports USD where the local attempt requires EUR. The HTTP handler uses a durable inbox.',
        [
            ['Should this event fulfill the order?', 'No. Record the mismatch according to policy and preserve the order’s unresolved state', 'Authenticity does not validate the order amount or currency.', 'Yes. Verification means all supplied business facts are acceptable', 'The provider can validly sign events that do not match this order.', 'Yes, after converting the incoming amount at the current exchange rate', 'No such conversion policy is part of this contract.'],
            ['Why keep the original bytes for signature validation?', 'The provider’s signature is defined over those bytes', 'Re-encoding equivalent JSON can change signed input.', 'They remove the need for signature verification', 'Raw bytes must still be verified.', 'Business validation should compare formatting instead of parsed values', 'Validation concerns typed facts after authentication.'],
            ['What must exist before acknowledging accepted delivery for asynchronous processing?', 'A durable inbox record for the event', 'Acknowledgment should follow durable capture.', 'A transient in-memory job without recovery', 'A process failure can lose it after acknowledgment.', 'A synchronous fulfillment result for every event', 'An inbox worker can apply effects after capture.'],
            ['What should a worker commit together on successful fulfillment?', 'The relevant state/effect and inbox processing state', 'This closes gaps around worker crashes when using one store.', 'Processed state first and the effect in a later unprotected write', 'A crash can skip the effect permanently.', 'The effect first with no repeat guard before processed state', 'A retry can apply the effect again.'],
        ],
        ['Write the receive and process sequence for verified payment events.', 'Verify original bytes and account, durably capture the event, and acknowledge according to provider protocol. The worker validates matching business facts and atomically records the effect and processing outcome under replay guards.'],
        ['Which four tests cover distinct concerns?', 'Use one valid event, an invalid signature fixture, an authentic business mismatch, and an authentic duplicate. Inspect inbox state, payment state, and side effects.'],
        label: 'Verify and durably accept a payment event',
    ),
    '40-2' => $lab(
        'A provider delivery ID identifies one event. Two distinct events may describe one business outcome. Fulfillment needs its own uniqueness rule, such as one dispatch request per fully paid order under the stated contract.',
        'Prevent two distinct payment events from creating two dispatch requests.',
        ['Replay a delivery with the same delivery ID and then send a distinct ID for the same order.', 'Track a separate durable-effect identity using the order under this fixture’s one-dispatch policy.', 'Confirm a different order still dispatches.'],
        'Starter ignores exact delivery repeats but dispatches twice when distinct deliveries report the same order success. Fixed records one dispatch per order.',
        'Delivery identity and fulfillment identity answer different questions.',
        <<<'PHP'
function processPaid(array &$state, string $event, int $order): void
{
    if (isset($state['inbox'][$event])) { return; }
    $state['inbox'][$event] = true;
    $state['dispatch'][] = $order;
}
$state = ['inbox' => [], 'dispatch' => []];
processPaid($state, 'invoice.paid-17', 71);
processPaid($state, 'invoice.paid-17', 71);
processPaid($state, 'checkout.complete-28', 71);
processPaid($state, 'invoice.paid-19', 73);
echo json_encode($state), PHP_EOL;
PHP,
        "\$state['dispatch'][] = \$order;",
        "if (!in_array(\$order, \$state['dispatch'], true)) {\n        \$state['dispatch'][] = \$order;\n    }",
        ['First and second orders dispatch once' => '$state["dispatch"] === [71, 73]', 'Original delivery recorded' => 'isset($state["inbox"]["invoice.paid-17"])', 'Distinct duplicate outcome marked seen' => 'isset($state["inbox"]["checkout.complete-28"])', 'Three distinct deliveries retained' => 'count($state["inbox"]) === 3'],
        $events + ['PostgreSQL uniqueness constraints' => 'https://www.postgresql.org/docs/current/ddl-constraints.html'],
        'A paid-order handler receives provider events E10 and E11, each independently verified and each representing the same order’s first paid state. Only one warehouse fulfillment may be created.',
        [
            ['Which key captures the domain invariant?', 'Order identity and the particular one-time fulfillment effect', 'Two different deliveries can map to that one effect.', 'Provider event ID alone', 'E10 and E11 have different IDs.', 'Only the payment provider account', 'One account may legitimately fulfill many orders.'],
            ['What should commit together if one local database owns both?', 'Order state change and fulfillment outbox or equivalent durable effect record', 'They cannot be lost independently after normal commit.', 'Only the delivery record before future work is arranged', 'The durable domain work can be lost if a later step is skipped.', 'An external warehouse call and local state as if they shared a transaction', 'External communication needs its own safety policy.'],
            ['Which storage control protects against simultaneous distinct events?', 'A uniqueness constraint at the semantic effect boundary', 'Both workers contend for the same logical fulfillment identity.', 'Two prechecks of the inbox by their separate event IDs', 'Both IDs are legitimately distinct.', 'Processing strictly by event receipt timestamp alone', 'Distinct timestamps can still describe the same outcome.'],
            ['What should happen to the second event record once the valid effect already exists?', 'Record its processing outcome without reapplying fulfillment', 'Transport tracking remains useful independently of effect deduplication.', 'Generate a new order ID for it', 'The underlying business object is unchanged.', 'Discard the first effect and recreate it to match the latest event', 'That can introduce duplicate downstream work.'],
        ],
        ['Explain delivery, business-effect, and downstream replay identities.', 'Track distinct provider events for inbox processing. Use a unique one-time order-effect key to guard fulfillment, and propagate an identity downstream so warehouse retries also observe one logical effect.'],
        ['Which fixture proves the semantic guard is necessary beyond exact replay?', 'Deliver two different verified event IDs for the same paid transition concurrently. Verify both inbox outcomes but one committed fulfillment and one logical downstream dispatch.'],
    ),
    '40-3' => $review(
        'Payments can move through authorization, capture, settlement, and refund stages. Authorization is permission or a hold, capture requests collection, settlement concerns movement/availability of funds, and refund is its own workflow. Exact meaning and timing depend on the provider and method.',
        'Interpret a payment history without treating one stage as proof of the next.',
        "12:01 authorization approved for 120.\n12:07 capture accepted for 100.\nNext day settlement report lists captured amount and fees.\nTwo days later customer requests a refund of 30.\nOrder policy confirms shipping only after verified capture.",
        ['Identify which stage meets the order’s shipping condition.', 'Separate the captured amount from authorization and settlement amounts.', 'Describe why a pending refund remains separate from the original capture.'],
        'Shipping can be allowed by verified capture under the stated policy. Settlement and refund each have separate status and reconciliation evidence.',
        'The original authorization amount is a different observation from the amount later captured.',
        'Record provider stage and verified amounts separately. Map fulfillment to the agreed payment state and reconcile settlement and refunds under their own identifiers and lifetimes.',
        ['Verify authorization-only does not meet this fulfillment rule.', 'Reconcile actual capture and fees against a settlement fixture.', 'Verify requested, pending, succeeded, and failed refund outcomes remain distinguishable.'],
        ['Stripe payment authorization and capture' => 'https://docs.stripe.com/payments/place-a-hold-on-a-payment-method', 'Stripe payouts' => 'https://docs.stripe.com/payouts', 'Stripe refunds' => 'https://docs.stripe.com/refunds'],
        'A store authorizes 80, later captures 65, and expects funds in a future payout. The order policy allows fulfillment only after verified capture. A partial refund of 20 is requested afterward.',
        [
            ['What may happen at authorization alone?', 'The provider may reserve or approve up to the amount under its method rules', 'Authorization does not establish completed capture or payout.', 'The merchant necessarily receives settled funds immediately', 'Settlement is separate.', 'The customer’s later refund is already issued', 'Refund is its own operation.'],
            ['Which stage permits fulfillment under the stated rule?', 'Verified capture for the agreed amount', 'This is the specific business trigger.', 'Authorization without capture', 'The acceptance rule requires capture.', 'The next payout after all card transactions settle', 'The order rule does not require payout.'],
            ['How should finance interpret a pending 20-unit refund?', 'As a distinct operation whose final outcome must still be verified', 'The request is not proof of completed return of funds.', 'As canceled authorization of 80', 'The original transaction has already been captured for 65.', 'As proof that settlement never happened', 'Refund status does not determine prior settlement without evidence.'],
            ['Which data supports reconciliation?', 'Verified provider records joining authorization, capture, payout and refund identities with amounts', 'Each stage is compared to the corresponding local record.', 'The single UI status “paid”', 'It folds together distinct financial states.', 'Only the initial authorization response', 'Later amounts and effects can differ.'],
        ],
        ['Explain the stages to an engineer designing order and accounting status.', 'Authorization approves or reserves under provider rules. Capture requests collection. Settlement or payout moves or makes funds available. Refund is a separate return operation, so each needs independent identity and state.'],
        ['Give an acceptance sequence that checks partial capture and later refund.', 'Authorize a larger amount, verify shipment is blocked until approved capture, reconcile the smaller captured amount, and follow the partial refund from pending to confirmed independently.'],
        label: 'Read the payment timeline by stage and amount',
    ),
    '40-4' => $review(
        'Idempotency connects retries of one action to its existing result. Scope a key to the actor and operation, bind it to the business request, and keep your own effect uniqueness policy even when a provider expires its keys.',
        'Define outcomes for identical and conflicting reuses of a payment request key.',
        "Merchant M1, capture order O9, key K7, EUR 15.00.\nReplay 1: exact same actor, action and amount.\nReplay 2: same scope and key but EUR 19.00.\nMerchant M2 independently uses K7 for its own order.\nProvider keys are stored for a documented limited time.",
        ['Specify the scope of local uniqueness.', 'Decide what data the canonical fingerprint includes.', 'Explain outcomes across identical replay, mismatched replay, and retention expiry.'],
        'Identical replay returns the original outcome. Changed request is a conflict. Unrelated merchant actions use separate scope, and expired provider retention does not erase local effect history.',
        'An idempotency key identifies an operation only within its declared scope.',
        'Persist an actor and action scoped key with canonical business inputs. Atomically record or resolve one operation and return its state for matching requests. Preserve durable business uniqueness independently of provider retention.',
        ['Repeat one request with different serialization but the same canonical facts.', 'Repeat the scoped key with a changed amount and verify conflict or the specified response.', 'Exercise separate merchants and expired provider retention in a fake.'],
        $idempotency,
        'A refund API accepts local key P from merchant A for refund order 11 by USD 25. Merchant B also uses P for a different order. Merchant A later reuses P for USD 35.',
        [
            ['What should the server do for merchant A’s change in amount?', 'Reject the reuse as a payload mismatch under the scoped key', 'The original logical operation is already bound to USD 25.', 'Treat it as the original outcome with updated amount', 'That misstates the recorded operation.', 'Create another refund by changing only the provider key', 'This ignores the local binding.'],
            ['Can merchant B’s P be independent?', 'Yes, if local scope includes merchant and intended operation', 'The key’s text can repeat outside its scope.', 'No, every key string is globally locked by design', 'That is not required by the proposed business scope.', 'Only if the two requests have identical amounts', 'Amount matching does not make unrelated actors share one operation.'],
            ['What should identical concurrent replays observe?', 'One operation creation and a consistent prior or in-progress result for the others', 'An atomic uniqueness boundary makes all replays refer to one operation.', 'Separate operation per HTTP request, reconciled later', 'That can create multiple effects before reconciliation.', 'One new provider key per worker', 'The retries must identify the same logical refund.'],
            ['What needs to survive provider-key expiry?', 'The local business effect and original provider reference needed for reconciliation', 'Local guarantees cannot depend on a short provider retention window.', 'Only the text of the most recent HTTP error', 'It does not identify durable effects.', 'No local history because expiry means the refund never happened', 'Provider key pruning does not reverse completed operations.'],
        ],
        ['Propose the constraint and payload comparison.', 'Use a durable unique actor/action/client-key identifier and a canonical payload fingerprint covering target, amount and currency. Return existing state for valid replays; reject conflicting content.'],
        ['Which tests verify provider expiry and concurrent arrival?', 'Simulate expired provider deduplication while the local operation remains and verify no blind second refund. Run identical concurrent requests and assert one local logical operation and provider effect.'],
        label: 'Scope keys to the logical payment operation',
    ),
];
