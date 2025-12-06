<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Food;

class AdminController extends Controller
{
    // Renders the dashboard view. Note: The route must call 'dashboard'.
    public function dashboard(Request $request)
    {
        $search = $request->search;
        $payment = $request->payment;

        // START QUERY CONSTRUCTION
        // CRITICAL FIX: Eager-load both 'user' and 'food' for the dashboard table.
        $query = Order::with(['user', 'food']) 
            ->when($search, function ($query) use ($search) {
                // Search logic
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                      ->orWhere('email', 'like', "%$search%");
                })
                ->orWhere('address', 'like', "%$search%")
                ->orWhere('payment_method', 'like', "%$search%");
            })
            ->when($payment, function ($query) use ($payment) {
                $query->where('payment_method', $payment);
            });

        // Calculate statistics based on the current query
        // IMPORTANT: Calculate stats before fetching the full collection
        $totalOrders = $query->count();
        $totalSales = $query->sum('total_price'); 

        // Get the final collection of orders for display
        $orders = $query->latest()->get(); 

        // Fetch food items for menu management
        $foods = Food::all();

        return view('admin.dashboard', compact(
            'orders',
            'foods',
            'search',
            'payment',
            'totalOrders',
            'totalSales'
        ));
    }

    // Handles the status update request from the dashboard (admin.order.update_status)
    public function updateStatus(Request $request, Order $order)
    {
        
        $validated = $request->validate([
            'status' => 'required|in:pending,delivered,cancelled',
        ]);

        // 2. Update the status
        $order->status = $validated['status'];
        $order->save();

        // 3. Redirect back with success
        return back()->with('success', "Order #{$order->id} status successfully updated to " . ucfirst($order->status) . ".");
    }
}