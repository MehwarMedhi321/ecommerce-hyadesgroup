@extends('frontend.layouts.master')

@section('title','Razorpay Checkout')

@section('main-content')

<section class="shop checkout section">
    <div class="container text-center">
        <h2>Redirecting to Razorpay...</h2>
        <p>Please do not refresh the page.</p>
    </div>
</section>

@endsection

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {

        // Razorpay options
        var options = {
            "key": "{{ env('RAZORPAY_KEY') }}",
            "amount": {{ $order->total_amount * 100 }}, // in paise
            "currency": "INR",
            "name": "{{ config('app.name') }}",
            "description": "Order #{{ $order->order_number }}",
            "order_id": "{{ $order->razorpay_order_id }}",
            "handler": function (response){
                // Submit payment details to success route
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = "{{ route('razorpay.success') }}";

                var csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = "{{ csrf_token() }}";
                form.appendChild(csrf);

                var payment_id = document.createElement('input');
                payment_id.type = 'hidden';
                payment_id.name = 'razorpay_payment_id';
                payment_id.value = response.razorpay_payment_id;
                form.appendChild(payment_id);

                var order_id = document.createElement('input');
                order_id.type = 'hidden';
                order_id.name = 'razorpay_order_id';
                order_id.value = response.razorpay_order_id;
                form.appendChild(order_id);

                var signature = document.createElement('input');
                signature.type = 'hidden';
                signature.name = 'razorpay_signature';
                signature.value = response.razorpay_signature;
                form.appendChild(signature);

                document.body.appendChild(form);
                form.submit();
            },
            "prefill": {
                "name": "{{ $order->first_name }} {{ $order->last_name }}",
                "email": "{{ $order->email }}",
                "contact": "{{ $order->phone }}"
            },
            "theme": {
                "color": "#F7941D"
            },
            "modal": {
                "ondismiss": function(){
                    alert("Payment popup closed. You can try again from your orders page.");
                    window.location.href = "{{ route('checkout') }}";
                }
            }
        };

        var rzp1 = new Razorpay(options);
        rzp1.open();
    });
</script>
@endpush
