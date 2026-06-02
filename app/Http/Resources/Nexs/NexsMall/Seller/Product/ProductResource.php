<?php

declare(strict_types=1);

namespace App\Http\Resources\Nexs\NexsMall\Seller\Product;

use App\Models\Product;
use App\Http\Resources\Nexs\Common\Category\CategoryResource;
use App\Http\Resources\Nexs\NexsMall\Seller\Shop\ShopResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Product $resource */
        $resource = $this->resource;

        return [
            'id' => $resource->id,
            'category_id' => $resource->category_id,
            'shop_id' => $resource->shop_id,
            'name' => $resource->name,
            'slug' => $resource->slug,
            'description' => $resource->description,
            'price' => $resource->price,
            'stock' => $resource->stock,
            'active' => (bool) $resource->active,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'shop' => new ShopResource($this->whenLoaded('shop')),
        ];
    }
}
