@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 600px; margin: 50px auto;">
    <h2>Edit Food</h2>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.food.update', $food->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 15px;">
            <label for="name">Food Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $food->name) }}" required style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="price">Price</label>
            <input type="number" name="price" id="price" value="{{ old('price', $food->price) }}" required step="0.01" style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="description">Description</label>
            <textarea name="description" id="description" style="width: 100%; padding: 8px;">{{ old('description', $food->description) }}</textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="image">Image</label>
            <input type="file" name="image" id="image" accept="image/*">
            @if($food->image)
                <div style="margin-top: 10px;">
                    <img src="{{ asset('storage/' . $food->image) }}" width="120" alt="{{ $food->name }}">
                </div>
            @endif
        </div>

        <button type="submit" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px;">Update Food</button>
    </form>
</div>
@endsection
