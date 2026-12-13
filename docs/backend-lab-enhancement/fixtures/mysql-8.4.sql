-- Run only on a fresh disposable MySQL 8.4 instance. EXPLAIN ANALYZE executes SELECT.
CREATE DATABASE lab_capture;
USE lab_capture;
SELECT VERSION();
CREATE TABLE orders (
    id BIGINT PRIMARY KEY,
    tenant_id INT NOT NULL,
    status VARCHAR(12) NOT NULL,
    created_at DATE NOT NULL
) ENGINE=InnoDB;
-- Reuse the digit rows through a materialized CTE.
INSERT INTO orders
WITH digit AS (
    SELECT 0 d UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
    UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9
), numbers AS (
    SELECT 1 + a.d + b.d*10 + c.d*100 + d.d*1000 AS n
    FROM digit a CROSS JOIN digit b CROSS JOIN digit c CROSS JOIN digit d
)
SELECT n, MOD(n,100), IF(MOD(n,3)=0,'paid','open'), DATE_ADD('2026-01-01', INTERVAL MOD(n,31) DAY)
FROM numbers;

ANALYZE TABLE orders;
EXPLAIN ANALYZE SELECT id,created_at FROM orders WHERE tenant_id=7 AND status='paid'
    AND created_at>='2026-01-15' ORDER BY created_at DESC,id DESC LIMIT 5;
CREATE INDEX by_tenant ON orders(tenant_id);
ANALYZE TABLE orders;
EXPLAIN ANALYZE SELECT id,created_at FROM orders WHERE tenant_id=7 AND status='paid'
    AND created_at>='2026-01-15' ORDER BY created_at DESC,id DESC LIMIT 5;
CREATE INDEX by_feed ON orders(tenant_id,status,created_at,id);
ANALYZE TABLE orders;
EXPLAIN ANALYZE SELECT id,created_at FROM orders WHERE tenant_id=7 AND status='paid'
    AND created_at>='2026-01-15' ORDER BY created_at DESC,id DESC LIMIT 5;
SELECT id,created_at FROM orders WHERE tenant_id=7 AND status='paid'
    AND created_at>='2026-01-15' ORDER BY created_at DESC,id DESC LIMIT 5;
