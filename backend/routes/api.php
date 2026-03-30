<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\ModuleController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ProgressController;
use App\Http\Controllers\Api\TestController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/{course}', [CourseController::class, 'show']);
    Route::post('/courses/{course}/start', [CourseController::class, 'start']);
    Route::get('/my-courses', [CourseController::class, 'myCourses']);

    Route::get('/courses/{course}/modules', [ModuleController::class, 'listByCourse']);
    Route::get('/modules/{module}', [ModuleController::class, 'show']);
    Route::get('/modules/{module}/materials', [ModuleController::class, 'materials']);

    Route::get('/modules/{module}/tests', [TestController::class, 'show']);
    Route::post('/modules/{module}/submit-test', [TestController::class, 'submit']);
    Route::get('/modules/{module}/result', [TestController::class, 'result']);

    Route::get('/courses/{course}/progress', [ProgressController::class, 'course']);
    Route::get('/modules/{module}/progress', [ProgressController::class, 'module']);
});

