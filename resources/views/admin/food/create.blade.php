@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 600px; margin: 50px auto;">
    <h2>Add New Food</h2>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.food.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="margin-bottom: 15px;">
            <label for="name">Food Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="price">Price</label>
            <input type="number" name="price" id="price" value="{{ old('price') }}" required step="0.01" style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="description">Description</label>
            <textarea name="description" id="description" style="width: 100%; padding: 8px;">{{ old('description') }}</textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="image">Image</label>
            <input type="file" name="image" id="image" accept="image/*">
        </div>

        <button type="submit" style="padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 5px;">Add Food</button>
    </form>
</div>

{{-- Food Listing Section --}}
<div class="container" style="max-width: 800px; margin: 50px auto;">
    <h2>Food Menu</h2>

    @if(session('success'))
        <div style="color: green; margin-bottom: 15px;">{{ session('success') }}</div>
    @endif

    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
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
</div>
@endsection

