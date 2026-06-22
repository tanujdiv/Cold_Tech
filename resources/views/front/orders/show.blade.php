@extends('front.layouts.app')

@section('content')

    <h2>Order Details</h2>

    <div class="card mb-4">
        <div class="card-body">

            <div class="mb-4">
                <h5>Order Tracking</h5>

                @if ($order->status != 'cancelled')
                    <div class="d-flex justify-content-between mt-4">

                        <div class="text-center">
                            <div class="badge bg-success p-2">✓</div>
                            <p class="mt-2">Order Placed</p>
                        </div>

                        <div class="text-center">
                            <div
                                class="badge {{ in_array($order->status, ['processing', 'shipped', 'delivered']) ? 'bg-success' : 'bg-secondary' }} p-2">
                                ✓</div>
                            <p class="mt-2">Processing</p>
                        </div>

                        <div class="text-center">
                            <div
                                class="badge {{ in_array($order->status, ['shipped', 'delivered']) ? 'bg-success' : 'bg-secondary' }} p-2">
                                ✓</div>
                            <p class="mt-2">Shipped</p>
                        </div>

                        <div class="text-center">
                            <div class="badge {{ $order->status == 'delivered' ? 'bg-success' : 'bg-secondary' }} p-2">✓</div>
                            <p class="mt-2">Delivered</p>
                        </div>
                    </div>
                @else
                    <div class="alert alert-danger mt-3">
                        This order has been cancelled.
                    </div>
                @endif
            </div>

            <hr>

            <p><strong>Sub Total:</strong> ₹{{ number_format($order->grand_total, 2) }}</p>
            <p><strong>Coupon:</strong> {{ $order->coupon_code ?? 'N/A' }}</p>
            <p><strong>Discount:</strong> ₹{{ number_format($order->discount_amount, 2) }}</p>

            <hr>

            <h4>Final Amount: ₹{{ number_format($order->final_amount, 2) }}</h4>

            <hr>

            <p><strong>Payment Method:</strong>
                @if ($order->payment_method == 'cod')
                    <span class="badge bg-warning text-dark">Cash On Delivery</span>
                @else
                    <span class="badge bg-primary">Online Payment</span>
                @endif
            </p>

            <p><strong>Payment Status:</strong>
                @if ($order->payment_status == 'paid')
                    <span class="badge bg-success">Paid</span>
                @else
                    <span class="badge bg-danger">Pending</span>
                @endif
            </p>

            <p><strong>Customer:</strong> {{ $order->customer_name }}</p>
            <p><strong>Email:</strong> {{ $order->customer_email }}</p>
            <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
            <p><strong>Shipping Address:</strong> {{ $order->shipping_address }}</p>
            <p><strong>Order Date:</strong> {{ $order->created_at->format('d M Y h:i A') }}</p>

        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Ordered Products</h5>
        </div>

        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th>Review</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($order->items as $item)
                        @php
                            $alreadyReviewed = \App\Models\Review::where('user_id', auth()->id())
                                ->where('product_id', $item->product_id)
                                ->exists();
                        @endphp

                        <tr>
                            <td>{{ $item->product?->name ?? 'Product Deleted' }}</td>
                            <td>₹{{ number_format($item->price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>₹{{ number_format($item->total, 2) }}</td>

                            <td>
                                @if ($order->status == 'delivered')
                                    @if (!$alreadyReviewed)
                                        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse"
                                            data-bs-target="#review{{ $item->id }}">
                                            Add Review
                                        </button>
                                    @else
                                        <span class="badge bg-success">Reviewed</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">
                                        Available After Delivery
                                    </span>
                                @endif
                            </td>
                        </tr>

                        @if ($order->status == 'delivered' && !$alreadyReviewed)
                            <tr>
                                <td colspan="5">
                                    <div class="collapse" id="review{{ $item->id }}">
                                        <form action="{{ route('reviews.store', $item->product) }}" method="POST">
                                            @csrf

                                            <div class="mb-3">
                                                <label>Rating</label>
                                                <select name="rating" class="form-control" required>
                                                    <option value="5">⭐⭐⭐⭐⭐</option>
                                                    <option value="4">⭐⭐⭐⭐</option>
                                                    <option value="3">⭐⭐⭐</option>
                                                    <option value="2">⭐⭐</option>
                                                    <option value="1">⭐</option>
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label>Review</label>
                                                <textarea name="review" rows="4" class="form-control"></textarea>
                                            </div>

                                            <button class="btn btn-success">
                                                Submit Review
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endif

                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                No products found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">
            Back To My Orders
        </a>

        <a href="{{ route('orders.invoice', $order) }}" class="btn btn-success">
            Download Invoice
        </a>
    </div>

@endsection
