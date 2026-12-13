<?php

// Observable objective, review question, failure mechanism and verification.
return [
    '1-3' => [
        'Keep order transitions legal and prove that a rejected inventory reservation leaves stock unchanged.',
        'An order exposes its mutable delivery address through a getter. Can callers still change a shipped order?',
        'Yes. The caller holds the same address object and can mutate it without invoking the order. A private property protects the reference, while changes to that object can still bypass the shipping rule.',
        'Return an immutable address value and accept replacements through the order. Hold a previously returned address, ship the order and attempt a change. Assert the persisted shipping address and the original shipping label still agree.',
    ],
    '2-0' => [
        'Translate carrier-specific status codes into outcomes that a checkout service can act on.',
        'A carrier introduces a status meaning accepted for inspection. Should an adapter map that to delivered?',
        'Inspection is provisional. Treating it as delivery could release funds before the carrier has completed its part. Represent the pending state explicitly if the caller needs to take action on it.',
        'Replay accepted, delivered and unrecognized responses. Only confirmed delivery may authorize payout. Preserve the provider reference for reconciliation without making the checkout service parse provider codes.',
    ],
    'php-oop:method-overrides' => [
        'Extend the invoice label while retaining the parent formatter’s identifier and padding rules.',
        'A base class starts calling an overridable formatter in its constructor. Why do some subclasses now fail during construction?',
        'The method call can dispatch to the override before the subclass has initialized its typed properties. A formatter that reads its currency at that point can fail before an invoice even exists.',
        'Move formatting after construction or inject a fully initialized formatter. Instantiate every supported variant and verify the complete label for invoice 7, including padding and currency.',
    ],
    '1-8' => [
        'Render a mixed batch through interchangeable formatters without branching on concrete class names.',
        'A new renderer can emit several output records per input row. Can it replace a single-row formatter?',
        'A caller that counts one output per row will silently lose the relationship between input and output. A shared method name does not preserve cardinality.',
        'Keep the single-row formatter contract or introduce a separate iterable transformation. Test empty input, one row that expands to two records and a mixed batch whose ordering must be preserved.',
    ],
    '1-1' => [
        'Separate price calculation from receipt delivery so previews can calculate totals without sending messages.',
        'A quote preview now increments a receipt sequence. Where should that responsibility move?',
        'Preview may be repeated or abandoned. Allocating a receipt number while calculating the quote consumes an identifier without an issued receipt. Allocation belongs to the operation that commits issuance.',
        'Call preview twice and check that no receipt exists. Submit once and retry with the same request key. Verify one issued receipt with one persistent number and the quoted total.',
    ],
    '1-4' => [
        'Add a customer discount by supplying a pricing policy while keeping the calculation pipeline stable.',
        'Two eligible discounts match one order. Is adding another strategy enough?',
        'A strategy computes an adjustment. An independent business rule decides whether discounts stack, compete or run in priority order. First-match behavior tied to registration order makes pricing dependent on boot order.',
        'For a 100-unit order with a 10% offer and a fixed 15-unit offer, a best-single-offer rule must return 85 in either registration order. Test an order with neither offer as a control.',
    ],
    '1-2' => [
        'Make a cached repository preserve the read-after-write behavior promised by the storage contract.',
        'A replica-backed repository returns a previous version after a successful save. Is this a substitution failure?',
        'It is a failure if a successful save promises immediate visibility to that caller. A replica can satisfy a separate eventual-read contract while violating this stronger one.',
        'Hold replica replay, save revision 8 and read through the same caller. Require revision 8 from a primary or a sufficiently caught-up replica. Test the allowed behavior during primary unavailability too.',
    ],
    '1-5' => [
        'Generate counts through a read-only contract that does not require permission to delete records.',
        'A batch reporter needs a count and an export cursor. Should every counting implementation now supply both?',
        'A metrics backend might maintain only a counter and have no rows to stream. Forcing it to expose a cursor creates an operation it cannot implement honestly.',
        'Compose a counting capability with a streaming capability only in the export workflow. Verify that a counter-only fake can still serve the dashboard and that the export reads each row once.',
    ],
    '1-0' => [
        'Inject a payment contract that distinguishes approval, decline and an unresolved provider response.',
        'An injected gateway returns provider SDK exceptions directly. What coupling remains?',
        'The use case must understand vendor exception classes to decide whether to retry. Replacing the SDK can now change the behavior of business code even with an unchanged PHP interface.',
        'Map a timeout to an unresolved outcome inside the adapter. Test that a decline closes the attempt while a timeout schedules reconciliation and never triggers a second charge automatically.',
    ],
    'se:patterns-creational:factory-method' => [
        'Select an export encoder in a subclass while keeping validation and file handling in the shared workflow.',
        'What if two exports can run with different formats in the same worker?',
        'A static encoder cached on the creator can make the second export inherit the first format. The creation method must respect the lifetime of each export.',
        'Run CSV, JSON and CSV in one process. Parse each output with the intended reader. If selection depends entirely on request data, an injected registry can avoid a subclass per format.',
    ],
    'se:patterns-creational:builder' => [
        'Validate the selected columns before constructing an export specification and isolate later builds.',
        'A job gains an extra column when the same builder prepares the next export. What was shared?',
        'A built specification retained a mutable column collection owned by the builder. Changes made before serialization therefore affected an earlier job.',
        'Build A with only an ID, append a price column and build B. Serialize A after B and verify its column list still contains only the ID. Prefer immutable column values when entries are objects.',
    ],
    'se:patterns-structural:adapter' => [
        'Convert carrier prices in minor units into the exact currency and amount expected by checkout.',
        'A second carrier returns a decimal string. Why can a direct integer cast undercharge customers?',
        'Casting the string 12.95 to an integer discards the fractional part. Treating that result as cents produces a second unit error.',
        'Parse the decimal under an explicit currency scale. Verify 12.95 USD maps to 1295 cents, reject unexpected precision according to the contract and test a zero-decimal currency separately.',
    ],
    'se:patterns-structural:decorator' => [
        'Wrap a sender to add labels or timing while preserving return values and exceptions.',
        'Should a timing wrapper sit inside or outside a retry wrapper?',
        'Outside measures the logical operation including backoff. Inside measures each attempt separately. A single metric mixing these units makes the latency distribution misleading.',
        'Fake two transient failures followed by success. Expect three attempt observations and one end-to-end observation. Include a terminal failure to verify exception propagation.',
    ],
    'se:patterns-structural:facade' => [
        'Coordinate validation and publication through a single entry point that stops on invalid input.',
        'Validation passed but the storage write failed. What should the publication facade report?',
        'A validated draft is still unpublished. Returning success before storage confirmation exposes a link that cannot be resolved. Keep the failed operation identifiable for a retry.',
        'Fail the storage adapter after validation. Assert the public pointer still refers to the previous version and the retry publishes exactly one new version.',
    ],
    'se:patterns-structural:proxy' => [
        'Defer opening report storage until access is allowed and reuse the client within its intended lifetime.',
        'A proxy caches its client after the first authorized read. Can the second read skip authorization?',
        'Client initialization and authorization have different lifetimes. A live client says nothing about the current caller or the current permission on a specific report.',
        'Allow one report, revoke access and read again through the same proxy. Expect one initialization, one storage read and a denial on the second request.',
    ],
    'se:patterns-behavioral:strategy' => [
        'Price a shipment with different delivery policies and make the selected policy explicit at checkout.',
        'A customer returns after the shipping table changes. Which strategy should calculate the final charge?',
        'The contractual lifetime of a quote determines whether the accepted price is frozen or a new quote is required. Resolving the current strategy on every retry can silently change a confirmed price.',
        'Persist the accepted quote identity, currency and expiry. Change the policy and repeat checkout before and after expiry. Require the original charge or explicit approval of the new quote.',
    ],
    'se:patterns-behavioral:observer' => [
        'Notify each subscriber once per publication and define how a subscriber failure affects the others.',
        'An analytics observer throws before the receipt observer runs. Should the publisher just catch every exception?',
        'Silently suppressing exceptions loses delivery evidence. Retrying the entire synchronous publication can repeat effects in observers that already succeeded.',
        'For independent durable effects, record delivery per event and subscriber. Fail analytics, deliver the receipt and replay analytics. Assert one receipt and one completed analytics record.',
    ],
    'se:patterns-behavioral:command' => [
        'Dispatch the requested operation with enough immutable input to replay it after a worker restart.',
        'An old command runs after the order has changed. When should the handler refuse it?',
        'A command approved for a particular revision cannot safely act on a different amount. Carry the expected revision and enforce it as part of the state change.',
        'Queue approval at revision 3, amend to revision 4 and deliver the command. Expect a conflict without payment. Replay an already successful command ID and expect its original result.',
    ],
    'se:patterns-behavioral:state' => [
        'Keep delivery terminal and reject or safely absorb a repeated shipping event.',
        'Two workers both load a packed order and independently pass the State object’s guard. What is missing?',
        'Each in-memory state validates its own snapshot. Neither serializes the competing database writes or coordinates an external shipment.',
        'Condition the write on the packed status and current version. Run two connections and require one successful transition and one durable shipment request. Deduplicate external delivery separately.',
    ],
    'se:patterns-behavioral:chain-of-responsibility' => [
        'Route a support request to its first eligible handler and make unmatched requests visible.',
        'A broad handler now matches every premium request before the specialist sees it. How do you diagnose the change?',
        'The order of a first-match chain is part of its behavior. A newly inserted general predicate can shadow a narrower one even when both handlers pass their own unit tests.',
        'Record the predicates visited and test overlapping, exclusive and unmatched requests through the assembled chain. Assert the selected owner and zero later invocations after acceptance.',
    ],
    '7-3' => [
        'Return only the requested account’s unpaid invoices and preserve scope in every repository implementation.',
        'An account has two unpaid invoices with the same due date. How should the repository paginate them?',
        'A cursor containing only the date cannot distinguish the two records. Advancing to a later date skips a match, while including the same date again can repeat one.',
        'Order by due date and unique ID. Carry both in the cursor and preserve the account predicate on every page. With page size one, compare the concatenated IDs against a complete ordered query on the same snapshot.',
    ],
];
