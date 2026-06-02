<?php

declare(strict_types=1);

namespace App\Services\Nexs\NexsMall\Seller\Shop;

use App\Exceptions\InputException;
use App\Models\Shop;
use App\Services\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ShopService extends Service
{
    /**
     * Get the authenticated user's shop or throw exception
     *
     * @return Shop
     * @throws InputException
     */
    public function showCurrent(): Shop
    {
        $shop = Shop::query()->where('user_id', $this->user->id)->first();

        if (!$shop) {
            throw new InputException(__('response.shop.not_found'));
        }

        return $shop;
    }

    /**
     * Register a new shop
     *
     * @param array $data
     * @return Shop
     * @throws InputException
     */
    public function store(array $data): Shop
    {
        // Guard: A user can only own one shop
        $existing = Shop::query()->where('user_id', $this->user->id)->first();
        if ($existing) {
            throw new InputException(__('response.shop.already_exists'));
        }

        DB::beginTransaction();
        try {
            $shop = Shop::query()->create([
                'user_id' => $this->user->id,
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'] ?? null,
                'logo' => $data['logo'] ?? null,
                'banner' => $data['banner'] ?? null,
                'rating' => 5, // Default starting rating
                'followers' => 0,
                'active' => true,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage(), [$e]);
            throw new InputException(__('response.error_message'));
        }

        return $shop;
    }

    /**
     * Update current shop
     *
     * @param int $id
     * @param array $data
     * @return Shop
     * @throws InputException
     */
    public function update(int $id, array $data): Shop
    {
        $shop = $this->showCurrent();

        // Guard: verify that the user owns this shop
        if ($shop->id !== $id) {
            throw new InputException(__('response.unauthorized'));
        }

        DB::beginTransaction();
        try {
            $shop->update([
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'] ?? $shop->description,
                'logo' => $data['logo'] ?? $shop->logo,
                'banner' => $data['banner'] ?? $shop->banner,
                'active' => isset($data['active']) ? (bool) $data['active'] : $shop->active,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage(), [$e]);
            throw new InputException(__('response.error_message'));
        }

        return $shop;
    }
}
