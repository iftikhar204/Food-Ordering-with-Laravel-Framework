@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
    <style>
        /* ... (your existing styles) ... */

        /* Styles for new buttons */
        .btn-cancel-order {
            background-color: #ffc107;
            /* Yellow for cancel */
            border-color: #ffc107;
            color: #856404;
            transition: all 0.2s ease-in-out;
        }

        .btn-cancel-order:hover {
            background-color: #e0a800;
            border-color: #e0a800;
            color: white;
            transform: translateY(-2px);
        }

        .btn-delete-order {
            background-color: #dc3545;
            /* Red for delete */
            border-color: #dc3545;
            color: white;
            transition: all 0.2s ease-in-out;
        }

        .btn-delete-order:hover {
            background-color: #c82333;
            border-color: #c82333;
            color: white;
            transform: translateY(-2px);
        }
    </style>

    <div class="container py-5">
        <h1 class="text-center mb-5 orders-header animate__animated animate__fadeInDown">My Orders</h1>

        <div class="row g-4">
            @forelse($orders as $order)
                <div class="col-lg-6 animate__animated animate__fadeInUp animate__delay-{{ $loop->index * 0.05 }}s">
                    <div class="card order-card h-100">
                        <div class="card-header">
                            <div class="d-flex flex-column align-items-start">
                                <span>Order #<span class="order-id">{{ $order->id }}</span></span>
                                <small class="text-muted mt-1">{{ $order->created_at->format('M d, Y H:i A') }}</small>
                            </div>
                            <span class="order-status-badge status-{{ strtolower($order->status) }}">
                                {{ $order->status }}
                            </span>
                        </div>
                        <div class="card-body">
                            <h5 class="mb-3">Order Items:</h5>
                            <ul class="list-group list-group-flush order-items-list mb-4">
                                @foreach ($order->items as $item)
                                    <li class="list-group-item">
                                        <span>{{ $item->product_name }} (x{{ $item->quantity }})</span>
                                        <span>${{ number_format($item->price * $item->quantity, 2) }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <h5 class="mb-3 mt-4">Summary:</h5>
                            <div class="order-summary-item">
                                <span>Subtotal:</span>
                                <span>${{ number_format($order->subtotal, 2) }}</span>
                            </div>
                            <div class="order-summary-item">
                                <span>Delivery Fee:</span>
                                <span>${{ number_format($order->delivery_fee, 2) }}</span>
                            </div>
                            <div class="order-summary-item total-line">
                                <span>Total:</span>
                                <span>${{ number_format($order->total, 2) }}</span>
                            </div>

                            <h5 class="mb-3 mt-4">Delivery To:</h5>
                            <p class="mb-1 fw-bold text-secondary">{{ $order->full_name }}</p>
                            <p class="mb-1">{{ $order->delivery_address }}, {{ $order->city }} {{ $order->zip_code }}
                            </p>
                            <p class="mt-3">Payment Method: <strong
                                    class="text-secondary">{{ ucfirst($order->payment_method) }}</strong></p>
                        </div>
                        <div class="card-footer text-center">
                            <a href="{{ route('order.confirmation', $order->id) }}"
                                class="btn btn-outline-primary btn-sm rounded-pill px-3 py-2">
                                View Order Details <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                            <br>
                            <br>
                            {{-- Conditional Cancel Button (Only if status is 'pending') --}}
                            @if ($order->status === 'pending')
                                {{-- MODIFIED CONDITION HERE --}}
                                <form action="{{ route('order.cancel', $order->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to cancel Order #{{ $order->id }}? This action cannot be undone.');">
                                    @csrf
                                    <button type="submit" class="btn btn-cancel-order btn-sm rounded-pill px-3 py-2">
                                        <i class="fas fa-times-circle me-2"></i> Cancel Order
                                    </button>
                                </form>
                            @endif
                            <br>
                            {{-- Conditional Delete Button (for cancelled orders only) --}}
                            @if ($order->status === 'cancelled')
                                <form action="{{ route('order.delete', $order->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to permanently delete Order #{{ $order->id }}? This action cannot be undone.');">
                                    @csrf
                                    @method('DELETE') {{-- Use DELETE method for RESTful deletion --}}
                                    <button type="submit" class="btn btn-delete-order btn-sm rounded-pill px-3 py-2">
                                        <i class="fas fa-trash-alt me-2"></i> Delete Order
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 empty-orders-message animate__animated animate__fadeIn">
                    <i class="fas fa-box-open fa-6x text-muted mb-4"></i>
                    <h3 class="mb-3">No orders found!</h3>
                    <p class="lead text-muted mb-4">It looks like you haven't placed any orders yet. Start your culinary
                        journey!</p>
                    <a href="{{ route('menu') }}" class="btn btn-primary btn-lg rounded-pill px-5">Browse Menu <i
                            class="fas fa-utensils ms-2"></i></a>
                </div>
            @endforelse
        </div>
    </div>
@endsection
