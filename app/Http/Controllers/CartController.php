<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Shipping;
use Illuminate\Support\Str;
use Helper;
use Razorpay\Api\Api;

class CartController extends Controller
{
    protected $product = null;

    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    public function store(Request $request)
    {
        return $this->placeOrder($request);
    }

    /**
     * Validate coupon whenever cart changes
     */
    private function validateCouponOnCartChange()
    {
        if (session()->has('coupon')) {
            $coupon = Coupon::findByCode(session('coupon')['code']);
            $cartItems = Cart::with('product.cat_info')
                ->where('user_id', auth()->id())
                ->whereNull('order_id')
                ->get();

            $couponValid = false;

            foreach ($cartItems as $item) {
                if (
                    $coupon->cat_name === 'All Categories' ||
                    ($item->product && $item->product->cat_info && $item->product->cat_info->title === $coupon->cat_name)
                ) {
                    $couponValid = true;
                    break;
                }
            }

            // Remove coupon if invalid
            if (!$couponValid) {
                session()->forget('coupon');
            }
        }
    }

    /**
     * Add to Cart
     */
    public function addToCart(Request $request)
    {
        if (empty($request->slug)) {
            request()->session()->flash('error', 'Invalid Product');
            return back();
        }

        $product = Product::where('slug', $request->slug)->first();
        if (empty($product)) {
            request()->session()->flash('error', 'Invalid Product');
            return back();
        }

        $already_cart = Cart::where('user_id', auth()->user()->id)
            ->whereNull('order_id')
            ->where('product_id', $product->id)
            ->first();

        if ($already_cart) {
            $already_cart->quantity += 1;
            $already_cart->amount += $product->price;

            if ($already_cart->product->stock < $already_cart->quantity || $already_cart->product->stock <= 0)
                return back()->with('error', 'Stock not sufficient!');

            $already_cart->save();
        } else {
            $cart = new Cart;
            $cart->user_id = auth()->user()->id;
            $cart->product_id = $product->id;
            $cart->price = ($product->price - ($product->price * $product->discount) / 100);
            $cart->quantity = 1;
            $cart->amount = $cart->price * $cart->quantity;

            if ($cart->product->stock < $cart->quantity || $cart->product->stock <= 0)
                return back()->with('error', 'Stock not sufficient!');

            $cart->save();

            Wishlist::where('user_id', auth()->user()->id)
                ->whereNull('cart_id')
                ->update(['cart_id' => $cart->id]);
        }

        $this->validateCouponOnCartChange();

        request()->session()->flash('success', 'Product successfully added to cart');
        return back();
    }

    /**
     * Single Add to Cart (with quantity)
     */
    public function singleAddToCart(Request $request)
    {
        $request->validate([
            'slug' => 'required',
            'quant' => 'required',
        ]);

        $product = Product::where('slug', $request->slug)->first();
        if ($product->stock < $request->quant[1]) {
            return back()->with('error', 'Out of stock, You can add other products.');
        }

        if (($request->quant[1] < 1) || empty($product)) {
            request()->session()->flash('error', 'Invalid Product');
            return back();
        }

        $already_cart = Cart::where('user_id', auth()->user()->id)
            ->whereNull('order_id')
            ->where('product_id', $product->id)
            ->first();

        if ($already_cart) {
            $already_cart->quantity += $request->quant[1];
            $already_cart->amount += $product->price * $request->quant[1];

            if ($already_cart->product->stock < $already_cart->quantity || $already_cart->product->stock <= 0)
                return back()->with('error', 'Stock not sufficient!');

            $already_cart->save();
        } else {
            $cart = new Cart;
            $cart->user_id = auth()->user()->id;
            $cart->product_id = $product->id;
            $cart->price = ($product->price - ($product->price * $product->discount) / 100);
            $cart->quantity = $request->quant[1];
            $cart->amount = $product->price * $request->quant[1];

            if ($cart->product->stock < $cart->quantity || $cart->product->stock <= 0)
                return back()->with('error', 'Stock not sufficient!');

            $cart->save();
        }

        $this->validateCouponOnCartChange();

        request()->session()->flash('success', 'Product successfully added to cart.');
        return back();
    }

    /**
     * Delete Cart Item
     */
    public function cartDelete(Request $request)
    {
        $cart = Cart::find($request->id);
        if ($cart) {
            $cart->delete();
            $this->validateCouponOnCartChange();
            request()->session()->flash('success', 'Cart successfully removed');
            return back();
        }

        request()->session()->flash('error', 'Error, please try again');
        return back();
    }

