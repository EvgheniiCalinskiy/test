<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'order_number' => $this->resource->order_number,
            'status' => $this->resource->status,
            'total_amount' => $this->resource->total_amount,
            'tags' => $this->when($this->resource->tags->count(), TagResource::collection($this->resource->tags)),
            'items' => OrderItemResource::collection($this->resource->items)
        ];
    }
}
