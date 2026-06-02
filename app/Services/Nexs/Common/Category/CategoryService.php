<?php

declare(strict_types=1);

namespace App\Services\Nexs\Common\Category;

use App\Models\Category;
use App\Services\Service;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CategoryService extends Service
{
    /**
     * Get list of categories. If search is blank, returns hierarchical tree.
     *
     * @param string|null $search
     * @param int $perPage
     * @return LengthAwarePaginator|Collection
     */
    public function index(?string $search, int $perPage): LengthAwarePaginator|Collection
    {
        if ($search !== null && $search !== '') {
            return Category::query()
                ->where('name', 'LIKE', "%{$search}%")
                ->orderBy('name')
                ->paginate($perPage);
        }

        // Return top level categories with children loaded (hierarchical)
        return Category::query()
            ->whereNull('parent_id')
            ->with(['children'])
            ->orderBy('name')
            ->get();
    }

    /**
     * Get specific category detail
     *
     * @param int $id
     * @return Category
     */
    public function show(int $id): Category
    {
        return Category::query()->with(['children', 'parent'])->findOrFail($id);
    }
}
