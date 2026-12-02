<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;

class CartController extends Controller
{
    // VIEW CART
    public function viewCart()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart', compact('cart', 'total'));
    }

    // ADD TO CART
    public function addToCart(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);
        $id = $request->id;

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $request->quantity;
        } else {
            $cart[$id] = [
                'id' => $id,
                'name' => $request->name,
                'price' => $request->price,
                'image' => $request->image,
                'quantity' => $request->quantity,
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart successfully!'
        ]);
    }

    // UPDATE CART
    public function updateCart(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Cart updated!');
    }

    // REMOVE FROM CART
    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Product removed from cart!');
    }

    // SHOW CHECKOUT
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.view')
                ->with('error', 'Your cart is empty.');
        }

        $subtotal = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $delivery = 100;
        $totalAmount = $subtotal + $delivery;

        return view('checkout', compact(
            'cart',
            'subtotal',
            'delivery',
            'totalAmount'
        ));
    }

    // PLACE ORDER
    
public function placeOrder(Request $request)
{
    $request->validate([
        'customer_name' => 'required|string|max:255',
        'phone' => 'required|string|max:30',
        'address' => 'required|string|max:1000',
        'payment_method' => 'required|in:Cash on Delivery',
    ]);

    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect()->route('cart.view')
            ->with('error', 'Your cart is empty.');
    }

    $subtotal = 0;

    foreach ($cart as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }

    $delivery = 100;
    $totalAmount = $subtotal + $delivery;

    $order = DB::transaction(function () use (
        $request, $cart, $subtotal, $delivery, $totalAmount
    ) {
        $order = Order::create([
            'user_id' => auth()->id(),
            'customer_name' => $request->customer_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'payment_method' => $request->payment_method,
            'subtotal' => $subtotal,
            'delivery_fee' => $delivery,
            'total' => $totalAmount,
            'status' => 'pending',
        ]);

        foreach ($cart as $item) {
            $order->items()->create([
                'product_name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'image' => $item['image'] ?? null,
            ]);
        }

        return $order;
    });

    session()->forget('cart');

    return redirect()->route('order.confirmation', $order->id);
}

    // ORDER CONFIRMATION
    public function orderConfirmation($id)
    {
        $order = Order::with('items')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('order-confirmation', compact('order'));
    }

}

