<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

/**
 * Shop page logic: visible categories and products, role-based pricing and stock.
 * Guest: public categories only. Logged in: public + protected.
 */
class ShopService
{
    /**
     * Get visible product_cat term_ids for guest (public only) or logged-in (public + protected).
     */
    public function getVisibleCategoryIds(bool $loggedIn): \Illuminate\Support\Collection
    {
        $termIds = Category::productCatTermIds();
        $visibilities = DB::table('wp_termmeta')
            ->whereIn('term_id', $termIds)
            ->where('meta_key', 'category_visibility')
            ->pluck('meta_value', 'term_id');

        return $termIds->filter(function ($id) use ($visibilities, $loggedIn) {
            $vis = $visibilities[$id] ?? 'public';
            return $vis === 'public' || ($loggedIn && $vis === 'protected');
        })->values();
    }

    /**
     * Get categories with visibility for shop listing.
     */
    public function getCategories(bool $loggedIn): array
    {
        $visibleIds = $this->getVisibleCategoryIds($loggedIn);
        if ($visibleIds->isEmpty()) {
            return [];
        }
        $terms = DB::table('wp_terms')->whereIn('term_id', $visibleIds)->get();
        $visibilities = DB::table('wp_termmeta')
            ->whereIn('term_id', $visibleIds)
            ->where('meta_key', 'category_visibility')
            ->pluck('meta_value', 'term_id');

        return $terms->map(function ($t) use ($visibilities) {
            return [
                'id' => $t->term_id,
                'name' => $t->name,
                'slug' => $t->slug,
                'visibility' => $visibilities[$t->term_id] ?? 'public',
            ];
        })->values()->all();
    }

    /**
     * Get products in visible categories with role-based price and stock.
     * Single query for products; bulk load postmeta for price/stock to avoid N+1.
     */
    public function getProducts(bool $loggedIn, string $role = 'customer'): array
    {
        $visibleCatIds = $this->getVisibleCategoryIds($loggedIn);
        if ($visibleCatIds->isEmpty()) {
            return [];
        }

        $termTaxonomyIds = DB::table('wp_term_taxonomy')
            ->where('taxonomy', 'product_cat')
            ->whereIn('term_id', $visibleCatIds)
            ->pluck('term_taxonomy_id');

        $productIds = DB::table('wp_term_relationships')
            ->whereIn('term_taxonomy_id', $termTaxonomyIds)
            ->pluck('object_id')
            ->unique()
            ->values();

        if ($productIds->isEmpty()) {
            return [];
        }

        $posts = DB::table('wp_posts')
            ->where('post_type', 'product')
            ->where('post_status', 'publish')
            ->whereIn('ID', $productIds)
            ->get()
            ->keyBy('ID');

        $metaRows = DB::table('wp_postmeta')
            ->whereIn('post_id', $productIds)
            ->whereIn('meta_key', [
                '_customer_price', '_silver_price', '_gold_price',
                '_regular_price', '_stock', '_stock_status',
            ])
            ->get();

        $metaByPost = $metaRows->groupBy('post_id')->map(function ($rows) {
            return $rows->pluck('meta_value', 'meta_key');
        });

        $priceKey = '_' . $role . '_price';

        $result = [];
        $variableProductIds = [];
        foreach ($posts as $post) {
            $meta = $metaByPost->get($post->ID, collect());
            $price = $meta->get($priceKey) ?? $meta->get('_regular_price');
            $priceVal = $price !== null ? (float) $price : 0;
            if ($priceVal == 0) {
                $variableProductIds[] = $post->ID;
            }
            $result[] = [
                'id' => $post->ID,
                'title' => $post->post_title,
                'slug' => $post->post_name,
                'description' => $post->post_excerpt ?? '',
                'price' => $priceVal,
                'stock' => (int) ($meta->get('_stock') ?? 0),
                'stock_status' => $meta->get('_stock_status') ?? 'instock',
                'role_applied' => $role,
            ];
        }

        // Variable products (e.g. 14): parent has no price; use min variant price and sum variant stock
        if (!empty($variableProductIds)) {
            $variantIds = DB::table('wp_posts')
                ->where('post_type', 'product_variation')
                ->where('post_status', 'publish')
                ->whereIn('post_parent', $variableProductIds)
                ->pluck('ID');
            if ($variantIds->isNotEmpty()) {
                $variantMeta = DB::table('wp_postmeta')
                    ->whereIn('post_id', $variantIds)
                    ->whereIn('meta_key', [$priceKey, '_regular_price', '_stock', '_stock_status'])
                    ->get()
                    ->groupBy('post_id')
                    ->map(fn ($rows) => $rows->pluck('meta_value', 'meta_key'));
                $variantByParent = DB::table('wp_posts')
                    ->whereIn('ID', $variantIds)
                    ->get()
                    ->groupBy('post_parent');
                foreach ($result as $i => $row) {
                    if ($row['price'] != 0) {
                        continue;
                    }
                    $variantIdsForProduct = $variantByParent->get($row['id'], collect())->pluck('ID');
                    $prices = [];
                    $stocks = 0;
                    foreach ($variantIdsForProduct as $vid) {
                        $vmeta = $variantMeta->get($vid, collect());
                        $p = $vmeta->get($priceKey) ?? $vmeta->get('_regular_price');
                        if ($p !== null) {
                            $prices[] = (float) $p;
                        }
                        $stocks += (int) ($vmeta->get('_stock') ?? 0);
                    }
                    $result[$i]['price'] = $prices ? min($prices) : 0;
                    $result[$i]['stock'] = $stocks;
                    $result[$i]['stock_status'] = $stocks > 0 ? 'instock' : ($result[$i]['stock_status'] ?? 'instock');
                }
            }
        }

        return $result;
    }

