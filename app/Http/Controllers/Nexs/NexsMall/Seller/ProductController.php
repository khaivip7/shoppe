<?php

declare(strict_types=1);

namespace App\Http\Controllers\Nexs\NexsMall\Seller;

use App\Http\Controllers\Nexs\BaseController;
use App\Http\Requests\Nexs\NexsMall\Seller\Product\CreateProductRequest;
use App\Http\Requests\Nexs\NexsMall\Seller\Product\UpdateProductRequest;
use App\Http\Resources\Nexs\NexsMall\Seller\Product\ProductCollection;
use App\Http\Resources\Nexs\NexsMall\Seller\Product\ProductResource;
use App\Services\Nexs\NexsMall\Seller\Product\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends BaseController
{


    /**
     * Get list of seller products
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $data = ProductService::getInstance()
            ->withUser($this->guard()->user())
            ->index(
                $this->getSearch($request),
                $this->getPerPage($request)
            );

        return $this->sendSuccessResponse(
            new ProductCollection($data)
        );
    }

    /**
     * Get product detail (Seller perspective)
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $data = ProductService::getInstance()
            ->withUser($this->guard()->user())
            ->show($id);

        return $this->sendSuccessResponse(
            new ProductResource($data)
        );
    }

    /**
     * Create new product
     *
     * @param CreateProductRequest $request
     * @return JsonResponse
     */
    public function store(CreateProductRequest $request): JsonResponse
    {
        $product = ProductService::getInstance()
            ->withUser($this->guard()->user())
            ->store($request->validated());

        return $this->sendSuccessResponse(
            new ProductResource($product),
            __('response.product.created')
        );
    }

    /**
     * Update product
     *
     * @param UpdateProductRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateProductRequest $request, int $id): JsonResponse
    {
        $product = ProductService::getInstance()
            ->withUser($this->guard()->user())
            ->update($id, $request->validated());

        return $this->sendSuccessResponse(
            new ProductResource($product),
            __('response.product.updated')
        );
    }

    /**
     * Delete product
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        ProductService::getInstance()
            ->withUser($this->guard()->user())
            ->destroy($id);

        return $this->sendSuccessResponse(
            null,
            __('response.product.deleted')
        );
    }
}
