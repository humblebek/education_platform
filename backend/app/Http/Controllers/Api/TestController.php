<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ModuleResource;
use App\Http\Resources\UserModuleProgressResource;
use App\Services\AssessmentService;
use App\Services\ProgressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function __construct(
        private readonly AssessmentService $assessmentService,
        private readonly ProgressService $progressService,
    ) {
    }

    public function show(int $moduleId): ModuleResource
    {
        $module = $this->assessmentService->getModuleTest($moduleId);

        return new ModuleResource($module);
    }

    public function submit(Request $request, int $moduleId): JsonResponse
    {
        $payload = $request->validate([
            'answers' => ['required', 'array'],
        ]);

        $result = $this->assessmentService->submitTest($request->user(), $moduleId, $payload['answers']);

        return response()->json($result);
    }

    public function result(Request $request, int $moduleId): UserModuleProgressResource
    {
        $module = $this->assessmentService->getModuleTest($moduleId);
        $progress = $this->progressService->getModuleProgress($request->user(), $module);

        return new UserModuleProgressResource($progress);
    }
}

