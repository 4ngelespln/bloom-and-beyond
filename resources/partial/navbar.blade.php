
<style>
    .main-navbar {
        background: #f3f1ec;
        padding: 12px 30px;
        width: 100%;
    }

    .navbar-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .navbar-logo img {
        width: 180px;
        height: 65px;
        object-fit: contain;
    }

    .navbar-icons {
        display: flex;
        align-items: center;
        gap: 25px;
    }

    .navbar-icons a {
        color: #292929;
        text-decoration: none;
        display: flex;
        align-items: center;
        position: relative;
    }

    .navbar-icons svg {
        width: 25px;
        height: 25px;
        stroke: currentColor;
        fill: none;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .cart-badge {
        position: absolute;
        top: -9px;
        right: -10px;
        background: #d84eaa;
        color: white;
        font-size: 10px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .icons a svg {
    width: 25px;
    height: 25px;
    stroke: currentColor;
    fill: none;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

    .main-navbar nav {
        display: flex;
        justify-content: center;
        gap: 55px;
        padding: 10px 0 5px;
    }

    .main-navbar nav a {
        color: #292929;
        text-decoration: none;
        font-size: 14px;
    }

    .main-navbar nav a:hover {
        color: #d84eaa;
    }

    @media(max-width: 700px) {
        .main-navbar {
            padding: 10px;
        }

        .navbar-logo img {
            width: 130px;
        }

        .navbar-icons {
            gap: 15px;
        }

        .main-navbar nav {
            gap: 20px;
        }
    }
</style>

<header class="main-navbar">

    <div class="navbar-top">

        <div class="navbar-logo">
            <a href="/">
                <img src="{{ asset('images/flower logo.png') }}"
                     alt="Bloom & Beyond">
            </a>
        </div>

        <div class="navbar-icons">

            <!-- SEARCH -->
            <a href="/shop" title="Search">
                <svg viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-4-4"></path>
                </svg>
            </a>

            <!-- PROFILE -->
            <a href="/login" title="My Account">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4"></circle>
                    <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"></path>
                </svg>
            </a>

            <!-- CART -->
            <a href="/cart" title="Shopping Cart">
                <svg viewBox="0 0 24 24">
                    <path d="M2 3h2l3 13h12l3-9H5"></path>
                    <circle cx="9" cy="20" r="1"></circle>
                    <circle cx="18" cy="20" r="1"></circle>
                </svg>

                <span class="cart-badge">
                    {{ count(session('cart', [])) }}
                </span>
            </a>

        </div>
    </div>

    <nav>
        <a href="/">Home</a>
        <a href="/shop">Shop</a>
        <a href="/about-us">About Us</a>
        <a href="/contact">Contact</a>
    </nav>

</header>
