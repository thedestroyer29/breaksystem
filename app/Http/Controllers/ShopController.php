<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
   
    public function index(Request $request)
    {
       
        $category = $request->query('category');

    
        if ($category && $category != 'Semua') {
        
            $products = Product::where('category', $category)->latest()->get();
        } else {
           
            $products = Product::latest()->get();
        }

        return view('home', compact('products')); 
    }

    public function show($id)
    {

        $product = Product::findOrFail($id);

        $recommendations = Product::where('id', '!=', $id)
                                  ->where('category', $product->category)
                                  ->take(4)
                                  ->get();

        return view('detail', compact('product', 'recommendations'));
    }
}