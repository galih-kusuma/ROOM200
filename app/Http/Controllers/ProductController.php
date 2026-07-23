<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_low_high':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high_low':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(12);
        return view('products.index', compact('products'));
    }

    public function category(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        $query = Product::with('category');
        
        // If category is Men or Women, also include Unisex
        if (in_array(strtolower($category->name), ['men', 'women'])) {
            $unisex = Category::where('slug', 'unisex')->first();
            if ($unisex) {
                $query->whereIn('category_id', [$category->id, $unisex->id]);
            } else {
                $query->where('category_id', $category->id);
            }
        } else {
            $query->where('category_id', $category->id);
        }

        if ($request->has('type')) {
            $type = $request->input('type');
            $query->where(function($q) use ($type) {
                $q->where('type', $type)
                  ->orWhere('name', 'like', '%' . $type . '%');
            });
        }

        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_low_high':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high_low':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(12);
        return view('products.index', compact('products', 'category'));
    }

    public function sale(Request $request)
    {
        $query = Product::whereNotNull('sale_price');

        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_low_high':
                    $query->orderBy('sale_price', 'asc'); // Use sale_price for sale items
                    break;
                case 'price_high_low':
                    $query->orderBy('sale_price', 'desc');
                    break;
                case 'newest':
                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(12);
        $title = 'Flash Sale';
        return view('products.index', compact('products', 'title'));
    }

    public function newArrivals()
    {
        $products = Product::where('created_at', '>=', now()->subDays(7))->latest()->paginate(12);
        return view('products.new_arrivals', compact('products'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        
        return view('products.show', compact('product'));
    }

    public function search(Request $request)
    {
        $query = Product::query();

        if ($request->has('q')) {
            $search = $request->input('q');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Apply Category Filter
        if ($request->has('category')) {
            $slug = $request->input('category');
            $category = Category::where('slug', $slug)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // Apply Type Filter
        if ($request->has('type')) {
            $type = $request->input('type');
            $query->where(function($q) use ($type) {
                $q->where('type', $type)
                  ->orWhere('name', 'like', '%' . $type . '%');
            });
        }

        // Apply sorting
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_low_high':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high_low':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(12);
        
        // Dynamic title handling
        $title = $request->has('q') 
            ? (app()->getLocale() == 'id' ? 'Hasil Pencarian: ' . '"' . $request->q . '"' : 'Search Results: ' . '"' . $request->q . '"') 
            : (app()->getLocale() == 'id' ? 'Pencarian' : 'Search');

        return view('products.index', compact('products', 'title'));
    }
}
