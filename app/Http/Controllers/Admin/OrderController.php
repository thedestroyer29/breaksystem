<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
{
    $orders = Order::with(['product', 'user'])
                ->whereIn('status', ['processing', 'completed'])
                ->latest()
                ->get();

    return view('admin.orders.index', compact('orders'));
}

    public function confirm($id)
    {
        $order = Order::findOrFail($id);
        
        $product = $order->product;
        if ($product->stock >= $order->quantity) {
            $product->decrement('stock', $order->quantity);
            $order->update(['status' => 'completed']);
            return redirect()->back()->with('success', 'Pesanan dikonfirmasi & stok terpotong!');
        }

        return redirect()->back()->with('error', 'Stok produk tidak mencukupi!');
    }
}