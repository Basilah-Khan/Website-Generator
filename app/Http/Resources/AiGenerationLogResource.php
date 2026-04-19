<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AiGenerationLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'website_id' => $this->website_id,
            'prompt'     => $this->prompt,
            'response'   => $this->response,
            'created_at' => $this->created_at->toISOString(),
        ];
    }
}
