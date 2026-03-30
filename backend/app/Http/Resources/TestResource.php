<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'module_id' => $this->module_id,
            'question' => $this->question,
            'order' => $this->order,
            'answers' => TestAnswerResource::collection($this->whenLoaded('answers')),
        ];
    }
}

