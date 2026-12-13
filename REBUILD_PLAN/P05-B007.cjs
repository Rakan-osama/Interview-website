const assert = require('node:assert/strict')
const fs = require('node:fs')
const path = require('node:path')
const {spawnSync} = require('node:child_process')
const {inventory} = require('./curriculum.cjs')

const source = inventory.slice(60, 70)
const batch = JSON.parse(fs.readFileSync('backend-lab/database/content/P05-B007.json', 'utf8'))
assert.equal(batch.length, 10)
assert.deepEqual(batch.map(entry => entry.source_key), source.map(row => row.source))
const config = spawnSync('php', ['-r', 'echo ini_get("extension_dir");'], {encoding: 'utf8'})
assert.equal(config.status, 0)
const sqlite = path.join(config.stdout.trim(), 'php_pdo_sqlite.dll')

for (const [index, entry] of batch.entries()) {
    assert.equal(entry.slug, source[index].slug)
    assert.equal(entry.archived_questions, source[index].questions)
    if (entry.language === 'php') {
        const result = spawnSync('php', ['-n', '-d', 'extension='+sqlite, '-d', 'display_errors=stderr', '-d', 'error_reporting=-1'], {
            input: entry.code, encoding: 'utf8', timeout: 10000,
        })
        assert.ifError(result.error)
        assert.equal(result.status, 0, result.stderr)
        assert.equal(result.stderr, '')
        assert.equal(result.stdout.replace(/\r\n/g, '\n').trimEnd(), entry.expected, entry.slug)
        console.log('PASS SQLite', entry.slug)
    } else if (entry.slug === 'mysql-join-sort') {
        const fixture = [
            'CREATE TEMPORARY TABLE customers (id INT PRIMARY KEY, tenant_id INT NOT NULL, INDEX tenant (tenant_id));',
            'CREATE TEMPORARY TABLE orders (id INT PRIMARY KEY, customer_id INT NOT NULL, created_at DATETIME NOT NULL, INDEX customer_date (customer_id, created_at, id));',
            'INSERT INTO customers VALUES (1,7), (2,7), (3,8);',
            "INSERT INTO orders VALUES (1,1,'2026-12-12'), (2,2,'2026-12-13'), (3,3,'2026-12-13');",
        ].join('\n')
        const plan = spawnSync('C:/xampp/mysql/bin/mysql.exe', ['-uroot', '--batch', 'backend_lab_p02_test'], {
            input: fixture+'\n'+entry.code, encoding: 'utf8', timeout: 10000,
        })
        assert.ifError(plan.error)
        assert.equal(plan.status, 0, plan.stderr)
        assert.match(plan.stdout, /Using filesort/)
        console.log('PASS MariaDB temporary fixture', entry.slug)
    } else {
        assert.ok(entry.code && entry.expected)
        console.log('MANUAL REVIEW', entry.slug)
    }
}
