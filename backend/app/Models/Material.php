<?php

namespace App\Models;

use App\Enums\MaterialType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Material extends Model
{
    protected $fillable = [
        'module_id',
        'type',
        'title',
        'path',
        'meta',
        'order',
    ];

    protected $casts = [
        'type' => MaterialType::class,
        'meta' => 'array',
        'order' => 'integer',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
}
