
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Our Flowers | Fresh Blooms</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Georgia, serif;
            background: #f5f3ef;
            color: #302c2a;
        }

        /* NAVIGATION */

       
/* NAVIGATION */


/* PINK NAVBAR DESIGN */

header {
    background: #fff0f7;
    padding: 20px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    box-shadow: 0 3px 12px rgba(189, 80, 140, 0.10);
}

.logo {
    font-size: 27px;
    color: #bd508c;
    font-style: italic;
    font-weight: bold;
}

nav {
    display: flex;
    align-items: center;
    gap: 22px;
}

nav a {
    text-decoration: none;
    color: #302c2a;
    font-size: 15px;
}

nav a:hover,
nav a.active {
    color: #df65b1;
}

/* SEARCH */

.nav-icons {
    display: flex;
    align-items: center;
    gap: 18px;
}

.nav-search {
    display: flex;
    align-items: center;
    background: white;
    border: 1px solid #edc4db;
    border-radius: 25px;
    width: 220px;
    height: 42px;
    padding: 0 13px;
}

.nav-search input {
    width: 100%;
    border: none;
    outline: none;
    font-family: Georgia, serif;
    font-size: 13px;
    background: transparent;
}

.nav-search button {
    border: none;
    background: transparent;
    cursor: pointer;
    display: flex;
}

.nav-search svg {
    width: 20px;
    height: 20px;
    fill: none;
    stroke: #bd508c;
    stroke-width: 2;
    stroke-linecap: round;
}

/* PROFILE AND CART */

.icon-btn {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    color: #bd508c;
    background: white;
    border: 1px solid #edc4db;
    border-radius: 50%;
    text-decoration: none;
}

