
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Bloom & Beyond</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Georgia, serif;
            background: #f5f4ef;
            color: #292522;
        }

        .container {
            max-width: 850px;
            margin: 45px auto;
            padding: 30px;
        }

        h1 { font-size: 34px; font-weight: normal; margin-bottom: 25px; }

        .checkout-box {
            background: #f8f5eb;
            border: 1px solid #e5e1d8;
            padding: 28px;
            box-shadow: 0 2px 5px rgba(0,0,0,.08);
        }

        label { display: block; margin: 16px 0 7px; }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-family: Georgia, serif;
            font-size: 15px;
        }

        textarea { min-height: 100px; resize: vertical; }

        .summary {
            border-top: 1px solid #ddd;
            margin-top: 22px;
            padding-top: 18px;
        }

        .summary p {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .place-order, .back {
            display: block;
            width: 100%;
            padding: 13px;
            border-radius: 25px;
            text-align: center;
            text-decoration: none;
            font-family: Georgia, serif;
            font-size: 15px;
            cursor: pointer;
            margin-top: 15px;
        }

        .place-order {
            background: #dc70bb;
            color: white;
            border: none;
        }

        .place-order:hover { background: #d45cae; }

        .back {
            background: white;
            color: #333;
            border: 1px solid #ddd;
        }

        .error { color: #c62828; margin-top: 5px; font-size: 13px; }

        @media(max-width: 600px) {
            .container { margin: 15px auto; padding: 15px; }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Checkout</h1>

    <div class="checkout-box">

        <form action="{{ route('checkout.place') }}" method="POST">
            @csrf

            <h2>Delivery Information</h2>

            <label>Full Name</label>
            <input type="text" name="customer_name"
                   value="{{ old('customer_name', auth()->user()->name) }}" required>
            @error('customer_name') <div class="error">{{ $message }}</div> @enderror

            <label>Contact Number</label>
            <input type="tel" name="phone" value="{{ old('phone') }}" required>
            @error('phone') <div class="error">{{ $message }}</div> @enderror

            <label>Delivery Address</label>
            <textarea name="address" required>{{ old('address') }}</textarea>
            @error('address') <div class="error">{{ $message }}</div> @enderror

            <label>Payment Method</label>
            <select name="payment_method" required>
                <option value="Cash on Delivery">Cash on Delivery</option>
            </select>

            <div class="summary">
                <h3>Order Summary</h3>

                <p>
                    <span>Subtotal</span>
                    <span>₱{{ number_format($subtotal, 2) }}</span>
                </p>

                <p>
                    <span>Delivery Fee</span>
                    <span>₱{{ number_format($delivery, 2) }}</span>
                </p>

                <p>
                    <strong>Total</strong>
                    <strong>₱{{ number_format($totalAmount, 2) }}</strong>
                </p>
            </div>

            <button type="submit" class="place-order">
                Place Order →
            </button>

            <a href="{{ route('cart.view') }}" class="back">
                Back to Cart
            </a>
        </form>

    </div>
</div>

</body>
</html>
