
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>{{ $product['name'] }} | Bloom & Beyond</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    background: #f5f3ef;
    
}

.back-button {
    text-decoration: none;
    color: #d96bb5;
    font-size: 17px;
    font-weight: bold;
    padding: 10px 20px;
    border: 1px solid #d96bb5;
    border-radius: 8px;
    transition: 0.3s;
}

.back-button:hover {
    background: #d96bb5;
    color: white;
}

.navbar {
    background: #fff6e5;
    padding: 20px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.logo {
    font-size: 27px;
    font-style: italic;
    color: #829477;
}

.nav-links {
    display: flex;
    gap: 25px;
}

.nav-links a {
    text-decoration: none;
    color: #333;
}

.nav-links .active {
    border-bottom: 2px solid #d96bb5;
}

.container {
    max-width: 1200px;
    margin: 35px auto;
    padding: 30px;
    display: flex;
    gap: 35px;
    background: #f1efeb;
}

.gallery {
    flex: 1;
}

.main-image {
    width: 100%;
    height: 370px;
    object-fit: cover;
    border-radius: 15px;
}

.details {
    flex: 1;
}

.details h1 {
    font-size: 32px;
    font-weight: normal;
    margin-bottom: 12px;
}

.price {
    font-size: 29px;
    margin-bottom: 12px;
}

.rating {
    color: #f2c400;
    font-size: 22px;
    margin-bottom: 15px;
}

.rating span {
    color: #333;
    font-size: 14px;
}

.description {
    line-height: 1.7;
    margin-bottom: 18px;
}

h4 {
    margin: 17px 0 10px;
}

.colors {
    display: flex;
    gap: 15px;
}

.color {
    width: 23px;
    height: 23px;
    border-radius: 50%;
    border: 2px solid white;
    cursor: pointer;
}

.red { background: #cf343b; }
.pink { background: #f2abc5; }
.white { background: white; }

.color.selected {
    outline: 2px solid #d96bb5;
}

.sizes {
    display: flex;
    gap: 12px;
}

.sizes button {
    flex: 1;
    padding: 13px 5px;
    border: none;
    border-radius: 8px;
    background: #e5e3df;
    cursor: pointer;
}

.sizes button.selected {
    background: #d96bb5;
    color: white;
}

.quantity {
    display: flex;
    gap: 20px;
    align-items: center;
    background: #e5e3df;
    padding: 8px 15px;
    width: fit-content;
    border-radius: 8px;
}

.quantity button {
    border: none;
    background: none;
    cursor: pointer;
    font-size: 18px;
}

.action {
    width: 100%;
    padding: 14px;
    margin-top: 15px;
    border-radius: 8px;
    font-family: Georgia, serif;
    font-size: 17px;
    cursor: pointer;
}

.cart {
    background: #d96bb5;
    color: white;
    border: none;
}

.buy {
    background: white;
    color: #d96bb5;
    border: 1px solid #ddd;
}

.benefits {
    display: flex;
    justify-content: space-around;
    gap: 10px;
    margin-top: 55px;
    text-align: center;
    font-size: 12px;
}

@media(max-width: 768px) {
    .navbar {
        justify-content: center;
    }

    .container {
        flex-direction: column;
        margin: 15px;
        padding: 18px;
    }

    .main-image {
        height: 300px;
    }

    .details {
        width: 100%;
    }

    .nav-links {
        gap: 15px;
    }
}
</style>
</head>

<body>


<nav class="navbar">
    <div class="logo">🌸 Bloom & Beyond</div>

    <a href="{{ url('/shop') }}" class="back-button"
       onclick="if (document.referrer && new URL(document.referrer).origin === location.origin) { event.preventDefault(); history.back(); }">
        ← Back
    </a>
</nav>


<div class="container">

    <div class="gallery">
        <img
            src="{{ asset($product['image']) }}"
            class="main-image"
            alt="{{ $product['name'] }}"
        >
    </div>

    <div class="details">

        <h1>{{ $product['name'] }}</h1>

        <div class="price">
            ₱{{ number_format($product['price']) }}
        </div>

        <div class="rating">
            ★★★★★
            <span>(4.9)&nbsp; 240 reviews</span>
        </div>

        <p class="description">
            {{ $product['description'] }}
        </p>

        <h4>Color</h4>

        <div class="colors">
            <button class="color red selected"></button>
            <button class="color pink"></button>
            <button class="color white"></button>
        </div>

        <h4>Size</h4>

        <div class="sizes">
            <button onclick="selectSize(this)">Small</button>
            <button class="selected" onclick="selectSize(this)">Medium</button>
            <button onclick="selectSize(this)">Large</button>
        </div>

        <h4>Quantity</h4>

        <div class="quantity">
            <button onclick="changeQty(-1)">-</button>
            <span id="qty">1</span>
            <button onclick="changeQty(1)">+</button>
        </div>

        <button class="action cart" onclick="addCart()">
            Add to Cart
        </button>

        <button class="action buy" onclick="buyNow()">
            Buy Now
        </button>

    </div>

</div>

<div class="benefits">
    <div>🌸<br>Fresh Flowers<br>Guaranteed</div>
    <div>🚚<br>Same-Day<br>Delivery</div>
    <div>🎁<br>Gift Wrapping<br>Available</div>
</div>

<script>
let quantity = 1;

function changeQty(amount) {
    quantity += amount;

    if (quantity < 1) {
        quantity = 1;
    }

    document.getElementById('qty').textContent = quantity;
}

function selectSize(button) {
    document.querySelectorAll('.sizes button')
        .forEach(btn => btn.classList.remove('selected'));

    button.classList.add('selected');
}

document.querySelectorAll('.color').forEach(color => {
    color.addEventListener('click', function() {
        document.querySelectorAll('.color')
            .forEach(c => c.classList.remove('selected'));

        this.classList.add('selected');
    });
});


function addCart() {

    fetch('/cart/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector(
                'meta[name="csrf-token"]'
            ).content,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            id: {{ $id }},
            name: @json($product['name']),
            price: {{ $product['price'] }},
            image: @json($product['image']),
            quantity: quantity
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Unable to add product.');
        }
        return response.json();
    })
    .then(data => {
        alert(data.message);
    })
    .catch(error => {
        alert('Something went wrong. Please try again.');
        console.error(error);
    });
}

function buyNow() {
    alert('You selected {{ $product["name"] }}! Quantity: ' + quantity);
}

</script>

</body>
</html>
