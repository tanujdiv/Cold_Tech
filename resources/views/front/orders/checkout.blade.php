@extends('front.layouts.app')

@section('content')
    <div class="container py-4">
        <h2>Checkout</h2>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif


        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">

                    <form id="checkout-form" action="{{ route('place.order') }}" method="POST">
                        @csrf

                        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                        <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
                        <input type="hidden" name="razorpay_signature" id="razorpay_signature">

                        <div class="card-body">
                            <h5 class="mb-3">Payment Method</h5>
                            <div class="mb-3">
                                <div class="form-check mb-2">


                                    @php
                                        $setting = \App\Models\Setting::first();
                                    @endphp

                                    @if ($setting && $setting->cod_enabled)
                                        <input type="radio" name="payment_method" value="cod" id="pay_cod"
                                            class="form-check-input" checked>
                                        <label for="pay_cod" class="form-check-label">Cash On Delivery</label>
                                    @endif

                                </div>
                                <div class="form-check">
                                    <input type="radio" name="payment_method" value="razorpay" id="pay_razorpay"
                                        class="form-check-input">
                                    <label for="pay_razorpay" class="form-check-label">Razorpay</label>
                                </div>
                            </div>

                            <hr>

                            <h5 class="mb-3">Shipping Information</h5>
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="customer_name" value="{{ auth()->user()->name }}"
                                    class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="customer_email" value="{{ auth()->user()->email }}"
                                    class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" name="customer_phone" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Shipping Address</label>
                                <textarea name="shipping_address" class="form-control" rows="4" required></textarea>
                            </div>

                            <button type="button" onclick="handlePayment()" class="btn btn-primary w-100 py-2 fs-5">
                                Place Order
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-4">
                {{-- Show Coupon Button --}}
                <button type="button" class="btn btn-outline-primary w-100 mb-3" onclick="toggleCoupons()">
                    Show Coupons
                </button>

                {{-- Coupon Section --}}
                <div id="couponSection" class="mb-3" style="display:none;">
                    <h5>Available Coupons</h5>

                    @if ($coupons->count())
                        @foreach ($coupons as $coupon)
                            @php
                                $eligible = $subtotal >= $coupon->minimum_amount;
                                $applied = session('coupon_id') == $coupon->id;
                            @endphp

                            <div
                                class="card mb-2 {{ $applied ? 'border-success bg-light' : '' }} {{ !$eligible ? 'opacity-50' : '' }}">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong class="text-primary">{{ $coupon->code }}</strong>
                                        @if ($applied)
                                            <span class="badge bg-success">Applied</span>
                                        @endif
                                    </div>
                                    <hr class="my-2">
                                    <p class="mb-1 small">
                                        Discount:
                                        <strong>
                                            @if ($coupon->type == 'percentage')
                                                {{ $coupon->value }}%
                                            @else
                                                ₹{{ number_format($coupon->value, 2) }}
                                            @endif
                                        </strong>
                                    </p>
                                    <p class="mb-1 small">Minimum Order:
                                        ₹{{ number_format($coupon->minimum_amount, 2) }}</p>
                                    <p class="mb-2 small text-muted">Expiry:
                                        {{ \Carbon\Carbon::parse($coupon->expiry_date)->format('d M Y') }}</p>

                                    @if (!$eligible)
                                        <div class="text-danger small">Minimum order amount not reached</div>
                                    @endif

                                    @if ($eligible && !$applied)
                                        <form action="{{ route('coupon.apply') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="coupon_code" value="{{ $coupon->code }}">
                                            <button class="btn btn-primary btn-sm w-100 mt-2">
                                                Apply Coupon
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="alert alert-warning py-2">No coupons available.</div>
                    @endif
                </div>

                {{-- Order Summary --}}
                <div class="card">
                    <div class="card-body">
                        <h5>Order Summary</h5>
                        <hr>

                        @if ($totalSavings > 0)
                            <p class="d-flex justify-content-between text-danger">
                                <span>Original Total:</span>
                                <span class="text-decoration-line-through">
                                    ₹{{ number_format($originalTotal, 2) }}
                                </span>
                            </p>

                            <p class="d-flex justify-content-between text-success">
                                <span>You Save:</span>
                                <span>
                                    - ₹{{ number_format($totalSavings, 2) }}
                                </span>
                            </p>
                        @endif

                        <p class="d-flex justify-content-between">
                            <span>Subtotal:</span>
                            <span>₹{{ number_format($subtotal, 2) }}</span>
                        </p>

                        <p class="d-flex justify-content-between text-success">
                            <span>Coupon Discount:</span>
                            <span>- ₹{{ number_format($discount, 2) }}</span>
                        </p>

                        @foreach ($taxes as $tax)
                            <p class="d-flex justify-content-between">
                                <span>{{ $tax->name }}:</span>
                                <span>
                                    @if ($tax->type == 'percentage')
                                        {{ $tax->value }}%
                                    @else
                                        ₹{{ number_format($tax->value, 2) }}
                                    @endif
                                </span>
                            </p>
                        @endforeach

                        <hr>

                        <p class="d-flex justify-content-between mb-0">
                            <span>Total Charges:</span>
                            <span>₹{{ number_format($taxTotal, 2) }}</span>
                        </p>

                        <hr>

                        <h4 class="d-flex justify-content-between align-items-center">
                            <span>Grand Total:</span>
                            <span class="text-primary">
                                ₹{{ number_format($grandTotal, 2) }}
                            </span>
                        </h4>

                        @if (session('coupon_id'))
                            <form action="{{ route('coupon.remove') }}" method="POST" class="mt-3">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm w-100">
                                    Remove Coupon
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        function toggleCoupons() {
            let section = document.getElementById('couponSection');
            section.style.display = (section.style.display === 'none') ? 'block' : 'none';
        }

        function handlePayment() {
            let paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
            let form = document.getElementById('checkout-form');

            // Form Validation Check (Name, Address missing check)
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            if (paymentMethod === 'cod') {
                form.submit();
                return;
            }

            // Razorpay Payment Flow
            fetch("{{ route('razorpay.payment') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        amount: {{ $grandTotal }}
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        return;
                    }

                    var options = {
                        key: "{{ config('services.razorpay.key') }}",
                        amount: data.amount,
                        currency: "INR",
                        name: "Cold Tech",
                        description: "Order Payment",
                        order_id: data.id,
                        handler: function(response) {
                            // Razorpay IDs ko form hidden fields me set karna
                            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                            document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
                            document.getElementById('razorpay_signature').value = response.razorpay_signature;

                            // Ab database entries ke liye form submit karein
                            form.submit();
                        },
                        prefill: {
                            name: document.querySelector('input[name="customer_name"]').value,
                            email: document.querySelector('input[name="customer_email"]').value,
                            contact: document.querySelector('input[name="customer_phone"]').value
                        },
                        theme: {
                            color: "#0d6efd"
                        }
                    };

                    var rzp = new Razorpay(options);
                    rzp.open();
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Something went wrong with the payment initiator.');
                });
        }
    </script>
@endsection
