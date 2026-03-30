<?php

namespace App\Services;

use App\Models\Course;
use App\Models\User;
use App\Models\UserCourse;
use App\Models\UserModuleProgress;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class CourseService
{
    public function __construct(
        protected ProgressService $progressService,
    ) {
    }

    public function listCourses(bool $onlyActive = true): Collection
    {
        return Course::query()
            ->when($onlyActive, fn ($query) => $query->where('is_active', true))
            ->withCount('modules')
            ->orderBy('order')
            ->get();
    }

    public function startCourse(User $user, int $courseId): UserCourse
    {
        /** @var Course $course */
        $course = Course::with('modules')->findOrFail($courseId);

        $enrollment = $this->progressService->enroll($user, $course);

        $firstModule = $course->modules->sortBy('order')->first();
        if ($firstModule) {
            $this->progressService->unlockModule($user, $firstModule);
        }

        return $enrollment->refresh();
    }

    public function myCourses(User $user): Collection
    {
        return UserCourse::query()
            ->where('user_id', $user->id)
            ->with('course')
            ->orderByDesc('updated_at')
            ->get();
    }

    public function showCourse(User $user, int $courseId): Course
    {
        $course = Course::with(['modules' => fn ($query) => $query->orderBy('order')])
            ->findOrFail($courseId);

        $progressMap = UserModuleProgress::query()
            ->where('user_id', $user->id)
            ->whereIn('module_id', $course->modules->pluck('id'))
            ->get()
            ->keyBy('module_id');

        $course->modules->transform(function ($module) use ($progressMap) {
            $module->setRelation('userProgress', $progressMap->get($module->id));
            return $module;
        });

        return $course;
    }
}

