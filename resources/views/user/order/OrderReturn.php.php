@extends('user.layouts.master')

@section('title','Order Detail')

@section('main-content')
<div class="card">
    <h5 class="card-header">
        Order Details
        <a href="{{route('order.pdf',$order->id)}}" class="btn btn-sm btn-primary shadow-sm float-right">
            <i class="fas fa-download fa-sm text-white-50"></i> Generate PDF
        </a>
    </h5>
    <div class="card-body">
        @if($order)
        
        <!-- Order Status Tracker for User -->
        <div class="order-status-tracker mb-5">
            <div class="tracker-header">
                <div class="tracker-title">
                    <h5 class="mb-0">Order Tracking</h5>
                    <small class="text-muted">Track your order progress</small>
                </div>
                <div class="tracking-info">
                    @if($order->tracking_number)
                        <div class="tracking-number">
                            <strong>Tracking #:</strong> {{ $order->tracking_number }}
                        </div>
                    @endif
                    @if($order->expected_arrival)
                        <div class="expected-arrival">
                            <strong>Expected Arrival:</strong> {{ $order->expected_arrival }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="status-steps">
                @php
                    // Define the three main steps
                    $steps = [
                        ['icon' => 'fas fa-shopping-cart', 'label' => 'ORDER PLACED', 'description' => 'Order has been received'],
                        ['icon' => 'fas fa-cog', 'label' => 'PROCESS', 'description' => 'Order is being processed'],
                        ['icon' => 'fas fa-check-circle', 'label' => 'DELIVERED', 'description' => 'Order has been delivered']
                    ];
                    
                    // Map order status to step index
                    $statusToIndex = [
                        'new' => 0,
                        'process' => 1,
                        'delivered' => 2
                    ];
                    
                    $currentStatus = $order->status;
                    $currentIndex = $statusToIndex[$currentStatus] ?? -1;
                @endphp

                @if($order->status != 'cancelled')
                    @foreach($steps as $index => $step)
                    <div class="status-step {{ $currentIndex >= $index ? 'completed' : '' }} {{ $currentIndex == $index ? 'active' : '' }}">
                        <div class="step-content">
                            <div class="step-icon-wrapper">
                                <div class="step-icon">
                                    <i class="{{ $step['icon'] }}"></i>
                                </div>
                                @if($currentIndex > $index)
                                <div class="step-checkmark">
                                    <i class="fas fa-check"></i>
                                </div>
                                @endif
                            </div>
                            <div class="step-text">
                                <div class="step-label">{{ $step['label'] }}</div>
                                <div class="step-description">{{ $step['description'] }}</div>
                            </div>
                        </div>
                        @if($index < count($steps) - 1)
                        <div class="step-connector"></div>
                        @endif
                    </div>
                    @endforeach
                @else
                    <!-- Show cancelled state separately -->
                    <div class="cancelled-status text-center py-4">
                        <div class="cancelled-icon mb-3">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <h4 class="cancelled-title">ORDER CANCELLED</h4>
                        <p class="cancelled-description">This order has been cancelled and will not be processed further.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Order Summary for User -->
        <div class="order-summary mb-4">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="card bg-light h-100">
                        <div class="card-body text-center">
                            <h6 class="card-title text-muted">Order Number</h6>
                            <h5 class="text-primary">{{ $order->order_number }}</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-light h-100">
                        <div class="card-body text-center">
                            <h6 class="card-title text-muted">Order Date</h6>
                            <h6>{{ $order->created_at->format('M d, Y') }}</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-light h-100">
                        <div class="card-body text-center">
                            <h6 class="card-title text-muted">Total Amount</h6>
                            <h6 class="text-success">${{ number_format($order->total_amount, 2) }}</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-light h-100">
                        <div class="card-body text-center">
                            <h6 class="card-title text-muted">Order Status</h6>
                            @if($order->status=='new')
                            <span class="badge badge-primary">{{ $order->status }}</span>
                            @elseif($order->status=='process')
                            <span class="badge badge-warning">{{ $order->status }}</span>
                            @elseif($order->status=='delivered')
                            <span class="badge badge-success">{{ $order->status }}</span>
                            @else
                            <span class="badge badge-danger">{{ $order->status }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="order-items mb-4">
            <h5 class="mb-3">Order Items</h5>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="thead-light">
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
                                <td>Product Information</td>
                                <td>{{ $order->quantity }}</td>
                                <td>${{ number_format($order->total_amount / $order->quantity, 2) }}</td>
                                <td>${{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                        @endif
                    </tbody>
                    <tfoot class="font-weight-bold">
                        <tr>
                            <td colspan="3" class="text-right">Subtotal:</td>
                            <td>${{ number_format($order->sub_total ?? $order->total_amount, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-right">Shipping:</td>
                            <td>${{ number_format(optional($order->shipping)->price ?? 0, 2) }}</td>
                        </tr>
                        @if(($order->coupon ?? 0) > 0)
                        <tr>
                            <td colspan="3" class="text-right">Discount:</td>
                            <td>-${{ number_format($order->coupon ?? 0, 2) }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td colspan="3" class="text-right">Total Amount:</td>
                            <td>${{ number_format($order->total_amount, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <section class="confirmation_part section_padding">
            <div class="order_boxes">
                <div class="row">
                    <!-- ORDER INFORMATION -->
                    <div class="col-lg-6 col-lx-4 mb-4">
                        <div class="order-info">
                            <h4 class="text-center pb-4">ORDER INFORMATION</h4>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Order Number</strong></td>
                                    <td>{{ $order->order_number }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Order Date</strong></td>
                                    <td>{{ $order->created_at->format('D d M, Y') }} at {{ $order->created_at->format('g : i a') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Quantity</strong></td>
                                    <td>{{ $order->quantity }} items</td>
                                </tr>
                                <tr>
                                    <td><strong>Order Status</strong></td>
                                    <td>
                                        <span class="badge 
                                            @if($order->status=='new') badge-primary
                                            @elseif($order->status=='process') badge-warning
                                            @elseif($order->status=='delivered') badge-success
                                            @else badge-danger @endif">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Shipping Charge</strong></td>
                                    <td>$ {{ number_format(optional($order->shipping)->price ?? 0, 2) }}</td>
                                </tr>
                                @if(($order->coupon ?? 0) > 0)
                                <tr>
                                    <td><strong>Coupon Discount</strong></td>
                                    <td>$ {{ number_format($order->coupon ?? 0, 2) }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td><strong>Total Amount</strong></td>
                                    <td class="font-weight-bold">$ {{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Payment Method</strong></td>
                                    <td>{{ $order->payment_method == 'cod' ? 'Cash on Delivery' : 'Paypal' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Payment Status</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}">
                                            {{ ucfirst($order->payment_status) }}
                                        </span>
                                    </td>
                                </tr>
                                @if($order->tracking_number)
                                <tr>
                                    <td><strong>Tracking Number</strong></td>
                                    <td>{{ $order->tracking_number }}</td>
                                </tr>
                                @endif
                                @if($order->expected_arrival)
                                <tr>
                                    <td><strong>Expected Arrival</strong></td>
                                    <td>{{ $order->expected_arrival }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <!-- SHIPPING INFORMATION -->
                    <div class="col-lg-6 col-lx-4 mb-4">
                        <div class="shipping-info">
                            <h4 class="text-center pb-4">SHIPPING INFORMATION</h4>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Full Name</strong></td>
                                    <td>{{ $order->first_name }} {{ $order->last_name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email</strong></td>
                                    <td>{{ $order->email }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Phone No.</strong></td>
                                    <td>{{ $order->phone }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Address</strong></td>
                                    <td>{{ $order->address1 }}{{ $order->address2 ? ', '.$order->address2 : '' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Country</strong></td>
                                    <td>{{ $order->country }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Post Code</strong></td>
                                    <td>{{ $order->post_code }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Support Information for User -->
        <div class="support-info mt-5 p-4 bg-light rounded">
            <h5 class="text-center mb-3">Need Help With Your Order?</h5>
            <div class="row text-center">
                <div class="col-md-4 mb-3">
                    <i class="fas fa-phone fa-2x text-primary mb-2"></i>
                    <h6>Call Us</h6>
                    <p class="text-muted">+1-234-567-8900</p>
                </div>
                <div class="col-md-4 mb-3">
                    <i class="fas fa-envelope fa-2x text-primary mb-2"></i>
                    <h6>Email Us</h6>
                    <p class="text-muted">support@example.com</p>
                </div>
                <div class="col-md-4 mb-3">
                    <i class="fas fa-comments fa-2x text-primary mb-2"></i>
                    <h6>Live Chat</h6>
                    <p class="text-muted">Available 24/7</p>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="{{ route('contact') }}" class="btn btn-outline-primary">Contact Support</a>
            </div>
        </div>

        @endif
    </div>
</div>

<!-- Delivery Success Modal for User -->
@if($order && $order->status == 'delivered')
<div class="modal fade" id="deliverySuccessModal" tabindex="-1" role="dialog" aria-labelledby="deliverySuccessModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="deliverySuccessModalLabel">
                    <i class="fas fa-check-circle mr-2"></i>Order Delivered Successfully!
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-white">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center p-5">
                <div class="success-animation mb-4">
                    <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                </div>
                <h3 class="text-success mb-3">Thank You for Your Purchase!</h3>
                <p class="lead mb-4">Your order <strong>#{{ $order->order_number }}</strong> has been successfully delivered.</p>
                
                <div class="delivery-details bg-light p-4 rounded mb-4">
                    <div class="row text-center">
                        <div class="col-md-4 mb-3">
                            <i class="fas fa-box text-primary fa-2x mb-2"></i>
                            <h6>Items Ordered</h6>
                            <p class="mb-0">{{ $order->quantity }} items</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <i class="fas fa-money-bill-wave text-success fa-2x mb-2"></i>
                            <h6>Total Amount</h6>
                            <p class="mb-0">${{ number_format($order->total_amount, 2) }}</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <i class="fas fa-calendar-check text-info fa-2x mb-2"></i>
                            <h6>Order Date</h6>
                            <p class="mb-0">{{ $order->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
                
                <p class="text-muted">We hope you enjoy your purchase! If you have any questions, please don't hesitate to contact our support team.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <a href="{{ route('order.pdf', $order->id) }}" class="btn btn-primary">
                    <i class="fas fa-download mr-2"></i>Download Invoice
                </a>
                <a href="{{ route('product-grids') }}" class="btn btn-success">
                    <i class="fas fa-shopping-cart mr-2"></i>Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>
@endif

@endsection

@push('styles')
<style>
    .order-info, .shipping-info {
        background: #f8f9fa;
        padding: 25px;
        border-radius: 10px;
        border: 1px solid #e9ecef;
    }
    .order-info h4, .shipping-info h4 {
        color: #2c3e50;
        font-weight: 600;
        border-bottom: 2px solid #27ae60;
        padding-bottom: 10px;
    }

    /* Order Status Tracker Styles for User */
    .order-status-tracker {
        margin: 30px 0;
        padding: 25px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        color: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .tracker-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid rgba(255,255,255,0.3);
    }

    .tracker-title h5 {
        font-weight: 600;
        color: white;
        margin-bottom: 5px;
    }

    .tracker-title small {
        color: rgba(255,255,255,0.8);
    }

    .tracking-info {
        text-align: right;
        color: white;
    }

    .tracking-number {
        font-weight: 600;
        margin-bottom: 5px;
    }

    .expected-arrival {
        font-size: 0.9rem;
        color: rgba(255,255,255,0.9);
    }

    .status-steps {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin: 30px 0 10px;
    }

    .status-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 2;
        flex: 1;
    }

    .step-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        position: relative;
    }

    .step-icon-wrapper {
        position: relative;
        margin-bottom: 15px;
    }

    .step-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: white;
        font-size: 24px;
        transition: all 0.4s ease;
        border: 3px solid rgba(255,255,255,0.3);
    }

    .step-checkmark {
        position: absolute;
        top: -5px;
        right: -5px;
        width: 25px;
        height: 25px;
        border-radius: 50%;
        background: #4cd137;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 12px;
        border: 2px solid white;
    }

    .step-text {
        max-width: 120px;
    }

    .step-label {
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
        color: rgba(255,255,255,0.9);
        transition: all 0.3s ease;
    }

    .step-description {
        font-size: 11px;
        color: rgba(255,255,255,0.7);
        line-height: 1.3;
    }

    .step-connector {
        position: absolute;
        top: 35px;
        left: 60%;
        right: -40%;
        height: 4px;
        background: rgba(255,255,255,0.3);
        z-index: 1;
        transition: all 0.4s ease;
    }

    /* Active State */
    .status-step.active .step-icon {
        background: #ffd700;
        color: #333;
        transform: scale(1.1);
        box-shadow: 0 0 0 6px rgba(255,215,0,0.3);
        border-color: #ffd700;
    }

    .status-step.active .step-label {
        color: #ffd700;
        font-weight: 800;
    }

    .status-step.active .step-description {
        color: rgba(255,255,255,0.9);
    }

    /* Completed State */
    .status-step.completed .step-icon {
        background: #4cd137;
        border-color: #4cd137;
        transform: scale(1.05);
    }

    .status-step.completed .step-connector {
        background: #4cd137;
    }

    .status-step.completed .step-label {
        color: #4cd137;
    }

    /* Cancelled State */
    .cancelled-status {
        width: 100%;
        padding: 40px 20px;
    }

    .cancelled-icon {
        font-size: 80px;
        color: #e74c3c;
        margin-bottom: 20px;
    }

    .cancelled-title {
        color: #e74c3c;
        font-weight: 700;
        margin-bottom: 10px;
        font-size: 24px;
    }

    .cancelled-description {
        color: rgba(255,255,255,0.8);
        font-size: 16px;
        max-width: 400px;
        margin: 0 auto;
    }

    /* Order Summary Cards */
    .order-summary .card {
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }

    .order-summary .card:hover {
        transform: translateY(-5px);
    }

    /* Support Info */
    .support-info {
        border-left: 4px solid #27ae60;
    }

    /* Delivery Success Modal Styles */
    .success-animation {
        animation: bounceIn 1s ease-in-out;
    }

    @keyframes bounceIn {
        0% {
            opacity: 0;
            transform: scale(0.3);
        }
        50% {
            opacity: 1;
            transform: scale(1.05);
        }
        70% {
            transform: scale(0.9);
        }
        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    .delivery-details {
        border-left: 4px solid #28a745;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .tracker-header {
            flex-direction: column;
            text-align: center;
        }
        
        .tracking-info {
            text-align: center;
            margin-top: 10px;
        }
        
        .status-steps {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .status-steps::before {
            display: none;
        }
        
        .status-step {
            flex-direction: row;
            margin-bottom: 15px;
            width: 100%;
        }
        
        .step-icon {
            margin-bottom: 0;
            margin-right: 15px;
        }
        
        .step-connector {
            display: none;
        }

        .order-summary .row {
            margin: 0 -5px;
        }

        .order-summary .col-md-3 {
            padding: 0 5px;
        }

        .modal-dialog {
            margin: 20px;
        }
    }

    @media (max-width: 480px) {
        .order-status-tracker {
            padding: 20px 15px;
        }
        
        .step-icon {
            width: 50px;
            height: 50px;
            font-size: 18px;
        }
        
        .step-checkmark {
            width: 20px;
            height: 20px;
            font-size: 10px;
        }

        .cancelled-icon {
            font-size: 60px;
        }

        .cancelled-title {
            font-size: 20px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Show delivery success modal if order is delivered
        @if($order && $order->status == 'delivered')
        $('#deliverySuccessModal').modal('show');

        // Add confetti effect when modal is shown
        $('#deliverySuccessModal').on('shown.bs.modal', function () {
            createConfetti();
        });

        function createConfetti() {
            const emojis = ['🎉', '🎊', '✅', '🎈', '⭐', '💫'];
            
            for (let i = 0; i < 15; i++) {
                const confetti = $('<div class="confetti">' + emojis[Math.floor(Math.random() * emojis.length)] + '</div>');
                confetti.css({
                    position: 'fixed',
                    fontSize: Math.random() * 20 + 15 + 'px',
                    left: Math.random() * 100 + '%',
                    top: '-50px',
                    opacity: 0,
                    zIndex: 9999,
                    pointerEvents: 'none',
                    animation: `confettiFall ${Math.random() * 3 + 2}s ease-in-out forwards`,
                    animationDelay: Math.random() * 2 + 's'
                });
                
                $('body').append(confetti);
                
                setTimeout(() => {
                    confetti.remove();
                }, 5000);
            }
        }

        // Add CSS for confetti animation
        $('<style>')
            .prop('type', 'text/css')
            .html(`
                @keyframes confettiFall {
                    0% {
                        transform: translateY(0) rotate(0deg);
                        opacity: 1;
                    }
                    100% {
                        transform: translateY(100vh) rotate(360deg);
                        opacity: 0;
                    }
                }
            `)
            .appendTo('head');
        @endif
    });
</script>
@endpush