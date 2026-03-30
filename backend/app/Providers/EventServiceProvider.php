<?php

namespace App\Providers;

use App\Events\ModuleCompleted;
use App\Listeners\UnlockNextModule;
use App\Listeners\UpdateCourseProgress;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /** @var array<class-string, array<int, class-string>> */
    protected $listen = [
        ModuleCompleted::class => [
            UpdateCourseProgress::class,
            UnlockNextModule::class,
        ],
    ];

    public function boot(): void
    {
        // Event discovery is enabled by default in Laravel 12; explicit listeners live above.
    }
}

