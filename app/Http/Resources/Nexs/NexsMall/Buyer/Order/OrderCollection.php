<?php

declare(strict_types=1);

namespace App\Http\Resources\Nexs\NexsMall\Buyer\Order;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class OrderCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => OrderResource::collection($this->collection),
            'per_page' => $this->perPage(),
            'total_page' => $this->lastPage(),
            'current_page' => $this->currentPage(),
            'total' => $this->total(),
        ];
    }
}
