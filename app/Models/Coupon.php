<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'status',
        'cat_name',
    ];

    /**
     * 🔍 Find coupon by code (case-insensitive)
     */
    public static function findByCode($code)
    {
        return self::whereRaw('LOWER(code) = ?', [strtolower(trim($code))])->first();
    }

    /**
     * 💰 Calculate discount based on coupon type and total amount
     */
    public function discount($total)
    {
        if ($this->type === 'fixed') {
            return $this->value;
        } elseif ($this->type === 'percent') {
            return round(($this->value / 100) * $total, 2);
        }

        return 0;
    }

    /**
     * 🧩 Check if coupon applies to a specific category
     * (used internally when validating cart items)
     */
    public function appliesToCategory($categoryName)
    {
        return $this->cat_name === 'All Categories' || $this->cat_name === $categoryName;
    }
}
