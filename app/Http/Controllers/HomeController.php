<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $newArrivals = Product::where('created_at', '>=', now()->subDays(7))->latest()->take(4)->get();
        $saleProducts = Product::whereNotNull('sale_price')->latest()->take(4)->get();
        
        return view('home', compact('newArrivals', 'saleProducts'));
    }
}
