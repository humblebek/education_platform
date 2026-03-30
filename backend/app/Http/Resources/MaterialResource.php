<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MaterialResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'module_id' => $this->module_id,
            'type' => $this->type,
            'title' => $this->title,
            'path' => $this->path,
            'meta' => $this->meta,
            'order' => $this->order,
        ];
    }
}

