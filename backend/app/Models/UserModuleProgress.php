<?php

namespace App\Models;

use App\Enums\ModuleProgressStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\Module;

class UserModuleProgress extends Model
{
    protected $fillable = [
        'user_id',
        'module_id',
        'status',
        'score',
        'unlocked_at',
        'completed_at',
        'last_attempt_at',
        'attempts',
    ];

    protected $casts = [
        'status' => ModuleProgressStatus::class,
        'score' => 'integer',
        'unlocked_at' => 'datetime',
        'completed_at' => 'datetime',
        'last_attempt_at' => 'datetime',
        'attempts' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
}
