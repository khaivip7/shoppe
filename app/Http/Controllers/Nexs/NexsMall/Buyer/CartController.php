<?php

declare(strict_types=1);

namespace App\Http\Controllers\Nexs\NexsMall\Buyer;

use App\Http\Controllers\Nexs\BaseController;
use App\Http\Requests\Nexs\NexsMall\Buyer\Cart\AddToCartRequest;
use App\Http\Requests\Nexs\NexsMall\Buyer\Cart\UpdateCartItemRequest;
use App\Http\Resources\Nexs\NexsMall\Buyer\Cart\CartResource;
use App\Services\Nexs\NexsMall\Buyer\Cart\CartService;
use Illuminate\Http\JsonResponse;

class CartController extends BaseController
{


    /**
     * Get details of user's shopping cart
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $cart = CartService::getInstance()
            ->withUser($this->guard()->user())
            ->show();

        return $this->sendSuccessResponse(
            new CartResource($cart)
        );
    }

    /**
     * Add product to shopping cart
     *
     * @param AddToCartRequest $request
     * @return JsonResponse
     */
    public function store(AddToCartRequest $request): JsonResponse
    {
        CartService::getInstance()
            ->withUser($this->guard()->user())
            ->store($request->validated());

        return $this->sendSuccessResponse(
            null,
            __('response.cart.added')
        );
    }

    /**
     * Update quantity of a cart item
     *
     * @param UpdateCartItemRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateCartItemRequest $request, int $id): JsonResponse
    {
        CartService::getInstance()
            ->withUser($this->guard()->user())
            ->update($id, $request->validated());

        return $this->sendSuccessResponse(
            null,
            __('response.cart.updated')
        );
    }

    /**
     * Remove item from cart
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        CartService::getInstance()
            ->withUser($this->guard()->user())
            ->destroy($id);

        return $this->sendSuccessResponse(
            null,
            __('response.cart.deleted')
        );
    }

    /**
     * Clear all items in cart
     *
     * @return JsonResponse
     */
    public function clear(): JsonResponse
    {
        CartService::getInstance()
            ->withUser($this->guard()->user())
            ->clear();

        return $this->sendSuccessResponse(
            null,
            __('response.cart.cleared')
        );
    }
}
