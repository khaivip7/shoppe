<?php

declare(strict_types=1);

namespace App\Services\Nexs\NexsMall\Buyer\Cart;

use App\Exceptions\InputException;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CartService extends Service
{
    /**
     * Get or create the cart for the current user
     *
     * @return Cart
     */
    public function getOrCreateCart(): Cart
    {
        $cart = Cart::query()->where('user_id', $this->user->id)->first();

        if (!$cart) {
            $cart = Cart::query()->create([
                'user_id' => $this->user->id,
            ]);
        }

        return $cart;
    }

    /**
     * Show cart details for current user
     *
     * @return Cart
     */
    public function show(): Cart
    {
        $cart = $this->getOrCreateCart();
        
        $cart->load(['items.product.shop']);

        return $cart;
    }

    /**
     * Add a product to the cart
     *
     * @param array $data
     * @return CartItem
     * @throws InputException
     */
    public function store(array $data): CartItem
    {
        $cart = $this->getOrCreateCart();
        $productId = (int) $data['product_id'];
        $quantity = (int) $data['quantity'];
        $variantId = isset($data['variant_id']) ? (int) $data['variant_id'] : null;

        $product = Product::query()->where('active', true)->find($productId);
        if (!$product) {
            throw new InputException(__('response.product.not_found'));
        }

        // Validate stock
        if ($product->stock < $quantity) {
            throw new InputException(__('response.product.insufficient_stock'));
        }

        DB::beginTransaction();
        try {
            // Check if item already exists in cart
            $item = CartItem::query()
                ->where('cart_id', $cart->id)
                ->where('product_id', $productId)
                ->where('variant_id', $variantId)
                ->first();

            if ($item) {
                $newQuantity = $item->quantity + $quantity;
                if ($product->stock < $newQuantity) {
                    throw new InputException(__('response.product.insufficient_stock'));
                }
                $item->update(['quantity' => $newQuantity]);
            } else {
                $item = CartItem::query()->create([
                    'cart_id' => $cart->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'variant_id' => $variantId,
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage(), [$e]);
            if ($e instanceof InputException) {
                throw $e;
            }
            throw new InputException(__('response.error_message'));
        }

        return $item;
    }

    /**
     * Update quantity of a cart item
     *
     * @param int $itemId
     * @param array $data
     * @return CartItem
     * @throws InputException
     */
    public function update(int $itemId, array $data): CartItem
    {
        $cart = $this->getOrCreateCart();
        $quantity = (int) $data['quantity'];

        $item = CartItem::query()
            ->where('cart_id', $cart->id)
            ->with(['product'])
            ->find($itemId);

        if (!$item) {
            throw new InputException(__('response.cart.item_not_found'));
        }

        if ($item->product->stock < $quantity) {
            throw new InputException(__('response.product.insufficient_stock'));
        }

        DB::beginTransaction();
        try {
            $item->update(['quantity' => $quantity]);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage(), [$e]);
            throw new InputException(__('response.error_message'));
        }

        return $item;
    }

    /**
     * Remove item from cart
     *
     * @param int $itemId
     * @return void
     * @throws InputException
     */
    public function destroy(int $itemId): void
    {
        $cart = $this->getOrCreateCart();

        $item = CartItem::query()
            ->where('cart_id', $cart->id)
            ->find($itemId);

        if (!$item) {
            throw new InputException(__('response.cart.item_not_found'));
        }

        DB::beginTransaction();
        try {
            $item->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage(), [$e]);
            throw new InputException(__('response.error_message'));
        }
    }

    /**
     * Clear all items in the cart
     *
     * @return void
     */
    public function clear(): void
    {
        $cart = $this->getOrCreateCart();

        DB::beginTransaction();
        try {
            CartItem::query()->where('cart_id', $cart->id)->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage(), [$e]);
        }
    }
}
