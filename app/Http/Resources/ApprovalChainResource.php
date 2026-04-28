<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApprovalChainResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'feature' => $this->feature?->name,
            'unit' => [
                'name' => $this->unit?->name,
                'type' => $this->unit?->type,
            ],
        ];
    }
}
