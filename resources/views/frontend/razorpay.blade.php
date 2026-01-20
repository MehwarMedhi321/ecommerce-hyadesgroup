<!DOCTYPE html>
<html>
<head>
    <title>Razorpay Payment</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
    <form action="{{ route('razorpay.success') }}" method="POST">
        @csrf
        <script
            src="https://checkout.razorpay.com/v1/checkout.js"
            data-key="{{ env('RAZORPAY_KEY') }}"
            data-amount="{{ $order->total_amount * 100 }}"
            data-currency="INR"
            data-order_id="{{ $razorpayOrder['id'] }}"
            data-buttontext="Pay with Razorpay"
            data-name="{{ env('APP_NAME') }}"
            data-description="Order #{{ $order->id }}"
            data-image="{{ asset('logo.png') }}"
            data-prefill.name="{{ $order->first_name }} {{ $order->last_name }}"
            data-prefill.email="{{ $order->email }}"
            data-theme.color="#F37254">
        </script>
        <input type="hidden" name="order_id" value="{{ $order->id }}">
    </form>
</body>
</html>
