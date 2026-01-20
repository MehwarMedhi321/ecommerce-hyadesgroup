@extends('frontend.layouts.master')
@section('title','Cart Page')
@section('main-content')

<!-- Breadcrumbs -->
<div class="breadcrumbs">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="bread-inner">
          <ul class="bread-list">
            <li><a href="{{ route('home') }}">Home<i class="ti-arrow-right"></i></a></li>
            <li class="active"><a href="">Cart</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Breadcrumbs -->

<!-- Shopping Cart -->
<div class="shopping-cart section">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <!-- Shopping Summary -->
        <form action="{{ route('cart.update') }}" method="POST">
          @csrf
          <table class="table shopping-summery">
            <thead>
              <tr class="main-hading">
                <th>PRODUCT</th>
                <th>NAME</th>
                <th class="text-center">UNIT PRICE</th>
                <th class="text-center">QUANTITY</th>
                <th class="text-center">TOTAL</th>
                <th class="text-center"><i class="ti-trash remove-icon"></i></th>
              </tr>
            </thead>
            <tbody id="cart_item_list">
              @if(Helper::getAllProductFromCart())
                @foreach(Helper::getAllProductFromCart() as $key => $cart)
                  @php
                    $photos = explode(',', $cart->product['photo']);
                    $imagePath = (isset($photos[0]) && file_exists(public_path($photos[0])))
                                ? asset($photos[0])
                                : asset('default.png');
                  @endphp
                  <tr>
                    <td class="image" data-title="No">
                      <img src="{{ $imagePath }}" alt="{{ $cart->product['title'] }}" style="max-width: 120px;">
                    </td>
                    <td class="product-des" data-title="Description">
                      <p class="product-name">
                        <a href="{{ route('product-detail', $cart->product['slug']) }}" target="_blank">
                          {{ $cart->product['title'] }}
                        </a>
                      </p>
                      <p class="product-des">{!! $cart['summary'] !!}</p>
                    </td>
                    <td class="price text-center" data-title="Price">
                      <span>₹{{ number_format($cart['price'], 2) }}</span>
                    </td>
                    <td class="qty text-center" data-title="Qty">
                      <div class="input-group justify-content-center">
                        <button type="button" class="btn btn-primary btn-number" data-type="minus" data-field="quant[{{ $key }}]"><i class="ti-minus"></i></button>
                        <input type="text" name="quant[{{ $key }}]" class="input-number text-center" data-min="1" data-max="100" value="{{ $cart->quantity }}">
                        <input type="hidden" name="qty_id[]" value="{{ $cart->id }}">
                        <button type="button" class="btn btn-primary btn-number" data-type="plus" data-field="quant[{{ $key }}]"><i class="ti-plus"></i></button>
                      </div>
                    </td>
                    <td class="total-amount cart_single_price text-center" data-title="Total">
                      <span class="money">₹{{ number_format($cart['amount'], 2) }}</span>
                    </td>
                    <td class="action text-center" data-title="Remove">
                      <a href="{{ route('cart-delete', $cart->id) }}"><i class="ti-trash remove-icon"></i></a>
                    </td>
                  </tr>
                @endforeach
                <tr>
                  <td colspan="5"></td>
                  <td class="float-right">
                    <button class="btn btn-success" type="submit">Update</button>
                  </td>
                </tr>
              @else
                <tr>
                  <td class="text-center" colspan="6">
                    There are no items in your cart. 
                    <a href="{{ route('product-grids') }}" style="color:#F7941D;">Continue shopping</a>
                  </td>
                </tr>
              @endif
            </tbody>
          </table>
        </form>
      </div>
    </div>

    {{-- Total Amount & Coupon Section --}}
    <div class="row">
      <div class="col-12">
        <div class="total-amount">
          <div class="row">
            <div class="col-lg-8 col-md-5 col-12">
              <div class="left">
                <div class="coupon">
                  <form action="{{ route('coupon-store') }}" method="POST">
                    @csrf
                    <input name="code" placeholder="Enter Your Coupon" required>
                    <button class="btn">Apply</button>
                  </form>

                  {{-- Messages --}}
                  @if(session('success'))
                    <p class="text-success mt-2">{{ session('success') }}</p>
                  @endif
                  @if(session('error'))
                    <p class="text-danger mt-2">{{ session('error') }}</p>
                  @endif

                  {{-- Remove Coupon --}}
                  @if(session()->has('coupon'))
                    <a href="{{ route('coupon.remove') }}" class="btn btn-danger mt-2">Remove Coupon</a>
                  @endif
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-md-7 col-12">
              <div class="right">
                <ul>
                  <li class="order_subtotal" data-price="{{ Helper::totalCartPrice() }}">
                    Cart Subtotal <span>₹{{ number_format(Helper::totalCartPrice(), 2) }}</span>
                  </li>

                  @if(session()->has('coupon'))
                    <li class="coupon_price" data-price="{{ Session::get('coupon')['value'] }}">
                      Coupon ({{ Session::get('coupon')['code'] }})
                      <span>- ₹{{ number_format(Session::get('coupon')['value'], 2) }}</span>
                    </li>
                  @endif

                  @php
                    $total_amount = Helper::totalCartPrice();
                    if(session()->has('coupon')){
                      $total_amount -= Session::get('coupon')['value'];
                    }
                  @endphp

                  <li class="last" id="order_total_price">
                    You Pay <span>₹{{ number_format(max($total_amount, 0), 2) }}</span>
                  </li>
                </ul>

                <div class="button5">
                  <a href="{{ route('checkout') }}" class="btn">Checkout</a>
                  <a href="{{ route('product-grids') }}" class="btn">Continue Shopping</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@include('frontend.layouts.newsletter')

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function() {
  function fmt(num) { return parseFloat(num || 0).toFixed(2); }
  function parseRupee(text) { return parseFloat(text.replace(/[^0-9.\-]/g, '')) || 0; }

  function recalcRow($row) {
    var unit = parseRupee($row.find('.price span').text());
    var qty = parseInt($row.find('.input-number').val()) || 1;
    var newTotal = unit * qty;
    $row.find('.cart_single_price .money').text('₹' + fmt(newTotal));
    return newTotal;
  }

  function recalcTotals() {
    var subtotal = 0;
    $('#cart_item_list tr').each(function() {
      var $money = $(this).find('.cart_single_price .money');
      if ($money.length) subtotal += parseRupee($money.text());
    });
    $('.order_subtotal span').text('₹' + fmt(subtotal));

    var coupon = parseFloat($('.coupon_price').attr('data-price')) || 0;
    var total = subtotal - coupon;
    if (total < 0) total = 0;
    $('#order_total_price span').text('₹' + fmt(total));
  }

  $('.btn-number').on('click', function(e) {
    e.preventDefault();
    var $input = $(this).closest('.input-group').find('.input-number');
    var val = parseInt($input.val()) || 1;
    var type = $(this).data('type');
    if (type === 'plus') $input.val(val + 1);
    else if (type === 'minus' && val > 1) $input.val(val - 1);
    var $row = $input.closest('tr');
    recalcRow($row);
    recalcTotals();
  });

  $('.input-number').on('input', function() {
    var val = $(this).val().replace(/[^0-9]/g, '');
    if (val === '' || val < 1) val = 1;
    $(this).val(val);
  });
});
</script>
@endpush
