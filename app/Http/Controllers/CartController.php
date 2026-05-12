<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Order::where('user_id', Auth::id())
                          ->where('status', 'pending')
                          ->with('product')
                          ->get();
        return view('cart', compact('cartItems'));
    }

    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        Order::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'quantity' => 1,
            'total_price' => $product->price,
            'status' => 'pending'
        ]);
        return redirect()->route('cart');
    }

    public function checkoutPage()
    {
        $cartItems = Order::where('user_id', Auth::id())->where('status', 'pending')->get();
        if($cartItems->isEmpty()) return redirect()->route('cart');
        
        $total = $cartItems->sum('total_price');
        return view('checkout', compact('total'));
    }

    public function placeOrder(Request $request)
{
    Order::where('user_id', Auth::id())
         ->where('status', 'pending')
             ->update([
                 'status' => 'processing', 
                 'address' => $request->address,
                 'payment_method' => $request->payment_method,
             ]);

    return view('order-placed'); 
}

    public function history()
{
    $historyItems = Order::where('user_id', Auth::id())
                         ->whereIn('status', ['processing', 'completed']) 
                         ->with('product')
                         ->latest()
                         ->get();
    return view('history', compact('historyItems'));
}

    public function destroy($id)
{
    $item = Order::findOrFail($id);

    $item->delete();

    return back()->with('success', 'Barang berhasil dihapus dari keranjang.');
}
}