<?php

declare(strict_types=1);

namespace App\Http\Resources\Nexs\NexsMall\Buyer\Cart;

use App\Models\Cart;
use App\Http\Resources\Nexs\NexsMall\Seller\Product\ProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Cart $resource */
        $resource = $this->resource;

        $items = $resource->items;
        $formattedItems = [];
        $subtotal = 0;

        foreach ($items as $item) {
            $itemTotal = $item->product->price * $item->quantity;
            $subtotal += $itemTotal;

            $formattedItems[] = [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'variant_id' => $item->variant_id,
                'item_total' => $itemTotal,
                'product' => new ProductResource($item->product),
            ];
        }

        return [
            'id' => $resource->id,
            'user_id' => $resource->user_id,
            'items' => $formattedItems,
            'subtotal' => $subtotal,
        ];
    }
}
