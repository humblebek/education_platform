<?php

namespace App\Services;

use App\Models\Module;
use App\Models\User;
use App\Models\UserModuleProgress;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class ModuleService
{
    public function __construct(
        protected ProgressService $progressService,
    ) {
    }

    public function listModulesForCourse(User $user, int $courseId): Collection
    {
        $modules = Module::query()
            ->where('course_id', $courseId)
            ->orderBy('order')
            ->with('materials')
            ->get();

        $progressMap = UserModuleProgress::query()
            ->where('user_id', $user->id)
            ->whereIn('module_id', $modules->pluck('id'))
            ->get()
            ->keyBy('module_id');

        return $modules->map(function (Module $module) use ($progressMap, $user) {
            $module->setRelation('userProgress', $progressMap->get($module->id));
            return $module;
        });
    }

    public function getModule(User $user, int $moduleId): Module
    {
        $module = Module::with([
            'course.modules',
            'materials' => fn ($query) => $query->orderBy('order'),
            'tests.answers' => fn ($query) => $query->orderBy('order'),
        ])->findOrFail($moduleId);

        $this->progressService->unlockModule($user, $module);

        $module->setRelation(
            'userProgress',
            $this->progressService->ensureModuleProgress($user, $module)
        );

        return $module;
    }
}
