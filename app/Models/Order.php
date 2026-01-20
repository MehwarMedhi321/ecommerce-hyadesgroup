<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // ✅ Add razorpay_payment_id to fillable for Razorpay integration
protected $fillable = [
    'order_number', 'user_id', 'sub_total', 'shipping_id', 'coupon',
    'total_amount', 'quantity', 'payment_method', 'payment_status',
    'status', 'first_name', 'last_name', 'email', 'phone', 'country',
    'post_code', 'address1', 'address2', 'razorpay_payment_id'
];



    /**
     * Relationships
     */
    public function cart_info()
    {
        return $this->hasMany('App\Models\Cart', 'order_id', 'id');
    }

    public function cart()
    {
        return $this->hasMany(Cart::class, 'order_id', 'id');
    }

    public function shipping()
    {
        return $this->belongsTo(Shipping::class, 'shipping_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id', 'id');
    }

    /**
     * Static helper functions
     */
    public static function getAllOrder($id)
    {
        return self::with('cart_info')->find($id);
    }

    public static function countActiveOrder()
    {
        return self::count() ?: 0;
    }
}
