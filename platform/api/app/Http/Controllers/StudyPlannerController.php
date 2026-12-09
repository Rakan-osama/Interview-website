<?php

namespace App\Http\Controllers;

use App\Application\Learning\StudyPlanner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class StudyPlannerController extends Controller
{
    private const TIMEZONE = ['required', 'string', 'max:64', 'timezone:all_with_bc'];

    private const DATE = 'sometimes|date_format:Y-m-d|after_or_equal:1000-01-01|before_or_equal:9999-12-31';

    public function show(Request $request, StudyPlanner $planner): JsonResponse
    {
        $data = $request->validate(['month' => ['sometimes', 'date_format:Y-m', 'regex:/^[1-9][0-9]{3}-[0-9]{2}$/'], 'timezone' => self::TIMEZONE]);

        return response()->json(['data' => $planner->view($request->user()->id, $data['timezone'], $data['month'] ?? null)]);
    }

    public function store(Request $request, StudyPlanner $planner): JsonResponse
    {
        $data = $request->validate([
            'timezone' => self::TIMEZONE, 'date' => self::DATE,
            'kind' => 'required|in:lesson,project,custom',
            'lessonId' => 'exclude_unless:kind,lesson|required|ulid',
            'projectSlug' => 'exclude_unless:kind,project|required|string|max:180',
            'projectStep' => 'exclude_unless:kind,project|required_without:milestoneId|prohibits:milestoneId|string|max:96',
            'milestoneId' => 'exclude_unless:kind,project|required_without:projectStep|prohibits:projectStep|string|max:96',
            'title' => 'exclude_unless:kind,custom|required|string|max:180',
            'id' => 'exclude_unless:kind,custom|required|uuid',
        ]);

        return response()->json(['data' => $planner->add($request->user()->id, $data)], 201);
    }

    public function update(Request $request, StudyPlanner $planner, string $task): JsonResponse
    {
        $data = $request->validate([
            'timezone' => self::TIMEZONE, 'version' => 'required|integer|min:1',
            'date' => self::DATE, 'beforeId' => 'nullable|uuid',
            'title' => 'sometimes|required|string|max:180', 'done' => 'sometimes|boolean',
        ]);

        return response()->json(['data' => $planner->change($request->user()->id, $task, $data)]);
    }

    public function moveOverdue(Request $request, StudyPlanner $planner): Response
    {
        $data = $request->validate(['timezone' => self::TIMEZONE]);
        $planner->moveOverdue($request->user()->id, $data['timezone']);

        return response()->noContent();
    }

    public function destroy(Request $request, StudyPlanner $planner, string $task): Response
    {
        $data = $request->validate(['timezone' => self::TIMEZONE, 'version' => 'required|integer|min:1']);
        $planner->remove($request->user()->id, $task, (int) $data['version'], $data['timezone']);

        return response()->noContent();
    }
}
