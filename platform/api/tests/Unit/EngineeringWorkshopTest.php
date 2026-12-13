<?php

namespace Tests\Unit;

use PDO;
use PHPUnit\Framework\TestCase;

final class EngineeringWorkshopTest extends TestCase
{
    public function test_review_queries_handle_peers_in_both_insertion_orders(): void
    {
        $lab = (require __DIR__.'/../../config/engineering_labs.php')['review-balance'];
        $db = new PDO('sqlite::memory:');
        $db->exec('CREATE TABLE ledger(account_id INT, posted_at INT, id INT, delta INT)');
        $rows = ['(7,1,11,10)', '(7,1,12,20)', '(7,2,13,-5)', '(8,1,14,90)'];
        foreach ([$rows, array_reverse($rows)] as $values) {
            $db->exec('DELETE FROM ledger');
            $db->exec('INSERT INTO ledger VALUES '.implode(',', $values));
            $this->assertSame([30, 30, 25, 90], $db->query($lab['code'])->fetchAll(PDO::FETCH_COLUMN, 1));
            $this->assertSame([10, 30, 25, 90], $db->query($lab['fix'])->fetchAll(PDO::FETCH_COLUMN, 1));
        }
    }

    public function test_replayed_receipts_produce_one_payment_one_refund_and_no_conflicting_totals(): void
    {
        $db = new PDO('sqlite::memory:');
        $db->exec('CREATE TABLE bronze (source TEXT, offset_id INT, order_id INT, version INT,
            event_type TEXT, cents INT, currency TEXT, sale_day TEXT, PRIMARY KEY(source,offset_id))');
        $receipt = $db->prepare("INSERT INTO bronze VALUES ('shop-A',?,42,?,?,?,'USD','2026-01-31')
            ON CONFLICT(source,offset_id) DO NOTHING");
        $db->exec('CREATE VIEW conflicts AS SELECT source,order_id,version FROM bronze
            GROUP BY source,order_id,version HAVING COUNT(DISTINCT cents)>1 OR COUNT(DISTINCT event_type)>1
            OR COUNT(DISTINCT currency)>1 OR COUNT(DISTINCT sale_day)>1');
        $db->exec('CREATE VIEW silver AS SELECT DISTINCT source,order_id,version,event_type,cents,currency,sale_day FROM bronze');
        $db->exec("CREATE VIEW gold AS SELECT sale_day,currency,
            SUM(CASE WHEN event_type='payment' THEN cents ELSE 0 END) AS gross,
            SUM(CASE WHEN event_type='refund' THEN cents ELSE 0 END) AS refunded,
            SUM(CASE WHEN event_type='refund' THEN -cents ELSE cents END) AS net
            FROM silver WHERE NOT EXISTS (SELECT 1 FROM conflicts) GROUP BY sale_day,currency");
        foreach ([1,2] as $run) {
            foreach ([[90,1,'payment',10000],[91,1,'payment',10000],[92,2,'refund',2000],[93,1,'payment',10000]] as $row) {
                $receipt->execute($row);
            }
            $this->assertSame(4, $db->query('SELECT COUNT(*) FROM bronze')->fetchColumn());
            $this->assertSame(2, $db->query('SELECT COUNT(*) FROM silver')->fetchColumn());
            $this->assertSame([['2026-01-31','USD',10000,2000,8000]], $db->query('SELECT * FROM gold')->fetchAll(PDO::FETCH_NUM));
        }
        $receipt->execute([94,2,'refund',3000]);
        $this->assertSame([['shop-A',42,2]], $db->query('SELECT * FROM conflicts')->fetchAll(PDO::FETCH_NUM));
        $this->assertSame([], $db->query('SELECT * FROM gold')->fetchAll());
    }

    public function test_window_ties_and_null_dates_have_explicit_policies(): void
    {
        $db = new PDO('sqlite::memory:');
        $db->exec("CREATE TABLE orders(id INTEGER PRIMARY KEY, customer_id INT, created_at TEXT, cents INT);
            INSERT INTO orders VALUES(1,1,'2026-01-01',10),(2,1,'2026-01-01',20),(3,1,'2026-01-02',-5),
            (4,2,'2026-01-01',0),(5,2,'2026-01-01',1),(6,3,NULL,0)");
        $this->assertSame([[30,10],[30,30],[25,25]], $db->query('SELECT
            SUM(cents) OVER (PARTITION BY customer_id ORDER BY created_at),
            SUM(cents) OVER (PARTITION BY customer_id ORDER BY created_at,id ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW)
            FROM orders WHERE customer_id=1 ORDER BY id')->fetchAll(PDO::FETCH_NUM));
        $this->assertSame([3,5], $db->query('WITH ranked AS (SELECT o.*,ROW_NUMBER() OVER
            (PARTITION BY customer_id ORDER BY created_at DESC,id DESC) AS rn
            FROM orders o WHERE created_at IS NOT NULL) SELECT id FROM ranked WHERE rn=1 ORDER BY customer_id')->fetchAll(PDO::FETCH_COLUMN));
    }
}
