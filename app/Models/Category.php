<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Category – from wp_terms + wp_term_taxonomy (taxonomy: product_cat).
 * Visibility from wp_termmeta (category_visibility: public | protected).
 * Category ↔ Product: many-to-many via wp_term_relationships.
 */
class Category extends Model
{
    protected $table = 'wp_terms';

    protected $primaryKey = 'term_id';

    public $timestamps = false;

    /**
     * Get term_taxonomy row for product_cat (links term to taxonomy).
     */
    public function getProductCatTaxonomy()
    {
        return DB::table('wp_term_taxonomy')
            ->where('term_id', $this->term_id)
            ->where('taxonomy', 'product_cat')
            ->first();
    }

    /**
     * Visibility: public | protected (from wp_termmeta).
     */
    public function getVisibilityAttribute(): string
    {
        $meta = DB::table('wp_termmeta')
            ->where('term_id', $this->term_id)
            ->where('meta_key', 'category_visibility')
            ->value('meta_value');
        return $meta ?? 'public';
    }

    /**
     * Product category IDs (term_id) for product_cat taxonomy only.
     * Used to scope Category model to product categories.
     */
    public static function productCatTermIds()
    {
        return DB::table('wp_term_taxonomy')
            ->where('taxonomy', 'product_cat')
            ->pluck('term_id');
    }

    /**
     * Scope: only product categories (has product_cat taxonomy).
     */
    public function scopeProductCategories($query)
    {
        return $query->whereIn('term_id', self::productCatTermIds());
    }
}
