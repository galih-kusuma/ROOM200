<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        $total = 0;
        foreach($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $size = $request->input('size'); 

        // Validate size is provided
        if (!$size) {
             return redirect()->back()->with('error', 'Please select a size!');
        }

        // Check stock availability
        $productSize = \App\Models\ProductSize::where('product_id', $id)
                        ->where('size', $size)
                        ->first();
        
        $availableStock = $productSize ? $productSize->stock : 0;
        
        $cart = Session::get('cart', []);
        
        // Cart Key: product_id + size (e.g., 5-L)
        $cartKey = $id . '-' . $size;
        
        $currentQuantityInCart = isset($cart[$cartKey]) ? $cart[$cartKey]['quantity'] : 0;

        if ($currentQuantityInCart + 1 > $availableStock) {
            return redirect()->back()->with('error', 'Sorry, we do not have enough stock for this item in the selected size.');
        }

        if(isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity']++;
        } else {
            $cart[$cartKey] = [
                "product_id" => $product->id,
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->sale_price ? $product->sale_price : $product->price,
                "image" => $product->image_url,
                "size" => $size
            ];
        }
        
        Session::put('cart', $cart);
        
        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    public function remove(Request $request)
    {
        if($request->id) {
            $cart = Session::get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                Session::put('cart', $cart);
            }
            return redirect()->back()->with('success', 'Product removed successfully');
        }
    }
}
