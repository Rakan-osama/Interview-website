<?php

$lab = require __DIR__.'/support/design-lab.php';
$prefix = 'se:patterns-behavioral:';
$patterns = ['Gamma et al., Design Patterns' => 'https://www.informit.com/store/design-patterns-elements-of-reusable-object-oriented-9780201633610'];

return [
    $prefix.'chain-of-responsibility' => $lab(
        'A chain passes a request through ordered handlers. Each may handle it or pass it on. Decide whether handling stops the chain, because visiting every matching handler can overwrite an earlier decision.',
        'Give the first matching support handler responsibility for a request.',
        ['Run a VIP billing request that matches two handlers.', 'Return when the first handler accepts responsibility.', 'Verify fallback and the unmatched outcome.'],
        'Starter picks general billing after VIP already matched. Fixed returns vip.',
        'The chain’s ordering expresses the escalation priority.',
        <<<'PHP'
function routeTicket(array $request, array $handlers): ?string
{
    $selected = null;
    foreach ($handlers as $handler) {
        $answer = $handler($request);
        if ($answer !== null) { $selected = $answer; }
    }
    return $selected;
}
$handlers = [
    fn ($r) => $r['vip'] ? 'vip' : null,
    fn ($r) => $r['category'] === 'billing' ? 'billing' : null,
];
echo routeTicket(['vip' => true, 'category' => 'billing'], $handlers), PHP_EOL;
PHP,
        <<<'PHP'
$selected = null;
    foreach ($handlers as $handler) {
        $answer = $handler($request);
        if ($answer !== null) { $selected = $answer; }
    }
    return $selected;
PHP,
        <<<'PHP'
foreach ($handlers as $handler) {
        $answer = $handler($request);
        if ($answer !== null) { return $answer; }
    }
    return null;
PHP,
        ['Higher priority handler wins' => 'routeTicket(["vip" => true, "category" => "billing"], $handlers) === "vip"', 'Ordinary bill uses fallback handler' => 'routeTicket(["vip" => false, "category" => "billing"], $handlers) === "billing"', 'No match is explicit' => 'routeTicket(["vip" => false, "category" => "other"], $handlers) === null', 'Empty chain is safe' => 'routeTicket([], []) === null'],
        $patterns,
        'Applicants can be routed to a required manual-review handler first, followed by an ordinary verification handler. Both can match one applicant; only one owns the case.',
        [
            ['Which behavior enforces the policy?', 'Stop on the first handling result', 'The priority list determines one owner.', 'Run all matching handlers and choose the last', 'Lower priority could replace review.', 'Only invoke the final fallback', 'It would skip required review.'],
            ['What represents passing responsibility?', 'An explicit not-handled result', 'It distinguishes a skipped handler from a handled response.', 'A success result with a default owner', 'It could stop the chain incorrectly.', 'An automatic retry of the same handler', 'Retry is not forwarding.'],
            ['What changes if all handlers must see the operation?', 'Define an intentionally continuing pipeline instead of this stop-on-handled contract', 'The needed control flow is different.', 'Keep the early return and assume remaining handlers ran', 'They cannot run after return.', 'Select handlers randomly', 'Order and coverage remain unspecified.'],
            ['Which test proves first priority matters?', 'Use one request matching both the first and second handlers', 'Both compete for ownership in this fixture.', 'Use one request that only matches the first', 'First and last can agree.', 'Use an empty handler list', 'That verifies fallback only.'],
        ],
        ['Describe handler order, forwarding, and no-match behavior.', 'Each handler returns an owner or explicit not-handled result. Apply the documented priority, stop on a result, and give a defined no-handler outcome.'],
        ['Give a regression that would fail if a lower-priority handler overrode the first.', 'Supply a request eligible for two visible owners and assert only the required higher-priority decision is recorded.'],
    ),
    $prefix.'command' => $lab(
        'Command packages an action behind an executable interface. The invoker runs the command without needing its business details. A queued command can carry stable inputs so it has the same meaning when invoked later.',
        'Dispatch the command provided by the caller instead of always running preview.',
        ['Queue or invoke two different command objects.', 'Delegate from the invoker to the supplied command.', 'Verify both commands use their own report identity.'],
        'Starter previews both actions. Fixed executes the chosen command.',
        'The invoker should call the command’s public operation.',
        <<<'PHP'
interface ReportCommand { public function execute(): string; }
final readonly class PublishReport implements ReportCommand
{
    public function __construct(private int $id) {}
    public function execute(): string { return 'published:'.$this->id; }
}
final readonly class PreviewReport implements ReportCommand
{
    public function __construct(private int $id) {}
    public function execute(): string { return 'preview:'.$this->id; }
}
function invoke(ReportCommand $command): string
{
    return (new PreviewReport(0))->execute();
}
echo invoke(new PublishReport(17)), PHP_EOL;
PHP,
        '(new PreviewReport(0))->execute()',
        '$command->execute()',
        ['Publish command executed' => 'invoke(new PublishReport(17)) === "published:17"', 'Preview command executed' => 'invoke(new PreviewReport(19)) === "preview:19"', 'Each operation preserves its own target' => 'invoke(new PublishReport(81)) === "published:81"', 'Replay is deterministic in this no-side-effect model' => 'invoke(new PreviewReport(22)) === invoke(new PreviewReport(22)) && invoke(new PreviewReport(22)) === "preview:22"'],
        $patterns,
        'A button creates either an `Archive` or a `Publish` request for a specific record. Both can run later. The worker needs to remain independent of each operation’s receiver details.',
        [
            ['Which object captures the requested action?', 'A command with stable action parameters and an execution interface', 'It can travel independently of the trigger.', 'A general UI event with no target identity', 'It may lack the information needed later.', 'The receiver’s current UI page', 'The action can run without the page.'],
            ['What does the invoker need to know?', 'The command execution contract', 'Business implementation lives behind the command.', 'Every persistence rule of every receiver', 'That defeats separation.', 'Only the most recently clicked route', 'A queued command must represent its own action.'],
            ['What protects a real retry that applies a write?', 'A durable semantic operation identity and guarded receiver effect', 'The Command pattern alone does not make effects safe to repeat.', 'An interface with a common method name only', 'Identical signatures do not promise idempotence.', 'Recreate a new identity on each attempt', 'That can produce duplicate effects.'],
            ['What distinguishes this from choosing a Strategy?', 'The command represents a requested operation with its inputs and lifecycle', 'A strategy generally supplies an interchangeable algorithm for an ongoing task.', 'Commands cannot receive values', 'The request often includes parameters.', 'Strategies always have undo built in', 'Undo depends on application behavior.'],
        ],
        ['Name the invoker, command, and receiver responsibilities.', 'The invoker triggers the interface, a command holds the intended request and calls a receiver, and the receiver owns the actual guarded business behavior.'],
        ['Give a test for selecting the requested command and handling a replay.', 'Invoke two distinct commands and verify their exact results and target identities. For a real write, dispatch the same stable identity twice and inspect one effect.'],
    ),
    $prefix.'interpreter' => $lab(
        'An Interpreter evaluates a small grammar using objects that represent its expressions. Compose terminal expressions into compound rules. Keep accepted syntax and operation limits explicit when users configure rules.',
        'Fix an AND expression whose children were combined as OR.',
        ['Run an order whose value passes but membership fails.', 'Apply conjunction semantics to both evaluated subexpressions.', 'Verify all four Boolean input cases.'],
        'Starter accepts one satisfied condition. Fixed accepts only when both are true.',
        'Use evaluation semantics that match the expression’s named grammar rule.',
        <<<'PHP'
interface Expression { public function test(array $record): bool; }
final readonly class Flag implements Expression
{
    public function __construct(private string $key) {}
    public function test(array $record): bool { return $record[$this->key] === true; }
}
final readonly class Both implements Expression
{
    public function __construct(private Expression $left, private Expression $right) {}
    public function test(array $record): bool
    {
        return $this->left->test($record) || $this->right->test($record);
    }
}
$rule = new Both(new Flag('qualified'), new Flag('member'));
echo json_encode($rule->test(['qualified' => true, 'member' => false])), PHP_EOL;
PHP,
        '$this->left->test($record) || $this->right->test($record)',
        '$this->left->test($record) && $this->right->test($record)',
        ['Both true accepted' => '$rule->test(["qualified" => true, "member" => true])', 'Left alone rejected' => '!$rule->test(["qualified" => true, "member" => false])', 'Right alone rejected' => '!$rule->test(["qualified" => false, "member" => true])', 'Both false rejected' => '!$rule->test(["qualified" => false, "member" => false])'],
        $patterns,
        'A saved eligibility filter supports `Flag(name)` and `All(expr, expr)`. All conditions of `All` must pass. Filters are built from a documented bounded schema.',
        [
            ['What does a terminal node do?', 'Evaluate one defined predicate against the supplied context', 'It need not combine child expressions.', 'Parse and execute arbitrary text as a program', 'The grammar is restricted to supported operations.', 'Coordinate request routing to other services', 'That is unrelated to the grammar.'],
            ['How should an `All` node evaluate?', 'Evaluate its children under the same context and require both results', 'Its semantics are conjunction.', 'Require either result', 'That implements OR.', 'Return the first configured child regardless of evaluation', 'The rule needs its result.'],
            ['What limits complex inputs?', 'Validate supported node kinds, values and depth or total expression size', 'The application owns safe accepted syntax and cost.', 'Allow arbitrary expression text if wrapped in JSON', 'Serialization does not bound semantics.', 'Skip validation of nested nodes', 'They also consume resources and define behavior.'],
            ['Which test distinguishes conjunction from disjunction?', 'Only one child evaluates true', 'The variants disagree precisely in mixed cases.', 'Both children return true', 'Both variants accept.', 'Both children return false', 'Both variants reject.'],
        ],
        ['Describe what owns grammar parsing and evaluation semantics.', 'Use a supported parser or explicit JSON schema to build permitted expression nodes. Each node implements the rule it represents and receives the same evaluated context.'],
        ['Give tests for nested behavior and input safety.', 'Evaluate a small nested tree against multiple truth assignments and reject an unsupported or over-depth rule before evaluation.'],
    ),
    $prefix.'iterator' => $lab(
        'An Iterator exposes traversal without exposing collection storage. A reusable iterable usually creates a fresh traversal state for each iteration. A stored advancing cursor can make a second caller inherit the first caller’s position.',
        'Make two traversals of a report collection independent.',
        ['Obtain one iterator and advance it once.', 'Ask the collection for a fresh iterator each time.', 'Verify a new cursor starts at the first row and full repeated traversals match.'],
        'Starter returns the same advanced cursor. Fixed creates independent cursors over the same underlying values.',
        'Change collection construction and lookup together so there is no stored global cursor.',
        <<<'PHP'
final class ReportRows implements IteratorAggregate
{
    private ArrayIterator $cursor;
    public function __construct(private array $rows) { $this->cursor = new ArrayIterator($rows); }
    public function getIterator(): Traversable { return $this->cursor; }
}
$reports = new ReportRows(['A', 'B', 'C']);
$first = $reports->getIterator();
$first->next();
$second = $reports->getIterator();
echo json_encode([$first->current(), $second->current()]), PHP_EOL;
PHP,
        <<<'PHP'
private ArrayIterator $cursor;
    public function __construct(private array $rows) { $this->cursor = new ArrayIterator($rows); }
    public function getIterator(): Traversable { return $this->cursor; }
PHP,
        <<<'PHP'
public function __construct(private array $rows) {}
    public function getIterator(): Traversable { return new ArrayIterator($this->rows); }
PHP,
        ['Original cursor progresses' => '$first->current() === "B"', 'Independent cursor begins at A' => '$second->current() === "A"', 'Fresh cursor identity per call' => '$first !== $second', 'Repeated full traversal preserves contents' => 'iterator_to_array($reports) === ["A", "B", "C"] && iterator_to_array($reports) === ["A", "B", "C"]'],
        $patterns + ['PHP IteratorAggregate' => 'https://www.php.net/manual/en/class.iteratoraggregate.php'],
        'A collection needs two consumers to traverse its same record set simultaneously without exposing how rows are stored. One consumer may pause in the middle.',
        [
            ['How should the collection support both consumers?', 'Each traversal receives independent iterator state', 'Each consumer controls its own current position.', 'Store a single global cursor and advance it on either read', 'Their positions interfere.', 'Expose the private backing array and require manual copying', 'This defeats the intended traversal abstraction.'],
            ['What should the interface promise about order?', 'Document any stable order useful to its consumers', 'The representation can vary while the traversal contract stays defined.', 'Every iterator automatically sorts values', 'An iterator traverses in its own defined order.', 'All collections necessarily iterate in random order', 'Order depends on the implementation and contract.'],
            ['What should a one-shot source communicate?', 'Traversal limitations and whether it can be repeated', 'Not every stream can provide independent fresh traversals.', 'Assume every streaming source supports random access', 'It may only move forward.', 'Cache all data implicitly without a memory policy', 'That can violate bounded memory goals.'],
            ['Which test exposes a shared iterator?', 'Advance the first cursor and inspect a second cursor before it advances', 'The second cursor must start at its own position.', 'Only iterate over the collection after manually rewinding the shared cursor', 'That can hide interference.', 'Only test a single-element list fully', 'It does not show independent positions well.'],
        ],
        ['Explain the boundary between the collection and iterator.', 'The collection owns storage and creates traversal objects. Each iterator owns progression state and exposes the documented sequence without revealing storage internals.'],
        ['Give a test involving nested iteration or simultaneous consumers.', 'Start two traversals on the same collection and alternate their steps. Verify each tracks its own position and eventually reads the complete intended order.'],
    ),
    $prefix.'mediator' => $lab(
        'A Mediator coordinates related components so they do not call one another directly. It receives a component event and applies a workflow rule. Keep independent component behavior outside the coordinator.',
        'Derive the form’s submit state from selected products and accepted terms together.',
        ['Set terms true while no product is selected.', 'Require both controls before allowing submission.', 'Change each input independently and verify the same mediator updates the decision.'],
        'Starter allows submission after either event. Fixed requires both positive states.',
        'Each control reports its own state. The combined rule is the mediator’s job.',
        <<<'PHP'
final class CheckoutMediator
{
    private bool $selected = false;
    private bool $accepted = false;
    public function productChanged(bool $selected): void { $this->selected = $selected; }
    public function termsChanged(bool $accepted): void { $this->accepted = $accepted; }
    public function canSubmit(): bool { return $this->selected || $this->accepted; }
}
$form = new CheckoutMediator();
$initial = $form->canSubmit();
$form->termsChanged(true);
$termsOnly = $form->canSubmit();
$form->productChanged(true);
$both = $form->canSubmit();
$form->termsChanged(false);
$productOnly = $form->canSubmit();
echo json_encode([$initial, $termsOnly, $both, $productOnly]), PHP_EOL;
PHP,
        '$this->selected || $this->accepted',
        '$this->selected && $this->accepted',
        ['Initial empty form cannot submit' => '!$initial', 'Terms alone cannot submit' => '!$termsOnly', 'Both controls allow submit' => '$both', 'Removing terms disables submit' => '!$productOnly'],
        $patterns,
        'A profile dialog has a country field and a region picker. The available regions depend on country. The submit control also depends on region and validation status.',
        [
            ['Where should cross-control decisions live?', 'A focused mediator coordinating control events and related view rules', 'Controls can remain reusable and independent.', 'Each control calls all other controls directly', 'It introduces cross-component coupling.', 'The region picker silently replaces business validation', 'View coordination does not own authoritative validation.'],
            ['What should the country control report?', 'A country-changed event or state through the agreed interface', 'It need not know each downstream widget.', 'The private implementation types of all controls', 'This couples components unnecessarily.', 'An unrestricted command changing directly every screen control', 'The mediator should own coordination.'],
            ['What is a common maintenance risk?', 'A mediator becomes a large owner of unrelated workflows', 'Coordinators still need clear responsibility boundaries.', 'Independent components can no longer be unit-tested', 'They can retain narrow testable interfaces.', 'Runtime callbacks must never carry values', 'Events often include meaningful state.'],
            ['Which test detects stale region after a country change?', 'Select country and region, change country, then assert the old region and submit state are correctly reset', 'The dependency and response are exercised together.', 'Only test the picker with its initial values', 'The cross-control event does not occur.', 'Inspect field order in a screenshot', 'Visual layout does not show coordination logic.'],
        ],
        ['Describe the mediator and what remains inside each widget.', 'Widgets expose their own state and events. The mediator handles country-to-region coordination and the composed UI decision. The server independently enforces the business contract.'],
        ['Give an event sequence that reveals unexpected state sharing.', 'Move from a valid completed form to a country with a different region set. Verify only dependent fields reset, and the submit state follows current rather than previous selections.'],
    ),
];
