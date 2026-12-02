<?php

namespace App\Http\Controllers;

use App\Application\Learning\DashboardAnalytics;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ProgressController extends Controller
{
    public function dashboard(Request $request, DashboardAnalytics $analytics): JsonResponse
    {
        return response()->json(['data' => $analytics->forUser($request->user()->getKey())]);
    }
}
