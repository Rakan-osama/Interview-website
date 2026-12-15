<?php

namespace App\Support;

final class LessonSql
{
    // Present reviewed SQL literals without evaluating or modifying the PHP example.
    public static function example(string $slug, string $source, string $output): ?array
    {
        if (!str_contains($source, 'sqlite::memory:')) {
            return null;
        }
        preg_match_all("/<<<'SQL'\R(.*?)\RSQL[);]/s", $source, $blocks);
        $headers = [
            'sql-create-insert-update-delete' => ['Warehouse', 'SKU', 'Quantity'],
            'sql-select-where-order-by' => ['Order'],
            'left-join-pitfalls-2' => ['Team', 'Active member'],
            'sql-null-and-join-cardinality-4' => ['User', 'Tickets'],
            'aggregate-correctness-3' => ['Order', 'Charges', 'Refunds'],
            'sql-common-table-expressions' => ['Account', 'Revenue', 'Shipments'],
            'window-functions-7' => ['Project', 'Activity'],
            'sql-analytics-window-frames' => ['Entry', 'Implicit', 'Posting order'],
            'sql-analytics-offset-functions' => ['Customer', 'Month', 'Previous row', 'Previous month'],
            'sql-analytics-gaps-islands' => ['User', 'Start', 'End', 'Days'],
            'sql-foundation-set-division' => ['Customer'],
            'warehouse-oltp-olap-grain' => ['Joined', 'Lines', 'Payments'],
            'warehouse-dimensional-modeling' => ['Order', 'Region'],
        ];
        $rows = [];
        $columns = $headers[$slug] ?? [];
        if ($columns && count($blocks[1]) === 2) {
            [$setup, $query] = $blocks[1];
            if ($slug === 'sql-create-insert-update-delete') {
                $query = "UPDATE stock SET quantity = quantity - 2\nWHERE warehouse_id = 1 AND sku = 'A' AND quantity >= 2;\n"
                    ."UPDATE stock SET quantity = quantity - 9\nWHERE warehouse_id = 1 AND sku = 'A' AND quantity >= 9;\n".$query;
            }
            $lines = explode("\n", trim($output));
            $rows = json_decode(end($lines), true) ?? [];
        } elseif (in_array($slug, ['choose-an-index-from-a-workload-1','composite-indexes-1','sql-indexed-date-ranges-and-query-plans','functional-dependencies-and-anomalies-0'], true)) {
            $setup = $query = '';
            foreach (token_get_all($source) as $token) {
                if (!is_array($token) || $token[0] !== T_CONSTANT_ENCAPSED_STRING) {
                    continue;
                }
                $sql = substr($token[1], 1, -1);
                if (preg_match('/^(CREATE|INSERT|UPDATE|PRAGMA) /', $sql)) {
                    $setup .= $sql.";\n";
                } elseif (str_starts_with($sql, 'SELECT ')) {
                    $query = $sql;
                }
            }
            if (!$query) {
                return null;
            }
        } else {
            return null;
        }

        return compact('setup', 'query', 'columns', 'rows');
    }
}
