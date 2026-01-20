@extends('backend.layouts.master')

@section('title','Order Detail')

@section('main-content')
<div class="card">
    <h5 class="card-header">
        Order Detail
        <a href="{{ route('order.pdf', $order->id) }}" class="btn btn-sm btn-primary shadow-sm float-right">
            <i class="fas fa-download fa-sm text-white-50"></i> Generate PDF
        </a>
    </h5>
    <div class="card-body">
        @if($order)
        
        <!-- Improved Order Status Tracker -->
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

        <!-- Rest of the code remains the same -->
        <table class="table table-striped table-hover mb-4">
            <thead>
                <tr>
                    <th>S.N.</th>
                    <th>Order No.</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Quantity</th>
                    <th>Shipping</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->first_name }} {{ $order->last_name }}</td>
                    <td>{{ $order->email }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td>${{ optional($order->shipping)->price ?? 0 }}</td>
                    <td>${{ number_format($order->total_amount, 2) }}</td>
                    <td>
                        @if($order->status=='new')
                        <span class="badge badge-primary">{{ $order->status }}</span>
                        @elseif($order->status=='process')
                        <span class="badge badge-warning">{{ $order->status }}</span>
                        @elseif($order->status=='delivered')
                        <span class="badge badge-success">{{ $order->status }}</span>
                        @else
                        <span class="badge badge-danger">{{ $order->status }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('order.edit', $order->id) }}" class="btn btn-primary btn-sm float-left mr-1" style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip" title="Edit" data-placement="bottom"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('order.destroy', [$order->id]) }}">
                            @csrf
                                 @method('delete')
                            <button class="btn btn-danger btn-sm dltBtn" data-id="{{ $order->id }}" style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip" data-placement="bottom" title="Delete">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            </tbody>
        </table>

        <section class="confirmation_part section_padding">
            <div class="order_boxes">
                <div class="row">
                    <!-- ORDER INFORMATION -->
                    <div class="col-lg-6 col-lx-4">
                        <div class="order-info">
                            <h4 class="text-center pb-4">ORDER INFORMATION</h4>
                            <table class="table">
                                <tr>
                                    <td>Order Number</td>
                                    <td>: {{ $order->order_number }}</td>
                                </tr>
                                <tr>
                                    <td>Order Date</td>
                                    <td>: {{ $order->created_at->format('D d M, Y') }} at {{ $order->created_at->format('g : i a') }}</td>
                                </tr>
                                <tr>
                                    <td>Quantity</td>
                                    <td>: {{ $order->quantity }}</td>
                                </tr>
                                <tr>
                                    <td>Order Status</td>
                                    <td>: 
                                        <span class="badge 
                                            @if($order->status=='new') badge-primary
                                            @elseif($order->status=='process') badge-warning
                                            @elseif($order->status=='delivered') badge-success
                                            @else badge-danger @endif">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Shipping Charge</td>
                                    <td>: $ {{ optional($order->shipping)->price ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <td>Coupon</td>
                                    <td>: $ {{ number_format($order->coupon ?? 0, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>Total Amount</td>
                                    <td>: $ {{ number_format($order->total_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>Payment Method</td>
                                    <td>: {{ $order->payment_method == 'cod' ? 'Cash on Delivery' : 'Paypal' }}</td>
                                </tr>
                                <tr>
                                    <td>Payment Status</td>
                                    <td>: 
                                        <span class="badge badge-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}">
                                            {{ $order->payment_status }}
                                        </span>
                                    </td>
                                </tr>
                                @if($order->tracking_number)
                                <tr>
                                    <td>Tracking Number</td>
                                    <td>: {{ $order->tracking_number }}</td>
                                </tr>
                                @endif
                                @if($order->expected_arrival)
                                <tr>
                                    <td>Expected Arrival</td>
                                    <td>: {{ $order->expected_arrival }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <!-- SHIPPING INFORMATION -->
                    <div class="col-lg-6 col-lx-4">
                        <div class="shipping-info">
                            <h4 class="text-center pb-4">SHIPPING INFORMATION</h4>
                            <table class="table">
                                <tr>
                                    <td>Full Name</td>
                                    <td>: {{ $order->first_name }} {{ $order->last_name }}</td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>: {{ $order->email }}</td>
                                </tr>
                                <tr>
                                    <td>Phone No.</td>
                                    <td>: {{ $order->phone }}</td>
                                </tr>
                                <tr>
                                    <td>Address</td>
                                    <td>: {{ $order->address1 }}{{ $order->address2 ? ', '.$order->address2 : '' }}</td>
                                </tr>
                                <tr>
                                    <td>Country</td>
                                    <td>: {{ $order->country }}</td>
                                </tr>
                                <tr>
                                    <td>Post Code</td>
                                    <td>: {{ $order->post_code }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif
    </div>
</div>

<!-- Delivery Success Modal -->
@if($order && $order->status == 'delivered')
<div class="modal fade" id="deliverySuccessModal" tabindex="-1" role="dialog" aria-labelledby="deliverySuccessModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="deliverySuccessModalLabel">
                    <i class="fas fa-check-circle mr-2"></i>Order Successfully Delivered!
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-white">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center p-5">
                <div class="success-animation mb-4">
                    <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                </div>
                <h3 class="text-success mb-3">Congratulations!</h3>
                <p class="lead mb-4">Order <strong>#{{ $order->order_number }}</strong> has been successfully delivered to the customer.</p>
                
                <div class="delivery-details bg-light p-4 rounded mb-4">
                    <div class="row text-center">
                        <div class="col-md-4 mb-3">
                            <i class="fas fa-user text-primary fa-2x mb-2"></i>
                            <h6>Customer</h6>
                            <p class="mb-0">{{ $order->first_name }} {{ $order->last_name }}</p>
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
                
                <p class="text-muted">The order has been marked as completed in the system. You can review the order details above.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <a href="{{ route('order.pdf', $order->id) }}" class="btn btn-primary">
                    <i class="fas fa-download mr-2"></i>Download Invoice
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
        background: #ECECEC;
        padding: 20px;
        border-radius: 8px;
    }
    .order-info h4, .shipping-info h4 {
        text-decoration: underline;
    }

    /* Improved Order Status Tracker Styles */
    .order-status-tracker {
        margin: 30px 0;
        padding: 30px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        color: white;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .tracker-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid rgba(255,255,255,0.2);
    }

    .tracker-title h5 {
        font-weight: 700;
        color: white;
        margin-bottom: 5px;
        font-size: 1.4rem;
    }

    .tracker-title small {
        color: rgba(255,255,255,0.8);
        font-size: 0.9rem;
    }

    .tracking-info {
        text-align: right;
        color: white;
    }

    .tracking-number {
        font-weight: 600;
        margin-bottom: 5px;
        font-size: 1rem;
    }

    .expected-arrival {
        font-size: 0.9rem;
        color: rgba(255,255,255,0.9);
    }

    .status-steps {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin: 40px 0 20px;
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
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: white;
        font-size: 28px;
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
        max-width: 140px;
    }

    .step-label {
        font-size: 16px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
        color: rgba(255,255,255,0.9);
        transition: all 0.3s ease;
    }

    .step-description {
        font-size: 12px;
        color: rgba(255,255,255,0.7);
        line-height: 1.3;
    }

    .step-connector {
        position: absolute;
        top: 40px;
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
            margin-top: 15px;
        }
        
        .status-step {
            flex: 0 0 100%;
            margin-bottom: 30px;
        }
        
        .status-steps {
            flex-direction: column;
            align-items: center;
        }
        
        .step-content {
            flex-direction: row;
            text-align: left;
            width: 100%;
            max-width: 300px;
        }
        
        .step-icon-wrapper {
            margin-bottom: 0;
            margin-right: 20px;
        }
        
        .step-text {
            max-width: none;
            flex: 1;
        }
        
        .step-connector {
            display: none;
        }

        .step-icon {
            width: 60px;
            height: 60px;
            font-size: 22px;
        }

        .step-label {
            font-size: 14px;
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
        // Tooltip initialization
        $('[data-toggle="tooltip"]').tooltip();

        // Show delivery success modal if order is delivered
        @if($order && $order->status == 'delivered')
        $('#deliverySuccessModal').modal('show');

        // Add confetti effect when modal is shown
        $('#deliverySuccessModal').on('shown.bs.modal', function () {
            createConfetti();
        });

        function createConfetti() {
            const emojis = ['🎉', '🎊', '✅', '🎈', '⭐', '💫'];
            
            for (let i = 0; i < 20; i++) {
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

        // Delete button confirmation
        $('.dltBtn').click(function(e){
            e.preventDefault();
            var form = $(this).closest('form');
            var dataID = $(this).data('id');
            
            swal({
                title: "Are you sure?",
                text: "Once deleted, you will not be able to recover this order!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    form.submit();
                } else {
                    swal("Your order is safe!");
                }
            });
        });
    });
</script>
@endpush