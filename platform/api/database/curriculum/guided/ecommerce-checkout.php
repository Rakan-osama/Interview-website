<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';
$lock = ['PostgreSQL explicit locking' => 'https://www.postgresql.org/docs/current/explicit-locking.html'];
$transactions = ['Laravel transactions' => 'https://laravel.com/docs/12.x/database#database-transactions'];
$payments = ['Stripe PaymentIntent workflow' => 'https://docs.stripe.com/payments/payment-intents'];

return [
    '43-0' => $review(
        'An all-or-nothing checkout accepts an authoritative quote and reserves the required items as one local transaction. If a line fails, every provisional allocation in that transaction rolls back. Partial fulfillment needs its own explicit consent and pricing policy.',
        'Review checkout for three items where the middle item sells out.',
        "Accepted quote Q9: SKU 15×1, SKU 21×1, SKU 37×2.\nCurrent inventory: 4, 0, 5.\nPromise: ship all four units together or create no order.\nAnother checkout can lock overlapping SKUs in reverse input order.",
        ['Compare the requested quantities against guarded current availability.', 'Lock all relevant item rows in a stable order and trace failed provisional writes.', 'Decide when a payment intent may be created under the all-or-nothing policy.'],
        'No durable reservation or payment initiation remains after discovering SKU 21 is unavailable. The accepted prices remain traceable to Q9.',
        'All-or-nothing refers to committed effects, even when the failing line is not the first one processed.',
        'Validate and freeze the accepted server quote. In one transaction lock inventory in stable key order and reserve all items before committing the order and intended payment work. Roll back the group if a required line fails.',
        ['Make a late line fail and inspect every SKU’s reservations afterward.', 'Run overlapping baskets in independent transactions and inspect their valid outcomes.', 'Verify an unavailable checkout never dispatches paid fulfillment.'],
        $lock + $transactions,
        'A cart requests inventory for SKUs A, B, and C. The store explicitly requires all items before payment. B becomes unavailable after the quote but before the reservation transaction.',
        [
            ['What should the committed inventory result be?', 'No reservations from this checkout remain', 'The all-or-nothing contract rolls back allocations for A and C too.', 'Keep A and C held indefinitely because only B failed', 'That would leave allocations outside the contract.', 'Confirm all three because the quote was already displayed', 'Pricing acceptance does not create stock.'],
            ['Why choose a stable ordering of SKU locks?', 'Competing carts acquire overlapping guards in a consistent order', 'This reduces deadlocks from reversed acquisition order.', 'It guarantees all SKU quantities are valid before locking', 'Availability still needs guarded checks.', 'It lets SKU order replace unique checkout identity', 'These are independent protection concerns.'],
            ['Under the stated policy, when can payment workflow begin?', 'After the accepted order and all required inventory reservations durably commit', 'Otherwise payment may outlive a rejected checkout.', 'After A alone reserves successfully', 'The remaining required lines may fail.', 'Whenever the user opens checkout', 'The order and stock are not yet accepted.'],
            ['What needs explicit agreement to permit partial fulfillment later?', 'What items, price, tax, payment, and consent apply to the partial order', 'Removing lines can change the accepted purchase contract.', 'Only the sorting order of SKU identifiers', 'Order changes do not define the financial or user outcome.', 'Only a new status string called partial', 'The state name alone does not define the policy.'],
        ],
        ['Write the transaction sequence for checkout acceptance.', 'Validate authoritative quote version, lock needed SKUs in stable order, check all quantities and commit the full local reservation and order snapshot together. Fail the group if a required item is unavailable.'],
        ['Which fixture proves earlier successful writes are rolled back?', 'Let SKU A reserve provisionally and fail on B. Assert all inventory and reservation state returns to its prior values and no payment workflow is dispatched.'],
        label: 'Reserve an all-or-nothing order under stock contention',
    ),
    '43-1' => $lab(
        'An accepted price is the one the customer agreed to. Keep prices, discounts, and taxes from the server’s accepted quote so later catalog changes do not alter charges or original refund calculations.',
        'Stop a payment from recalculating its accepted order total using a newer catalog price.',
        ['Run an accepted quote after the catalog price is raised.', 'Use the unit price already captured in the accepted lines.', 'Check that discount, tax, and quantities still affect the result.'],
        'Starter charges 2,450 cents after repricing. Fixed charges the accepted 2,050 cents.',
        'The shipment or payment may happen later. The accepted snapshot still governs this amount.',
        <<<'PHP'
function chargeAmount(array $order, array $catalog): int
{
    $total = 0;
    foreach ($order as $line) {
        $total += $catalog[$line['sku']] * $line['qty'] - $line['discount'] + $line['tax'];
    }
    return $total;
}
$line = ['sku' => 'tea', 'unit' => 1000, 'qty' => 2, 'discount' => 150, 'tax' => 200];
$catalog = ['tea' => 1200];
echo chargeAmount([$line], $catalog), PHP_EOL;
PHP,
        '$catalog[$line[\'sku\']]',
        '$line[\'unit\']',
        ['Charge uses accepted total' => 'chargeAmount([$line], $catalog) === 2050', 'Further repricing has no effect' => 'chargeAmount([$line], ["tea" => 4000]) === 2050', 'No discount restores its accepted amount' => 'chargeAmount([array_replace($line, ["discount" => 0])], $catalog) === 2200', 'Accepted results still add across lines' => 'chargeAmount([$line, $line], $catalog) === 4100'],
        $payments + ['PHP floating-point precision considerations' => 'https://www.php.net/manual/en/language.types.float.php'],
        'A customer accepted two units at 900 cents each with a 100-cent combined discount and 80 cents tax. Catalog rises to 1,100 per unit after order acceptance.',
        [
            ['What amount should the accepted charge use?', '1,780 cents', 'Two times 900 minus 100 plus 80 is 1,780.', '2,180 cents', 'That uses the new catalog price.', '1,800 cents', 'That ignores the accepted discount and tax.'],
            ['What makes a historical partial refund reproducible?', 'Persist original line allocations, currency, rounding rule, and accepted amounts', 'Refund calculations can use the precise original transaction facts.', 'Only retain current catalog rules and SKU', 'Current rules may differ from the accepted purchase.', 'Retain only a UI display string for the basket', 'It lacks auditable amounts for allocations.'],
            ['What should a changed selection after quote expiry require?', 'An updated authoritative quote and fresh acceptance according to policy', 'The old quote no longer authorizes the edited purchase.', 'Continue using the earlier snapshot for unrelated new items', 'The snapshot did not contain those items.', 'Immediately charge the current catalog total without customer acceptance', 'It changes the amount that was agreed.'],
            ['Which test identifies a live-price lookup in charge processing?', 'Accept a quote, change its catalog price, then run the actual charge amount calculation', 'The prices intentionally diverge after acceptance.', 'Only test the calculation before either price changes', 'Both implementations can match.', 'Assert the current catalog price displays correctly', 'A catalog read does not establish the charge amount.'],
        ],
        ['List the accepted price data needed for charge and refund.', 'Persist currency, units, accepted unit prices, allocated discounts and taxes, final totals, and applicable rule versions or rounding facts. Retain the quote identity.'],
        ['Give a test that a later catalog change cannot alter a partial refund.', 'Accept and charge an order with allocated discounts. Change catalog and tax configuration, refund one original line under policy, and verify amounts come from the preserved snapshot.'],
    ),
    '43-2' => $review(
        'Coupon eligibility and global capacity are separate guards. When one redemption slot remains, use an atomic allocation. If the coupon may be held before purchase, give that hold and its later consume or release a guarded state transition.',
        'Protect the final coupon while supporting customer retries and reservation expiry.',
        "Coupon global usage limit: 100, used or held: 99.\nOne use per customer.\nTwo eligible accounts attempt the last slot.\nA hold may expire if checkout is abandoned.",
        ['Place overall and per-customer checks inside a coherent allocation boundary.', 'Choose how a successful reservation retry returns the existing hold.', 'Design consume and release so they cannot both independently increment capacity.'],
        'At most one new holder wins. Replays do not use new slots, and terminal transitions count the same allocation once.',
        'Eligibility answers whether a user may compete. It does not award the remaining global slot.',
        'Evaluate eligibility on the server, guard the global limit atomically, and enforce per-customer uniqueness where required. Model reserved, consumed, and released behavior explicitly and associate effects with stable identifiers.',
        ['Race two eligible accounts for one remaining slot.', 'Retry the winning operation and verify no second reservation.', 'Race consumption and expiry, then verify correct remaining capacity and one final state.'],
        $lock + ['Stripe coupons and redemption restrictions' => 'https://docs.stripe.com/billing/subscriptions/coupons'],
        'A promotion has one global allocation left. Two customers are individually eligible. The system reserves use before payment and releases expired holds.',
        [
            ['Which state protects the final global allocation?', 'A shared atomic claim that succeeds only while capacity remains', 'Individual eligibility checks do not coordinate both requests.', 'A unique key on each customer by itself', 'Different customers can both be individually valid.', 'A client display reading “one remaining”', 'The displayed value can be stale.'],
            ['How should a repeated winning request behave?', 'Resolve the existing reservation using its logical identity', 'A retry should not consume a second allocation.', 'Always create a new hold before checking state', 'It can exceed the limit or block other customers.', 'Reset the full coupon count', 'That erases distinct redemptions.'],
            ['What guard should expiry and payment completion share?', 'A conditional transition on the current coupon reservation', 'Only the authorized terminal effect should alter capacity.', 'Different unrelated customer locks in the two paths', 'They would not coordinate the shared reservation.', 'A post-payment analytics count as the only guard', 'Analytics observes after the contested write.'],
            ['What should a contest test inspect beyond claimant statuses?', 'Durable count and reservation identities after both transactions', 'It proves the global and local effects agree.', 'Only the global counter after both requests', 'A correct count could still conceal two outstanding hold rows.', 'Only the per-customer reservation counts', 'That misses a conflict against the shared global limit.'],
        ],
        ['Write briefly how eligibility, quota and per-customer limits are enforced.', 'Validate applicability, atomically claim within the global limit, and use a customer-scoped unique reservation or redemption identity. Handle transitions and replays under their guarded durable states.'],
        ['Give a regression where counting redemptions at final payment only is insufficient.', 'Begin two unpaid checkouts when one slot remains and force overlap. Verify one allowed reservation and eventual legal release or consumption without overallocating.'],
        label: 'Allocate the final coupon redemption safely',
    ),
    '43-3' => $review(
        'A verified payment proves a financial event, not that stock is still allocated. After expiry, confirm fulfillment only if the policy allows and an actual guarded re-reservation succeeds. Otherwise open a linked customer-resolution flow.',
        'Resolve a paid checkout after its only stock reservation has expired.',
        "A’s stock hold expires at 15:00.\nB reserves the last unit at 15:01.\nProvider confirms A’s capture at 15:02.\nPolicy allows one fresh reservation attempt, then a refund if unavailable.",
        ['Separate payment truth from available stock and preserve B’s allocation.', 'Attempt fresh allocation only with the normal shared inventory guard.', 'Define one refund effect and explicit recovery if its outcome is uncertain.'],
        'B remains allocated. If A’s guarded fresh allocation fails, A becomes paid-unallocated and enters one linked refund workflow.',
        'The payment callback should not bypass normal stock allocation.',
        'Persist verified payment state and determine whether the original stock hold is still valid. If not, run the permitted guarded allocation attempt. When unavailable, create one resolution action and reconcile it.',
        ['Inject the late capture after another order acquired stock.', 'Verify no shipment for the paid-unallocated order.', 'Replay callback and refund work and inspect single logical effects.'],
        $payments + ['Stripe refunds' => 'https://docs.stripe.com/refunds'],
        'A captured order’s original stock hold expired. Two conditions are possible: the product is again available, or the last unit belongs to another valid order. The business allows fresh guarded allocation.',
        [
            ['May the captured order dispatch immediately?', 'Only after the valid allocation path has been established', 'Payment alone does not guarantee stock.', 'Yes, the verified provider receipt is sufficient', 'It does not determine inventory rights.', 'Never, even if a fresh allocation succeeds under policy', 'The stated policy permits guarded recovery.'],
            ['What if the fresh allocation is unavailable?', 'Record paid-unallocated and initiate the agreed linked resolution', 'The customer’s charge needs a confirmed outcome.', 'Remove the later valid order’s allocation', 'The previous hold already expired.', 'Discard the provider outcome as though no charge occurred', 'The payment was verified.'],
            ['How should a duplicate provider callback behave?', 'Resolve the same order/payment and the existing fulfillment or refund decision', 'It must not start a second allocation or refund.', 'Start another fresh stock check and refund regardless of prior effect', 'The same logical action can duplicate effects.', 'Reverse whichever allocation was written most recently', 'Chronology alone does not authorize that action.'],
            ['What should a queue retry preserve while refund outcome is unknown?', 'The original refund identity and reconciliation state', 'It supports locating or safely retrying the earlier attempt.', 'An exact new refund ID per try', 'Each attempt then becomes a separate effect candidate.', 'An assumption that the timeout means no transfer took place', 'Provider acceptance can precede a lost response.'],
        ],
        ['Describe the decision for both available and unavailable replacement stock.', 'Verify capture and current hold. If expired, use the standard guard for the allowed re-reservation. If that cannot allocate, preserve paid-unallocated state and run one linked refund or approved exception.'],
        ['Which scenario tests that the application does not overbook after an expired hold?', 'Expire the first hold, allocate the last unit to another order, and send the first order’s late capture twice. Assert no additional allocation or shipment and one refund intent.'],
        label: 'Recover a paid order without allocated stock',
    ),
    '43-4' => $review(
        'A checkout coordinates several lifecycles. A cart is editable, an accepted order snapshot is historical, a reservation affects availability, shipment records stock movement, and payment and coupon effects have their own identities and terminal states.',
        'Separate five states currently compressed into a single `paid` flag.',
        "Cart can still be edited.\nAn accepted order prices its own immutable lines.\nA paid order’s stock is held but not shipped.\nIts promotion is reserved until the documented consume event.\nA stock settlement worker may retry.",
        ['Map each lifecycle to the authority that can change it.', 'Distinguish reservation stock from physically shipped stock.', 'Identify which transitions can be coordinated by events while retaining independent state.'],
        'The model can display paid, reserved stock, not shipped, and coupon held simultaneously without conflating those outcomes.',
        'Ask what one system fact a status should assert and who can verify it.',
        'Model a distinct accepted order, stock and shipment actions, payment operation, and coupon lifecycle. Define where each transitions, which identifiers link the records, and how retry-safe orchestration advances the business flow.',
        ['Edit the cart after acceptance and verify charges still use the accepted lines.', 'Record a confirmed payment while shipment is pending and check both facts.', 'Replay shipment or coupon consumption and verify one logical effect.'],
        $payments + $transactions,
        'An order has a verified capture and an active stock reservation. An address issue blocks shipment. The promotion policy consumes a coupon only after fulfillment begins.',
        [
            ['Which status pair should the application be able to express?', 'Payment captured and shipment blocked', 'Payment and fulfillment describe distinct lifecycle facts.', 'Shipment complete because capture succeeded', 'That incorrectly infers fulfillment from payment.', 'Payment unpaid until dispatch even though capture was verified', 'That hides a real financial state.'],
            ['Where should the accepted charge amount come from?', 'The immutable order snapshot attached to the accepted checkout', 'Later edits and pricing do not alter the transaction facts.', 'The customer’s currently editable cart', 'The cart can now have different contents.', 'The latest shipping carrier quote only', 'It does not establish line prices or accepted amounts.'],
            ['What does active reservation describe?', 'Stock is allocated according to its hold policy', 'It does not show physical shipment has occurred.', 'Stock has definitely left the warehouse', 'Shipment has its own state and evidence.', 'The payment has been reversed', 'Financial status is independent.'],
            ['When does the coupon consume under the stated policy?', 'At the specified fulfillment transition', 'Its reserved state persists until that event or other policy outcome.', 'Immediately at capture in every model', 'This scenario defines a different trigger.', 'Each time a shipment worker retries', 'Consumption must be one logical effect.'],
        ],
        ['Draw the state owners for one paid but blocked order.', 'The order preserves its accepted snapshot, Payments owns the verified capture, Inventory owns the active hold, Fulfillment records address block, and Promotions keeps the coupon reserved until the defined event.'],
        ['Which test catches state coupling?', 'Capture payment while shipment cannot proceed and assert both independent statuses and the reserved coupon. Resolve the block and replay the fulfillment event, verifying only one transition effect.'],
        label: 'Separate checkout, payment, stock and promotion state',
    ),
];
