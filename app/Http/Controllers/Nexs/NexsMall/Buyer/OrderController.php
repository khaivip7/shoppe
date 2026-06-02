<?php

declare(strict_types=1);

namespace App\Http\Controllers\Nexs\NexsMall\Buyer;

use App\Http\Controllers\Nexs\BaseController;
use App\Http\Requests\Nexs\NexsMall\Buyer\Order\CheckoutRequest;
use App\Http\Resources\Nexs\NexsMall\Buyer\Order\OrderCollection;
use App\Http\Resources\Nexs\NexsMall\Buyer\Order\OrderResource;
use App\Services\Nexs\NexsMall\Buyer\Order\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends BaseController
{


    /**
     * Get list of user orders
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $data = OrderService::getInstance()
            ->withUser($this->guard()->user())
            ->buyerIndex($this->getPerPage($request));

        return $this->sendSuccessResponse(
            new OrderCollection($data)
        );
    }

    /**
     * Get detail of user order
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $data = OrderService::getInstance()
            ->withUser($this->guard()->user())
            ->show($id);

        return $this->sendSuccessResponse(
            new OrderResource($data)
        );
    }

    /**
     * Checkout user's cart to place an order
     *
     * @param CheckoutRequest $request
     * @return JsonResponse
     */
    public function store(CheckoutRequest $request): JsonResponse
    {
        $order = OrderService::getInstance()
            ->withUser($this->guard()->user())
            ->checkout($request->validated());

        return $this->sendSuccessResponse(
            new OrderResource($order),
            __('response.order.created')
        );
    }

    /**
     * Cancel a pending order
     *
     * @param int $id
     * @return JsonResponse
     */
    public function cancel(int $id): JsonResponse
    {
        $order = OrderService::getInstance()
            ->withUser($this->guard()->user())
            ->cancel($id);

        return $this->sendSuccessResponse(
            new OrderResource($order),
            __('response.order.cancelled')
        );
    }
}
