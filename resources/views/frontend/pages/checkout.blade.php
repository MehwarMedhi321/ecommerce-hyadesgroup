@extends('frontend.layouts.master')

@section('title','Checkout page')

@section('main-content')

<!-- Breadcrumbs -->
<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="bread-inner">
                    <ul class="bread-list">
                        <li><a href="{{route('home')}}">Home<i class="ti-arrow-right"></i></a></li>
                        <li class="active"><a href="javascript:void(0)">Checkout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Breadcrumbs -->

<!-- Start Checkout -->
<section class="shop checkout section">
    <div class="container">

        <!-- Checkout Form -->
        <form id="checkout-form" class="form" method="POST" action="{{route('cart.order')}}">
            @csrf

            <!-- Hidden fields for Razorpay -->
            <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
            <input type="hidden" name="razorpay_signature" id="razorpay_signature">

            <div class="row"> 

                <!-- Billing Details -->
                <div class="col-lg-8 col-12">
                    <div class="checkout-form">
                        <h2>Make Your Checkout Here</h2>
                        <p>Please register in order to checkout more quickly</p>
                        <div class="row">
                            <!-- First Name -->
                            <div class="col-lg-6 col-md-6 col-12">
                                <div class="form-group">
                                    <label>First Name<span>*</span></label>
                                    <input type="text" name="first_name" value="{{ old('first_name') }}" required>
                                    @error('first_name')
                                        <span class='text-danger'>{{$message}}</span>
                                    @enderror
                                </div>
                            </div>
                            <!-- Last Name -->
                            <div class="col-lg-6 col-md-6 col-12">
                                <div class="form-group">
                                    <label>Last Name<span>*</span></label>
                                    <input type="text" name="last_name" value="{{ old('last_name') }}" required>
                                    @error('last_name')
                                        <span class='text-danger'>{{$message}}</span>
                                    @enderror
                                </div>
                            </div>
                            <!-- Email -->
                            <div class="col-lg-6 col-md-6 col-12">
                                <div class="form-group">
                                    <label>Email Address<span>*</span></label>
                                    <input type="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <span class='text-danger'>{{$message}}</span>
                                    @enderror
                                </div>
                            </div>
                            <!-- Phone -->
                            <div class="col-lg-6 col-md-6 col-12">
                                <div class="form-group">
                                    <label>Phone Number <span>*</span></label>
                                    <input type="number" name="phone" value="{{ old('phone') }}" required>
                                    @error('phone')
                                        <span class='text-danger'>{{$message}}</span>
                                    @enderror
                                </div>
                            </div>
                            <!-- Country -->
                            <div class="col-lg-6 col-md-6 col-12">
                                <div class="form-group">
                                    <label>Country<span>*</span></label>
                                    <select name="country" id="country">
                                        <option value="IN" selected>India</option>
                                        <!-- Add other countries here if needed -->
                                    </select>
                                    @error('country')
                                        <span class='text-danger'>{{$message}}</span>
                                    @enderror
                                </div>
                            </div>
                            <!-- Address Line 1 -->
                            <div class="col-lg-6 col-md-6 col-12">
                                <div class="form-group">
                                    <label>Address Line 1<span>*</span></label>
                                    <input type="text" name="address1" value="{{ old('address1') }}" required>
                                    @error('address1')
                                        <span class='text-danger'>{{$message}}</span>
                                    @enderror
                                </div>
                            </div>
                            <!-- Address Line 2 -->
                            <div class="col-lg-6 col-md-6 col-12">
                                <div class="form-group">
                                    <label>Address Line 2</label>
                                    <input type="text" name="address2" value="{{ old('address2') }}">
                                    @error('address2')
                                        <span class='text-danger'>{{$message}}</span>
                                    @enderror
                                </div>
                            </div>
                            <!-- Postal Code -->
                            <div class="col-lg-6 col-md-6 col-12">
                                <div class="form-group">
                                    <label>Postal Code</label>
                                    <input type="text" name="post_code" value="{{ old('post_code') }}">
                                    @error('post_code')
                                        <span class='text-danger'>{{$message}}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Details -->
                <div class="col-lg-4 col-12">
                    <div class="order-details">
                        <div class="single-widget">
                            <h2>CART TOTALS</h2>
                            <div class="content">
                                <ul>
                                    <!-- Cart Subtotal -->
                                    <li class="order_subtotal" data-price="{{ Helper::totalCartPrice() }}">
                                        Cart Subtotal<span>${{ number_format(Helper::totalCartPrice(),2) }}</span>
                                    </li>
                                    <!-- Shipping -->
                                    <li class="shipping">
                                        Shipping Cost
                                        @if(count(Helper::shipping())>0 && Helper::cartCount()>0)
                                            <select name="shipping" class="nice-select">
                                                <option value="">Select your address</option>
                                                @foreach(Helper::shipping() as $shipping)
                                                <option value="{{$shipping->id}}" data-price="{{$shipping->price}}">
                                                    {{$shipping->type}}: ${{$shipping->price}}
                                                </option>
                                                @endforeach
                                            </select>
                                        @else 
                                            <span>Free</span>
                                        @endif
                                    </li>

                                    <!-- Coupon -->
                                    @if(session('coupon'))
                                    <li class="coupon_price" data-price="{{ session('coupon')['value'] }}">
                                        You Save<span>${{ number_format(session('coupon')['value'],2) }}</span>
                                    </li>
                                    @endif

                                    @php
                                        $total_amount = Helper::totalCartPrice();
                                        if(session('coupon')) $total_amount -= session('coupon')['value'];
                                    @endphp

                                    <!-- Total -->
                                    <li class="last" id="order_total_price">
                                        Total<span>${{ number_format($total_amount,2) }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Payment Options -->
                        <div class="single-widget">
                            <h2>Payments</h2>
                            <div class="content">
                                <div class="checkbox">
                            <label>
    <input type="radio" name="payment_method" value="cod" required>
    Cash on Delivery (COD)
</label>

<label>
    <input type="radio" name="payment_method" value="razorpay" required>
    Pay Online (Razorpay)
</label>

<!-- Hidden fields (frontend fills these after payment success) -->
<input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
<input type="hidden" name="razorpay_order_id" id="razorpay_order_id">      
                            </div>
                            </div>
                        </div>

                        <!-- Payment Image -->
                        <div class="single-widget payement">
                            <div class="content">
                                <img src="{{ asset('backend/img/payment-method.png') }}" alt="#">
                            </div>
                        </div>

                        <!-- Checkout Button -->
                        <div class="single-widget get-button">
                            <div class="content">
                                <button type="submit" class="btn">Proceed to Checkout</button>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </form>
    </div>
</section>

<!-- Shop Services -->
<section class="shop-services section home">
    <div class="container">
        <div class="row">
            <!-- Free Shipping -->
            <div class="col-lg-3 col-md-6 col-12">
                <div class="single-service">
                    <i class="ti-rocket"></i>
                    <h4>Free shipping</h4>
                    <p>Orders over $100</p>
                </div>
            </div>
            <!-- Free Return -->
            <div class="col-lg-3 col-md-6 col-12">
                <div class="single-service">
                    <i class="ti-reload"></i>
                    <h4>Free Return</h4>
                    <p>Within 30 days returns</p>
                </div>
            </div>
            <!-- Secure Payment -->
            <div class="col-lg-3 col-md-6 col-12">
                <div class="single-service">
                    <i class="ti-lock"></i>
                    <h4>Secure Payment</h4>
                    <p>100% secure payment</p>
                </div>
            </div>
            <!-- Best Price -->
            <div class="col-lg-3 col-md-6 col-12">
                <div class="single-service">
                    <i class="ti-tag"></i>
                    <h4>Best Price</h4>
                    <p>Guaranteed price</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Shop Newsletter -->
<section class="shop-newsletter section">
    <div class="container">
        <div class="inner-top">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 col-12">
                    <div class="inner">
                        <h4>Newsletter</h4>
                        <p>Subscribe to our newsletter and get <span>10%</span> off your first purchase</p>
                        <form action="mail/mail.php" method="get" target="_blank" class="newsletter-inner">
                            <input name="EMAIL" placeholder="Your email address" required type="email">
                            <button class="btn">Subscribe</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
li.shipping { display: inline-flex; width: 100%; font-size: 14px; }
li.shipping .input-group-icon { width: 100%; margin-left: 10px; }
.input-group-icon .icon { position: absolute; left: 20px; top: 0; line-height: 40px; z-index: 3; }
.form-select { height: 30px; width: 100%; }
.form-select .nice-select { border: none; border-radius: 0px; height: 40px; background: #f6f6f6 !important; padding-left: 45px; padding-right: 40px; width: 100%; }
.list li { margin-bottom:0 !important; }
.list li:hover { background:#F7941D !important; color:white !important; }
.form-select .nice-select::after { top: 14px; }
</style>
@endpush

@push('scripts')
<script src="{{ asset('frontend/js/nice-select/js/jquery.nice-select.min.js') }}"></script>
<script src="{{ asset('frontend/js/select2/js/select2.min.js') }}"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
$(document).ready(function() {
    $('select.nice-select').niceSelect();
    $("select.select2").select2();

    // Update total when shipping changes
    $('.shipping select[name=shipping]').change(function(){
        let cost = parseFloat($(this).find('option:selected').data('price')) || 0;
        let subtotal = parseFloat($('.order_subtotal').data('price'));
        let coupon = parseFloat($('.coupon_price').data('price')) || 0;
        $('#order_total_price span').text('$'+(subtotal + cost - coupon).toFixed(2));
    });

    // Checkout button click
    $('.get-button button').click(function(e){
        e.preventDefault();
        let payment_method = $('input[name="payment_method"]:checked').val();
        let form = $('#checkout-form');

        if(payment_method === 'cod'){
            // Cash on Delivery
            form.submit();
        }
        else if(payment_method === 'razorpay'){
            // Razorpay Payment
            let total_amount = parseFloat($('#order_total_price span').text().replace('$','')) * 100; // in paise
            let options = {
                "key": "{{ env('RAZORPAY_KEY') }}",
                "amount": total_amount,
                "currency": "INR",
                "name": "{{ config('app.name') }}",
                "description": "Order Payment",
                "handler": function (response){
                    $('#razorpay_payment_id').val(response.razorpay_payment_id);
                    $('#razorpay_signature').val(response.razorpay_signature);
                    form.submit();
                },
                "theme": { "color": "#F7941D" }
            };
            var rzp = new Razorpay(options);
            rzp.open();
        } else {
            alert('Please select a payment method!');
        }
    });
});
</script>
@endpush
