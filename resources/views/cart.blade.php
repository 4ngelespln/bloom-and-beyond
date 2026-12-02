
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>My Shopping Cart | Bloom & Beyond</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Georgia, serif;
    background: #f5f4ef;
    color: #292522;
}

.cart-container {
    max-width: 1250px;
    margin: 45px auto;
    padding: 30px;
}

/* CART HEADER */
.cart-header {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    margin-bottom: 30px;
}

.cart-header h1 {
    font-size: 38px;
    font-weight: normal;
    margin: 0;
}

/* BACK BUTTON */
.back-button {
    display: inline-block;
    color: #d96bb5 !important;
    background: transparent;
    text-decoration: none !important;
    border: 1px solid #d96bb5;
    border-radius: 8px;
    padding: 9px 20px;
    font-size: 16px;
    font-weight: bold;
    transition: 0.3s;
    flex-shrink: 0;
}

.back-button:hover {
    background: #d96bb5;
    color: white !important;
}

/* CART LAYOUT */
.cart-layout {
    display: grid;
    grid-template-columns: 2fr 0.9fr;
    gap: 25px;
    align-items: start;
    width: 100%;
}

.cart-items {
    display: flex;
    flex-direction: column;
    gap: 8px;
    grid-column: 1;
}

.cart-item {
    display: flex;
    align-items: center;
    gap: 22px;
    padding: 15px 20px;
    background: #f8f5eb;
    border: 1px solid #e5e1d8;
    box-shadow: 0 2px 4px rgba(0,0,0,0.08);
    min-height: 135px;
}

.cart-item img {
    width: 125px;
    height: 120px;
    object-fit: cover;
    border-radius: 18px;
}

.item-info {
    flex: 1;
}

.item-info h3 {
    font-size: 17px;
    font-weight: normal;
    margin-bottom: 8px;
}

.item-info p {
    font-size: 13px;
    color: #888;
    margin-bottom: 8px;
}

.price {
    font-size: 15px;
    font-weight: bold;
}

/* QUANTITY */
.item-controls {
    display: flex;
    align-items: center;
    gap: 12px;
}

.qty-form {
    display: flex;
    align-items: center;
    gap: 10px;
    background: white;
    border: 1px solid #ddd;
    border-radius: 20px;
    padding: 6px 10px;
}

.qty-form button {
    border: none;
    background: none;
    cursor: pointer;
    font-size: 16px;
}

.qty-form span {
    min-width: 15px;
    text-align: center;
}

.delete-btn {
    border: none;
    background: none;
    color: #d83232;
    font-size: 19px;
    cursor: pointer;
    padding: 5px;
}

/* ORDER SUMMARY */
.summary {
    grid-column: 2;
    grid-row: 1;
    align-self: start;
    background: #f8f5eb;
    border: 1px solid #e5e1d8;
    padding: 22px;
    margin-top: 0;
    width: 100%;
    box-shadow: 0 2px 5px rgba(0,0,0,0.08);
}

.summary h3 {
    font-size: 17px;
    margin-bottom: 22px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 18px;
    font-size: 14px;
}

.summary-total {
    border-top: 1px solid #ddd;
    padding-top: 15px;
    font-size: 17px;
    font-weight: bold;
}

/* CHECKOUT */
.checkout {
    width: 100%;
    padding: 13px;
    background: #dc70bb;
    color: white;
    border: none;
    border-radius: 25px;
    margin-top: 15px;
    cursor: pointer;
    font-family: Georgia, serif;
    font-size: 14px;
}

.checkout:hover {
    background: #d45cae;
}

.continue {
    display: block;
    text-align: center;
    text-decoration: none;
    background: white;
    color: #333;
    padding: 12px;
    border-radius: 25px;
    border: 1px solid #ddd;
    margin-top: 12px;
    font-size: 13px;
}

/* EMPTY CART */
.empty-cart {
    text-align: center;
    padding: 50px 20px;
    background: #fffdf8;
    border: 1px solid #e5e1d8;
}

.empty-cart p {
    margin: 12px 0;
    color: #888;
}

