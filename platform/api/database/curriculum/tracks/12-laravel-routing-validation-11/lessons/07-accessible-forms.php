<?php

$entry = require dirname(__DIR__, 3).'/guided/support/canonical-entry.php';

return $entry('11-6', 'accessible-forms-and-validation-feedback', 'Accessible forms and validation feedback', 6, [
    'keywords' => ['accessible forms', 'validation feedback'],
    'language' => 'php',
    'why' => 'A saved validation error is only useful if the user can locate the field and understand what the application requires.',
    'mechanism' => 'Native labels associate text with controls. The rendered invalid state can add a description referencing an inline error without replacing the field name.',
    'pitfall' => 'Relying on placeholders or color for both field names and validation failures leaves users without persistent, actionable information.',
    'production' => 'Keep submitted values when appropriate and re-render the active error messages after server validation. Ensure the focus order stays usable when feedback appears.',
    'tradeoff' => 'An inline message helps at the field. For a long form, an error summary with links to the invalid controls can help users discover failures without searching the whole page.',
    'interview' => 'How would you design accessible forms and validation feedback when an email field is rejected by the server?',
    'answer' => 'Give the field a persistent visible label whose for attribute matches the input identifier. Keep actionable error text next to the control and use aria-describedby to associate it when the field is invalid. Set the invalid state while the error applies and clear it when the error is resolved. Keep the form navigable by keyboard, and use both structural checks and a manual accessibility check. Never rely solely on color or placeholder text.',
    'terms' => ['label' => 'Persistent field name associated with a control.', 'input identifier' => 'Unique target that ties an explicit label to one control.', 'error description' => 'Actionable text associated with the invalid field.', 'keyboard focus' => 'The current control that receives keyboard input.'],
    'checks' => [
        ['Why should the visible label remain after the email field is filled?', 'The user still needs to identify the purpose of the field.'],
        ['How does the email error differ from the control name?', 'The label names the control, while the error describes what needs correction.'],
        ['What route through a submitted contact form should a keyboard check cover?', 'Move between the invalid field and the submit action while checking visible focus and meaningful order.'],
        ['When should the rendered contact email stop referencing its previous error?', 'Clear the old association when successful revalidation clears that error.'],
    ],
    'sourceKeys' => ['w3c-form-labels', 'w3c-form-notifications'],
]);
