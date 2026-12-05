<?php

$focus = require dirname(__DIR__).'/support/focused-practice.php';

return $focus([
    'se:application-security-2025:injection' => [
        4 => ['Validate a requested sort column', 'The search endpoint accepts sort=price or sort=name. A caller submits sort=description. Should the query builder use that column?', 'Reject the unsupported sort or apply the documented default. Build ORDER BY only from the server-owned map of allowed columns.'],
    ],
    'se:application-security-2025:threat-modeling' => [
        4 => ['Verify the queued report belongs to the tenant', 'A report job says tenant A, but its report record belongs to B. What should it do before reading the report body?', 'Reject the mismatched resource ownership before loading the body or writing an export. Record a scoped failure for investigation.'],
    ],
    '0-5' => [5 => ['Detect a lingering reference', 'After doubling $levels = [1, 4, 7], what exact array should remain once the audit loop finishes?', 'Expect [2, 8, 14]. A lingering reference can overwrite the last element during the by-value audit loop.']],
    '0-9' => [5 => ['Check explicit null in a PATCH', 'The stored displayName is Ada. What should a PATCH with {} do, and what should a PATCH with {"displayName":null} do?', 'Omitting displayName keeps Ada. Explicit null clears it. Null coalescing treats both cases alike unless the code checks key presence separately.']],
    '0-10' => [5 => ['Check a backed-enum fallback', 'The provider sends "active" and then "archived". What should the corrected Mode parser display for each input?', 'Display on for active. Use the documented unknown fallback for archived; Mode::tryFrom returns null for the unsupported value.']],
    '1-3' => [5 => ['Assert state after a rejected reservation', 'The Seats object starts with remaining = 3. A request asks for 4 seats. What should the result and remaining count be?', 'Reject the request and leave remaining at 3. The invariant requires that an invalid request has no state effect.']],
    '1-4' => [5 => ['Protect the existing rate', 'The old carrier returns a 500-cent shipping fee. A new injected rate returns 800 cents. What should two calls using those policies prove?', 'Expect 500 with the old policy and 800 with the new one. The shared workflow should use whichever rate it receives.']],
    '4-5' => [5 => ['Protect the v1 cents field', 'The v1 response returns {"price":700}. A new client reads priceCents. What assertion should stay in the v1 contract test?', 'Assert v1 still returns price as integer 700. Adding a new name for other consumers must preserve the v1 field name, value and type.']],
    '11-3' => [5 => ['Find the invalid nested row', 'A restock request contains two items. The second has quantity 0. Which exact field should the JSON validation response flag?', 'Expect an error for items.1.quantity. The first item’s valid quantity and the valid outer list should not hide the second item’s invalid value.']],
]);
