import LabNotebook from './LabNotebook';
import { Link, useLocation } from "react-router-dom";
import { useEffect, useState } from "react";

const sql = `SELECT id, created_at FROM orders
WHERE tenant_id = 7 AND status = 'paid'
  AND created_at >= '2026-01-15'
ORDER BY created_at DESC, id DESC LIMIT 5;`;

const cases = [
  ["URL shortener", "10 million redirects per day, 5× peak. A campaign sends 60% of traffic to one link. How do expiry, hot keys and collision retries interact?", "At peak expect about 579 redirects/s, roughly 347 for the hot key. Enforce uniqueness on insert, retry collisions, bound cached lifetime by expiry and test revocation while the cache is unavailable."],
  ["Analytics pipeline", "Order 42 arrives as paid USD 100 v1, duplicate v1, a USD 20 refund v2 and late v1. Recover after a crash just before checkpointing.", "Persist all four receipts in Bronze. Silver retains two validated event versions and quarantines conflicting payloads. Gold reports 100 gross, 20 refund and 80 net on the sale date. Replay twice and reconcile counts and currency totals."],
  ["Rate limiter", "Three API nodes share a tenant quota of 100 writes per minute. The counter service fails for 30 seconds. Choose an availability policy.", "Use one atomic counter operation with expiry per tenant and window. Three independent full allowances permit 300 writes. For strict quotas reject writes while the counter is unavailable. Test a boundary burst and compare fixed windows with token buckets."],
  ["Job scheduler", "A worker pauses beyond a 20-second lease, resumes and tries to commit after its successor. How do you stop stale writes?", "Issue an increasing fencing token on claim. Make the destination atomically reject earlier tokens. Deduplicate by schedule and occurrence. Pause one worker, run its successor and assert exactly one accepted result."],
];

