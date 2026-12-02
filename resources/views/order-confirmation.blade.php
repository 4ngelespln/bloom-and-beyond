
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation | Bloom & Beyond</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Georgia, serif;
            background: #f8f1e5;
            color: #333;
            padding: 30px 15px;
        }

        .container {
            max-width: 750px;
            margin: 30px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,.08);
        }

        .success {
            text-align: center;
            margin-bottom: 30px;
        }

        .check {
            font-size: 55px;
            color: #82977b;
        }

        h1 {
            color: #82977b;
            font-size: 30px;
            margin: 12px 0;
        }

        h2 {
            font-size: 20px;
            margin: 25px 0 15px;
            color: #82977b;
        }

        .details {
            background: #f8f5eb;
            padding: 20px;
            border-radius: 10px;
        }

        .details p {
            margin: 10px 0;
            line-height: 1.5;
        }

        .item {
            display: flex;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }

        .item img {
            width: 75px;
            height: 75px;
            object-fit: cover;
            border-radius: 8px;
        }

        .item-info {
            flex: 1;
        }

        .item-info p {
            margin: 5px 0;
        }

        .total {
            border-top: 1px solid #ddd;
            margin-top: 20px;
            padding-top: 15px;
        }

        .total p {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
        }

        .home-btn {
            display: block;
            text-align: center;
            background: #d96bb8;
            color: white;
            text-decoration: none;
            padding: 14px;
            border-radius: 25px;
            margin-top: 30px;
        }

        .home-btn:hover {
            background: #c957a5;
        }

        @media(max-width: 500px) {
            .container {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="success">
        <div class="check">✓</div>
        <h1>Thank You for Your Order!</h1>
        <p>Your order has been placed successfully.</p>
        <p>We appreciate your purchase at Bloom & Beyond.</p>
    </div>

    <div class="details">
        <h2>Order Information</h2>

        <p><strong>Order Number:</strong> #{{ $order->id }}</p>
        <p><strong>Customer:</strong> {{ $order->customer_name }}</p>
        <p><strong>Contact:</strong> {{ $order->phone }}</p>
        <p><strong>Address:</strong> {{ $order->address }}</p>
        <p><strong>Payment:</strong> {{ $order->payment_method }}</p>
        <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
    </div>

    <h2>Items Ordered</h2>

    @foreach($order->items as $item)
        <div class="item">

            @if($item->image)
                <img src="{{ asset('images/' . $item->image) }}" alt="{{ $item->product_name }}">
            @endif

            <div class="item-info">
                <strong>{{ $item->product_name }}</strong>
                <p>Quantity: {{ $item->quantity }}</p>
                <p>Price: ₱{{ number_format($item->price, 2) }}</p>
            </div>

            <strong>
                ₱{{ number_format($item->price * $item->quantity, 2) }}
            </strong>

        </div>
    @endforeach

    <div class="total">
        <p>
            <span>Subtotal</span>
            <span>₱{{ number_format($order->subtotal, 2) }}</span>
        </p>

        <p>
            <span>Delivery Fee</span>
            <span>₱{{ number_format($order->delivery_fee, 2) }}</span>
        </p>

        <p>
            <strong>Total Amount</strong>
            <strong>₱{{ number_format($order->total, 2) }}</strong>
        </p>
    </div>

    <a href="{{ url('/') }}" class="home-btn">
        Continue Shopping
    </a>

</div>

</body>
</html>
