<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    // SHOW ORDER HISTORY
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->with('items.product')->latest()->get();
        return view('orders.index', compact('orders'));
    }

    // SHOW CHECKOUT FORM
    public function create()
    {
        $cart = Session::get('cart', []);
        
        if(count($cart) == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = 0;
        foreach($cart as $id => $details) {
            $subtotal += $details['price'] * $details['quantity'];
        }

        // Shipping Logic: Free if > 1,200,000, else 50,000
        $shipping = ($subtotal >= 1200000) ? 0 : 50000;
        $total = $subtotal + $shipping;

        return view('checkout.index', compact('cart', 'subtotal', 'shipping', 'total'));
    }

    // PLACE ORDER
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'postal_code' => 'required',
            'payment_method' => 'required'
        ]);

        $cart = Session::get('cart', []);
        
        if(count($cart) == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = 0;
        foreach($cart as $id => $details) {
            $subtotal += $details['price'] * $details['quantity'];
        }

        $shipping = ($subtotal >= 1200000) ? 0 : 50000;
        $total = $subtotal + $shipping;

        $fullAddress = $request->first_name . ' ' . $request->last_name . ', ' . 
                       $request->address . ', ' . $request->city . ', ' . 
                       $request->state . ' ' . $request->postal_code;

        $order = Order::create([
            'user_id' => Auth::check() ? Auth::id() : 1, 
            'total_price' => $total,
            'status' => 'pending',
            'shipping_address' => $fullAddress,
            'payment_method' => $request->payment_method
        ]);

        foreach($cart as $key => $details) {
            // Key might be "5-L" (id-size) or just "5" (id)
            $productId = $details['product_id'] ?? $key; // Use product_id if saved, else fallback to key (if no size)
            // If key is '5-L' and product_id is not set in old cart items, we need to extract. But I updated CartController to save 'product_id'.
            // However, let's play safe.
            if(!isset($details['product_id'])) {
                 // Fallback parsing if needed, but CartController update handles this.
                 // Actually, in the previous CartController update I saved 'product_id'.
                 // If old session exists without product_id, this might fail unless I handle it. 
                 // Simple hack: cast key to int? No, "5-L" -> 5.
                 $productId = (int)$key;
            }

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'quantity' => $details['quantity'],
                'price' => $details['price'],
                'subtotal' => $details['price'] * $details['quantity'],
                'size' => $details['size'] ?? null
            ]);

            // Decrement Stock
            $size = $details['size'] ?? null;
            if($size) {
                 $productSize = \App\Models\ProductSize::where('product_id', $productId)->where('size', $size)->first();
                 if($productSize) {
                     $productSize->decrement('stock', $details['quantity']);
                 }
            } else {
                // Fallback for non-sized products or old logic
                $product = \App\Models\Product::find($productId);
                if($product) {
                    $product->decrement('stock', $details['quantity']);
                }
            }
        }

        if ($request->payment_method === 'bank_transfer') {
             Session::forget('cart');
             return redirect()->route('orders.payment', $order->id);
        }

        Session::forget('cart');

        return redirect()->route('orders.index')->with('success', 'Order placed successfully!');
    }

    // SHOW PAYMENT PAGE
    public function payment($id)
    {
        $order = Order::findOrFail($id);
        
        // Security check: Ensure order belongs to user
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->payment_method !== 'bank_transfer') {
            return redirect()->route('orders.index');
        }

        return view('checkout.payment', compact('order'));
    }

    // HANDLE PAYMENT PROOF UPLOAD
    public function uploadProof(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $order = Order::findOrFail($id);

        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($request->hasFile('payment_proof')) {
            $imageName = time().'.'.$request->payment_proof->extension();  
            $request->payment_proof->move(public_path('payment_proofs'), $imageName);
            $order->update(['payment_proof' => 'payment_proofs/'.$imageName]);
        }

        return redirect()->route('orders.index')->with('success', 'Payment proof uploaded successfully! We will verify it shortly.');
    }
}
