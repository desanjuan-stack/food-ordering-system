<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Food;
use App\Models\Order; // <-- ADD THIS
use Illuminate\Support\Facades\Storage;

class FoodController extends Controller
{
    // ---------------- PUBLIC HOMEPAGE ----------------
    public function index()
    {
        $foods = Food::all();
        return view('user.index', compact('foods'));
    }

    // ---------------- ADMIN: LIST FOODS + RECENT ORDERS ----------------
    public function adminIndex()
    {
        $foods = Food::all();

        // NEW: Load recent orders
        $orders = Order::with(['user', 'food'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.food.index', compact('foods', 'orders'));
    }

    // ---------------- ADMIN: SHOW CREATE FORM ----------------
    public function create()
    {
        $foods = Food::all();
        return view('admin.food.create', compact('foods'));
    }

    // ---------------- ADMIN: STORE FOOD ----------------
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'image' => 'nullable|image|max:2048'
        ]);

        $food = new Food();
        $food->name = $request->name;
        $food->price = $request->price;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('foods', 'public');
            $food->image = $path;
        }

        $food->save();

        return redirect()->route('admin.food.index')
            ->with('success', 'Food added successfully!');
    }

    // ---------------- ADMIN: EDIT FOOD FORM ----------------
    public function edit(Food $food)
    {
        return view('admin.food.edit', compact('food'));
    }

    // ---------------- ADMIN: UPDATE FOOD ----------------
    public function update(Request $request, Food $food)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'image' => 'nullable|image|max:2048'
        ]);

        $food->name = $request->name;
        $food->price = $request->price;

        if ($request->hasFile('image')) {

            if ($food->image) {
                Storage::disk('public')->delete($food->image);
            }

            $path = $request->file('image')->store('foods', 'public');
            $food->image = $path;
        }

        $food->save();

        return redirect()->route('admin.food.index')
            ->with('success', 'Food updated successfully!');
    }

    // ---------------- ADMIN: DELETE FOOD ----------------
    public function destroy(Food $food)
    {
        if ($food->image) {
            Storage::disk('public')->delete($food->image);
        }

        $food->delete();

        return redirect()->route('admin.food.index')
            ->with('success', 'Food deleted successfully!');
    }
}
