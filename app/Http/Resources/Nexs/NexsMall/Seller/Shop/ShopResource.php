<?php

declare(strict_types=1);

namespace App\Http\Resources\Nexs\NexsMall\Seller\Shop;

use App\Helpers\FileHelper;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShopResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Shop $resource */
        $resource = $this->resource;

        return [
            'id' => $resource->id,
            'user_id' => $resource->user_id,
            'name' => $resource->name,
            'slug' => $resource->slug,
            'description' => $resource->description,
            'logo_url' => FileHelper::getAvatarUrl($resource->logo),
            'banner_url' => FileHelper::getFullUrl($resource->banner),
            'rating' => $resource->rating,
            'followers' => $resource->followers,
            'active' => (bool) $resource->active,
        ];
    }
}
