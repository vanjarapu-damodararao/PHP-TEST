<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\DB;

/**
 * User – from wp_users; role from wp_usermeta (wp_capabilities).
 * User ↔ Order: user has many orders (orders where _customer_user = user ID).
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'wp_users';

    protected $primaryKey = 'ID';

    public $timestamps = false;

    protected $fillable = [
        'user_login',
        'user_email',
        'user_pass',
    ];

    protected $hidden = [
        'user_pass',
    ];

    protected $appends = ['primary_role', 'roles'];

    /**
     * Get user roles from wp_usermeta (meta_key: wp_capabilities; value is serialized PHP).
     */
    public function getRolesAttribute(): array
    {
        $meta = DB::table('wp_usermeta')
            ->where('user_id', $this->ID)
            ->where('meta_key', 'wp_capabilities')
            ->first();

        if ($meta && $meta->meta_value) {
            $capabilities = @unserialize($meta->meta_value);
            if (is_array($capabilities)) {
                return array_keys($capabilities);
            }
        }
        return [];
    }

    /**
     * Primary role for pricing/visibility: gold > silver > customer.
     */
    public function getPrimaryRoleAttribute(): string
    {
        $roles = $this->getRolesAttribute();
        if (in_array('gold', $roles)) {
            return 'gold';
        }
        if (in_array('silver', $roles)) {
            return 'silver';
        }
        if (in_array('customer', $roles)) {
            return 'customer';
        }
        return 'customer';
    }

    /**
     * Generate JWT token (payload: sub, role, exp, iss).
     */
    public function generateJWT(): string
    {
        $payload = [
            'iss' => config('app.url'),
            'sub' => $this->ID,
            'iat' => time(),
            'exp' => time() + (60 * 60 * 24), // 24h
            'email' => $this->user_email,
            'role' => $this->primary_role,
        ];
        return JWT::encode($payload, config('app.key'), 'HS256');
    }

    /**
     * Orders where this user is the customer (_customer_user in postmeta).
     */
    public function orders(): \Illuminate\Database\Eloquent\Collection
    {
        $orderIds = DB::table('wp_postmeta')
            ->where('meta_key', '_customer_user')
            ->where('meta_value', (string) $this->ID)
            ->pluck('post_id');
        return Order::orders()->whereIn('ID', $orderIds)->get();
    }
}
