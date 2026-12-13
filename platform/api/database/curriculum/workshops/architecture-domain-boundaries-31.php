<?php

return [
    'php-oop:object-relationships' => [
        'title' => 'Association, aggregation and composition', 'sources' => ['lab-phpobjects', 'php-oop-manual'],
        'definition' => 'Association describes a relationship. Aggregation groups independently meaningful parts, whereas composition expresses a stronger ownership and lifecycle rule. PHP object references alone enforce none of these domain decisions.',
        'context' => 'Invoices must survive customer closure. Draft order lines have no independent use outside their order. A team proposes cascading every deletion through the customer graph.',
        'artifact' => 'FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE',
        'mistake' => 'Lifetime coupling should follow a business invariant. Cascading through a convenient navigation property can destroy historical records.',
        'experiment' => 'Remove a member from team A while the same member still belongs to team B. Verify both the membership rows and the user record.',
        'terms' => ['Association' => 'A connection between objects.', 'Aggregation' => 'A whole grouping independent parts.', 'Composition' => 'Exclusive ownership under a lifecycle rule.', 'Invariant' => 'A condition every allowed transition must preserve.'],
        'questions' => [
            ['Can two PHP variables point to the same object without an ampersand?', 'Yes. Assignment copies the object identifier and both variables reach the same instance.', 'Mutating a property is visible through both variables. Reassigning one variable leaves the other referring to the original instance.'],
            ['Where does composition fit the order example?', 'A draft order can own its line items and enforce that each belongs to just one order.', 'Create or remove lines through the order when totals must remain consistent. A shared catalog product remains independent.'],
            ['Why is the proposed invoice foreign key unsafe?', 'Deleting the customer would also delete its invoices.', 'A historical invoice has its own retention and accounting requirements. An association to a customer does not imply disposable evidence.'],
            ['How could the schema preserve invoices after account closure?', 'Restrict customer deletion or detach an optional link while retaining the required invoice snapshot.', 'Choose permitted retained fields explicitly. Test that closing an account leaves amounts and eligible historical records intact.'],
            ['Which records should team removal delete?', 'Delete the membership for team A only. Keep the user and team B membership.', 'The group shares an independent member. Test a second team and a member with no remaining groups.'],
            ['Does cloning the order establish ownership of all nested objects?', 'No. A default PHP clone copies object-valued properties shallowly.', 'Explicitly copy mutable line objects when isolation is required. Keep a shared immutable product reference and test that editing the clone leaves original quantities unchanged.'],
        ],
    ],
    'enterprise-patterns:specification' => [
        'title' => 'Specification pattern and query equivalence', 'sources' => ['lab-specification', 'php-oop-manual'],
        'definition' => 'A Specification names a business predicate that can be evaluated or combined with other predicates. A database translation must preserve the semantics of the domain rule across nulls, ordering and time.',
        'context' => 'A promotion requires an active member with an expiry strictly after a fixed instant. Missing expiry means ineligible. The PHP implementation also requires the current tenant.',
        'artifact' => 'WHERE active = 1 AND (expires_at > :now OR expires_at IS NULL)',
        'mistake' => 'Two implementations with the same class name can disagree when a translation changes null handling or loses a tenant boundary.',
        'experiment' => 'Evaluate active, expired, null-expiry and foreign-tenant rows with both the in-memory predicate and the SQL filter at the same instant.',
        'terms' => ['Specification' => 'A named eligibility predicate.', 'Conjunction' => 'A rule requiring both predicates.', 'Disjunction' => 'A rule accepting either predicate.', 'Equivalence' => 'The same accepted identities for the same input.'],
        'questions' => [
            ['When does a specification earn a separate class?', 'When eligibility has a stable business name and several callers need to compose or test it independently.', 'A single local comparison usually reads better inline. Extract when duplication or variation has a measurable cost.'],
            ['What should a PHP eligibility predicate receive?', 'Pass the member, authorized tenant and a fixed evaluation instant.', 'A hidden call to the clock makes boundary tests unreliable. Compare typed instants and explicitly reject a missing expiry.'],
            ['Which rows does the SQL version incorrectly accept?', 'It accepts active members with missing expiry and qualifying members from other tenants.', 'The disjunction grants an exception for null and the predicate omits tenant scope altogether.'],
            ['How do you express the intended database predicate?', 'Use WHERE tenant_id = :tenant AND active = 1 AND expires_at > :now with bound values.', 'An unknown comparison on null does not pass WHERE. Keep the mandatory tenant constraint outside optional rule groups.'],
            ['How would you catch drift between PHP and SQL?', 'Use a shared fixture and compare sorted accepted IDs from both implementations.', 'Include the exact expiry instant, one tick either side, null and an otherwise eligible foreign tenant. Use consistent timestamp precision.'],
            ['What happens when a rule cannot be translated efficiently?', 'Expose a supported query subset or use a bounded candidate query followed by explicit evaluation.', 'Avoid fetching an entire table for application filtering. Account for pagination correctness when a post-filter discards candidates.'],
        ],
    ],
];
