
<?php
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('home');
});

Route::get('/shop', function () {
    return view('shop');
});

// PRODUCT DETAILS - ALL FLOWERS
Route::get('/product/{id}', function ($id) {

    $products = [
        1 => [
            'name' => 'Pink Rose',
            'price' => 1200,
            'image' => 'images/pink rose.webp',
            'description' => 'A beautiful bouquet of fresh pink roses, perfect for expressing love and appreciation.'
        ],
        2 => [
            'name' => 'Classic Red Roses',
            'price' => 1200,
            'image' => 'images/classic red roses.webp',
            'description' => 'A timeless bouquet of fresh red roses, perfect for expressing love.'
        ],
        3 => [
            'name' => 'Pink Tulips',
            'price' => 1800,
            'image' => 'images/pink tulips.jpg',
            'description' => 'Beautiful pink tulips that bring elegance and happiness.'
        ],
        4 => [
            'name' => 'Sunflower Bloom',
            'price' => 1300,
            'image' => 'sunflower.jpg.webp',
            'description' => 'Bright sunflowers that bring warmth and happiness.'
        ],
        5 => [
            'name' => 'Burgundy Elegance',
            'price' => 1600,
            'image' => 'images/burgundy elegance.webp',
            'description' => 'An elegant bouquet perfect for special occasions.'
        ],
        6 => [
            'name' => 'Mixed Red Lily',
            'price' => 1400,
            'image' => 'images/red roses.webp',
            'description' => 'A lovely combination of flowers for someone special.'
        ],
        7 => [
            'name' => 'Vintage Peach',
            'price' => 1500,
            'image' => 'images/vintage peach.webp',
            'description' => 'Soft peach flowers with a beautiful vintage style.'
        ],
        8 => [
            'name' => 'Soft Pink Wrap',
            'price' => 990,
            'image' => 'images/soft pink wrap.webp',
            'description' => 'A delicate pink bouquet beautifully wrapped.'
        ],
        9 => [
            'name' => 'Spring Garden',
            'price' => 1500,
            'image' => 'images/spring garden.webp',
            'description' => 'A fresh and colorful garden-inspired bouquet.'
        ],
        10 => [
            'name' => 'Petite Pink Roses',
            'price' => 1100,
            'image' => 'images/petite pink roses.jpg',
            'description' => 'A sweet bouquet of petite pink roses.'
        ],
    ];

    abort_unless(isset($products[$id]), 404);

    return view('details', [
        'product' => $products[$id],
        'id' => $id
    ]);

})->name('product.details');


Route::get('/about-us', function () {
    return view('about-us');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', function () {
    return view('logout');
})->name('logout');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// VIEW CART

Route::get('/cart', [CartController::class, 'viewCart'])
    ->name('cart.view');

Route::post('/cart/add', [CartController::class, 'addToCart'])
    ->name('cart.add');

Route::post('/cart/update/{id}', [CartController::class, 'updateCart'])
    ->name('cart.update');

Route::post('/cart/remove/{id}', [CartController::class, 'removeFromCart'])
    ->name('cart.remove');


// CHECKOUT - LOGIN REQUIRED
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CartController::class, 'checkout'])
        ->name('checkout');

    Route::post('/checkout', [CartController::class, 'placeOrder'])
        ->name('checkout.place');

Route::get('/checkout', [CartController::class, 'checkout'])
->name('checkout');

Route::post('/checkout', [CartController::class, 'placeOrder'])
    ->name('checkout.place');

    Route::get('/order-confirmation/{id}', [CartController::class, 'orderConfirmation'])
    ->name('order.confirmation');
});