    /**
     * Get products in a single category (with visibility check).
     */
    public function getProductsByCategory(int $categoryId, bool $loggedIn, string $role = 'customer'): ?array
    {
        $visibleIds = $this->getVisibleCategoryIds($loggedIn);
        if (!$visibleIds->contains($categoryId)) {
            return null; // not visible
        }

        $termTax = DB::table('wp_term_taxonomy')
            ->where('term_id', $categoryId)
            ->where('taxonomy', 'product_cat')
            ->first();
        if (!$termTax) {
            return null;
        }

        $productIds = DB::table('wp_term_relationships')
            ->where('term_taxonomy_id', $termTax->term_taxonomy_id)
            ->pluck('object_id');

        if ($productIds->isEmpty()) {
            return [
                'category' => $this->getCategoryById($categoryId),
                'products' => [],
            ];
        }

        $posts = DB::table('wp_posts')
            ->where('post_type', 'product')
            ->where('post_status', 'publish')
            ->whereIn('ID', $productIds)
            ->get()
            ->keyBy('ID');

        $metaRows = DB::table('wp_postmeta')
            ->whereIn('post_id', $productIds)
            ->whereIn('meta_key', [
                '_customer_price', '_silver_price', '_gold_price',
                '_regular_price', '_stock', '_stock_status',
            ])
            ->get();
        $metaByPost = $metaRows->groupBy('post_id')->map(fn ($rows) => $rows->pluck('meta_value', 'meta_key'));

        $priceKey = '_' . $role . '_price';
        $products = [];
        $variableProductIds = [];
        foreach ($posts as $post) {
            $meta = $metaByPost->get($post->ID, collect());
            $price = $meta->get($priceKey) ?? $meta->get('_regular_price');
            $priceVal = $price !== null ? (float) $price : 0;
            if ($priceVal == 0) {
                $variableProductIds[] = $post->ID;
            }
            $products[] = [
                'id' => $post->ID,
                'title' => $post->post_title,
                'slug' => $post->post_name,
                'description' => $post->post_excerpt ?? '',
                'price' => $priceVal,
                'stock' => (int) ($meta->get('_stock') ?? 0),
                'stock_status' => $meta->get('_stock_status') ?? 'instock',
                'role_applied' => $role,
            ];
        }

        // Variable products: use min variant price and sum variant stock
        if (!empty($variableProductIds)) {
            $variantIds = DB::table('wp_posts')
                ->where('post_type', 'product_variation')
                ->where('post_status', 'publish')
                ->whereIn('post_parent', $variableProductIds)
                ->pluck('ID');
            if ($variantIds->isNotEmpty()) {
                $variantMeta = DB::table('wp_postmeta')
                    ->whereIn('post_id', $variantIds)
                    ->whereIn('meta_key', [$priceKey, '_regular_price', '_stock', '_stock_status'])
                    ->get()
                    ->groupBy('post_id')
                    ->map(fn ($rows) => $rows->pluck('meta_value', 'meta_key'));
                $variantByParent = DB::table('wp_posts')
                    ->whereIn('ID', $variantIds)
                    ->get()
                    ->groupBy('post_parent');
                foreach ($products as $i => $row) {
                    if ($row['price'] != 0) {
                        continue;
                    }
                    $variantIdsForProduct = $variantByParent->get($row['id'], collect())->pluck('ID');
                    $prices = [];
                    $stocks = 0;
                    foreach ($variantIdsForProduct as $vid) {
                        $vmeta = $variantMeta->get($vid, collect());
                        $p = $vmeta->get($priceKey) ?? $vmeta->get('_regular_price');
                        if ($p !== null) {
                            $prices[] = (float) $p;
                        }
                        $stocks += (int) ($vmeta->get('_stock') ?? 0);
                    }
                    $products[$i]['price'] = $prices ? min($prices) : 0;
                    $products[$i]['stock'] = $stocks;
                    $products[$i]['stock_status'] = $stocks > 0 ? 'instock' : ($products[$i]['stock_status'] ?? 'instock');
                }
            }
        }

        return [
            'category' => $this->getCategoryById($categoryId),
            'products' => $products,
        ];
    }

    private function getCategoryById(int $id): ?array
    {
        $t = DB::table('wp_terms')->where('term_id', $id)->first();
        if (!$t) {
            return null;
        }
        $vis = DB::table('wp_termmeta')
            ->where('term_id', $id)
            ->where('meta_key', 'category_visibility')
            ->value('meta_value');
        return [
            'id' => $t->term_id,
            'name' => $t->name,
            'slug' => $t->slug,
            'visibility' => $vis ?? 'public',
        ];
    }
}
