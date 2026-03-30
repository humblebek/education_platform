<?php

namespace App\Services;

use App\Enums\ModuleProgressStatus;
use App\Enums\UserCourseStatus;
use App\Events\CourseProgressUpdated;
use App\Events\ModuleCompleted;
use App\Events\ModuleUnlocked;
use App\Models\Course;
use App\Models\Module;
use App\Models\User;
use App\Models\UserCourse;
use App\Models\UserModuleProgress;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ProgressService
{
    public function enroll(User $user, Course $course): UserCourse
    {
        return UserCourse::firstOrCreate(
            [
                'user_id' => $user->id,
                'course_id' => $course->id,
            ],
            [
                'status' => UserCourseStatus::Started,
                'started_at' => now(),
            ],
        );
    }

    public function ensureModuleProgress(User $user, Module $module): UserModuleProgress
    {
        return UserModuleProgress::firstOrCreate(
            [
                'user_id' => $user->id,
                'module_id' => $module->id,
            ],
            [
                'status' => ModuleProgressStatus::Locked,
                'attempts' => 0,
            ],
        );
    }

    public function unlockModule(User $user, Module $module): UserModuleProgress
    {
        $progress = $this->ensureModuleProgress($user, $module);

        if ($progress->status === ModuleProgressStatus::Locked) {
            $progress->update([
                'status' => ModuleProgressStatus::InProgress,
                'unlocked_at' => now(),
            ]);

            ModuleUnlocked::dispatch($user, $module);
        }

        return $progress->refresh();
    }

    public function completeModule(User $user, Module $module, int $score): void
    {
        $progress = $this->ensureModuleProgress($user, $module);

        $progress->fill([
            'status' => ModuleProgressStatus::Completed,
            'score' => $score,
            'completed_at' => now(),
            'last_attempt_at' => now(),
        ])->save();

        $module->loadMissing('course');

        ModuleCompleted::dispatch($user, $module, $score);
    }

    public function updateCourseProgress(User $user, Course $course): void
    {
        $enrollment = $this->enroll($user, $course);

        $completedCount = UserModuleProgress::query()
            ->where('user_id', $user->id)
            ->whereIn('module_id', $course->modules()->pluck('id'))
            ->where('status', ModuleProgressStatus::Completed)
            ->count();

        $totalModules = $course->modules()->count();
        $percent = $totalModules > 0 ? (int) round(($completedCount / $totalModules) * 100) : 0;

        $enrollment->progress_percent = $percent;
        if ($percent >= 100) {
            $enrollment->status = UserCourseStatus::Completed;
            $enrollment->completed_at ??= now();
        } elseif ($completedCount > 0) {
            $enrollment->status = UserCourseStatus::InProgress;
        }
        $enrollment->save();

        CourseProgressUpdated::dispatch($user, $course, $percent);
    }

    public function unlockNextModule(User $user, Module $currentModule): void
    {
        $nextModule = Module::query()
            ->where('course_id', $currentModule->course_id)
            ->where('order', '>', $currentModule->order)
            ->orderBy('order')
            ->first();

        if ($nextModule) {
            $this->unlockModule($user, $nextModule);
        }
    }

    public function getModuleProgress(User $user, Module $module): UserModuleProgress
    {
        return $this->ensureModuleProgress($user, $module);
    }

    public function getCourseProgress(User $user, Course $course): UserCourse
    {
        return $this->enroll($user, $course);
    }
}
