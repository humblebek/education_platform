<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'pass_percentage',
        'order',
        'is_active',
    ];

    protected $casts = [
        'pass_percentage' => 'integer',
        'order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class)->orderBy('order');
    }

    public function userCourses(): HasMany
    {
        return $this->hasMany(UserCourse::class);
    }
}
