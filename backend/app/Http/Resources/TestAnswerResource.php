<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestAnswerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'test_id' => $this->test_id,
            'answer_text' => $this->answer_text,
            'is_correct' => (bool) $this->is_correct,
            'order' => $this->order,
        ];
    }
}

