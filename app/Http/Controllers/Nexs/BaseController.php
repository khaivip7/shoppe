<?php

declare(strict_types=1);

namespace App\Http\Controllers\Nexs;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;

abstract class BaseController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be applied to the controller.
     *
     * @return array
     */
    public static function middleware(): array
    {
        return ['auth'];
    }

    /**
     * Get authentication guard
     *
     * @return \Illuminate\Contracts\Auth\Guard|\Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard();
    }

    /**
     * Send a successful JSON response
     *
     * @param mixed $data
     * @param string|null $message
     * @param int $status
     * @return JsonResponse
     */
    protected function sendSuccessResponse(mixed $data = null, ?string $message = null, int $status = 200): JsonResponse
    {
        $response = [
            'success' => true,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        if ($message !== null) {
            $response['message'] = $message;
        }

        return response()->json($response, $status);
    }

    /**
     * Send an error JSON response
     *
     * @param string $message
     * @param int $status
     * @return JsonResponse
     */
    protected function sendErrorResponse(string $message, int $status = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], $status);
    }

    /**
     * Get search term from request
     *
     * @param Request $request
     * @return string|null
     */
    protected function getSearch(Request $request): ?string
    {
        return $request->input('search');
    }

    /**
     * Get per page pagination parameter
     *
     * @param Request $request
     * @return int
     */
    protected function getPerPage(Request $request): int
    {
        return (int) $request->input('per_page', 15);
    }

    /**
     * Get current page pagination parameter
     *
     * @param Request $request
     * @return int
     */
    protected function getPage(Request $request): int
    {
        return (int) $request->input('page', 1);
    }

    /**
     * Convert request parameters to array format
     *
     * @param Request $request
     * @return array
     */
    protected function convertRequest(Request $request): array
    {
        return $request->all();
    }
}
