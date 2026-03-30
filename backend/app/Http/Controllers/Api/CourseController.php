<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Http\Resources\UserCourseResource;
use App\Services\CourseService;
use App\Services\ProgressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CourseController extends Controller
{
    public function __construct(
        private readonly CourseService $courseService,
        private readonly ProgressService $progressService,
    ) {
    }

    public function index(): AnonymousResourceCollection
    {
        return CourseResource::collection($this->courseService->listCourses());
    }

    public function myCourses(Request $request): AnonymousResourceCollection
    {
        $records = $this->courseService->myCourses($request->user())->load('course');

        return UserCourseResource::collection($records);
    }

    public function start(Request $request, int $courseId): UserCourseResource
    {
        $enrollment = $this->courseService->startCourse($request->user(), $courseId)->load('course');

        return new UserCourseResource($enrollment);
    }

    public function show(Request $request, int $courseId): CourseResource
    {
        $course = $this->courseService->showCourse($request->user(), $courseId);

        return new CourseResource($course);
    }
}

