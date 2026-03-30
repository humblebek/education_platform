<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    public function update(Request $request): UserResource
    {
        $user = $request->user();

        $data = $request->validate([
            'first_name' => ['sometimes', 'string', 'max:100'],
            'last_name' => ['sometimes', 'string', 'max:100'],
            'email' => ['sometimes', 'email'],
            'gender' => ['sometimes', 'string', 'max:20'],
            'image_path' => ['sometimes', 'string', 'max:255'],
            'group' => ['sometimes', 'string', 'max:50'],
            'course_level' => ['sometimes', 'string', 'max:50'],
        ]);

        $user->fill($data)->save();

        return new UserResource($user->refresh());
    }
}

