<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Category;
use App\Models\Cart;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /** ===========================
     *  ADMIN SIDE
     *  =========================== */

    // Show all coupons
    public function index()
    {
        $coupon = Coupon::orderBy('id', 'DESC')->paginate(10);
        return view('backend.coupon.index')->with('coupons', $coupon);
    }

    // Show create form
    public function create()
    {
        $categories = Category::select('title')->distinct()->get();
        return view('backend.coupon.create', compact('categories'));
    }

    // Store new coupon
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:coupons,code',
            'type' => 'required|in:fixed,percent',
            'value' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
            'cat_name' => 'nullable|string',
        ]);

        $data = [
            'code' => strtoupper(trim($request->code)),
            'type' => $request->type,
            'value' => $request->value,
            'status' => $request->status,
            'cat_name' => $request->cat_name ?? 'All Categories',
        ];

        $status = Coupon::create($data);

        session()->flash($status ? 'success' : 'error', $status ? 'Coupon successfully added' : 'Error! Please try again.');
        return redirect()->route('coupon.index');
    }

    // Edit form
    public function edit($id)
    {
        $coupon = Coupon::find($id);
        $categories = Category::select('title')->distinct()->get();

        if ($coupon) {
            return view('backend.coupon.edit', compact('coupon', 'categories'));
        }

        return redirect()->route('coupon.index')->with('error', 'Coupon not found');
    }

    // Update coupon
    public function update(Request $request, $id)
    {
        $coupon = Coupon::find($id);

        if (!$coupon) {
            return redirect()->route('coupon.index')->with('error', 'Coupon not found');
        }

        $request->validate([
            'code' => 'required|string|unique:coupons,code,' . $id,
            'type' => 'required|in:fixed,percent',
            'value' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
            'cat_name' => 'nullable|string',
        ]);

        $data = [
            'code' => strtoupper(trim($request->code)),
            'type' => $request->type,
            'value' => $request->value,
            'status' => $request->status,
            'cat_name' => $request->cat_name ?? 'All Categories',
        ];

        $coupon->update($data);

        session()->flash('success', 'Coupon successfully updated');
        return redirect()->route('coupon.index');
    }

    // Delete coupon
    public function destroy($id)
    {
        $coupon = Coupon::find($id);

        if (!$coupon) {
            session()->flash('error', 'Coupon not found');
            return redirect()->route('coupon.index');
        }

        $coupon->delete();
        session()->flash('success', 'Coupon successfully deleted');
        return redirect()->route('coupon.index');
    }

    /** ===========================
     *  FRONTEND SIDE
     *  =========================== */
public function removeCoupon()
{
    if (session()->has('coupon')) {
        session()->forget('coupon');
        session()->flash('success', 'Coupon removed successfully.');
    } else {
        session()->flash('error', 'No coupon applied.');
    }
    return back();
}

public function couponRemove()
{
    session()->forget('coupon');
    return back()->with('success', 'Coupon removed successfully.');
}



    // Apply coupon (category-restricted)
    public function couponStore(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $coupon = Coupon::where('code', strtoupper(trim($request->code)))
            ->where('status', 'active')
            ->first();

        if (!$coupon) {
            session()->flash('error', 'Invalid or inactive coupon code.');
            return back();
        }

        $cartItems = Cart::with('product.cat_info')
            ->where('user_id', auth()->id())
            ->whereNull('order_id')
            ->get();

        if ($cartItems->isEmpty()) {
            session()->flash('error', 'Your cart is empty.');
            return back();
        }

        $eligibleTotal = 0;
        $valid = false;

        foreach ($cartItems as $item) {
            $categoryName = $item->product->cat_info->title ?? null;

            // ✅ Check if coupon applies to this category
            if ($coupon->cat_name === 'All Categories' || $coupon->cat_name === $categoryName) {
                $eligibleTotal += $item->price * $item->quantity;
                $valid = true;
            }
        }

        if (!$valid) {
            session()->flash('error', 'This coupon is not valid for products in your cart.');
            return back();
        }

        // ✅ Calculate discount
        $discountValue = 0;
        if ($coupon->type === 'fixed') {
            $discountValue = $coupon->value;
        } elseif ($coupon->type === 'percent') {
            $discountValue = ($eligibleTotal * $coupon->value) / 100;
        }

        if ($discountValue <= 0) {
            session()->flash('error', 'This coupon does not provide any discount.');
            return back();
        }

        // ✅ Save in session
        session()->put('coupon', [
            'id' => $coupon->id,
            'code' => $coupon->code,
            'value' => $discountValue,
            'cat_name' => $coupon->cat_name,
            'type' => $coupon->type,
        ]);

        session()->flash('success', 'Coupon applied successfully!');
        return back();
    }
}
