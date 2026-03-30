<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserCourseResource;
use App\Http\Resources\UserModuleProgressResource;
use App\Models\Course;
use App\Models\Module;
use App\Services\ProgressService;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    public function __construct(private readonly ProgressService $progressService)
    {
    }

    public function course(Request $request, int $courseId): UserCourseResource
    {
        $course = Course::findOrFail($courseId);
        $progress = $this->progressService->getCourseProgress($request->user(), $course)->load('course');

        return new UserCourseResource($progress);
    }

    public function module(Request $request, int $moduleId): UserModuleProgressResource
    {
        $module = Module::with('course')->findOrFail($moduleId);
        $progress = $this->progressService->getModuleProgress($request->user(), $module);

        return new UserModuleProgressResource($progress);
    }
}

