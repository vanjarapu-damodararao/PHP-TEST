<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * Product – from wp_posts (post_type: product | product_variation).
 * Link to categories via wp_term_relationships → wp_term_taxonomy (product_cat).
 * Tier prices and stock in wp_postmeta: _customer_price, _silver_price, _gold_price, _stock, _stock_status.
 */
class Product extends Model
{
    protected $table = 'wp_posts';

    protected $primaryKey = 'ID';

    public $timestamps = false;

    /**
     * Scope: main products only (no variations).
     */
    public function scopeProducts($query)
    {
        return $query->where('post_type', 'product');
    }

    /**
     * Scope: published only.
     */
    public function scopePublished($query)
    {
        return $query->where('post_status', 'publish');
    }

    /**
     * Get a single meta value by key.
     */
    public function getMeta(string $key): ?string
    {
        $row = DB::table('wp_postmeta')
            ->where('post_id', $this->ID)
            ->where('meta_key', $key)
            ->value('meta_value');
        return $row;
    }

    /**
     * Price by role (customer, silver, gold). Fallback: _regular_price.
     */
    public function getPriceByRole(string $role = 'customer'): float
    {
        $key = '_' . $role . '_price';
        $value = $this->getMeta($key);
        if ($value !== null && $value !== '') {
            return (float) $value;
        }
        $regular = $this->getMeta('_regular_price');
        return $regular !== null ? (float) $regular : 0.0;
    }

    /**
     * Stock quantity from _stock.
     */
    public function getStock(): int
    {
        $value = $this->getMeta('_stock');
        return $value !== null ? (int) $value : 0;
    }

    /**
     * Stock status from _stock_status (e.g. instock, outofstock).
     */
    public function getStockStatus(): string
    {
        $value = $this->getMeta('_stock_status');
        return $value ?? 'instock';
    }

    /**
     * Variants (product_variation) where post_parent = this product ID.
     */
    public function variants(): HasMany
    {
        return $this->hasMany(Product::class, 'post_parent', 'ID')
            ->where('post_type', 'product_variation')
            ->where('post_status', 'publish');
    }

    /**
     * Whether this product is variable (has variants).
     */
    public function isVariable(): bool
    {
        return $this->variants()->exists();
    }

    /**
     * Get product categories (product_cat terms) via term_relationships.
     * Returns collection of { term_id, name, slug, visibility }.
     */
    public function getProductCategories(): \Illuminate\Support\Collection
    {
        $termIds = DB::table('wp_term_relationships as tr')
            ->join('wp_term_taxonomy as tt', 'tr.term_taxonomy_id', '=', 'tt.term_taxonomy_id')
            ->where('tt.taxonomy', 'product_cat')
            ->where('tr.object_id', $this->ID)
            ->pluck('tt.term_id');

        if ($termIds->isEmpty()) {
            return collect();
        }

        $terms = DB::table('wp_terms')->whereIn('term_id', $termIds)->get();
        $visibilities = DB::table('wp_termmeta')
            ->whereIn('term_id', $termIds)
            ->where('meta_key', 'category_visibility')
            ->pluck('meta_value', 'term_id');

        return $terms->map(function ($t) use ($visibilities) {
            return (object) [
                'term_id' => $t->term_id,
                'name' => $t->name,
                'slug' => $t->slug,
                'visibility' => $visibilities[$t->term_id] ?? 'public',
            ];
        });
    }

    /**
     * Check if this product is visible to the current context:
     * - If not logged in: at least one category must be public.
     * - If logged in: at least one category public or protected.
     */
    public function isVisibleToUser(bool $loggedIn): bool
    {
        $categories = $this->getProductCategories();
        if ($categories->isEmpty()) {
            return true;
        }
        $visibilities = $categories->pluck('visibility')->unique()->values();
        if ($loggedIn) {
            return $visibilities->contains('public') || $visibilities->contains('protected');
        }
        return $visibilities->contains('public');
    }
}