.icon-btn svg {
    width: 21px;
    height: 21px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.icon-btn:hover {
    background: #f9d9eb;
}

.cart-count {
    position: absolute;
    top: -7px;
    right: -7px;
    width: 20px;
    height: 20px;
    background: #df65b1;
    color: white;
    border-radius: 50%;
    font-size: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* MOBILE */

@media (max-width: 900px) {
    header {
        justify-content: center;
    }

    .nav-icons {
        justify-content: center;
        flex-wrap: wrap;
    }
}

/* FIX HERO BANNER */
.hero {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
    padding: 35px 9%;
    min-height: 230px;
    background: #f5c1e5;
}

.hero-text {
    flex: 1;
}

.hero-text h1 {
    font-size: 42px;
    margin-bottom: 12px;
    color: #30202b;
}

.hero-text p {
    font-size: 16px;
    line-height: 1.6;
}

.hero img {
    width: 420px !important;
    height: 180px !important;
    max-width: 45%;
    object-fit: cover;
    border-radius: 10px;
    display: block;
}

/* FIX CATEGORY BUTTONS */
.categories {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    padding: 30px 15px 20px;
}

.category-btn {
    background: transparent;
    border: none;
    color: #333;
    font-family: Georgia, serif;
    font-size: 15px;
    cursor: pointer;
    padding: 9px 18px;
    border-radius: 25px;
}

.category-btn.active {
    background: #e85db3;
    color: white;
}

/* FIX PRODUCT IMAGES */
.products {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 20px;
    padding: 10px 5% 50px;
    width: 100%;
}

.product-card {
    width: 100%;
    min-width: 0;
    background: white;
    border-radius: 13px;
    overflow: hidden;
    text-align: center;
    padding: 10px;
}

.product-card img {
    display: block;
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 10px;
}

.product-link {
    display: block;
    color: inherit;
    text-decoration: none;
}

.product-info {
    padding: 12px 5px;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .products {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 600px) {
    .hero {
        padding: 25px 5%;
        gap: 12px;
    }

    .hero-text h1 {
        font-size: 27px;
    }

    .hero img {
        width: 42% !important;
        max-width: 42%;
        height: 140px !important;
    }

    .products {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        padding: 10px 12px 35px;
    }

    .product-card img {
        height: 140px;
    }
}


/* RESTORE PINK ADD TO CART BUTTON */
.add-cart {
    background: #e85db3 !important;
    color: white !important;
    border: none !important;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 20px;
    font-weight: bold;
    margin-top: 8px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
}

.add-cart:hover {
    background: #bf3d91 !important;
}


    </style>
</head>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("flowerSearch");
    const products = document.querySelectorAll(".product-card");
    const productList = document.getElementById("productList");

    const params = new URLSearchParams(window.location.search);
    const searchValue = params.get("search") || "";

    if (searchInput) {
        searchInput.value = searchValue;
    }

    function searchFlowers() {

        const keyword = searchInput
            ? searchInput.value.toLowerCase().trim()
            : searchValue.toLowerCase().trim();

        let found = 0;

        products.forEach(function(product) {

            const name = product.querySelector("h3")
                .textContent.toLowerCase();

            if (name.includes(keyword)) {
                product.style.display = "";
                found++;
            } else {
                product.style.display = "none";
            }

        });

        let message = document.getElementById("noSearchResults");

        if (!message) {
            message = document.createElement("p");
            message.id = "noSearchResults";
            message.className = "no-products";
            message.textContent = "Sorry, no flowers found.";
            productList.appendChild(message);
        }

        message.style.display = found === 0 ? "block" : "none";
    }

    if (searchInput) {
        searchInput.addEventListener("input", searchFlowers);
    }

    searchFlowers();

});
</script>





<body>

    <!-- NAVIGATION BAR -->

   
<!-- NAVIGATION BAR -->
<header>

    <div class="logo">
        🌷 Fresh Blooms
    </div>

    <nav>
        <a href="/">Home</a>
        <a href="/shop" class="active">Shop</a>
        <a href="/about-us">About Us</a>
        <a href="/contact">Contact</a>
    </nav>

    <div class="nav-icons">

        <!-- SEARCH BAR -->
        <form class="nav-search" action="/shop" method="GET">
            <input type="search" name="search" placeholder="Search flowers...">
            <button type="submit" aria-label="Search">
                <svg viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7"></circle>
                    <line x1="16" y1="16" x2="21" y2="21"></line>
                </svg>
            </button>
        </form>
        

        <!-- PROFILE -->
        <a href="/login" class="icon-btn" title="My Profile">
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="8" r="4"></circle>
                <path d="M4 21c0-4.5 3.5-7 8-7s8 2.5 8 7"></path>
            </svg>
        </a>

        <!-- SHOPPING CART -->
        <a href="/cart" class="icon-btn cart-icon" title="My Cart">
            <svg viewBox="0 0 24 24">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="19" cy="21" r="1"></circle>
                <path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"></path>
            </svg>
            <span class="cart-count" id="cartCount">0</span>
        </a>

    </div>

</header>


    <!-- HERO BANNER -->

    <section class="hero">

        <div class="hero-text">
            <h1>Our Flowers</h1>

            <p>
                Choose from our wide selection of
                <br>
                hand beautiful flowers.
            </p>
        </div>

        <img src="{{ asset('images/tulips3.png') }}"
     alt="Beautiful Tulips"
     style="width: 420px; height: 180px; object-fit: cover; border-radius: 10px;">

    </section>

    <!-- CATEGORIES -->

    <section class="categories">

    <button class="category-btn active" onclick="filterProducts('all', this)">
        All
    </button>

    <button class="category-btn" onclick="filterProducts('roses', this)">
        Roses
    </button>

    <button class="category-btn" onclick="filterProducts('tulips', this)">
        Tulips
    </button>

    <button class="category-btn" onclick="filterProducts('sunflowers', this)">
        Sunflowers
    </button>

    <button class="category-btn" onclick="filterProducts('mixed', this)">
        Mixed
    </button>

    <button class="category-btn" onclick="filterProducts('others', this)">
        Others
    </button>

</section>
    </section>

    <!-- PRODUCT LIST -->

    <section class="products" id="productList">

        <div class="product-card" data-id="1" data-category="roses">
            <a class="product-link" href="{{ route('product.details', 1) }}">
            <img src="{{ asset('images/pink rose.webp') }}"
     alt=" Pink Rose">
            <div class="product-info">
                <h3>Pink Rose</h3>
                <p class="price">₱1,200</p>
                
            </div>
            </a>
            <button class="add-cart" onclick="addToCart(this)">+</button>
        </div>

        <div class="product-card" data-id="2" data-category="roses">
            <a class="product-link" href="{{ route('product.details', 2) }}">
            <img src="{{ asset('images/classic red roses.webp') }}"
     alt="Red Roses">
            <div class="product-info">
                <h3>Classic Red Roses</h3>
                <p class="price">₱1,200</p>
                
            </div>
            </a>
            <button class="add-cart" onclick="addToCart(this)">+</button>
        </div>

        <div class="product-card" data-id="3" data-category="tulips">
    <a class="product-link" href="{{ route('product.details', 3) }}">
            <img src="{{ asset('images/pink tulips.jpg') }}"
         alt="Pink Tulips">

    <div class="product-info">
        <h3>Pink Tulips</h3>
        <p class="price">₱1,800</p>
        
    </div>
            </a>
            <button class="add-cart" onclick="addToCart(this)">+</button>
</div>

        <div class="product-card" data-id="4" data-category="sunflowers">
            <a class="product-link" href="{{ route('product.details', 4) }}">
            <img src="{{ asset('sunflower.jpg.webp') }}"
     alt="Sunflower Bloom">
            <div class="product-info">
                <h3>Sunflower Bloom</h3>
                <p class="price">₱1,300</p>
                
            </div>
            </a>
            <button class="add-cart" onclick="addToCart(this)">+</button>
        </div>

        <div class="product-card" data-id="5" data-category="mixed">
            <a class="product-link" href="{{ route('product.details', 5) }}">
            <img src="{{ asset('images/burgundy elegance.webp') }}"
     alt="Burgundy Elegance">
            <div class="product-info">
                <h3>Burgundy Elegance</h3>
                <p class="price">₱1,600</p>
                
            </div>
            </a>
            <button class="add-cart" onclick="addToCart(this)">+</button>
        </div>

        <div class="product-card" data-id="6" data-category="roses">
           <a class="product-link" href="{{ route('product.details', 6) }}">
            <img src="{{ asset('images/red roses.webp') }}"
     alt="Red Lily Roses">
     
            <div class="product-info">
                <h3>Mixed Red Lily</h3>
                <p class="price">₱1,400</p>
                
            </div>
            </a>
            <button class="add-cart" onclick="addToCart(this)">+</button>
        </div>

        <div class="product-card" data-id="7" data-category="roses">
    <a class="product-link" href="{{ route('product.details', 7) }}">
            <img src="{{ asset('images/vintage peach.webp') }}"
         alt="Vintage Peach">

    <div class="product-info">
        <h3>Vintage Peach</h3>
        <p class="price">₱1,500</p>
        
    </div>
            </a>
            <button class="add-cart" onclick="addToCart(this)">+</button>
</div>

        <div class="product-card" data-id="8" data-category="tulips">
            <a class="product-link" href="{{ route('product.details', 8) }}">
            <img src="{{ asset('images/soft pink wrap.webp') }}"
     alt="Soft Pink Wrap">
            <div class="product-info">
                <h3>Soft Pink Wrap</h3>
                <p class="price">₱990</p>
                
            </div>
            </a>
            <button class="add-cart" onclick="addToCart(this)">+</button>
        </div>

        <div class="product-card" data-id="9" data-category="mixed">
            <a class="product-link" href="{{ route('product.details', 9) }}">
            <img src="{{ asset('images/spring garden.webp') }}"
     alt="Spring Garden">
            <div class="product-info">
                <h3>Spring Garden</h3>
                <p class="price">₱1,500</p>
                
            </div>
            </a>
            <button class="add-cart" onclick="addToCart(this)">+</button>
        </div>

        <div class="product-card" data-id="10" data-category="others">
            <a class="product-link" href="{{ route('product.details', 10) }}">
            <img src="{{ asset('images/petite pink roses.jpg') }}"
     alt="Petite Pink Roses">
            <div class="product-info">
                <h3>Petite Pink Roses</h3>
                <p class="price">₱1,100</p>
                
            </div>
            </a>
            <button class="add-cart" onclick="addToCart(this)">+</button>
        </div>

    </section>

    <!-- FOOTER -->

    <footer>
        <p>© 2026 Fresh Blooms Flower Shop. All Rights Reserved.</p>
    </footer>

    <!-- JAVASCRIPT -->

    <script>
        // Start with the quantity already saved in the Laravel session.
        function updateCartCount(count) {
            const counter = document.getElementById("cartCount");
            if (counter) {
                counter.textContent = count;
            }
        }

        document.addEventListener("DOMContentLoaded", function () {
            updateCartCount(@json(collect(session('cart', []))->sum('quantity')));
        });

        // Send the selected flower to Laravel so it appears on the Cart page.
        async function addToCart(button) {
            const card = button.closest(".product-card");

            if (!card) {
                alert("Could not find this flower.");
                return;
            }

            const id = card.dataset.id;
            const nameElement = card.querySelector("h3");
            const priceElement = card.querySelector(".price");
            const imageElement = card.querySelector("img");

            const name = nameElement ? nameElement.textContent.trim() : "";
            const priceText = priceElement ? priceElement.textContent : "";
            const price = Number(priceText.replace(/[^\d.]/g, ""));
            const image = imageElement ? imageElement.src : "";

            if (!id || !name || !Number.isFinite(price) || !image) {
                alert("Product information is incomplete. Please check this flower card.");
                return;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            if (!csrfToken) {
                alert("CSRF token is missing. Please refresh the page.");
                return;
            }

            button.disabled = true;

            try {
                const response = await fetch("{{ route('cart.add') }}", {
                    method: "POST",
                    credentials: "same-origin",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": csrfToken
                    },
                    body: JSON.stringify({
                        id: Number(id),
                        name: name,
                        price: price,
                        image: image,
                        quantity: 1
                    })
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || "Unable to add this flower to your cart.");
                }

                const counter = document.getElementById("cartCount");
                const currentCount = Number(counter ? counter.textContent : 0);
                updateCartCount(data.cart_count ?? (currentCount + 1));

                alert(name + " added to your cart! 🌷");
            } catch (error) {
                console.error("Add to cart error:", error);
                alert(error.message || "Something went wrong. Please try again.");
            } finally {
                button.disabled = false;
            }
        }

        function filterProducts(category, button) {
            const products = document.querySelectorAll(".product-card");

            document.querySelectorAll(".category-btn").forEach(function (btn) {
                btn.classList.remove("active");
            });

            if (button) {
                button.classList.add("active");
            }

            products.forEach(function (product) {
                if (category === "all" || product.dataset.category === category) {
                    product.style.display = "block";
                } else {
                    product.style.display = "none";
                }
            });
        }
    </script>

</body>
</html>
