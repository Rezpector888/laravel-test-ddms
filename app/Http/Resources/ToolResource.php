<?php

namespace App\Http\Resources;

use App\Models\Tools;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Tools
 */
class ToolResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'category' => [
                'id' => $this->category_id,
                'name' => $this->category?->name,
            ],
            'is_active' => $this->is_active,
        ];
    }
}