export default function Labs() {
  const { hash } = useLocation();
  useEffect(() => {
    if (hash) document.getElementById(hash.slice(1))?.scrollIntoView();
    else window.scrollTo(0,0);
  }, [hash]);
  const [choice,setChoice] = useState("");
  return <main className="page studio">
    <small>BACKEND LAB / ENGINEERING</small><h1>Engineering labs</h1>
    <nav><a href="#notebook">Saved work</a><a href="#sql">SQL plans</a><a href="#review">Code review</a><a href="#design">System design</a><Link to="/tracks/php-fundamentals-0">PHP workspaces</Link></nav>
    <article id="sql"><small>CAPTURED PLANS · SQLITE 3.49.2</small><h2>Find the cheapest ordered read</h2>
      <p>Compare three captures on the same 10,000 rows. Tenant 7 owns 100 rows. Predict which plan can return the first five qualifying rows without a separate sort.</p>
      <pre>{sql}</pre>
      <pre>{`A · no secondary index
SCAN orders
USE TEMP B-TREE FOR ORDER BY

B · by_tenant(tenant_id)
SEARCH orders USING INDEX by_tenant (tenant_id=?)
USE TEMP B-TREE FOR ORDER BY

C · by_feed(tenant_id,status,created_at,id)
SEARCH orders USING COVERING INDEX by_feed (tenant_id=? AND status=? AND created_at>?)`}</pre>
      <label>Choose the plan<select value={choice} onChange={e=>setChoice(e.target.value)}><option value="">Select a plan</option>{["A","B","C"].map(x=><option key={x}>{x}</option>)}</select></label>
      <p role="status">{choice && (choice==="C" ? "Correct. Equality fixes the first two columns. A reverse scan supplies date and ID order, with both projected values in the index. Measure write cost before keeping it." : "Look for the temporary B-tree. That plan still sorts its matches.")}</p>
      <details><summary>Reproduce the fixture in a disposable SQLite database</summary><pre>{`CREATE TABLE orders(id INTEGER PRIMARY KEY,tenant_id INTEGER,status TEXT,created_at TEXT);
WITH RECURSIVE seq(n) AS (SELECT 1 UNION ALL SELECT n+1 FROM seq WHERE n<10000)
INSERT INTO orders SELECT n,n%100,CASE WHEN n%3=0 THEN 'paid' ELSE 'open' END,date('2026-01-01','+'||(n%31)||' days') FROM seq;
EXPLAIN QUERY PLAN ${sql}
CREATE INDEX by_tenant ON orders(tenant_id);
EXPLAIN QUERY PLAN ${sql}
CREATE INDEX by_feed ON orders(tenant_id,status,created_at,id);
EXPLAIN QUERY PLAN ${sql}`}</pre></details>
      <details><summary>Compare MariaDB 10.4.28 on the same 10,000-row distribution</summary>
        <p>Measured with ANALYZE SELECT on a disposable InnoDB table using DATE for created_at. Statistics were refreshed after each index change.</p>
        <pre>{`Index         Access   Estimate   Extra
none          ALL          9986   Using where; Using filesort
by_tenant     ref           100   Using where; Using filesort
by_feed       range          18   Using where; Using index

Returned IDs: 8307, 7407, 6507, 5607, 4707`}</pre>
        <p>The composite key supplies the requested order and projected columns. The estimate of 18 describes the matching range. LIMIT returns only five rows. All three captures reported r_rows of 5 here, so that field alone cannot establish how much sorting work the plans performed.</p>
        <p>Try changing the distribution or LIMIT. Record the selected key and ordering work again before recommending an index.</p>
      </details>
      <p>The first three plans apply to SQLite. On disposable fixtures, <a href="https://dev.mysql.com/doc/refman/8.4/en/explain.html">MySQL 8.4 EXPLAIN ANALYZE</a> and <a href="https://mariadb.com/docs/server/reference/sql-statements/administrative-sql-statements/analyze-and-explain-statements/analyze-statement">MariaDB ANALYZE</a> execute the query. Compare estimates with actual rows on each engine independently.</p>
      <details><summary>Can the plan collector always request JSON?</summary>
        <p>On MySQL 8.4, use <code>EXPLAIN ANALYZE FORMAT=TREE</code> for measured execution. Plain <code>EXPLAIN FORMAT=JSON</code> supplies estimates. Mixing the two in a dashboard can make a bad estimate look like a measured improvement.</p>
        <p><a href="https://dev.mysql.com/doc/refman/9.7/en/explain.html">MySQL 9.7</a> also supports JSON for measured plans. Check the server version and plan settings before selecting a parser.</p>
        <p><a href="https://mariadb.com/docs/server/reference/sql-statements/administrative-sql-statements/analyze-and-explain-statements/analyze-format-json">MariaDB ANALYZE FORMAT=JSON</a> reports its own fields. Compare rows with r_rows and inspect r_loops before interpreting total work. Keep engine, version and query parameters with each sample.</p>
      </details>
    </article>
    <article id="review"><small>PHP / LARAVEL</small><h2>Can both buyers win?</h2>
      <pre>{`$item = Inventory::findOrFail($id);
if ($item->stock > 0) {
    $item->decrement('stock');
    Order::create($payload);
}`}</pre>
      <p>Starting with stock 1, interleave two requests. Review the race, an order insert failure and a client retry after a timeout.</p>
      <details><summary>Review the proposed repair</summary><p>Both reads can observe 1. An atomic decrement alone still permits a second decrement. Use a transaction to claim a unique account-scoped request key, issue a conditional decrement and create the order. Roll back if the order insert fails.</p>
      <pre>{"UPDATE inventory SET stock = stock - 1 WHERE id = ? AND stock >= 1"}</pre>
      <p>Require one affected row. On replay return the stored outcome for matching input and reject a changed payload. Test two independent connections. Assert one order and stock zero, then simulate insert failure and verify stock returns to one.</p></details>
      <p><a href="#notebook">Choose a review in the notebook</a> to debug a corrupted PHP export, count Eloquent queries, investigate a job dispatched before commit or repair a running balance.</p>
      <Link to="/questions?type=artifact_analysis">Practice artifact review</Link>
    </article>
    <article id="design"><h2>System design interviews</h2><p>State your assumptions, estimate peak demand, sketch an API and schema, then trace one failure and explain how you would verify recovery.</p>
      {cases.map(([name,prompt,answer])=><section key={name}><h3>{name}</h3><p>{prompt}</p><details><summary>Compare design decisions</summary><p>{answer}</p></details></section>)}
      <nav>{["booking","notifications","bulk-data","tenancy","wallet","search"].map(slug=><Link key={slug} to={"/guides/"+slug}>{slug}</Link>)}</nav>
    </article>
    <LabNotebook />
  </main>;
}
