<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    public function index(Request $request)
    {
        if (! $request->expectsJson()) {
            return view('admin.category');
        }

        $q       = trim((string) $request->query('q', ''));
        $perPage = min(max((int) $request->query('per_page', 10), 1), 50);

        $categories = Category::withCount('products')
            ->when($q !== '', function ($query) use ($q) {
                $query->where('name', 'like', '%' . addcslashes($q, '%_\\') . '%');
            })
            ->orderBy('name')
            ->orderBy('id') 
            ->paginate($perPage)
            ->withQueryString();

        return CategoryResource::collection($categories);
    }

    public function store(CategoryRequest $request): JsonResponse
    {
        $category = Category::create(['name' => $request->validated()['name']]);

        return response()->json([
            'message' => 'Kategori berhasil ditambahkan.',
            'data'    => (new CategoryResource($category->loadCount('products')))->resolve(),
        ], 201);
    }

    public function update(CategoryRequest $request, Category $category): JsonResponse
    {
        $category->update(['name' => $request->validated()['name']]);

        return response()->json([
            'message' => 'Kategori berhasil diperbarui.',
            'data'    => (new CategoryResource($category->loadCount('products')))->resolve(),
        ]);
    }

    public function destroy(Category $category): JsonResponse
    {
        $count = $category->products()->count();

        if ($count > 0) {
            return response()->json([
                'message' => "Kategori \"{$category->name}\" masih dipakai {$count} produk. "
                    . 'Pindahkan atau hapus produknya terlebih dahulu.',
            ], 409);
        }

        $category->delete();

        return response()->json(['message' => 'Kategori berhasil dihapus.']);
    }
}