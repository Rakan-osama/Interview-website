<?php

namespace App\Domain\Curriculum;

final class WalletTeaching
{
    public const SOURCES = [
        ['title' => 'MariaDB locking reads', 'url' => 'https://mariadb.com/docs/server/reference/sql-statements/data-manipulation/selecting-data/for-update'],
        ['title' => 'MySQL 8.4 locking reads', 'url' => 'https://dev.mysql.com/doc/refman/8.4/en/innodb-locking-reads.html'],
        ['title' => 'Transactional outbox pattern', 'url' => 'https://learn.microsoft.com/en-us/azure/architecture/databases/guide/transactional-out-box-cosmos'],
    ];

    public static function visuals(): array
    {
        return [
            self::diagram('wallet-race', 'comparison', 'Two withdrawals compete for 1,000 EGP', 850, 490,
                'A balance check outside the reservation transaction allows both requests to see the same 1,000 EGP.',
                'Unsafe: A requests 800 EGP and B requests 700 EGP. Both read 1,000 EGP and pass validation. They withdraw 1,500 EGP in total, overspending by 500 EGP. Safe: A locks the wallet, reserves 800 EGP and commits. B reads 200 EGP after acquiring the lock and is rejected. If B acquires it first, B reserves 700 EGP and A is rejected with 300 EGP available.',
                [
                    ['unsafe', 'Unsafe • 1,000 EGP available', 220, 55, 'input'],
                    ['safe', 'Serialized • 1,000 EGP available', 635, 55, 'input'],
                    ['a', 'A reads 1,000 · requests 800', 115, 170],
                    ['b', 'B reads 1,000 · requests 700', 320, 170],
                    ['lock', 'A locks wallet and reserves 800', 635, 170],
                    ['overdraw', 'Both pass · 500 EGP overspent', 220, 315, 'failure'],
                    ['reject', 'B sees 200 · rejects 700', 635, 315, 'outcome'],
                    ['result', '200 EGP remains available', 635, 435, 'outcome'],
                ], [['unsafe', 'a'], ['unsafe', 'b'], ['a', 'overdraw'], ['b', 'overdraw'], ['safe', 'lock'], ['lock', 'reject'], ['reject', 'result']]),
            self::diagram('wallet-states', 'state-machine', 'Withdrawal state transitions', 780, 595,
                'Keep the hold while provider evidence is uncertain. Verified terminal outcomes settle or release the hold once.',
                'Created leads to Pending after funds are reserved, or Rejected when eligibility fails. A worker moves Pending to Processing. Provider acceptance leads to Completed, a definitive decline leads to Failed, and a lost response leads to Unknown. Reconciliation moves Unknown to Completed or Failed using verified provider evidence. Completed posts the ledger and consumes the hold. Failed releases the hold.',
                [
                    ['created', 'Created', 390, 52, 'input'], ['pending', 'Pending · hold set', 390, 155],
                    ['rejected', 'Rejected', 670, 155, 'failure'], ['processing', 'Processing', 390, 258],
                    ['unknown', 'Unknown · hold retained', 390, 393],
                    ['complete', 'Completed · post ledger', 140, 530, 'outcome'],
                    ['failed', 'Failed · release hold', 640, 530, 'failure'],
                ], [['created', 'pending'], ['created', 'rejected'], ['pending', 'processing'], ['processing', 'unknown', 'Timeout'], ['processing', 'complete', 'Success'], ['processing', 'failed', 'Decline'], ['unknown', 'complete', 'Verified success'], ['unknown', 'failed', 'Verified decline']]),
            self::diagram('wallet-architecture', 'architecture', 'Wallet and payment architecture', 860, 695,
                'The wallet transaction records the reservation and outbox event. Workers handle remote calls and reconciliation.',
                'The web or mobile client calls the REST API and authorization layer. The wallet service checks limits and writes the ledger, holds, operation and outbox in MySQL or MariaDB. A queue worker reads the committed outbox and uses a stable identity with the fake payment provider. Verified callbacks or reconciliation update the operation through the wallet service. Notifications follow a committed outcome.',
                [
                    ['client', 'Web or mobile app', 430, 55, 'input'], ['api', 'REST API + authorization', 430, 160],
                    ['wallet', 'Wallet and payment service', 430, 265], ['limits', 'Risk and limits', 130, 375],
                    ['ledger', 'Ledger + holds', 430, 375], ['outbox', 'Transactional outbox', 730, 375],
                    ['db', 'MySQL / MariaDB', 430, 495], ['workers', 'Queue workers', 730, 495],
                    ['provider', 'Fake payment provider', 730, 625], ['recon', 'Verified reconciliation', 130, 265],
                    ['notify', 'Notifications', 430, 625, 'outcome'],
                ], [['client', 'api'], ['api', 'wallet'], ['wallet', 'limits'], ['wallet', 'ledger'], ['wallet', 'outbox'], ['ledger', 'db'], ['outbox', 'db'], ['outbox', 'workers'], ['workers', 'provider'], ['workers', 'notify'], ['recon', 'wallet']]),
        ];
    }

    public static function reserveSql(): string
    {
        return <<<'SQL'
            -- MySQL/MariaDB, after validating amount and claiming the operation key.
            START TRANSACTION;
            SELECT available_minor FROM wallet_balances WHERE wallet_id = :wallet_id FOR UPDATE;
            -- Derive rows affected from the database driver.
            UPDATE wallet_balances
            SET available_minor = available_minor - :amount_minor
            WHERE wallet_id = :wallet_id AND available_minor >= :amount_minor;
            -- If no row changed, record rejection and commit without a hold.
            -- If one row changed, insert the hold and outbox row in this transaction.
            COMMIT;
            SQL;
    }

    private static function diagram(string $id, string $kind, string $title, int $width, int $height, string $caption, string $alt, array $nodes, array $edges): array
    {
        return [
            'id' => $id, 'kind' => $kind, 'schemaVersion' => 2, 'title' => $title, 'caption' => $caption, 'altText' => $alt,
            'data' => [
                'width' => $width, 'height' => $height,
                'nodes' => array_map(fn ($node) => ['id' => $node[0], 'label' => $node[1], 'x' => $node[2], 'y' => $node[3], 'group' => $node[4] ?? 'process'], $nodes),
                'edges' => array_map(fn ($edge) => ['from' => $edge[0], 'to' => $edge[1]] + (isset($edge[2]) ? ['label' => $edge[2]] : []), $edges),
            ],
        ];
    }
}
