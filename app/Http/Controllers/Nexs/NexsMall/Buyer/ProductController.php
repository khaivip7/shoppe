<?php

declare(strict_types=1);

namespace App\Http\Controllers\Nexs\NexsMall\Buyer;

use App\Http\Controllers\Nexs\BaseController;
use App\Http\Resources\Nexs\NexsMall\Seller\Product\ProductCollection;
use App\Http\Resources\Nexs\NexsMall\Seller\Product\ProductResource;
use App\Services\Nexs\NexsMall\Seller\Product\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends BaseController
{
    /**
     * Get the middleware that should be applied to the controller.
     *
     * @return array
     */
    public static function middleware(): array
    {
        return [];
    }

    /**
     * Get list of active products for buyers
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $categoryId = $request->has('category_id') ? (int) $request->input('category_id') : null;

        $data = ProductService::getInstance()
            ->buyerIndex(
                $this->getSearch($request),
                $categoryId,
                $this->getPerPage($request)
            );

        return $this->sendSuccessResponse(
            new ProductCollection($data)
        );
    }

    /**
     * Get detail of active product for buyers
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $data = ProductService::getInstance()
            ->buyerShow($id);

        return $this->sendSuccessResponse(
            new ProductResource($data)
        );
    }
}
