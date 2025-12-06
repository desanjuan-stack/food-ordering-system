@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 800px; margin: 40px auto;">

    <div style="display: flex; gap: 30px; align-items: flex-start;">

        <!-- LEFT SIDE: FOOD IMAGE -->
        <div style="flex: 1;">
            <img src="{{ asset('storage/' . $food->image) }}" 
                 alt="{{ $food->name }}"
                 style="width: 100%; border-radius: 15px; box-shadow: 0 3px 10px rgba(0,0,0,0.2);">
        </div>

        <!-- RIGHT SIDE: FOOD DETAILS + FORM -->
        <div style="flex: 1.2;">
            <h2 style="margin-bottom: 10px;">{{ $food->name }}</h2>
            <p style="font-size: 16px; color: #444;">{{ $food->description }}</p>

            <h3 style="margin: 20px 0;">₱{{ number_format($food->price, 2) }}</h3>

            <form action="{{ route('order.store', $food->id) }}" method="POST">
                @csrf

                <!-- Customer Name -->
                <div style="margin-bottom: 15px;">
                    <label><strong>Full Name</strong></label>
                    <input type="text" name="customer_name"
                        value="{{ old('customer_name', auth()->user()->name) }}"
                        required style="width: 100%; padding: 8px;">
                </div>

                <!-- Address -->
                <div style="margin-bottom: 15px;">
                    <label><strong>Address</strong></label>
                    <textarea name="address" required style="width: 100%; padding: 8px;height:80px;">{{ old('address') }}</textarea>
                </div>

                <!-- Payment -->
                <div style="margin-bottom: 15px;">
                    <label><strong>Payment Method</strong></label>
                    <select name="payment_method" required style="width: 100%; padding: 8px;">
                        <option value="">Select Payment</option>
                        <option value="Cash on Delivery"
                            @if(old('payment_method')=='Cash on Delivery') selected @endif>
                            Cash on Delivery
                        </option>
                        <option value="GCash"
                            @if(old('payment_method')=='GCash') selected @endif>
                            GCash
                        </option>
                    </select>
                </div>

                <!-- Quantity -->
                <div style="margin-bottom: 15px;">
                    <label><strong>Quantity</strong></label>
                    <input type="number" name="quantity" id="quantity"
                        value="{{ old('quantity', 1) }}"
                        min="1" style="width: 100%; padding: 8px;">
                </div>

                <!-- Total -->
                <div style="margin-bottom: 15px;">
                    <strong>Total Price: ₱<span id="totalPrice">{{ number_format($food->price, 2) }}</span></strong>
                </div>

                <!-- SUBMIT -->
                <button type="submit"
                    style="padding: 12px 25px; background: #d40000; color: white; border: none;
                    border-radius: 5px; font-size: 16px;">
                    Confirm Purchase
                </button>
            </form>
        </div>
    </div>

</div>

<script>
    const quantityInput = document.getElementById('quantity');
    const totalPriceSpan = document.getElementById('totalPrice');
    const pricePerItem = parseFloat("{{ $food->price }}");

    quantityInput.addEventListener('input', () => {
        let qty = parseInt(quantityInput.value) || 1;
        totalPriceSpan.textContent = (pricePerItem * qty).toFixed(2);
    });
</script>

@endsection
