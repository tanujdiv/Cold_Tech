<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Invoice - {{ $order->order_number }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 14px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        table th {
            background: #f5f5f5;
        }

        .text-right {
            text-align: right;
        }

        .mt-20 {
            margin-top: 20px;
        }

        .company-name {
            font-size: 24px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div style="text-align:center">
        <div class="company-name">Cold Tech</div>
        <p>Order Invoice</p>
    </div>

    <hr>

    <table style="border:none">
        <tr>
            <td style="border:none">
                <strong>Order Number:</strong> {{ $order->order_number }}
            </td>
            <td style="border:none" class="text-right">
                <strong>Date:</strong> {{ $order->created_at->format('d M Y h:i A') }}
            </td>
        </tr>
    </table>

    <hr>

    <h3>Customer Details</h3>

    <p><strong>Name:</strong> {{ $order->customer_name }}</p>
    <p><strong>Email:</strong> {{ $order->customer_email }}</p>
    <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
    <p><strong>Shipping Address:</strong> {{ $order->shipping_address }}</p>

    <p>
        <strong>Payment Method:</strong>
        {{ $order->payment_method == 'cod' ? 'Cash On Delivery' : 'Online Payment' }}
    </p>

    <p>
        <strong>Payment Status:</strong>
        {{ ucfirst($order->payment_status) }}
    </p>

    <p>
        <strong>Order Status:</strong>
        {{ ucfirst($order->status) }}
    </p>

    <h3 class="mt-20">Order Items</h3>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product->name ?? 'Deleted Product' }}</td>
                    <td>₹{{ number_format($item->price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>₹{{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br>

    <table>
        <tr>
            <td>Sub Total</td>
            <td class="text-right">
                ₹{{ number_format($order->grand_total, 2) }}
            </td>
        </tr>

        @if ($order->coupon_code)
            <tr>
                <td>Coupon ({{ $order->coupon_code }})</td>
                <td class="text-right">
                    - ₹{{ number_format($order->discount_amount, 2) }}
                </td>
            </tr>
        @endif

        @if (!empty($order->tax_amount))
            <tr>
                <td>Taxes & Charges</td>
                <td class="text-right">
                    ₹{{ number_format($order->tax_amount, 2) }}
                </td>
            </tr>
        @endif

        <tr>
            <td><strong>Final Amount</strong></td>
            <td class="text-right">
                <strong>₹{{ number_format($order->final_amount, 2) }}</strong>
            </td>
        </tr>
    </table>

    <br><br>

    <div style="text-align:center">
        <p>Thank you for shopping with Cold Tech.</p>
        <p>This is a computer generated invoice.</p>
    </div>

</body>

</html>
