<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Wishlist;
use App\Models\ProductReview;

class Product extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'summary',
        'description',
        'cat_id',
        'child_cat_id',
        'price',
        'brand_id',
        'discount',
        'status',
        'photo',
        'size',
        'stock',
        'is_featured',
        'condition',
    ];

    /**
     * ✅ Return single or multiple photo URLs
     */
    public function getPhotoUrlsAttribute()
    {
        if (!$this->photo) return [];
        $photos = explode(',', $this->photo);
        return array_map(fn($p) => asset('images/' . trim($p)), $photos);
    }

    /**
     * ✅ Relationship: Main category
     */
    public function cat_info()
    {
        return $this->belongsTo(Category::class, 'cat_id', 'id');
    }

    /**
     * ✅ Relationship: Subcategory (if applicable)
     */
    public function sub_cat_info()
    {
        return $this->belongsTo(Category::class, 'child_cat_id', 'id');
    }

    /**
     * ✅ Related products (same category)
     */
    public function rel_prods()
    {
        return $this->hasMany(Product::class, 'cat_id', 'cat_id')
            ->where('status', 'active')
            ->orderBy('id', 'DESC')
            ->limit(8);
    }

    /**
     * ✅ Product reviews
     */
    public function getReview()
    {
        return $this->hasMany(ProductReview::class, 'product_id', 'id')
            ->with('user_info')
            ->where('status', 'active')
            ->orderBy('id', 'DESC');
    }

    /**
     * ✅ Get a single product by slug
     */
    public static function getProductBySlug($slug)
    {
        return self::with(['cat_info', 'rel_prods', 'getReview'])
            ->where('slug', $slug)
            ->first();
    }

    /**
     * ✅ Count active products
     */
    public static function countActiveProduct()
    {
        return self::where('status', 'active')->count() ?? 0;
    }

    /**
     * ✅ Relationship: Product belongs to multiple carts
     */
    public function carts()
    {
        return $this->hasMany(Cart::class)->whereNull('order_id');
    }

    /**
     * ✅ Relationship: Product can appear in wishlists
     */
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * ✅ Relationship: Product belongs to a brand
     */
    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id', 'id');
    }
}
