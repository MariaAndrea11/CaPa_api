<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {   
        return Order::with('items')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'total_price' => 'required|numeric|min:0'
        ]);
        
        $order = Order::create([
            'user_id' => auth()->id(),
            'total_price' => $request->total_price
        ]);

        return response()->json($order);
    }

    public function show($id)
    {
        return Order::with('items')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'total_price' => 'required|numeric|min:0'
        ]);
        
        $order = Order::findOrFail($id);
        $order->update($request->only(['total_price']));
        return response()->json($order);
    }

    public function destroy($id)
    {
        Order::destroy($id);
        
        return response()->json([
            'message' => 'Order deleted'
            ]);
       
    }
}
