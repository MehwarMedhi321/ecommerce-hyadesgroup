<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\Order;

class RazorpayController extends Controller
{
    // Step 1: Redirect user to Razorpay checkout
    public function pay($order_id)
    {
        $order = Order::find($order_id);

        if (!$order) {
            return redirect()->back()->with('error', 'Order not found.');
        }

        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        $razorpayOrder = $api->order->create([
            'receipt' => $order->id,
            'amount' => $order->total_amount * 100, // Amount in paise
            'currency' => 'INR',
            'payment_capture' => 1
        ]);

        $order->razorpay_order_id = $razorpayOrder['id'];
        $order->save();

        return view('frontend.razorpay', compact('order', 'razorpayOrder'));
    }

    // Step 2: Handle payment success callback
    public function paymentSuccess(Request $request)
    {
        $request->validate([
            'razorpay_payment_id' => 'required',
            'razorpay_order_id' => 'required',
            'razorpay_signature' => 'required'
        ]);

        $order = Order::where('razorpay_order_id', $request->razorpay_order_id)->first();

        if (!$order) {
            return redirect()->back()->with('error', 'Order not found.');
        }

        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        $attributes = [
            'razorpay_order_id' => $request->razorpay_order_id,
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_signature' => $request->razorpay_signature
        ];

        try {
            $api->utility->verifyPaymentSignature($attributes);

            $order->payment_status = 'Paid';
            $order->save();

            return redirect()->route('order.success', $order->id)->with('success', 'Payment successful!');
        } catch (\Exception $e) {
            return redirect()->route('order.failed', $order->id)->with('error', 'Payment verification failed.');
        }
    }
}
