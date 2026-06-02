<?php

declare(strict_types=1);

namespace App\Http\Resources\Nexs\NexsMall\Buyer\Order;

use App\Helpers\DateHelper;
use App\Models\Order;
use App\Http\Resources\Nexs\NexsMall\Seller\Product\ProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Order $resource */
        $resource = $this->resource;

        $formattedItems = [];
        if ($this->relationLoaded('items')) {
            foreach ($resource->items as $item) {
                $formattedItems[] = [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'variant_id' => $item->variant_id,
                    'item_total' => $item->price * $item->quantity,
                    'product' => new ProductResource($item->product),
                ];
            }
        }

        return [
            'id' => $resource->id,
            'user_id' => $resource->user_id,
            'address_id' => $resource->address_id,
            'status' => $resource->status->value,
            'status_label' => $resource->status->name,
            'total_amount' => $resource->total_amount,
            'items' => $formattedItems,
            'created_at' => DateHelper::formatDate($resource->created_at),
        ];
    }
}
