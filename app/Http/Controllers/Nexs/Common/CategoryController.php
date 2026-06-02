<?php

declare(strict_types=1);

namespace App\Http\Controllers\Nexs\Common;

use App\Http\Controllers\Nexs\BaseController;
use App\Http\Resources\Nexs\Common\Category\CategoryCollection;
use App\Http\Resources\Nexs\Common\Category\CategoryResource;
use App\Services\Nexs\Common\Category\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends BaseController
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
     * Get list of categories
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $data = CategoryService::getInstance()
            ->index(
                $this->getSearch($request),
                $this->getPerPage($request)
            );

        return $this->sendSuccessResponse(
            new CategoryCollection($data)
        );
    }

    /**
     * Get category detail
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $data = CategoryService::getInstance()->show($id);

        return $this->sendSuccessResponse(
            new CategoryResource($data)
        );
    }
}
