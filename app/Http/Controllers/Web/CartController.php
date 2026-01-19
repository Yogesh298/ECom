<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        return view('web.cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => ['required','integer'],
            'qty' => ['nullable','integer','min:1'],
        ]);

        $product = Product::findOrFail($request->product_id);
        $qty = $request->qty ?? 1;

        $cart = session('cart', []);
        $id = (string) $product->id;

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $qty;
        } else {
            $cart[$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'qty' => $qty,
            ];
        }

        session(['cart' => $cart]);
        return redirect()->route('store.cart')->with('success', 'Added to cart');
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => ['required'],
            'qty' => ['required','integer','min:1'],
        ]);

        $cart = session('cart', []);
        if (isset($cart[$request->id])) {
            $cart[$request->id]['qty'] = (int) $request->qty;
            session(['cart' => $cart]);
        }

        return back();
    }

    public function remove(Request $request)
    {
        $request->validate(['id' => ['required']]);

        $cart = session('cart', []);
        unset($cart[$request->id]);
        session(['cart' => $cart]);

        return back();
    }

    public function checkout(Request $request)
    {
        $cart = session('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('store.cart')->with('error', 'Your cart is empty. Please add items to proceed.');
        }

        // Calculate totals
        $subtotal = 0;
        $totalItems = 0;
        foreach($cart as $item){ 
            $subtotal += $item['price'] * $item['qty']; 
            $totalItems += $item['qty'];
        }
        $shipping = $subtotal > 500 ? 0 : 50;
        $total = $subtotal + $shipping;

        return view('web.checkout', compact('cart', 'subtotal', 'shipping', 'total', 'totalItems'));
    }

    public function processCheckout(Request $request)
    {
        $cart = session('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('store.cart')->with('error', 'Your cart is empty.');
        }

        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:255'],
            'pincode' => ['required', 'string', 'max:10'],
            'payment_method' => ['required', 'in:cod,card,upi'],
        ]);

        // Calculate totals
        $subtotal = 0;
        foreach($cart as $item){ 
            $subtotal += $item['price'] * $item['qty']; 
        }
        $shipping = $subtotal > 500 ? 0 : 50;
        $total = $subtotal + $shipping;

        // Store order details in session (in a real app, you'd save to database)
        $orderData = [
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'customer' => [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
            ],
            'shipping' => [
                'address' => $request->address,
                'city' => $request->city,
                'state' => $request->state,
                'pincode' => $request->pincode,
            ],
            'payment_method' => $request->payment_method,
            'items' => $cart,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total,
            'created_at' => now(),
        ];

        session(['order' => $orderData]);
        
        // Clear cart
        session(['cart' => []]);

        return redirect()->route('store.checkout.success')->with('success', 'Order placed successfully!');
    }

    public function checkoutSuccess()
    {
        $order = session('order');
        
        if (!$order) {
            return redirect()->route('store.home');
        }

        return view('web.checkout-success', compact('order'));
    }
}

