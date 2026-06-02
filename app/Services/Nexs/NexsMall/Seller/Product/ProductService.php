<?php

declare(strict_types=1);

namespace App\Services\Nexs\NexsMall\Seller\Product;

use App\Exceptions\InputException;
use App\Models\Product;
use App\Models\Shop;
use App\Services\Service;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductService extends Service
{
    /**
     * Helper to resolve the active seller's shop
     *
     * @return Shop
     * @throws InputException
     */
    protected function getSellerShop(): Shop
    {
        $shop = Shop::query()->where('user_id', $this->user->id)->first();
        if (!$shop) {
            throw new InputException(__('response.shop.not_found'));
        }
        return $shop;
    }

    /**
     * Listing products for the seller's shop
     *
     * @param string|null $search
     * @param int $perPage
     * @return LengthAwarePaginator
     * @throws InputException
     */
    public function index(?string $search, int $perPage): LengthAwarePaginator
    {
        $shop = $this->getSellerShop();

        $query = Product::query()
            ->where('shop_id', $shop->id)
            ->with(['category'])
            ->orderByDesc('created_at');

        if ($search !== null && $search !== '') {
            $query->where('name', 'LIKE', "%{$search}%");
        }

        return $query->paginate($perPage);
    }

    /**
     * Listing active products for buyers
     *
     * @param string|null $search
     * @param int|null $categoryId
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function buyerIndex(?string $search, ?int $categoryId, int $perPage): LengthAwarePaginator
    {
        $query = Product::query()
            ->where('active', true)
            ->with(['shop', 'category'])
            ->orderByDesc('created_at');

        if ($search !== null && $search !== '') {
            $query->where('name', 'LIKE', "%{$search}%");
        }

        if ($categoryId !== null) {
            $query->where('category_id', $categoryId);
        }

        return $query->paginate($perPage);
    }

    /**
     * Show seller product detail
     *
     * @param int $id
     * @return Product
     * @throws InputException
     */
    public function show(int $id): Product
    {
        $shop = $this->getSellerShop();

        $product = Product::query()
            ->where('shop_id', $shop->id)
            ->with(['category'])
            ->find($id);

        if (!$product) {
            throw new InputException(__('response.product.not_found'));
        }

        return $product;
    }

    /**
     * Show buyer product detail
     *
     * @param int $id
     * @return Product
     * @throws InputException
     */
    public function buyerShow(int $id): Product
    {
        $product = Product::query()
            ->where('active', true)
            ->with(['shop', 'category'])
            ->find($id);

        if (!$product) {
            throw new InputException(__('response.product.not_found'));
        }

        return $product;
    }

    /**
     * Create product
     *
     * @param array $data
     * @return Product
     * @throws InputException
     */
    public function store(array $data): Product
    {
        $shop = $this->getSellerShop();

        DB::beginTransaction();
        try {
            $product = Product::query()->create([
                'shop_id' => $shop->id,
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'] ?? null,
                'price' => $data['price'],
                'stock' => $data['stock'],
                'active' => isset($data['active']) ? (bool) $data['active'] : true,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage(), [$e]);
            throw new InputException(__('response.error_message'));
        }

        return $product;
    }

    /**
     * Update product
     *
     * @param int $id
     * @param array $data
     * @return Product
     * @throws InputException
     */
    public function update(int $id, array $data): Product
    {
        $product = $this->show($id);

        DB::beginTransaction();
        try {
            $product->update([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'] ?? $product->description,
                'price' => $data['price'],
                'stock' => $data['stock'],
                'active' => isset($data['active']) ? (bool) $data['active'] : $product->active,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage(), [$e]);
            throw new InputException(__('response.error_message'));
        }

        return $product;
    }

    /**
     * Delete product
     *
     * @param int $id
     * @return void
     * @throws InputException
     */
    public function destroy(int $id): void
    {
        $product = $this->show($id);

        DB::beginTransaction();
        try {
            $product->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage(), [$e]);
            throw new InputException(__('response.error_message'));
        }
    }
}
