<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Order model – wp_posts (post_type: shop_order).
 * Customer link: wp_postmeta._customer_user (user ID). User ↔ Order: user has many orders.
 */
class Order extends Model
{
    protected $table = 'wp_posts';

    protected $primaryKey = 'ID';

    public $timestamps = false;

    /**
     * Scope: only shop orders.
     */
    public function scopeOrders($query)
    {
        return $query->where('post_type', 'shop_order');
    }

    /**
     * Customer user ID from postmeta _customer_user.
     */
    public function getCustomerUserIdAttribute(): ?int
    {
        $row = DB::table('wp_postmeta')
            ->where('post_id', $this->ID)
            ->where('meta_key', '_customer_user')
            ->value('meta_value');
        return $row !== null ? (int) $row : null;
    }

    /**
     * Get the customer user (conceptual relationship: Order belongs to User via meta).
     */
    public function getCustomerAttribute(): ?User
    {
        $userId = $this->customer_user_id;
        return $userId ? User::find($userId) : null;
    }
}
