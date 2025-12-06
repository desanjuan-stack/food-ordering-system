@extends('layouts.app')

@section('content')

<div class="dashboard" style="max-width: 1200px; margin: 40px auto; padding: 20px;">

<h1>Admin Dashboard</h1>

<!-- Stats -->
<div class="stats" style="display:flex; gap:20px; margin-bottom:30px;">
    <div class="stat-card" style="background:#fff; flex:1; padding:20px; border-radius:10px; text-align:center; box-shadow:0 3px 10px rgba(0,0,0,0.1);">
        <h2>Total Orders</h2>
        <p>{{ $totalOrders ?? 0 }}</p>
    </div>
    <div class="stat-card" style="background:#fff; flex:1; padding:20px; border-radius:10px; text-align:center; box-shadow:0 3px 10px rgba(0,0,0,0.1);">
        <h2>Total Sales</h2>
        <p>₱{{ number_format($totalSales ?? 0, 2) }}</p>
    </div>
</div>

<!-- Message Display (for status updates) -->
@if (session('success'))
    <div style="background:#d4edda; color:#155724; border:1px solid #c3e6cb; padding:10px; margin-bottom:20px; border-radius:5px;">
        {{ session('success') }}
    </div>
@endif
@if (session('error'))
    <div style="background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; padding:10px; margin-bottom:20px; border-radius:5px;">
        {{ session('error') }}
    </div>
@endif


<!-- Recent Orders (FUNCTIONAL TABLE) -->
<h2>Recent Orders</h2>
<table style="width:100%; border-collapse:collapse; margin-bottom:40px;">
    <thead>
        <tr style="background:#d40000; color:white;">
            <th>Order ID</th>
            <th>Customer</th>
            <th>Food</th>
            <th>Quantity</th>
            <th>Amount</th>
            <th>Address</th>
            <th>Payment</th>
            <th>Status / Actions</th> 
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
        <tr>
            <td style="border:1px solid #ddd; padding:8px; text-align:center;">{{ $order->id }}</td>
            <td style="border:1px solid #ddd; padding:8px;">{{ optional($order->user)->name ?? 'Deleted User' }}</td>
            <td style="border:1px solid #ddd; padding:8px;">{{ optional($order->food)->name ?? 'N/A' }}</td>
            <td style="border:1px solid #ddd; padding:8px; text-align:center;">{{ $order->quantity ?? 1 }}</td> 
            {{-- This uses the food's price, ideally it should use the $order->total_price divided by quantity if needed for display --}}
            <td style="border:1px solid #ddd; padding:8px; text-align:right;">₱{{ number_format(optional($order->food)->price ?? 0, 2) }}</td>
            <td style="border:1px solid #ddd; padding:8px;">{{ $order->address ?? 'N/A' }}</td>
            <td style="border:1px solid #ddd; padding:8px;">{{ $order->payment_method ?? 'N/A' }}</td>
            
            {{--  Status and Actions Column (Updated) --}}
            <td style="border:1px solid #ddd; padding:8px; text-align:center; min-width: 180px;">
                <strong style="display:block; margin-bottom: 5px;">Status: {{ ucfirst($order->status ?? 'pending') }}</strong>

                @if(($order->status ?? 'pending') == 'pending')
                    {{-- Action 1: Mark as Delivered --}}
                    <form action="{{ route('admin.order.update_status', $order->id) }}" method="POST" style="display:inline; margin-right:5px;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="delivered">
                        <button type="submit" style="padding:4px 8px; background:#28a745; color:white; border:none; border-radius:3px; cursor:pointer;" onclick="return confirm('Mark Order #{{ $order->id }} as Delivered?')">
                            Deliver
                        </button>
                    </form>
                    
                    {{-- Action 2: Cancel Order --}}
                    <form action="{{ route('admin.order.update_status', $order->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" style="padding:4px 8px; background:#dc3545; color:white; border:none; border-radius:3px; cursor:pointer;" onclick="return confirm('Cancel Order #{{ $order->id }}?')">
                            Cancel
                        </button>
                    </form>
                
                @elseif(($order->status ?? '') == 'delivered')
                    <span style="color:#28a745; font-weight:bold;">COMPLETED</span>
                    
                @elseif(($order->status ?? '') == 'cancelled')
                    <span style="color:#dc3545; font-weight:bold;">CANCELED</span>
                    
                @endif
            </td>
            
            <td style="border:1px solid #ddd; padding:8px; text-align:center;">{{ $order->created_at->format('M d, Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Food Menu Management -->
<div class="food-section">
    <h2>Food Menu</h2>
    <a href="{{ route('admin.food.create') }}" style="padding:6px 12px; background:#28a745; color:white; border-radius:5px; display:inline-block; margin-bottom:15px;">Add New Food</a>

    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="background:#d40000; color:white;">
                <th style="border:1px solid #ddd; padding:8px;">ID</th>
                <th style="border:1px solid #ddd; padding:8px;">Name</th>
                <th style="border:1px solid #ddd; padding:8px;">Price</th>
                <th style="border:1px solid #ddd; padding:8px;">Image</th>
                <th style="border:1px solid #ddd; padding:8px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($foods as $food)
            <tr>
                <td style="border:1px solid #ddd; padding:8px; text-align:center;">{{ $food->id }}</td>
                <td style="border:1px solid #ddd; padding:8px;">{{ $food->name }}</td>
                <td style="border:1px solid #ddd; padding:8px; text-align:right;">₱{{ number_format($food->price, 2) }}</td>
                <td style="border:1px solid #ddd; padding:8px; text-align:center;">
                    @if($food->image)
                        <img src="{{ asset('storage/' . $food->image) }}" width="80" alt="{{ $food->name }}">
                    @endif
                </td>
                <td style="border:1px solid #ddd; padding:8px; text-align:center;">
                    <a href="{{ route('admin.food.edit', $food->id) }}" style="padding:5px 10px; background:#007bff; color:white; border-radius:5px;">Edit</a>
                    <form action="{{ route('admin.food.destroy', $food->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        {{-- IMPORTANT: Switched from confirm() to using a custom confirmation if possible, but kept the current style for quick fix --}}
                        <button type="submit" style="padding:5px 10px; background:#dc3545; color:white; border-radius:5px;" onclick="return confirm('Delete this food?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


</div>
@endsection