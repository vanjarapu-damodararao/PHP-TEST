<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

/**
 * Single product API: full details, categories, variants, role-based pricing and stock.
 * Guest: customer price only. Logged in: price tier for user role.
 */
class ProductService
{
    /**
     * Find product by ID or slug (post_name).
     */
    public function findBySlugOrId(string $identifier): ?Product
    {
        $product = Product::products()
            ->published()
            ->where(function ($q) use ($identifier) {
                $q->where('ID', $identifier)->orWhere('post_name', $identifier);
            })
            ->first();
        return $product;
    }

    /**
     * Check if product is visible to guest (public category) or logged-in (public + protected).
     */
    public function isVisible(Product $product, bool $loggedIn): bool
    {
        return $product->isVisibleToUser($loggedIn);
    }

    /**
     * Build full product response: base data, categories, variants, prices by role.
     * Guest: only customer price. Logged in: applied role price + optional tier_prices.
     */
    public function buildProductResponse(Product $product, bool $loggedIn, string $role = 'customer'): array
    {
        $categories = $product->getProductCategories()->map(function ($c) {
            return [
                'id' => $c->term_id,
                'name' => $c->name,
                'slug' => $c->slug,
                'visibility' => $c->visibility,
            ];
        })->values()->all();

        $price = $product->getPriceByRole($role);
        $stock = $product->getStock();
        $stockStatus = $product->getStockStatus();

        $data = [
            'id' => $product->ID,
            'title' => $product->post_title,
            'slug' => $product->post_name,
            'description' => $product->post_content ?? '',
            'price' => $price,
            'stock' => $stock,
            'stock_status' => $stockStatus,
            'role_applied' => $role,
            'categories' => $categories,
            'type' => 'simple',
        ];

        if ($loggedIn) {
            $data['tier_prices'] = [
                'customer' => $product->getPriceByRole('customer'),
                'silver' => $product->getPriceByRole('silver'),
                'gold' => $product->getPriceByRole('gold'),
            ];
        } else {
            $data['pricing_note'] = 'Guest: customer price shown. Login to see tier pricing.';
        }

        $variants = $product->variants()->get();
        if ($variants->isNotEmpty()) {
            $data['type'] = 'variable';
            $data['variants'] = $variants->map(function ($v) use ($role) {
                return [
                    'id' => $v->ID,
                    'title' => $v->post_title,
                    'attribute' => $v->post_excerpt ?? '',
                    'price' => $v->getPriceByRole($role),
                    'stock' => $v->getStock(),
                    'stock_status' => $v->getStockStatus(),
                ];
                })->values()->all();
        }

        return $data;
    }
}
