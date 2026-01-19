<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class StoreController extends Controller
{
    public function home()
    {
        $categories = Category::where('is_active', true)->limit(8)->get();
        $products = Product::where('is_active', true)->latest()->limit(12)->get();

        return view('web.home', compact('categories', 'products'));
    }

    public function categories()
    {
        $categories = Category::where('is_active', true)->get();
        return view('web.categories', compact('categories'));
    }

    public function category(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = Product::where('category_id', $category->id)->where('is_active', true)->paginate(12);

        return view('web.category', compact('category', 'products'));
    }

    public function product(string $slug)
    {
        $product = Product::with('category')->where('slug', $slug)->firstOrFail();
        return view('web.product', compact('product'));
    }
}
