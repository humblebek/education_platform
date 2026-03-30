<?php

namespace App\Http\Resources;

use App\Enums\ModuleProgressStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ModuleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'course_id' => $this->course_id,
            'title' => $this->title,
            'description' => $this->description,
            'video_url' => $this->video_url,
            'presentation_path' => $this->presentation_path,
            'pass_percentage' => $this->pass_percentage,
            'order' => $this->order,
            'is_active' => $this->is_active,
            'materials' => MaterialResource::collection($this->whenLoaded('materials')),
            'tests' => TestResource::collection($this->whenLoaded('tests')),
            'user_progress' => new UserModuleProgressResource($this->whenLoaded('userProgress')),
        ];
    }
}