/* RESPONSIVE */
@media (max-width: 768px) {

    .cart-container {
        margin: 15px auto;
        padding: 15px;
    }

    .cart-header {
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
    }

    .cart-header h1 {
        font-size: 28px;
    }

    .back-button {
        padding: 8px 13px;
        font-size: 14px;
    }

    .cart-layout {
        grid-template-columns: 1fr;
    }

    .cart-items {
        grid-column: 1;
    }

    .cart-item {
        flex-wrap: wrap;
        gap: 12px;
        padding: 12px;
    }

    .cart-item img {
        width: 95px;
        height: 100px;
    }

    .item-info h3 {
        font-size: 15px;
    }

    .item-controls {
        width: 100%;
        justify-content: flex-end;
    }

    .summary {
        grid-column: 1;
        grid-row: auto;
        margin-top: 10px;
    }
}
</style>
</head>

<body>

<div class="cart-container">

    <!-- CART HEADER -->
    <div class="cart-header">

        <h1>Your Cart</h1>

        <a href="{{ url('/shop') }}" class="back-button">
            ← Back
        </a>

    </div>

    @if(count($cart) > 0)

    @php
        $subtotal = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $delivery = 100;
        $totalAmount = $subtotal + $delivery;
    @endphp

    <div class="cart-layout">

        <!-- CART ITEMS -->
        <div class="cart-items">

            @foreach($cart as $id => $item)

            <div class="cart-item">

                <img
                    src="{{ $item['image'] ?? '' }}"
                    alt="{{ $item['name'] }}"
                >

                <div class="item-info">

                    <h3>{{ $item['name'] }}</h3>

                    <p>
                        {{ $item['size'] ?? 'Medium' }}
                        ({{ $item['quantity'] }} items)
                    </p>

                    <div class="price">
                        ₱{{ number_format($item['price']) }}
                    </div>

                </div>

                <div class="item-controls">

                    <!-- MINUS -->
                    <form
                        action="{{ url('/cart/update/'.$id) }}"
                        method="POST"
                        class="qty-form"
                    >
                        @csrf

                        <input
                            type="hidden"
                            name="quantity"
                            value="{{ max(1, $item['quantity'] - 1) }}"
                        >

                        <button type="submit">-</button>

                        <span>{{ $item['quantity'] }}</span>
                    </form>

                    <!-- PLUS -->
                    <form
                        action="{{ url('/cart/update/'.$id) }}"
                        method="POST"
                        class="qty-form"
                    >
                        @csrf

                        <input
                            type="hidden"
                            name="quantity"
                            value="{{ $item['quantity'] + 1 }}"
                        >

                        <button type="submit">+</button>
                    </form>

                    <!-- DELETE -->
                    <form
                        action="{{ url('/cart/remove/'.$id) }}"
                        method="POST"
                    >
                        @csrf

                        <button type="submit" class="delete-btn">
                            🗑
                        </button>
                    </form>

                </div>

            </div>

            @endforeach

        </div>

        <!-- ORDER SUMMARY -->
        <div class="summary">

            <h3>Order Summary</h3>

            <div class="summary-row">
                <span>Subtotal</span>
                <span>₱{{ number_format($subtotal) }}</span>
            </div>

            <div class="summary-row">
                <span>Delivery Fee</span>
                <span>₱{{ number_format($delivery) }}</span>
            </div>

            <div class="summary-row summary-total">
                <span>Total</span>
                <span>₱{{ number_format($totalAmount) }}</span>
            </div>

           <a href="{{ route('checkout') }}" class="checkout"
   style="display:block; text-align:center; text-decoration:none;">
    Proceed to Checkout →
</a>
            <a href="{{ url('/shop') }}" class="continue">
                Continue Shopping
            </a>

        </div>

    </div>

    @else

    <!-- EMPTY CART -->
    <div class="empty-cart">

        <h2>Your cart is empty 🌷</h2>

        <p>Add some beautiful flowers to your cart!</p>

        <a href="{{ url('/shop') }}" class="continue">
            Shop Now
        </a>

    </div>

    @endif

</div>

</body>
</html>
