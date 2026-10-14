<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    public function data(Request $request)
    {
        $query = Product::with(['category:id,name', 'images'])
            ->where('is_active', true)
            ->when($request->category_id, fn ($q, $id) => $q->where('category_id', $id))
            ->when($request->search, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$search}%"));
                });
            });

        match ($request->sort) {
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default      => $query->latest(),
        };

        return response()->json(
            $query->paginate(8)->through(fn ($p) => $this->format($p))
        );
    }

    public function show(Product $product)
    {
        $product->load(['category', 'images', 'options.items']);

        $related = Product::with(['category:id,name', 'images'])
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->limit(4)
            ->get()
            ->map(fn ($p) => $this->format($p));

        return view('detail', compact('product', 'related'));
    }

    private function format(Product $p): array
    {
        return [
            'id'          => $p->id,
            'name'        => $p->name,
            'slug'        => $p->slug,
            'price'       => (int) $p->price,
            'category'    => $p->category?->name,
            'description' => Str::limit($p->description, 120),
            'images'      => $p->images->map(fn ($i) => asset($i->path))->all(),
        ];
    }
    
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
