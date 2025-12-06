@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #fff8f0;
        font-family: Arial, sans-serif;
    }

    .hero {
        text-align: center;
        padding: 40px 20px;
        background: #d40000;
        color: white;
        border-radius: 0 0 20px 20px;
        margin-bottom: 40px;
    }

    .hero h1 {
        font-size: 32px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .hero p {
        font-size: 18px;
        opacity: 0.9;
    }

    .food-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 35px;
        padding: 30px 50px;
        justify-items: center;
    }

    .food-card {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        width: 240px;
        text-align: center;
        padding: 15px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .food-card:hover {
        transform: scale(1.03);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
    }

    .food-card img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 10px;
    }

    .food-card h3 {
        font-size: 16px;
        font-weight: bold;
        color: #222;
        margin: 10px 0 5px;
    }

    .food-card p {
        color: #555;
        font-weight: bold;
        margin-bottom: 12px;
    }

    .order-btn {
        background: #d40000;
        color: white;
        font-weight: bold;
        border: none;
        border-radius: 25px;
        padding: 10px 25px;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.3s ease;
    }

    .order-btn:hover {
        background: #b80000;
    }
</style>

<div class="hero">
    <h1>Welcome to Food Ordering!</h1>
    <p>Craving something delicious? Order your favorite meal now.</p>
</div>

<div class="food-container">
    @foreach($foods as $food)
        <div class="food-card">
            <img src="{{ asset('storage/' . $food->image) }}" alt="{{ $food->name }}">

            <h3>{{ $food->name }}</h3>
            <p>₱{{ number_format($food->price, 2) }}</p>

            <!-- Order Now Button with modal trigger -->
            <button class="order-btn orderBtn"
                data-id="{{ $food->id }}"
                data-name="{{ $food->name }}"
                data-desc="{{ $food->description }}"
                data-price="{{ $food->price }}"
                data-image="{{ asset('storage/' . $food->image) }}">
                Order Now
            </button>
        </div>
    @endforeach
</div>

<!-- ORDER MODAL -->
<div class="modal fade" id="orderModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="row">

          <!-- LEFT SIDE IMAGE -->
          <div class="col-md-4 text-center">
            <img id="modalImage" src="" class="img-fluid rounded">
          </div>

          <!-- FOOD DETAILS -->
          <div class="col-md-8">
            <h4 id="modalName"></h4>
            <p id="modalDescription"></p>
            <h5 class="text-danger">₱ <span id="modalPrice"></span></h5>

            <div class="mt-3">
              <button class="btn btn-success" id="buyNowBtn">Buy Now</button>
              <button class="btn btn-warning" id="addCartBtn">Add to Cart</button>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>

<!-- JAVASCRIPT FOR MODAL -->
<script>
document.querySelectorAll('.orderBtn').forEach(btn => {
    btn.addEventListener('click', function () {

        const foodId = this.dataset.id;

        document.getElementById('modalTitle').innerText = this.dataset.name;
        document.getElementById('modalName').innerText = this.dataset.name;
        document.getElementById('modalDescription').innerText = this.dataset.desc;
        document.getElementById('modalPrice').innerText = this.dataset.price;
        document.getElementById('modalImage').src = this.dataset.image;

        // BUY NOW (GET)
        document.getElementById('buyNowBtn').onclick = function () {
            window.location.href = `/checkout/${foodId}`;
        };

        // ADD TO CART (POST)
        document.getElementById('addCartBtn').onclick = function () {
            let form = document.createElement('form');
            form.method = "POST";
            form.action = `/cart/add/${foodId}`;

            let token = document.createElement("input");
            token.type = "hidden";
            token.name = "_token";
            token.value = "{{ csrf_token() }}";

            form.appendChild(token);
            document.body.appendChild(form);
            form.submit();
        };

        let modal = new bootstrap.Modal(document.getElementById('orderModal'));
        modal.show();
    });
});
</script>


@endsection
