<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total'      => Product::count(),
            'active'     => Product::where('is_active', true)->count(),
            'inactive'   => Product::where('is_active', false)->count(),
            'categories' => Category::count(),
        ];

        $latestProducts = Product::with('category')
            ->latest()
            ->take(5)
            ->get();

        $categories = Category::withCount('products')
            ->orderByDesc('products_count')
            ->take(5)
            ->get();

        return view('admin.index', compact('stats', 'latestProducts', 'categories'));
    }
}