    /**
     * Update Cart Quantities
     */
    public function cartUpdate(Request $request)
    {
        if ($request->quant) {
            $error = [];
            $success = '';

            foreach ($request->quant as $k => $quant) {
                $id = $request->qty_id[$k];
                $cart = Cart::find($id);

                if ($quant > 0 && $cart) {
                    if ($cart->product->stock < $quant) {
                        request()->session()->flash('error', 'Out of stock');
                        return back();
                    }

                    $cart->quantity = min($quant, $cart->product->stock);
                    $after_price = ($cart->product->price - ($cart->product->price * $cart->product->discount) / 100);
                    $cart->amount = $after_price * $quant;
                    $cart->save();

                    $success = 'Cart successfully updated!';
                } else {
                    $error[] = 'Cart Invalid!';
                }
            }

            $this->validateCouponOnCartChange();

            return back()->with($error)->with('success', $success);
        } else {
            return back()->with('Cart Invalid!');
        }
    }

    /**
     * Checkout Page
     */
    public function checkout(Request $request)
    {
        return view('frontend.pages.checkout');
    }

    /**
     * Place Order
     */
    public function placeOrder(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'country' => 'required',
            'address1' => 'required',
            'payment_method' => 'required',
        ]);

        $cartItems = Cart::with('product')->where('user_id', auth()->id())->whereNull('order_id')->get();
        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Cart is empty!');
        }

        $sub_total = $cartItems->sum('amount');
        $total_quantity = $cartItems->sum('quantity');
        $shipping_charge = 0;
        if ($request->shipping) {
            $shipping = Shipping::find($request->shipping);
            $shipping_charge = $shipping ? $shipping->price : 0;
        }

        $total_amount = $sub_total + $shipping_charge;
        if (session('coupon')) {
            $total_amount -= session('coupon')['value'];
        }

        $order = new Order();
        $order->user_id = auth()->id();
        $order->order_number = Str::upper('ORD'.uniqid());
        $order->sub_total = $sub_total;
        $order->quantity = $total_quantity;
        $order->delivery_charge = $shipping_charge;
        $order->status = 'Pending';
        $order->total_amount = $total_amount;
        $order->first_name = $request->first_name;
        $order->last_name = $request->last_name;
        $order->country = $request->country;
        $order->post_code = $request->post_code;
        $order->address1 = $request->address1;
        $order->address2 = $request->address2;
        $order->phone = $request->phone;
        $order->email = $request->email;
        $order->payment_method = $request->payment_method;
        $order->coupon = session('coupon')['code'] ?? null;

        if ($request->payment_method == 'cod') {
            $order->payment_status = 'Paid';
        } else {
            $order->payment_status = 'Pending';
        }

        $order->save();

        // Assign cart items to order
        foreach ($cartItems as $item) {
            $item->order_id = $order->id;
            $item->save();
        }

        // Clear coupon
        session()->forget('coupon');

        // If Razorpay, create order
        if ($request->payment_method == 'razorpay') {
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            $razorpayOrder = $api->order->create([
                'receipt' => $order->order_number,
                'amount' => $order->total_amount * 100, // in paise
                'currency' => 'INR',
            ]);

            $order->razorpay_order_id = $razorpayOrder['id'];
            $order->save();

            // Return view to handle Razorpay payment
            return view('frontend.pages.razorpay-checkout', compact('order', 'razorpayOrder'));
        }

        return redirect()->route('home')->with('success', 'Order placed successfully!');
    }

    /**
     * Razorpay Payment Success
     */
    public function razorpaySuccess(Request $request)
    {
        $request->validate([
            'razorpay_payment_id' => 'required',
            'razorpay_order_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

        $order = Order::where('razorpay_order_id', $request->razorpay_order_id)->first();
        if (!$order) {
            return redirect()->route('home')->with('error', 'Invalid order!');
        }

        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
        $attributes = [
            'razorpay_order_id' => $request->razorpay_order_id,
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_signature' => $request->razorpay_signature,
        ];

        try {
            $api->utility->verifyPaymentSignature($attributes);
            $order->payment_status = 'Paid';
            $order->razorpay_payment_id = $request->razorpay_payment_id;
            $order->status = 'Processing';
            $order->save();

            return redirect()->route('home')->with('success', 'Payment successful, order placed!');
        } catch (\Exception $e) {
            $order->payment_status = 'Failed';
            $order->save();
            return redirect()->route('home')->with('error', 'Payment verification failed.');
        }
    }
}
