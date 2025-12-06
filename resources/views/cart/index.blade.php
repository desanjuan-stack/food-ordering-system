@extends('layouts.app')

@section('content')
<h1>Your Cart</h1>

@if(session('cart') && count(session('cart')) > 0)
    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%;">
        <tr>
            <th>Food</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Total</th>
            <th>Action</th>
        </tr>

        @php $grandTotal = 0; @endphp

        @foreach(session('cart') as $id => $item)
            @php $total = $item['price'] * $item['quantity']; @endphp
            @php $grandTotal += $total; @endphp

            <tr>
                <td>{{ $item['name'] }}</td>
                <td>{{ $item['quantity'] }}</td>
                <td>₱{{ number_format($item['price'],2) }}</td>
                <td>₱{{ number_format($total,2) }}</td>

                <td style="display:flex; gap:10px;">

                    <!-- REMOVE BUTTON -->
                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                        @csrf
                        <button type="submit" style="background:#d40000;color:white;">Remove</button>
                    </form>

                    <!-- BUY NOW BUTTON -->
                    <form action="{{ url('/checkout/' . $id) }}" method="GET">
                        <button type="submit" style="background:#28a745;color:white;">
                            Buy Now
                        </button>
                    </form>

                </td>
            </tr>
        @endforeach

        <tr>
            <td colspan="3" style="text-align:right;"><strong>Total:</strong></td>
            <td><strong>₱{{ number_format($grandTotal,2) }}</strong></td>
            <td></td>
        </tr>

    </table>

@else
    <p>Your cart is empty.</p>
@endif

@endsection
