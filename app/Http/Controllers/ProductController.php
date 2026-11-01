<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Throwable;
use Illuminate\Support\Str;

class ProductController extends Controller
{
     private const WITH = ['category:id,name', 'images', 'options'];

    public function index(Request $request)
    {
        if (! $request->expectsJson()) {
            return view('admin.product', [
                'categories' => Category::orderBy('name')->get(['id', 'name']),
            ]);
        }

        $q       = trim((string) $request->query('q', ''));
        $perPage = min(max((int) $request->query('per_page', 10), 1), 50);

        $products = Product::with(self::WITH)
            ->when($q !== '', function ($query) use ($q) {
                $like = '%' . addcslashes($q, '%_\\') . '%';

                $query->where(function ($w) use ($like) {
                    $w->where('name', 'like', $like)
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like));
                });
            })
            ->latest()
            ->orderByDesc('id') 
            ->paginate($perPage)
            ->withQueryString();

        return ProductResource::collection($products);
    }

    public function store(ProductRequest $request): JsonResponse
    {
        $data     = $request->validated();
        $newPaths = [];

        try {
            $product = DB::transaction(function () use ($request, $data, &$newPaths) {
                $product = Product::create([
                    'category_id' => $data['category_id'],
                    'name'        => $data['name'],
                    'slug'        => Product::uniqueSlug($data['name']),
                    'description' => $data['description'] ?? null,
                    'price'       => $data['price'],
                    'is_active'   => $request->boolean('is_active'),
                ]);

                $this->storeImages($product, $request, $newPaths);
                $this->syncOptions($product, $request);

                return $product;
            });
        } catch (Throwable $e) {
            $this->deleteFiles($newPaths);
            throw $e;
        }

        return response()->json([
            'message' => 'Produk berhasil ditambahkan.',
            'data'    => (new ProductResource($product->load(self::WITH)))->resolve(),
        ], 201);
    }


    public function show(Product $product): ProductResource
    {
        return new ProductResource($product->load(self::WITH));
    }

    public function update(ProductRequest $request, Product $product): JsonResponse
    {
        $data     = $request->validated();
        $newPaths = [];
        $oldPaths = [];

        try {
            DB::transaction(function () use ($request, $data, $product, &$newPaths, &$oldPaths) {
                $product->update([
                    'category_id' => $data['category_id'],
                    'name'        => $data['name'],
                    'slug'        => $product->name === $data['name']
                        ? $product->slug
                        : Product::uniqueSlug($data['name'], $product->id),
                    'description' => $data['description'] ?? null,
                    'price'       => $data['price'],
                    'is_active'   => $request->boolean('is_active'),
                ]);

                $removed = $product->images()
                    ->whereNotIn('id', (array) $request->input('keep', []))
                    ->get();

                foreach ($removed as $image) {
                    $oldPaths[] = $image->path;
                    $image->delete();
                }

                $this->storeImages($product, $request, $newPaths);
                $this->syncOptions($product, $request);
            });
        } catch (Throwable $e) {
            $this->deleteFiles($newPaths);
            throw $e;
        }

        $this->deleteFiles($oldPaths);

        return response()->json([
            'message' => 'Produk berhasil diperbarui.',
            'data'    => (new ProductResource($product->fresh(self::WITH)))->resolve(),
        ]);
    }

    public function destroy(Product $product): JsonResponse
    {
        $paths = $product->images()->pluck('path')->all();

        DB::transaction(function () use ($product) {
            $product->images()->delete();
            $product->options()->delete();
            $product->delete();
        });

        $this->deleteFiles($paths);

        return response()->json(['message' => 'Produk berhasil dihapus.']);
    }

    private function storeImages(Product $product, Request $request, array &$newPaths): void
    {
        foreach (Arr::wrap($request->file('images', [])) as $file) {
            $name = Str::uuid() . '.' . $file->extension();

            $file->move(public_path('products'), $name); // -> public/products/xxxx.jpg

            $path       = 'products/' . $name;
            $newPaths[] = $path;

            $product->images()->create(['path' => $path]);
        }
    }

    private function deleteFiles(array $paths): void
    {
        foreach ($paths as $path) {
            $file = public_path($path);

            if (is_file($file)) {
                @unlink($file);
            }
        }
    }
 

    private function syncOptions(Product $product, Request $request): void
    {
        if (! $request->has('options')) {
            return;
        }

        $product->options()->delete();

        $rows = collect($request->input('options', []))
            ->map(fn ($o) => [
                'option_title' => $o['title'],
                'option_value' => $o['value'],
            ])
            ->values()
            ->all();

        if ($rows) {
            $product->options()->createMany($rows);
        }
    }
}
