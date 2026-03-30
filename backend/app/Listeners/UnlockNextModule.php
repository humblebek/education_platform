<?php

namespace App\Listeners;

use App\Events\ModuleCompleted;
use App\Services\ProgressService;

class UnlockNextModule
{
    public function __construct(private ProgressService $progressService)
    {
    }

    public function handle(ModuleCompleted $event): void
    {
        $this->progressService->unlockNextModule($event->user, $event->module);
    }
}

