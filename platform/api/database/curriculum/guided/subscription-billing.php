<?php

$review = require __DIR__.'/support/artifact-exercise.php';
$lab = require __DIR__.'/support/design-lab.php';
$billing = ['Stripe subscription lifecycle' => 'https://docs.stripe.com/billing/subscriptions/overview'];
$access = ['Stripe billing entitlements' => 'https://docs.stripe.com/billing/entitlements'];

return [
    '45-0' => $review(
        'A subscription describes the recurring agreement. An invoice bills an amount for a period or adjustment. Attempts are efforts to collect its balance. Entitlements decide what a customer can use under product policy.',
        'Map a single subscription with two invoices and repeated attempts to its current access.',
        "Subscription S: Pro monthly.\nInvoice I7 covers June and was paid on its second attempt.\nInvoice I8 covers July and remains unpaid after one attempt.\nPolicy grants Pro through the paid June period and separately defines July grace.",
        ['Identify the agreed subscription plan and the billed periods.', 'Separate payment attempts from additional invoices or periods.', 'Derive current feature access under the stated policy.'],
        'One subscription has two invoices with different collection results. The second June attempt does not buy another period, and access is decided from known covered dates and grace rules.',
        'Count billing periods from invoice records, not the number of times a provider was called.',
        'Maintain linked subscription, invoice, attempt and entitlement records. Let payment evidence feed entitlement policy using stable invoice periods and unique grants or revisions.',
        ['Retry collection for one invoice and verify no additional billed period.', 'Verify paid June grants the defined Pro period.', 'Exercise July entitlement changes under the grace policy.'],
        $billing + $access,
        'A recurring agreement has one May invoice. Collection timed out, then a retry confirms the original invoice was paid. Premium access is granted once for the May period under the stated policy.',
        [
            ['Which entity owns the billed May period?', 'The invoice or its line period', 'It relates the charge to the correct billing interval.', 'The payment attempt timestamp', 'Attempts can occur before or after that billing interval.', 'The number of retries allowed on the subscription', 'That controls collection, not the billed period.'],
            ['What does the retry add by itself?', 'A collection observation or attempt for the same invoice', 'It does not define a second period.', 'A second recurring agreement', 'The underlying contract has not changed.', 'An independent second grant for May', 'The policy grants once for the period.'],
            ['Where should a feature request check access?', 'Against current entitlement and feature rules scoped to the account', 'The user-facing authority must apply the actual feature contract.', 'Against whether any historical invoice ever succeeded', 'Historic payment can be irrelevant to current access.', 'Against the latest renewal attempt without knowing its period', 'The attempt does not fully determine access.'],
            ['Which record tracks pricing cadence?', 'The subscription agreement and plan version', 'It defines how recurring billing is arranged.', 'A single successful payment attempt', 'An attempt is an operational result.', 'An entitlement alone', 'It describes access, not every billing term.'],
        ],
        ['Explain how one paid month maps to one access grant after retries.', 'Treat attempts as observations of the same invoice. Once payment is verified, apply the appropriate product entitlement once for that invoice’s covered interval.'],
        ['Which regression detects paid-period multiplication?', 'Replay success through different delivery events for the same invoice and verify one grant and unchanged end date.'],
        label: 'Separate agreements, invoices, attempts, and access',
    ),
    '45-1' => $review(
        'A renewal failure does not answer the access question by itself. The product may allow a grace period after paid access ends. Keep collection retries and feature policy coordinated, but give access a precise cutoff.',
        'Design the customer experience during a 72-hour grace period.',
        "Paid coverage ends Aug 1 at 00:00 UTC.\nRenewal attempt is declined at that instant.\nPolicy allows access through Aug 3 at 23:59:59 UTC.\nAt Aug 4 00:00 UTC unpaid upgrades and exports must be blocked.\nCollection retries are separately bounded.",
        ['Separate the prior paid end from the grace cutoff.', 'Identify access outcomes before, at, and after the cutoff.', 'Define how a later confirmed payment restores access.'],
        'The customer receives grace until the defined cutoff. Feature restrictions apply afterward unless verified renewal qualifies for restored access.',
        'Dunning can continue or stop according to its own rules. It should not silently extend grace on each failure.',
        'Represent paid and grace windows separately. Apply bounded retry and communication policy, make time comparisons explicit, and enable or restrict eligible features based on authoritative entitlement state.',
        ['Inject initial renewal failure and verify access inside grace.', 'Freeze time at the exact cutoff and verify restrictions if unpaid.', 'Reconcile a later successful payment and verify access changes only under approved policy.'],
        $billing + ['Stripe collection retry policy' => 'https://docs.stripe.com/billing/revenue-recovery/smart-retries'],
        'A business permits 48 hours of access grace after a failed renewal. The first attempt fails when paid coverage expires. A second attempt fails 36 hours later.',
        [
            ['What should a second failure do to the original grace deadline under the stated fixed policy?', 'Leave it unchanged', 'Retry attempt count does not reset the grace window.', 'Start another 48-hour grace period', 'That can make the fixed deadline unbounded.', 'Immediately end all supported access even before cutoff', 'The stated grace policy still applies.'],
            ['How should the entitlement decision distinguish payment inputs?', 'Use paid coverage and explicit grace dates from the authoritative account and period', 'It preserves policy across repeated deliveries and unrelated attempts.', 'Grant access while any invoice has an active retry schedule', 'That can outlive the allowed grace.', 'Use only the customer’s browser timezone to determine expiry', 'The cutoff is an authoritative backend rule.'],
            ['What can a verified payment after cutoff do?', 'Restore qualifying access under the period and recovery policy', 'There is now authoritative new evidence.', 'Always extend from event arrival and ignore billed period', 'A late notification can represent an old period.', 'Nothing, because all payers permanently lose access after grace', 'The case permits an explicit recovery policy.'],
            ['Which test detects an unintended grace reset?', 'Advance past the original deadline after a retry failure and assert unpaid access is blocked', 'A reset would incorrectly permit access.', 'Only test the original failure before any grace elapsed', 'The initial window may work.', 'Check only which messages were emailed', 'Messaging does not enforce access.'],
        ],
        ['Write paid, grace, blocked and recovered conditions.', 'Paid access holds through its recorded coverage. Grace lasts to a fixed allowed cutoff. Block the defined features after cutoff while unpaid, and restore only after a verified qualifying payment under product policy.'],
        ['How would you verify retries do not change deadlines?', 'Use a controlled clock around the original cutoff and inject a second failure near its end. Observe API authorization before and after cutoff.'],
        label: 'Apply an explicit grace window after failed renewal',
    ),
    '45-2' => $lab(
        'A delayed billing event reports a particular invoice period. Apply entitlement from that original period and other trusted state, never from the date the notification happened to arrive.',
        'Fix an old paid-invoice event that incorrectly creates current premium access.',
        ['Run a January invoice paid event observed in March.', 'Use the invoice’s stored period when deciding which date it covers.', 'Verify exclusive end and a date inside the covered period.'],
        'Starter grants March access to a January invoice. Fixed recognizes only dates inside the original half-open billing window.',
        'Arrival is a delivery timestamp. Read the billed start and end fields for the interval.',
        <<<'PHP'
function grantsAccess(array $invoice, string $current): bool
{
    if (!$invoice['confirmed']) { return false; }
    $start = $invoice['arrived'];
    $end = (new DateTimeImmutable($start))->modify('+1 month')->format('Y-m-d');
    return $current >= $start && $current < $end;
}
$paid = ['confirmed' => true, 'start' => '2025-01-01', 'end' => '2025-02-01', 'arrived' => '2025-03-02'];
echo grantsAccess($paid, '2025-03-04') ? 'granted' : 'denied', PHP_EOL;
PHP,
        <<<'PHP'
$start = $invoice['arrived'];
    $end = (new DateTimeImmutable($start))->modify('+1 month')->format('Y-m-d');
PHP,
        <<<'PHP'
$start = $invoice['start'];
    $end = $invoice['end'];
PHP,
        ['Late arrival does not grant March' => '!grantsAccess($paid, "2025-03-04")', 'January is covered' => 'grantsAccess($paid, "2025-01-17")', 'Period ending boundary is exclusive' => '!grantsAccess($paid, "2025-02-01")', 'Unconfirmed invoice never grants access' => '!grantsAccess(array_replace($paid, ["confirmed" => false]), "2025-01-17")'],
        $billing + $access + ['Stripe webhook delivery' => 'https://docs.stripe.com/webhooks'],
        'A May invoice success arrives on July 4. The May invoice covers [May 1, June 1). A newer cancellation changes the account’s current entitlement policy. Both events are verified and refer to the same account.',
        [
            ['What interval does the old success establish?', 'Its original May billing window', 'Arrival date does not create a new July period.', 'A fresh month starting July 4', 'The event covers a different billed period.', 'The interval since the most recent cancellation', 'Payment belongs to the invoice’s interval.'],
            ['Why check current trusted subscription state too?', 'Old observations must not incorrectly override newer policy-relevant changes', 'Events can arrive out of order.', 'Provider events always apply in arrival order', 'The scenario includes a late observation.', 'A cancellation changes what the old invoice was originally charging', 'It can affect access without rewriting historical billing fact.'],
            ['What should prevent repeated May grant effects?', 'Stable invoice and policy-defined entitlement identity', 'Retries and distinct observations can map to the same grant.', 'Timestamp of event processing alone', 'Replays can be processed at different times.', 'Only the account ID as unique for all periods', 'The account can legitimately acquire later grants.'],
            ['Which test exposes an arrival-time extension defect?', 'Replay an old-period success during a newer uncovered period and check the current entitlement', 'The application should not derive the grant window from arrival.', 'Deliver only paid invoices at their first instant', 'Both date choices may agree.', 'Test an event with no account linkage', 'That exercises a validation failure instead.'],
        ],
        ['Explain how to retain financial history without reactivating current access.', 'Record the confirmed historical invoice against the original period. Apply its source once, then calculate current entitlement from valid periods and current applicable subscription policy.'],
        ['What fixtures verify an out-of-order update does not regress state?', 'Apply the newer cancellation or plan update, then deliver the old invoice success. Assert the old payment becomes recorded while current access remains correct.'],
    ),
    '45-3' => $review(
        'A mid-cycle upgrade changes price and feature limits over time. Quote a concrete effective date and proration under versioned rules. Decide whether a privileged entitlement begins before payment, after payment, or under a documented temporary policy.',
        'Review an upgrade quote that was accepted before expiry but paid after a newer plan change.',
        "Current plan: Basic.\nUpgrade quote Q3: Pro v4, effective Sep 16, prorated charge 2,400 cents.\nPayment is pending and the user later schedules cancellation.\nPolicy activates Pro only when verified payment and current subscription version permit.",
        ['Preserve accepted quote details and collection identity.', 'Decide how the payment result is checked against current plan decisions.', 'Design outcomes for confirmed applicable payment, stale payment, and retries.'],
        'The accepted price remains traceable. A valid confirmed payment activates the approved version only if still applicable; a stale payment follows reconciliation rather than overwriting newer intent.',
        'The payment can remain valid as a financial fact even when it cannot apply an old plan transition.',
        'Store effective date, rule and plan version, quote total and approval; coordinate the billing attempt and a guarded entitlement promotion. Reconcile payments for no-longer-applicable quotes under a defined policy.',
        ['Assert displayed proration equals the accepted and charged versioned amount.', 'Inject late verified payment after a newer plan decision.', 'Replay payment success and assert one grant or reconciliation decision.'],
        ['Stripe subscription prorations' => 'https://docs.stripe.com/billing/subscriptions/prorations'] + $access,
        'An account accepts a Standard→Premium upgrade for 14 remaining days, with an accepted prorated price and activation on verified collection. Before the result, a new subscription revision schedules a different plan and invalidates this transition.',
        [
            ['What should the outstanding collection amount use?', 'The accepted quote amount under its stored version and policy', 'Later price table changes do not redefine the original approval.', 'Whatever price the current plan table shows at the moment of callback', 'That can differ from what the customer accepted.', 'A full new period at the current list price', 'It ignores the agreed proration.'],
            ['What should a late success do to the invalidated transition?', 'Retain payment evidence and enter the defined reconciliation path', 'The obsolete transition cannot simply replace newer intent.', 'Always activate the original plan because payment succeeded', 'The scenario requires the current revision to permit it.', 'Delete the verified charge as though it never occurred', 'A later policy change does not erase financial history.'],
            ['Which rule determines when paid features become available?', 'The agreed entitlement activation guard, including verified payment and applicable revision', 'This is the user-facing access policy.', 'The quoted effective date alone', 'A quoted date does not establish verified payment or continuing applicability.', 'The time the accepted upgrade request is stored', 'Storing an accepted request does not meet the payment activation rule.'],
            ['Which fixture tests obsolete-quote handling?', 'Create and accept Q3, change the subscription revision, then deliver Q3 success', 'The test exercises late evidence against current intent.', 'Only compute the proration on a fresh unchanged account', 'It does not show what happens to late success.', 'Only run one callback with a random invalid signature', 'Authenticity rejection is a different branch.'],
        ],
        ['Write the accepted quote fields and later activation preconditions.', 'Preserve plan version, effective interval, proration inputs and amount, currency, and subscription revision and operation key. Activate only on verified matching payment when the current transition is still applicable.'],
        ['Give a test for late payment after cancellation or supersession.', 'Change the account revision after collection starts and inject verified success for the original quote. Verify one financial observation, no stale entitlement activation, and the documented reconciliation case.'],
        label: 'Coordinate a prorated upgrade with versioned access',
    ),
    '45-4' => $review(
        'A feature entitlement grants a tenant a capability for a defined period. A quota limits consumption. Check both at the server, and use a shared atomic guard so multiple workers cannot spend the same last quota unit.',
        'Design authorization for a final paid export and a temporary support override.',
        "Tenant A: export feature active until Nov 1 00:00 UTC.\nOne export remains under the monthly hard quota.\nTwo independent workers request it concurrently.\nTemporary support override must have a scoped expiry and approval.",
        ['Check the tenant and current entitlement before trying quota consumption.', 'Atomically allocate one hard-quota unit and make replay safe.', 'Record override authority, scope, version or unique identity, and expiry.'],
        'Only one independent request consumes the final quota unit. Expired grants and overrides do not authorize later exports.',
        'An enabled button and an entitlement check do not reserve quota capacity.',
        'Apply server-side scoped feature rules, then guard the correct tenant/period counter or reservation. Ensure replays resolve previous outcomes. Verify approved overrides and expiration at their enforcement boundary.',
        ['Race two distinct requests with one unit left.', 'Freeze the clock at entitlement and override expiry.', 'Attempt an authorized tenant action with another tenant’s override and verify denial.'],
        $access + ['Laravel authorization policies' => 'https://laravel.com/docs/12.x/authorization'],
        'A paid feature allows ten report runs per tenant per month. Tenant A is eligible, with nine used. Its approved support override expires tonight and does not apply to Tenant B.',
        [
            ['What should two new requests contend on?', 'Tenant A’s shared current period quota guard', 'Both draw from the same remaining allowance.', 'Only each independent job ID', 'The jobs can be separately valid yet exceed the shared cap.', 'A global counter shared by all tenants', 'The policy scopes consumption per tenant.'],
            ['What must an override authorize?', 'Specific scope, amount or capability, and a valid time window', 'Its permitted effect must be bounded.', 'Any action for whoever has the same role title', 'Object and tenant scope still matter.', 'Unlimited use after the approval expires', 'Expiry is part of the authority.'],
            ['Where should a scheduled worker validate actual authority for a paid report?', 'At the application boundary responsible for the operation, using the current policy or a valid reservation contract', 'A delayed job must use the appropriate authoritative rule.', 'Only in the UI that created the job', 'Direct calls and delayed work can bypass stale client state.', 'Only in billing email content', 'Message text does not enforce access.'],
            ['Which test catches both last-unit and tenant-scope defects?', 'Race A’s requests for its last unit, then attempt B’s use of A’s override', 'They exercise the shared quota and authorization isolation separately.', 'Test one entitled A request with a large remaining quota', 'It exercises neither cross-tenant authority nor contention.', 'Assert the invoice was paid without observing access results', 'Payment and enforcement need individual evidence.'],
        ],
        ['Give the decision sequence for tenant, entitlement and quota.', 'Resolve trusted tenant identity and current entitlement or valid override. Claim quota under a shared scoped guard, persist the operation identity, and return replay-safe success or denial.'],
        ['Specify expiration and concurrency regression checks.', 'Exercise exact entitlement and override expiration with controlled time, then race two different valid requests for one remaining unit and inspect persisted quota and report effects.'],
        label: 'Enforce paid feature access and a hard tenant quota',
    ),
];
