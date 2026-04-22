<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('product', compact('products'));
    }

    public function showByCategory($catid)
    {
        $products = Product::where('category_id', $catid)->get();
        return view('product', compact('products'));
    }
}
