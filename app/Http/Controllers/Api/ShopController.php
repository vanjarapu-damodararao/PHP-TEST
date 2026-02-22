<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use App\Services\ShopService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Shop page API: categories and products with visibility and role-based pricing.
 */
class ShopController extends Controller
{
    public function __construct(
        private AuthService $authService,
        private ShopService $shopService
    ) {}

    /**
     * GET /api/shop – list visible categories and products.
     */
    public function index(Request $request): JsonResponse
    {
        $data = $this->authService->userFromToken($request->bearerToken());
        $loggedIn = $data !== null;
        $role = $data['role'] ?? 'customer';

        $categories = $this->shopService->getCategories($loggedIn);
        $products = $this->shopService->getProducts($loggedIn, $role);

        return response()->json([
            'success' => true,
            'logged_in' => $loggedIn,
            'user_role' => $loggedIn ? $role : null,
            'data' => [
                'categories' => $categories,
                'products' => $products,
            ],
        ], 200);
    }

    /**
     * GET /api/shop/category/{categoryId} – products in category (visibility enforced).
     */
    public function getByCategory(Request $request, int $categoryId): JsonResponse
    {
        $data = $this->authService->userFromToken($request->bearerToken());
        $loggedIn = $data !== null;
        $role = $data['role'] ?? 'customer';

        $result = $this->shopService->getProductsByCategory($categoryId, $loggedIn, $role);

        if ($result === null) {
            return response()->json([
                'success' => false,
                'message' => $loggedIn ? 'Category not found' : 'This category is protected. Please login to view.',
            ], $loggedIn ? 404 : 403);
        }

        return response()->json([
            'success' => true,
            'category' => $result['category'],
            'products' => $result['products'],
        ], 200);
    }
}
