<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Food;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function checkout($id)
    {
        $food = Food::findOrFail($id);
        return view('order.checkout', compact('food'));
    }

    public function placeOrder(Request $request, $id)
    {
        $food = Food::findOrFail($id);

        // Validate form input
        $request->validate([
            'address' => 'required|string|max:500',
            'payment_method' => 'required|in:Cash on Delivery,GCash',
            'quantity' => 'required|integer|min:1',
        ]);

        $quantity = $request->quantity;

        // Create order
        $order = new Order();
        $order->user_id = Auth::id();
        $order->food_id = $food->id;
        $order->quantity = $quantity;
        $order->address = $request->address;
        $order->payment_method = $request->payment_method;
        
        // Calculate total price accurately
        $order->total_price = $food->price * $quantity; 
        
        // Default status is 'pending'
        $order->status = 'pending'; 
        
        $order->save();

        return redirect()->route('home')->with('success', 'Order placed successfully!');
    }
}