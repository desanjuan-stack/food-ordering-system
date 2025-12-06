@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 1000px; margin: 40px auto;">
    <!-- Food Menu Section -->
    <h2>Food Menu</h2>
    <a href="{{ route('admin.food.create') }}" style="display:inline-block; margin-bottom: 15px; padding: 8px 15px; background: #28a745; color: white; text-decoration: none; border-radius: 5px;">Add New Food</a>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 40px;">
        <thead>
            <tr style="background: #d40000; color: white;">
                <th style="padding: 8px; border: 1px solid #ddd;">ID</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Name</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Price</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Image</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($foods as $food)
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $food->id }}</td>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $food->name }}</td>
                <td style="padding: 8px; border: 1px solid #ddd;">₱{{ number_format($food->price, 2) }}</td>
                <td style="padding: 8px; border: 1px solid #ddd;">
                    @if($food->image)
                        <img src="{{ asset('storage/' . $food->image) }}" width="80" alt="{{ $food->name }}">
                    @endif
                </td>
                <td style="padding: 8px; border: 1px solid #ddd;">
                    <a href="{{ route('admin.food.edit', $food->id) }}" style="padding: 5px 10px; background: #007bff; color: white; border-radius: 5px; text-decoration: none;">Edit</a>

                    <form action="{{ route('admin.food.destroy', $food->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="padding: 5px 10px; background: #dc3545; color: white; border: none; border-radius: 5px;" onclick="return confirm('Delete this food?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Recent Orders Section -->
    <h2>Recent Orders</h2>
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #d40000; color: white;">
                <th style="padding: 8px; border: 1px solid #ddd;">Order ID</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Customer</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Food</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Amount</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Payment</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $order->id }}</td>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $order->customer_name ?? $order->user->name }}</td>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $order->food->name }}</td>
                <td style="padding: 8px; border: 1px solid #ddd;">₱{{ number_format($order->food->price, 2) }}</td>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $order->payment_method ?? 'N/A' }}</td>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $order->created_at->format('M d, Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
