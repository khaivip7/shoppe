<?php

declare(strict_types=1);

namespace App\Http\Controllers\Nexs\NexsMall\Seller;

use App\Http\Controllers\Nexs\BaseController;
use App\Http\Requests\Nexs\NexsMall\Seller\Shop\CreateShopRequest;
use App\Http\Requests\Nexs\NexsMall\Seller\Shop\UpdateShopRequest;
use App\Http\Resources\Nexs\NexsMall\Seller\Shop\ShopResource;
use App\Services\Nexs\NexsMall\Seller\Shop\ShopService;
use Illuminate\Http\JsonResponse;

class ShopController extends BaseController
{


    /**
     * Get details of the current user's shop
     *
     * @return JsonResponse
     */
    public function show(): JsonResponse
    {
        $shop = ShopService::getInstance()
            ->withUser($this->guard()->user())
            ->showCurrent();

        return $this->sendSuccessResponse(
            new ShopResource($shop)
        );
    }

    /**
     * Create/Register a new shop
     *
     * @param CreateShopRequest $request
     * @return JsonResponse
     */
    public function store(CreateShopRequest $request): JsonResponse
    {
        $shop = ShopService::getInstance()
            ->withUser($this->guard()->user())
            ->store($request->validated());

        return $this->sendSuccessResponse(
            new ShopResource($shop),
            __('response.shop.created')
        );
    }

    /**
     * Update current shop details
     *
     * @param UpdateShopRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateShopRequest $request, int $id): JsonResponse
    {
        $shop = ShopService::getInstance()
            ->withUser($this->guard()->user())
            ->update($id, $request->validated());

        return $this->sendSuccessResponse(
            new ShopResource($shop),
            __('response.shop.updated')
        );
    }
}
