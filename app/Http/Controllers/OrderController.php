<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Shipping;
use App\User;
use PDF;
use Notification;
use Helper;
use Illuminate\Support\Str;
use App\Notifications\StatusNotification;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['shipping', 'cart_info.product'])->orderBy('id','DESC')->paginate(10);
        return view('backend.order.index', compact('orders'));
    }

    public function create()
    {
        //
    }
public function store(Request $request)
{
    $this->validate($request, [
        'first_name' => 'string|required',
        'last_name' => 'string|required',
        'address1' => 'string|required',
        'address2' => 'string|nullable',
        'coupon' => 'nullable|numeric',
        'phone' => 'numeric|required',
        'post_code' => 'string|nullable',
        'email' => 'string|required',
        'payment_method' => 'required|in:cod,razorpay'
    ]);

    // ❗ DO NOT place order if cart is empty
    if (!Cart::where('user_id', auth()->user()->id)->whereNull('order_id')->exists()) {
        return back()->with('error', 'Cart is Empty !');
    }

    $order_data = $request->all();

    // 🔢 Order Number
    $order_data['order_number'] = 'ORD-' . strtoupper(Str::random(10));

    // User
    $order_data['user_id'] = auth()->user()->id;

    // Shipping price
    $shipping_price = optional(Shipping::find($request->shipping))->price ?? 0;

    // Totals
    $order_data['shipping_id'] = $request->shipping;
    $order_data['sub_total'] = Helper::totalCartPrice();
    $order_data['quantity'] = Helper::cartCount();
    $order_data['coupon'] = session('coupon')['value'] ?? 0;
    $order_data['total_amount'] = Helper::totalCartPrice() + $shipping_price - $order_data['coupon'];
    $order_data['status'] = "new";

    // Payment Handling
    if ($request->payment_method === 'razorpay') {
        $order_data['payment_method'] = 'razorpay';
        $order_data['payment_status'] = 'paid';

        // Razorpay IDs from AJAX
        $order_data['razorpay_payment_id'] = $request->razorpay_payment_id;
        $order_data['razorpay_order_id'] = $request->razorpay_order_id;
    } 
    else {
        $order_data['payment_method'] = 'cod';
        $order_data['payment_status'] = 'unpaid';
    }

    // Save Order
    $order = Order::create($order_data);

    // Clear cart & coupon
    Cart::where('user_id', auth()->user()->id)
        ->whereNull('order_id')
        ->update(['order_id' => $order->id]);

    session()->forget(['cart', 'coupon']);

    return redirect()->route('home')->with('success', 'Order placed successfully!');
}




    public function show($id)
    {
        $order = Order::with(['shipping', 'cart_info.product'])->find($id);
        if(!$order){
            request()->session()->flash('error', 'Order not found');
            return redirect()->back();
        }

        return view('backend.order.show', compact('order'));
    }

    public function edit($id)
    {
        $order = Order::with(['shipping', 'cart_info.product'])->find($id);
        return view('backend.order.edit', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::with('cart.product')->find($id);
        $this->validate($request, [
            'status' => 'required|in:new,process,delivered,cancel'
        ]);

        $data = $request->all();

        if($request->status == 'delivered'){
            foreach($order->cart as $cart){
                $product = $cart->product;
                if($product){
                    $product->stock -= $cart->quantity;
                    $product->save();
                }
            }
        }

        $status = $order->fill($data)->save();
        request()->session()->flash($status ? 'success' : 'error', $status ? 'Successfully updated order' : 'Error while updating order');

        return redirect()->route('order.index');
    }

    public function destroy($id)
    {
        $order = Order::find($id);
        if($order){
            $status = $order->delete();
            request()->session()->flash($status ? 'success' : 'error', $status ? 'Order Successfully deleted' : 'Order cannot be deleted');
        } else {
            request()->session()->flash('error','Order cannot be found');
        }
        return redirect()->route('order.index');
    }

    public function orderTrack(){
        return view('frontend.pages.order-track');
    }

    public function productTrackOrder(Request $request){
        $order = Order::where('user_id', auth()->user()->id)
                      ->where('order_number', $request->order_number)
                      ->first();

        if($order){
            $messages = [
                'new' => 'Your order has been placed. Please wait.',
                'process' => 'Your order is under processing. Please wait.',
                'delivered' => 'Your order is successfully delivered.',
                'cancel' => 'Your order has been canceled. Please try again.'
            ];
            request()->session()->flash($order->status == 'cancel' ? 'error' : 'success', $messages[$order->status]);
            return redirect()->route('home');
        } else {
            request()->session()->flash('error','Invalid order number. Please try again.');
            return back();
        }
    }

    public function pdf(Request $request){
        $order = Order::with(['shipping', 'cart_info.product'])->find($request->id);
        if(!$order){
            request()->session()->flash('error','Order not found');
            return redirect()->back();
        }

        $file_name = $order->order_number . '-' . $order->first_name . '.pdf';
        $pdf = PDF::loadView('backend.order.pdf', compact('order'));
        return $pdf->download($file_name);
    }

    public function incomeChart(Request $request){
        $year = \Carbon\Carbon::now()->year;

        $items = Order::with(['cart_info'])
                      ->whereYear('created_at', $year)
                      ->where('status','delivered')
                      ->get()
                      ->groupBy(function($d){
                          return \Carbon\Carbon::parse($d->created_at)->format('m');
                      });

        $result = [];
        foreach($items as $month => $item_collections){
            foreach($item_collections as $item){
                $amount = $item->cart_info->sum('amount');
                $m = intval($month);
                isset($result[$m]) ? $result[$m] += $amount : $result[$m] = $amount;
            }
        }

        $data = [];
        for($i = 1; $i <= 12; $i++){
            $monthName = date('F', mktime(0,0,0,$i,1));
            $data[$monthName] = !empty($result[$i]) ? number_format((float)$result[$i], 2, '.', '') : 0.0;
        }
        return $data;
    }
}
