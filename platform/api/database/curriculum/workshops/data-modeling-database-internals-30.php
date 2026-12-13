<?php

return [
    'mysql:innodb-index-structure' => [
        'title' => 'InnoDB clustered and secondary indexes', 'sources' => ['lab-innodb', 'lab-analyze'],
        'definition' => 'InnoDB organizes a table around a clustered index whose leaf records contain row data. Secondary index entries carry clustered key values so the storage engine can find a complete row after a secondary search.',
        'context' => 'A ten-million-row orders table has a BIGINT primary key and secondary index (tenant_id,status). The response now needs the shipping address.',
        'artifact' => 'SELECT id,shipping_address FROM orders WHERE tenant_id=7 AND status=\'paid\'',
        'mistake' => 'A secondary index that handles a filter may still require millions of clustered lookups for projected columns.',
        'experiment' => 'Compare an ID-only listing with an address export on a tenant owning half the rows.',
        'terms' => ['Clustered index' => 'The index organizing row records.', 'Secondary index' => 'An alternate lookup structure containing clustered key values.', 'Covering index' => 'An index supplying the columns required by a query.', 'Fan-out' => 'How many child entries fit into one tree node.'],
        'questions' => [
            ['What does InnoDB cluster on without an explicit primary key?', 'It chooses the first suitable unique index with all columns non-null, otherwise an internal row identifier.', 'An explicit narrow stable key gives application authors control over the locator repeated in secondary entries.'],
            ['How does a random wide key affect secondary trees?', 'More bytes per entry reduce page density and increase cache demand.', 'Random clustered insert locations can also increase page splits. Width and insertion order are separate variables worth measuring independently.'],
            ['Where does the shipping address come from in this query?', 'After locating matching secondary entries the engine can use their primary keys to fetch the clustered rows.', 'The secondary index lacks the address. Check selected columns and actual row counts before attributing latency to tree height.'],
            ['Would selecting id alone permit covering access?', 'Yes, the secondary key includes the BIGINT primary key in this table.', 'The optimizer can satisfy the projection from that index, although visibility checks can still require access to clustered records.'],
            ['Why could a scan beat the secondary lookup on a large tenant?', 'Fetching half the table through many scattered row lookups can cost more than a sequential scan.', 'Compare both projections across hot and cold tenants. Capture actual rows and repeated elapsed time on the same fixture.'],
            ['Should every export column join the secondary index?', 'No. Wide covering keys consume storage and make writes more expensive.', 'Compare a bounded batch export with a wider index and record index size, insert latency and buffer pressure alongside read latency.'],
        ],
    ],
    'mysql:buffer-pool' => [
        'title' => 'InnoDB buffer pool and I/O pressure', 'sources' => ['lab-pool', 'lab-innodb'],
        'definition' => 'The InnoDB buffer pool caches data and index pages. A cache miss requires a page read, while a changed page can remain dirty until background flushing persists it. Both paths compete for storage bandwidth.',
        'context' => 'A service slows after restart. During one minute Innodb_buffer_pool_read_requests rises by 1000000 and Innodb_buffer_pool_reads rises by 20000. Warm latency later returns to baseline.',
        'artifact' => 'SHOW GLOBAL STATUS LIKE \'Innodb_buffer_pool_read%\'',
        'mistake' => 'A high global hit ratio can coexist with a slow critical query or a saturated storage device.',
        'experiment' => 'Repeat a tenant lookup before, during and after a large reporting scan. Record p95 latency, the two counter deltas and storage queue depth.',
        'terms' => ['Buffer pool' => 'Memory for database pages.', 'Dirty page' => 'A cached page containing changes awaiting persistence.', 'Working set' => 'Pages repeatedly needed by active queries.', 'Physical read' => 'A page fetch missed by the database cache.'],
        'questions' => [
            ['Why can the same plan slow down after a restart?', 'Frequently used pages may no longer be resident in the buffer pool.', 'The same rows now require storage access. Compare plan shape, read deltas and latency across repeated runs.'],
            ['Does committing a transaction immediately flush every changed data page?', 'No. The redo durability policy and the eventual flushing of dirty pages are distinct mechanisms.', 'Recovery can replay durable log records. Monitor log pressure and flushing separately when investigating write latency.'],
            ['What approximate miss fraction do the supplied deltas suggest?', '20000 divided by 1000000 gives 2 percent for this interval.', 'Use deltas over the same sample window and guard a zero denominator. This global measure cannot identify an individual request.'],
            ['Why could a two percent miss fraction still be expensive?', 'Twenty thousand reads in a minute require about 333 page reads per second on average.', 'Compare storage capacity and tail latency. Bursts and queueing can be severe even when the average seems affordable.'],
            ['How can you tell whether reporting displaces hot tenant pages?', 'Look for increased physical reads and degraded tenant latency that persist briefly after the scan ends.', 'Compare an isolated control run and test a narrower covering query or reporting replica before increasing memory.'],
            ['What can go wrong when allocating nearly all RAM to InnoDB?', 'Connection buffers, other services and the operating system can force memory pressure and swapping.', 'Budget for peak concurrency, monitor available memory and page faults, then validate the change under simultaneous read and write load.'],
        ],
    ],
];
