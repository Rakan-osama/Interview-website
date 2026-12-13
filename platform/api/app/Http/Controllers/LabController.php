<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class LabController
{
    public function index(Request $request)
    {
        $runs = DB::table('lab_runs as r')->join('lab_definitions as d','d.id','r.lab_definition_id')
            ->where('r.user_id', $request->user()->id)->orderByDesc('r.id')
            ->get(['d.slug','d.version','d.definition','r.id','r.evidence','r.created_at'])
            ->map(function ($row) {
                $row->definition = json_decode($row->definition, true);
                return $row;
            });

        return ['data' => ['definitions' => config('engineering_labs'), 'runs' => $runs]];
    }

    public function save(Request $request, string $slug)
    {
        $definition = config('engineering_labs')[$slug] ?? abort(404);
        $input = $request->validate(['version' => 'required|integer','evidence' => 'required|string|max:12000']);
        abort_unless((int) $input['version'] === $definition['version'], 409, 'The exercise changed. Keep a copy of your work and reload.');
        DB::transaction(function () use ($request, $slug, $definition, $input) {
            $key = ['slug' => $slug, 'version' => $definition['version']];
            $json = json_encode($definition, JSON_THROW_ON_ERROR);
            $hash = hash('sha256', $json);
            DB::table('lab_definitions')->insertOrIgnore($key + [
                'id' => (string) Str::ulid(), 'definition' => $json, 'source_hash' => $hash,
            ]);
            $row = DB::table('lab_definitions')->where($key)->firstOrFail();
            abort_unless(hash_equals($row->source_hash, $hash), 409, 'This lab needs a new definition version.');
            DB::table('lab_runs')->insert(['id' => (string) Str::ulid(), 'lab_definition_id' => $row->id,
                'user_id' => $request->user()->id, 'created_at' => now(), 'evidence' => $input['evidence']]);
        });

        return response()->noContent();
    }
}
