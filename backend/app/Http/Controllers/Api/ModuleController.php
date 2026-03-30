<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MaterialResource;
use App\Http\Resources\ModuleResource;
use App\Services\ModuleService;
use App\Services\ProgressService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ModuleController extends Controller
{
    public function __construct(
        private readonly ModuleService $moduleService,
        private readonly ProgressService $progressService,
    ) {
    }

    public function listByCourse(Request $request, int $courseId): AnonymousResourceCollection
    {
        $modules = $this->moduleService->listModulesForCourse($request->user(), $courseId);

        return ModuleResource::collection($modules);
    }

    public function show(Request $request, int $moduleId): ModuleResource
    {
        $module = $this->moduleService->getModule($request->user(), $moduleId);

        return new ModuleResource($module);
    }

    public function materials(Request $request, int $moduleId): AnonymousResourceCollection
    {
        $module = $this->moduleService->getModule($request->user(), $moduleId);

        return MaterialResource::collection($module->materials);
    }
}
