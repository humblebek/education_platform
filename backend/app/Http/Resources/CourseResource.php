<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'pass_percentage' => $this->pass_percentage,
            'order' => $this->order,
            'is_active' => $this->is_active,
            'modules_count' => $this->when(isset($this->modules_count), $this->modules_count),
            'modules' => ModuleResource::collection($this->whenLoaded('modules')),
        ];
    }
}

