<?php

declare(strict_types=1);

namespace App\Http\Resources\Nexs\Common\Category;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\AbstractPaginator;

class CategoryCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if ($this->resource instanceof AbstractPaginator) {
            return [
                'data' => CategoryResource::collection($this->collection),
                'per_page' => $this->resource->perPage(),
                'total_page' => $this->resource->lastPage(),
                'current_page' => $this->resource->currentPage(),
                'total' => $this->resource->total(),
            ];
        }

        return [
            'data' => CategoryResource::collection($this->collection),
        ];
    }
}
