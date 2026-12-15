@props(['query'])
<h2>Execution plan</h2>
<x-code-block language="sql" label="SQLite · Inspect the plan" :code="'EXPLAIN QUERY PLAN '.$query" />
<p>{{ $slot }}</p>
