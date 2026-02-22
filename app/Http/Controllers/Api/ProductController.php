<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Single product API: full details, categories, variants, role-based pricing.
 */
class ProductController extends Controller
{
    public function __construct(
        private AuthService $authService,
        private ProductService $productService
    ) {}

    /**
     * GET /api/products/{identifier} – product by ID or slug.
     */
    public function show(Request $request, string $identifier): JsonResponse
    {
        $product = $this->productService->findBySlugOrId($identifier);
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        $data = $this->authService->userFromToken($request->bearerToken());
        $loggedIn = $data !== null;
        $role = $data['role'] ?? 'customer';

        if (!$this->productService->isVisible($product, $loggedIn)) {
            return response()->json([
                'success' => false,
                'message' => 'This product is in a protected category. Please login to view.',
            ], 403);
        }

        $productData = $this->productService->buildProductResponse($product, $loggedIn, $role);

        return response()->json([
            'success' => true,
            'logged_in' => $loggedIn,
            'user_role' => $loggedIn ? $role : null,
            'product' => $productData,
        ], 200);
    }
}
