<?php

declare(strict_types=1);

namespace App\Services\Nexs\NexsMall\Buyer\Order;

use App\Enum\Order\OrderStatus;
use App\Exceptions\InputException;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Shop;
use App\Services\Nexs\NexsMall\Buyer\Cart\CartService;
use App\Services\Service;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService extends Service
{
    /**
     * Get buyer orders
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function buyerIndex(int $perPage): LengthAwarePaginator
    {
        return Order::query()
            ->where('user_id', $this->user->id)
            ->with(['items.product', 'address'])
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    /**
     * Get specific order detail (Buyer/Seller)
     *
     * @param int $id
     * @return Order
     * @throws InputException
     */
    public function show(int $id): Order
    {
        $order = Order::query()
            ->with(['items.product.shop', 'address'])
            ->find($id);

        if (!$order) {
            throw new InputException(__('response.order.not_found'));
        }

        // Auth guard: Buyer owns order or user owns one of the shops containing order products
        if ($order->user_id === $this->user->id) {
            return $order;
        }

        // Seller check
        $sellerShop = Shop::query()->where('user_id', $this->user->id)->first();
        if ($sellerShop) {
            $hasProductInShop = $order->items()->whereHas('product', function ($q) use ($sellerShop) {
                $q->where('shop_id', $sellerShop->id);
            })->exists();

            if ($hasProductInShop) {
                return $order;
            }
        }

        throw new InputException(__('response.unauthorized'));
    }

    /**
     * Checkout the user's cart to place an order
     *
     * @param array $data
     * @return Order
     * @throws InputException
     */
    public function checkout(array $data): Order
    {
        $addressId = (int) $data['address_id'];
        
        // 1. Get user cart and verify it is not empty
        $cart = CartService::getInstance()->withUser($this->user)->show();
        if ($cart->items->isEmpty()) {
            throw new InputException(__('response.cart.empty'));
        }

        DB::beginTransaction();
        try {
            // 2. Compute total amount & check stock
            $totalAmount = 0;
            $itemsToCreate = [];

            foreach ($cart->items as $cartItem) {
                $product = Product::query()->lockForUpdate()->find($cartItem->product_id);

                if (!$product || !$product->active) {
                    throw new InputException(__('response.product.not_found'));
                }

                if ($product->stock < $cartItem->quantity) {
                    throw new InputException(__('response.product.insufficient_stock'));
                }

                // Subtract stock
                $product->update([
                    'stock' => $product->stock - $cartItem->quantity,
                ]);

                $price = $product->price;
                $itemTotal = $price * $cartItem->quantity;
                $totalAmount += $itemTotal;

                $itemsToCreate[] = [
                    'product_id' => $product->id,
                    'quantity' => $cartItem->quantity,
                    'price' => $price,
                    'variant_id' => $cartItem->variant_id,
                ];
            }

            // 3. Create the order
            $order = Order::query()->create([
                'user_id' => $this->user->id,
                'address_id' => $addressId,
                'status' => OrderStatus::PENDING,
                'total_amount' => $totalAmount,
            ]);

            // 4. Create order items
            foreach ($itemsToCreate as $itemData) {
                $itemData['order_id'] = $order->id;
                OrderItem::query()->create($itemData);
            }

            // 5. Clear cart
            CartService::getInstance()->withUser($this->user)->clear();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage(), [$e]);
            if ($e instanceof InputException) {
                throw $e;
            }
            throw new InputException(__('response.error_message'));
        }

        return $order->load(['items.product']);
    }

    /**
     * Cancel an order (Buyer)
     *
     * @param int $id
     * @return Order
     * @throws InputException
     */
    public function cancel(int $id): Order
    {
        $order = $this->show($id);

        if ($order->user_id !== $this->user->id) {
            throw new InputException(__('response.unauthorized'));
        }

        if ($order->status !== OrderStatus::PENDING) {
            throw new InputException(__('response.order.cannot_cancel'));
        }

        DB::beginTransaction();
        try {
            // Restore inventory stock
            foreach ($order->items as $item) {
                $product = Product::query()->lockForUpdate()->find($item->product_id);
                if ($product) {
                    $product->update([
                        'stock' => $product->stock + $item->quantity,
                    ]);
                }
            }

            $order->update([
                'status' => OrderStatus::CANCELLED,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage(), [$e]);
            throw new InputException(__('response.error_message'));
        }

        return $order;
    }

    /**
     * List incoming orders for the seller's shop
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     * @throws InputException
     */
    public function sellerIndex(int $perPage): LengthAwarePaginator
    {
        $shop = Shop::query()->where('user_id', $this->user->id)->first();
        if (!$shop) {
            throw new InputException(__('response.shop.not_found'));
        }

        // Return orders containing products from this seller's shop
        return Order::query()
            ->whereHas('items.product', function ($q) use ($shop) {
                $q->where('shop_id', $shop->id);
            })
            ->with(['items' => function ($query) use ($shop) {
                $query->whereHas('product', function ($q) use ($shop) {
                    $q->where('shop_id', $shop->id);
                })->with('product');
            }, 'address'])
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    /**
     * Update order status (Seller)
     *
     * @param int $orderId
     * @param int $statusValue
     * @return Order
     * @throws InputException
     */
    public function updateStatus(int $orderId, int $statusValue): Order
    {
        $order = $this->show($orderId);

        $newStatus = OrderStatus::from($statusValue);

        // Verify status state transition rules
        if ($newStatus === OrderStatus::CANCELLED && $order->status !== OrderStatus::PENDING) {
            throw new InputException(__('response.order.cannot_cancel'));
        }

        DB::beginTransaction();
        try {
            // If transition to cancelled, return inventory
            if ($newStatus === OrderStatus::CANCELLED) {
                foreach ($order->items as $item) {
                    $product = Product::query()->lockForUpdate()->find($item->product_id);
                    if ($product) {
                        $product->update([
                            'stock' => $product->stock + $item->quantity,
                        ]);
                    }
                }
            }

            $order->update([
                'status' => $newStatus,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage(), [$e]);
            throw new InputException(__('response.error_message'));
        }

        return $order;
    }
}
