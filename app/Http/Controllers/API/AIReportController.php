<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\AIReportResource;
use App\Services\AIReportService;
use Illuminate\Http\JsonResponse;
use App\Models\AIReport;

class AIReportController extends Controller
{
    public function __construct(protected AIReportService $service)
    {
    }

    public function index(): JsonResponse
    {
        $reports = $this->service->list();
        return response()->json(['data' => AIReportResource::collection($reports)]);
    }

    public function show(AIReport $ai_report): JsonResponse
    {
        return response()->json(['data' => new AIReportResource($this->service->find($ai_report->id))]);
    }
}
