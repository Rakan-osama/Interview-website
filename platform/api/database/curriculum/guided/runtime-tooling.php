<?php

$lab = require __DIR__.'/support/design-lab.php';
$review = require __DIR__.'/support/artifact-exercise.php';

return [
    '10-0' => $review(
        'Composer constraints describe allowed versions. The lockfile records the versions that were actually resolved. Repeatable deployment needs the tested resolution.',
        'Choose a build command that reproduces the dependency graph tested in CI.',
        "composer.json: example/library ^2.0\ncomposer.lock: example/library 2.4.1\nRegistry now offers 2.5.0\nCI passed with 2.4.1\nDeploy script runs composer update.",
        ['A compatible release can still change runtime behavior.', 'Update is the intentional dependency-resolution step. Review and test that changed lockfile before release.', 'Deploy from the committed lockfile with install. Verify that build stages use the same lockfile and that runtime dependencies are included.'],
        'The release installs 2.4.1 from the tested lockfile.', 'Separate dependency selection from installing an already selected graph.',
        'Commit the application lockfile and use composer install in the release build. Resolve updates in a reviewed change that includes the new dependency graph and its test results.',
        ['Build from a clean checkout with the tested lockfile.', 'Compare the installed versions with the recorded resolution.', 'Confirm the build does not modify composer.lock and passes its runtime smoke test.'],
        ['Composer installation and the lockfile' => 'https://getcomposer.org/doc/01-basic-usage.md#installing-dependencies'],
        'An application permits ^3.0, tests passed with 3.2.1 recorded in its lockfile, and 3.3.0 is now available.',
        [
            ['Which artifact identifies what CI actually tested?', 'The committed composer.lock', 'It records the resolved package graph.', 'composer.json alone', 'The range can allow several resolutions.', 'The newest registry release', 'It may not have been installed in CI.'],
            ['Which operation should a normal release use?', 'composer install with the tested lockfile', 'The build should install the selected dependency graph.', 'composer update on each instance', 'Workers might resolve a graph that was not tested.', 'Delete the lockfile before installing', 'That removes the reproducibility input.'],
            ['Where should a move to 3.3.0 happen?', 'In an explicit update reviewed and verified in CI', 'The new graph and behavior can be checked before deployment.', 'Halfway through a production rollout', 'Instances could disagree on deployed dependencies.', 'In a manually edited vendor file', 'That bypasses the reproducible build.'],
            ['Which version should a clean install use given this lockfile?', '3.2.1', 'It is the selected compatible version.', 'Always 3.3.0', 'Install honors a valid lockfile.', 'Both versions for the same package', 'The recorded graph selects one version of this package.'],
        ],
        ['Sketch the update-to-release handoff.', 'Resolve deliberately in development, review the lockfile and package changes, run tests and dependency checks, then build releases using the approved lockfile.'],
        ['Give a test of deployment reproducibility.', 'Build twice from the same clean commit with the same platform requirements. Compare installed versions and assert the lockfile did not change.'],
        label: 'Inspect the release inputs',
    ),
    '10-1' => $review(
        'PSR-4 maps a namespace prefix to a base directory. The namespace suffix and class name determine the remaining path, including case.',
        'Use the mapping to predict the deployed path and fix the mismatched class filename.',
        "Mapping: App\\Billing\\ → src/Billing/\nClass: App\\Billing\\Reports\\MonthlyReport\nActual file: src/Billing/Reports/monthlyReport.php\nWorks on a case-insensitive dev machine; class not found on Linux.",
        ['Strip the mapped prefix and keep Reports and MonthlyReport.', 'Use each remaining namespace segment as a directory, then the exact class name plus .php.', 'Correct the filename and rebuild or regenerate Composer’s autoloader where required. Verify the change in a case-sensitive build.'],
        'Composer can locate src/Billing/Reports/MonthlyReport.php on Linux.', 'Compute the expected path starting at the mapped directory.',
        'Rename the tracked file to MonthlyReport.php, retain the declared namespace and class, verify the rename is present in the checkout, and rebuild the autoload metadata as part of the normal build.',
        ['Check class, namespace suffix, and filename case against the mapping.', 'Run a case-sensitive clean build and assert the class is autoloadable.', 'Verify the release artifact contains the expected path.'],
        ['PHP-FIG PSR-4 autoloader specification' => 'https://www.php-fig.org/psr/psr-4/', 'Composer autoloading' => 'https://getcomposer.org/doc/01-basic-usage.md#autoloading'],
        "Mapping: Domain\\ → src/\nRequested: Domain\\Sales\\OrderSummary\nDeployed: src/sales/OrderSummary.php",
        [
            ['What path follows the mapping?', 'src/Sales/OrderSummary.php', 'The namespace suffix becomes Sales and the class gives the filename.', 'src/Domain/Sales/OrderSummary.php', 'Domain is the prefix already represented by src.', 'src/Sales.php', 'The class still needs its own file.'],
            ['What explains a dev-only pass?', 'The development filesystem may ignore case while the deployment filesystem distinguishes it', 'PSR-4 names and path segments need exact case.', 'Linux cannot load namespaces', 'PHP supports namespaces on Linux.', 'File case is determined only by the editor', 'The deployed filesystem decides what path exists.'],
            ['What should you verify before regenerating the autoloader?', 'The tracked source path and declared class really conform', 'A regenerated map cannot create a missing or wrongly named file.', 'Only the current branch name', 'It does not prove which path is deployed.', 'Only that vendor/autoload.php exists', 'That file alone does not confirm the class location.'],
            ['With a case-sensitive filesystem and only the shown path, what happens?', 'The request cannot resolve the expected path through that PSR-4 mapping', 'The expected Sales directory is absent with that case.', 'Composer silently corrects the directory spelling', 'No such correction is part of the mapping.', 'The namespace prefix changes to sales', 'The directory name does not redefine the class.'],
        ],
        ['Explain a safe release fix and why an autoload refresh alone is insufficient.', 'Fix the tracked path to match the mapping and declared namespace, then rebuild the autoload metadata and deploy the corrected source. A refresh cannot repair a mismatched source path.'],
        ['Which verification catches the Windows-to-Linux discrepancy?', 'Use a clean case-sensitive checkout. Regenerate autoload metadata as in production and assert class_exists and construction for the target class.'],
        label: 'Resolve the namespace to a path',
    ),
    '10-2' => $lab(
        'Two traits can supply the same method. Choose explicitly which implementation keeps the public name and alias the other only if callers need it.',
        'Give workflow control the stable label while exposing a separate debugLabel method.',
        ['Both traits supply label.', 'The starter chooses the debug version for label and aliases the workflow version.', 'Use insteadof to select the workflow implementation and as to expose the debug method under a second name.'],
        'Starter prints debug, workflow. Fixed prints workflow, debug.', 'Read the trait named on the left of insteadof.',
        <<<'PHP'
trait WorkflowLabel { public function label(): string { return 'workflow'; } }
trait DebugLabel { public function label(): string { return 'debug'; } }
final class Job
{
    use WorkflowLabel, DebugLabel {
        DebugLabel::label insteadof WorkflowLabel;
        WorkflowLabel::label as debugLabel;
    }
}
$job = new Job();
echo $job->label(), ', ', $job->debugLabel(), PHP_EOL;
PHP,
        "        DebugLabel::label insteadof WorkflowLabel;\n        WorkflowLabel::label as debugLabel;",
        "        WorkflowLabel::label insteadof DebugLabel;\n        DebugLabel::label as debugLabel;",
        ['Workflow method gets public label' => '$job->label() === "workflow"', 'Debug method has separate name' => '$job->debugLabel() === "debug"', 'Alias does not replace original call' => '$job->label() !== $job->debugLabel()', 'Behavior is consistent for new objects' => '(new Job())->label() === "workflow"'],
        ['PHP traits and conflict resolution' => 'https://www.php.net/manual/en/language.oop5.traits.php#language.oop5.traits.conflict'],
        "use JsonExport, CsvExport {\n    JsonExport::encode insteadof CsvExport;\n    CsvExport::encode as encodeCsv;\n}",
        [
            ['Which implementation is selected for encode?', 'JsonExport', 'It is named before insteadof.', 'CsvExport', 'Its method is made available through encodeCsv.', 'Both in sequence', 'A call selects one method implementation.'],
            ['Does the alias alone settle an unresolved conflict at encode?', 'No, an alias adds a name while insteadof chooses the original', 'Both traits would still offer the original name.', 'Yes, as deletes the original method', 'The alias adds an entry rather than removing the original.', 'Yes, method order becomes alphabetical', 'Conflict selection is explicit.'],
            ['What besides method names is important to review before using a trait?', 'Required state, methods and lifecycle assumptions', 'The class must satisfy the trait’s dependencies.', 'Only the filename extension', 'That says nothing about behavior.', 'The number of namespaces in unrelated packages', 'That is unrelated to composition.'],
            ['Which method does an export call using encodeCsv reach?', 'CsvExport’s encode', 'That is the implementation at the aliased name.', 'JsonExport’s encode', 'It occupies the original name.', 'Neither method', 'The snippet declares a callable alias.'],
        ],
        ['Resolve a collision while keeping the faster JSON implementation as the default and CSV available explicitly.', 'Select JsonExport::encode insteadof CsvExport and alias CsvExport::encode as encodeCsv. Make visibility explicit if the alternate call should be private.'],
        ['What assertions prove both names route correctly?', 'Use fixture data with different JSON and CSV outputs. Assert the exact encoding for each public method and ensure unrelated call sites still use the default.'],
    ),
    '10-3' => $lab(
        'Inside an inherited method, self refers to the class that defines it. Late static binding can instead refer to the class on which the method was called.',
        'Make the inherited factory create the requested subclass, preserving its name and value.',
        ['The call is SpecialTicket::open.', 'The method is declared in Ticket and constructs new self, so it returns a base object.', 'Use new static when construction should honor the calling class. A subclass must still accept the constructor arguments the factory supplies.'],
        'Starter prints Ticket. Fixed prints SpecialTicket.', 'Find the keyword that selects the class to construct.',
        <<<'PHP'
class Ticket
{
    public function __construct(public string $label) {}
    public static function open(string $label): self
    {
        return new self($label);
    }
}
final class SpecialTicket extends Ticket {}
$ticket = SpecialTicket::open('paper');
echo get_class($ticket), PHP_EOL;
PHP,
        'return new self($label);', 'return new static($label);',
        ['Subclass factory returns subclass' => '$ticket instanceof SpecialTicket', 'Label copied' => '$ticket->label === "paper"', 'Base factory remains usable' => 'get_class(Ticket::open("plain")) === Ticket::class', 'Two calls construct independent instances' => 'SpecialTicket::open("paper") !== $ticket'],
        ['PHP late static bindings' => 'https://www.php.net/manual/en/language.oop5.late-static-bindings.php'],
        'BaseReport defines public static function make(string $name): self { return new self($name); }. MonthlyReport inherits make.',
        [
            ['Which class does self refer to in make?', 'BaseReport', 'The method belongs to that defining class.', 'MonthlyReport in every call', 'The runtime called class requires late binding.', 'The first class compiled by PHP', 'Only the method declaration context matters.'],
            ['Which constructor expression honors MonthlyReport::make?', 'new static($name)', 'static resolves through the called class.', 'new self($name)', 'That constructs BaseReport.', 'new parent($name) in BaseReport', 'That would refer to a parent of the defining class.'],
            ['What compatibility obligation does the inherited factory introduce?', 'The called class must accept the construction arguments supplied by the factory', 'A child requiring new arguments can break the inherited call.', 'Every child must have the same name as the parent', 'Class names must be distinct.', 'The call must be passed by reference', 'Argument passing mode does not change constructor compatibility.'],
            ['What does the original MonthlyReport::make call return?', 'A BaseReport instance', 'new self constructs the class declaring make.', 'A MonthlyReport instance', 'That would require new static or another factory.', 'The class name as text', 'The expression returns an object.'],
        ],
        ['Choose a factory return contract and explain when to keep self.', 'Use new static and a compatible factory return type when subclasses should inherit construction and produce their own instances. Keep new self when the factory intentionally returns the base type.'],
        ['What two tests protect base and subclass behavior?', 'Call the method on both classes, assert the exact runtime types promised by the factory, and compare the initialized values.'],
    ),
    '10-4' => $review(
        'OPcache stores compiled PHP instructions. A queue worker can separately hold an already-booted application in memory. Diagnose each runtime when two processes report different build versions.',
        'Determine which process is still using the previous release.',
        "Release manifest: r42\nFresh HTTP request reports: r42\nQueue job reports: r41\nQueue worker start time: before rollout\nDatabase query results themselves are current.",
        ['The request path already loaded the new code.', 'The worker predates the deployment and can keep old classes in memory across jobs.', 'Use the documented graceful worker restart, then confirm each runtime reports the new release. If requests stay stale too, inspect the PHP runtime’s cache and deployment configuration separately.'],
        'A new job reports r42 after old workers finish and restart.',
        'Compare process age and build fingerprints before changing caches.',
        'Restart queue workers gracefully as part of the rollout. Verify the release fingerprint on both request and job paths. Apply any OPcache invalidation according to the PHP process manager and configured timestamp checks.',
        ['Send a job and log its release fingerprint after deployment.', 'Verify old workers exit after their current jobs and new jobs use the new code.', 'Track queue age and failed jobs throughout the restart.'],
        ['PHP OPcache configuration' => 'https://www.php.net/manual/en/opcache.configuration.php', 'Laravel queue deployment' => 'https://laravel.com/docs/12.x/queues#queue-workers-and-deployment'],
        'A deployment changes a formatter. HTTP health reports new code; a long-running invoice worker still outputs the prior format.',
        [
            ['Which evidence points to the affected runtime?', 'The worker reports older behavior while HTTP reports the new release', 'The two process lifecycles can differ.', 'All database rows are stale', 'The symptom is code behavior, not necessarily data.', 'The public health URL exists', 'A successful HTTP route does not inspect the queue worker.'],
            ['What does OPcache primarily retain?', 'Compiled PHP bytecode', 'It optimizes code loading and not arbitrary query results.', 'The result of every application SQL query', 'A data cache would be a separate concern.', 'The queue’s durable job acknowledgements', 'Those belong to queue state.'],
            ['How should work in progress be handled during a restart?', 'Use the runtime’s documented graceful restart behavior', 'Workers can finish or safely retry work under the queue contract.', 'Clear the queued jobs first', 'That risks losing work.', 'Keep old and new workers indefinitely without compatibility checks', 'Mixed behavior can be unsafe during a rollout.'],
            ['A newly booted worker reports the current fingerprint. What remains to verify?', 'A representative job emits the expected new behavior', 'The fingerprint is useful but should be backed by a functional check.', 'That OPcache cached the job’s SQL rows', 'That is not what OPcache does.', 'That every request is still handled by the previous build', 'The expected behavior uses the new build.'],
        ],
        ['Build a deployment checklist for both web and queue execution.', 'Deploy one immutable release, apply documented runtime refresh and worker restart steps, and verify release identity and representative behavior on both paths. Monitor error rates and queue age.'],
        ['Describe a smoke test that distinguishes stale code from stale data.', 'Run a fixed-data case whose formatter differs between releases. Compare the recorded fingerprint and exact output for HTTP and an asynchronous job.'],
        label: 'Compare the runtime release fingerprints',
    ),
    '10-5' => $lab(
        'A test can miss a branch it never exercises. Static analysis reads code and types so it can report a return mismatch even when CI tests only the normal branch.',
        'Make the missing-record branch agree with a nullable integer return contract.',
        ['Existing records return an integer ID.', 'The missing case returns a string through an ?int declaration and triggers TypeError in strict mode.', 'Return null for absence. Keep a direct regression for the missing branch and let analysis check this pattern across unexecuted paths.'],
        'The starter prints TypeError for a missing record. The fixed lookup prints null.',
        'Use the value the declared nullable contract already permits.',
        <<<'PHP'
function lookupId(array $map, string $name): ?int
{
    return $map[$name] ?? 'missing';
}
function observe(array $map, string $name): int|string|null
{
    try { return lookupId($map, $name); }
    catch (TypeError) { return 'TypeError'; }
}
$map = ['note' => 4, 'zero' => 0];
echo json_encode(observe($map, 'unknown'), JSON_THROW_ON_ERROR), PHP_EOL;
PHP,
        "?? 'missing';", '?? null;',
        ['Missing record returns null' => 'observe($map, "unknown") === null', 'Existing ID retained' => 'observe($map, "note") === 4', 'Zero remains a value' => 'observe($map, "zero") === 0', 'Empty catalogue works' => 'observe([], "note") === null'],
        ['PHPStan baseline workflow' => 'https://phpstan.org/user-guide/baseline', 'PHP type declarations' => 'https://www.php.net/manual/en/language.types.declarations.php'],
        'A new function declares ?string but returns false when a certain feature flag is disabled. The existing tests only run with the flag enabled.',
        [
            ['What useful issue can the analyzer report?', 'An incompatible return in the disabled branch', 'It can compare declared and inferred return types without running that branch.', 'The exact production request volume', 'Static analysis does not measure workload.', 'Proof the flag is always enabled', 'The scenario gives no such guarantee.'],
            ['How should a baseline be used during adoption?', 'Record existing findings while blocking new ones and reducing the old list', 'The baseline supports gradual progress without ignoring all future findings.', 'Regenerate it to hide each new problem', 'That removes the new-code quality gate.', 'Treat every baselined line as verified correct', 'Suppression does not provide correctness evidence.'],
            ['Why add a runtime test after fixing the static finding?', 'To prove the intended disabled-feature behavior, including its meaning to callers', 'A type-compatible result could still be semantically wrong.', 'Because analysis changes application output', 'Analysis reports issues without executing the feature.', 'Only to make the file longer', 'The test should exercise a meaningful boundary.'],
            ['If the disabled branch returns null, does it fit ?string?', 'Yes', 'Nullable string admits string or null.', 'No, it admits only true or false', 'Booleans do not define this declaration.', 'Only if all callers use loose equality', 'The declaration is independent of caller comparisons.'],
        ],
        ['Propose a static-analysis adoption policy for a repository with old warnings.', 'Run the chosen analyzer in CI at an agreed level. Review a baseline of existing findings, block newly introduced ones, and reduce suppressions as code is improved. Keep behavioral tests for the actual requirements.'],
        ['Which checks prove both the type fix and the intended behavior?', 'Run analysis with the affected path in scope. Run fixtures with the feature enabled and disabled and assert the exact string or null expected by the contract.'],
    ),
];
