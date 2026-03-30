<?php

namespace App\Listeners;

use App\Events\ModuleCompleted;
use App\Services\ProgressService;

class UpdateCourseProgress
{
    public function __construct(private readonly ProgressService $progressService)
    {
    }

    public function handle(ModuleCompleted $event): void
    {
        $course = $event->module->relationLoaded('course')
            ? $event->module->course
            : $event->module->course()->first();

        if ($course === null) {
            return;
        }

        $this->progressService->updateCourseProgress($event->user, $course);
    }
}

