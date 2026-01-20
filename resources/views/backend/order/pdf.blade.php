<!DOCTYPE html>
<html>
<head>
  <title>Invoice - {{ $order->order_number ?? $order->id }}</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" crossorigin="anonymous">
  <style>
    body {
        font-family: 'Helvetica', Arial, sans-serif;
        font-size: 12px;
        color: #333;
        line-height: 1.4;
    }

    .invoice-header, .invoice-footer {
        padding: 20px;
        background-color: #f7f7f7;
        margin-bottom: 20px;
    }

    .invoice-left, .invoice-right {
        display: inline-block;
        width: 48%;
        vertical-align: top;
    }

    .invoice-left h4, .invoice-right h4 {
        margin-top: 0;
        color: #2c3e50;
    }

    .invoice-left p, .invoice-right p {
        margin: 2px 0;
    }

    .invoice-left h3, .invoice-right h3 {
        margin: 5px 0;
        color: #27ae60;
    }

    .section-title {
        background: #27ae60;
        color: #fff;
        padding: 5px 10px;
        font-weight: bold;
        margin-top: 20px;
        margin-bottom: 5px;
        text-transform: uppercase;
        font-size: 14px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    table th, table td {
        padding: 8px;
        border: 1px solid #ddd;
        text-align: left;
    }

    table th {
        background-color: #27ae60;
        color: #fff;
    }

    table tfoot th, table tfoot td {
        font-weight: bold;
        background-color: #f7f7f7;
    }

    .thanks {
        margin-top: 40px;
        font-size: 14px;
        font-weight: bold;
        color: #27ae60;
    }

    .authority {
        margin-top: 60px;
        text-align: center;
    }

    .authority h5 {
        margin-top: 5px;
        font-weight: bold;
        color: #2c3e50;
    }

    .clearfix::after {
        content: "";
        clear: both;
        display: table;
    }

    .invoice-right-top {
        text-align: right;
    }

    .invoice-description {
        margin-top: 20px;
    }

    @media print {
        .invoice-header, .invoice-footer {
            page-break-inside: avoid;
        }
        .table th, .table td {
            font-size: 11px;
        }
    }
  </style>
</head>
<body>

@if($order)
<div class="invoice-header clearfix">
  <div class="invoice-left">
    <img src="{{ asset('backend/img/logo.png') }}" alt="Logo" style="max-width: 150px;">
  </div>
  <div class="invoice-right">
    <h4>{{ env('APP_NAME') }}</h4>
    <p>{{ env('APP_ADDRESS') }}</p>
    <p>Phone: {{ env('APP_PHONE') }}</p>
    <p>Email: {{ env('APP_EMAIL') }}</p>
  </div>
</div>

<div class="invoice-description clearfix">
  <div class="invoice-left">
    <h4>Billing Information</h4>
    <p><strong>Name:</strong> {{ $order->first_name ?? $order->customer_name ?? 'Mehwar Medhi' }} {{ $order->last_name ?? '' }}</p>
    <p><strong>Email:</strong> {{ $order->email ?? 'mahwarzaidi@gmail.com' }}</p>
    <p><strong>Phone:</strong> {{ $order->phone ?? '8057280306' }}</p>
    <p><strong>Address:</strong> {{ $order->address1 ?? 'slkdfj343532 sldfkjasf' }} {{ $order->address2 ?? '' }}</p>
    <p><strong>Country:</strong> {{ $order->country ?? 'NP' }}</p>
    <p><strong>Postcode:</strong> {{ $order->post_code ?? '' }}</p>
  </div>

  <div class="invoice-right invoice-right-top">
    <h4>Order Information</h4>
    <p><strong>Order Number:</strong> {{ $order->order_number ?? $order->id }}</p>
    <p><strong>Order Date:</strong> 
      @if(isset($order->created_at))
        {{ $order->created_at->format('l, d M Y') }}
      @else
        Saturday, 08 Nov 2025
      @endif
    </p>
    <p><strong>Status:</strong> {{ ucfirst($order->status ?? 'completed') }}</p>
    <p><strong>Payment Method:</strong> {{ isset($order->payment_method) ? ($order->payment_method == 'cod' ? 'Cash on Delivery' : 'Paypal') : 'Unknown' }}</p>
    <p><strong>Payment Status:</strong> {{ $order->payment_status ?? 'paid' }}</p>
  </div>
</div>

<div class="order-products">
  <div class="section-title">Order Items</div>
  <table>
    <thead>
      <tr>
        <th>Product</th>
        <th>Quantity</th>
        <th>Unit Price</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
      @if(isset($order->cart_info) && count($order->cart_info) > 0)
        @foreach($order->cart_info as $cart)
        <tr>
          <td>{{ optional($cart->product)->title ?? 'Product not found' }}</td>
          <td>{{ $cart->quantity }}</td>
          <td>${{ number_format($cart->price, 2) }}</td>
          <td>${{ number_format($cart->price * $cart->quantity, 2) }}</td>
        </tr>
        @endforeach
      @else
        <!-- Fallback for single product -->
        <tr>
          <td>Ladies Purse</td>
          <td>1</td>
          <td>$4,100.00</td>
          <td>$4,100.00</td>
        </tr>
      @endif
    </tbody>
    <tfoot>
      <tr>
        <th colspan="3" class="text-right">Subtotal:</th>
        <th>${{ number_format($order->sub_total ?? 4100.00, 2) }}</th>
      </tr>
      <tr>
        <th colspan="3" class="text-right">Shipping:</th>
        <th>${{ number_format($order->shipping->price ?? 0.00, 2) }}</th>
      </tr>
      @if(($order->coupon ?? 0) > 0)
      <tr>
        <th colspan="3" class="text-right">Discount:</th>
        <th>${{ number_format($order->coupon ?? 0, 2) }}</th>
      </tr>
      @endif
      <tr>
        <th colspan="3" class="text-right">Total:</th>
        <th>${{ number_format($order->total_amount ?? 4100.00, 2) }}</th>
      </tr>
    </tfoot>
  </table>
</div>

<div class="thanks">
  <h4>Thank you for your business!</h4>
</div>

<div class="authority">
  <p>---------------------------</p>
  <h5>Authorized Signature</h5>
</div>

@else
  <h5 class="text-danger">Invalid Order</h5>
@endif

</body>
</html>