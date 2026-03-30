<?php

namespace App\Services;

use App\Models\Module;
use App\Models\Test;
use App\Models\User;
use App\Models\UserModuleProgress;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class AssessmentService
{
    public function __construct(
        protected ProgressService $progressService,
    ) {
    }

    public function getModuleTest(int $moduleId): Module
    {
        return Module::with([
            'course',
            'tests.answers' => fn ($query) => $query->orderBy('order'),
        ])
            ->findOrFail($moduleId);
    }

    public function submitTest(User $user, int $moduleId, array $answers): array
    {
        $module = Module::with([
            'course.modules',
            'tests.answers',
        ])->findOrFail($moduleId);
        $tests = $module->tests;
        $total = $tests->count();
        $correct = 0;

        foreach ($tests as $test) {
            $answerId = $answers[$test->id] ?? null;
            $isCorrect = $test->answers->firstWhere('id', $answerId)?->is_correct ?? false;
            if ($isCorrect) {
                $correct++;
            }
        }

        $score = $total > 0 ? (int) round(($correct / $total) * 100) : 0;
        $passThreshold = $module->pass_percentage ?? $module->course->pass_percentage ?? 70;
        $passed = $score >= $passThreshold;

        DB::transaction(function () use ($user, $module, $score, $passed) {
            $progress = $this->progressService->ensureModuleProgress($user, $module);
            $progress->increment('attempts');
            $progress->update([
                'last_attempt_at' => now(),
                'score' => $score,
            ]);

            if ($passed) {
                $this->progressService->completeModule($user, $module, $score);
            }
        });

        return [
            'score' => $score,
            'correct' => $correct,
            'total' => $total,
            'passed' => $passed,
            'pass_threshold' => $passThreshold,
        ];
    }
}
