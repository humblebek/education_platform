<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserModuleProgressResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        if (! $this->resource) {
            return [];
        }

        return [
            'status' => $this->status,
            'score' => $this->score,
            'attempts' => $this->attempts,
            'unlocked_at' => $this->unlocked_at,
            'completed_at' => $this->completed_at,
            'last_attempt_at' => $this->last_attempt_at,
        ];
    }
}

