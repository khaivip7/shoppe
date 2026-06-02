<?php

declare(strict_types=1);

namespace App\Http\Controllers\Nexs\NexsMall\Seller;

use App\Http\Controllers\Nexs\BaseController;
use App\Http\Resources\Nexs\NexsMall\Buyer\Order\OrderCollection;
use App\Http\Resources\Nexs\NexsMall\Buyer\Order\OrderResource;
use App\Services\Nexs\NexsMall\Buyer\Order\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends BaseController
{


    /**
     * List incoming orders for the seller's shop
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $data = OrderService::getInstance()
            ->withUser($this->guard()->user())
            ->sellerIndex($this->getPerPage($request));

        return $this->sendSuccessResponse(
            new OrderCollection($data)
        );
    }

    /**
     * Get order details for seller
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
     * Update order status (ship, deliver, cancel)
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'status' => ['required', 'integer'],
        ]);

        $status = (int) $request->input('status');

        $order = OrderService::getInstance()
            ->withUser($this->guard()->user())
            ->updateStatus($id, $status);

        return $this->sendSuccessResponse(
            new OrderResource($order),
            __('response.order.updated')
        );
    }
}
