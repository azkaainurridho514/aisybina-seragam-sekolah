<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class GuestController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get(['id', 'name']);
        return view('index', compact('categories'));
    }

    public function detail(Product $product)
    {
        $product->load(['category', 'images', 'options']);

        $related = Product::with(['category:id,name', 'images'])
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->limit(4)
            ->get()
            ->map(fn ($p) => [
                'id'          => $p->id,
                'name'        => $p->name,
                'slug'        => $p->slug,
                'price'       => (int) $p->price,
                'category'    => $p->category?->name,
                'description' => Str::limit($p->description, 120),
                'images'      => $p->images->map(fn ($i) => asset($i->path))->all(),
            ]);

        return view('detail', compact('product', 'related'));
    }
}
