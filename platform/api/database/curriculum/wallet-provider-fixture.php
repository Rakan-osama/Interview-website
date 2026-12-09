<?php

declare(strict_types=1);

final class FakePayoutProvider
{
    private array $payouts = [];

    public function submit(string $key, int $amountMinor, string $mode): string
    {
        $prior = $this->payouts[$key] ?? null;
        if ($prior) {
            if ($prior['amount'] !== $amountMinor) {
                throw new LogicException('The key already belongs to a different amount.');
            }

            return $prior['status'];
        }
        if ($mode === 'temporary_failure') {
            throw new RuntimeException('Simulated failure before the provider accepted the request.');
        }

        $status = match ($mode) {
            'success', 'lost_response' => 'paid',
            'decline' => 'declined',
            default => throw new InvalidArgumentException('Choose a supported provider mode.'),
        };
        $this->payouts[$key] = ['amount' => $amountMinor, 'status' => $status];
        if ($mode === 'lost_response') {
            throw new RuntimeException('Simulated response loss after provider acceptance.');
        }

        return $status;
    }

    public function lookup(string $key): ?string
    {
        return $this->payouts[$key]['status'] ?? null;
    }
}

$provider = new FakePayoutProvider;
foreach (['success', 'decline', 'temporary_failure', 'lost_response'] as $index => $mode) {
    $operation = 'withdrawal-'.($index + 1);
    try {
        $first = $provider->submit($operation, 80000, $mode);
    } catch (RuntimeException) {
        $first = 'unknown to caller';
    }

    $evidence = $provider->lookup($operation);
    $retry = $provider->submit($operation, 80000, 'success');
    printf("%s: response=%s, lookup=%s, same-key retry=%s\n", $mode, $first, $evidence ?? 'no record', $retry);
}
