<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('products');

        if (in_array($request->get('type'), ['fashion', 'book'])) {
            $query->where('catalog_type', $request->get('type'));
        }

        if ($request->filled('category')) {
            $query->where('category', $request->get('category'));
        }

        if ($request->filled('search')) {
            $search = $request->get('search');

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', '%' . $search . '%')
                    ->orWhere('product_code', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('category', 'like', '%' . $search . '%');
            });
        }

        if ($request->expectsJson()) {
            $products = $query
                ->orderBy('catalog_type')
                ->orderBy('sort_order')
                ->orderByDesc('created_at')
                ->paginate(12)
                ->appends($request->only(['type', 'category', 'search']));

            $products->getCollection()->transform(function ($product) {
                $product->cover_image = $product->cover_image
                    ? asset('storage/' . $product->cover_image)
                    : null;

                return $product;
            });

            return response()->json([
                'products' => $products->items(),
                'pagination' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'total' => $products->total(),
                ],
                'summary' => [
                    'all' => DB::table('products')->count(),
                    'fashion' => DB::table('products')->where('catalog_type', 'fashion')->count(),
                    'book' => DB::table('products')->where('catalog_type', 'book')->count(),
                    'published' => DB::table('products')->where('is_published', 1)->count(),
                ],
            ]);
        }

        $products = $query
            ->orderBy('catalog_type')
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->paginate(12)
            ->appends($request->only(['type', 'category', 'search']));

        $categories = DB::table('products')
            ->whereNotNull('category')
            ->where('category', '<>', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $summary = [
            'all' => DB::table('products')->count(),
            'fashion' => DB::table('products')->where('catalog_type', 'fashion')->count(),
            'book' => DB::table('products')->where('catalog_type', 'book')->count(),
            'published' => DB::table('products')->where('is_published', 1)->count(),
        ];

        return view('admin.catalog.index', compact('products', 'summary', 'categories'));
    }

    public function create()
    {
        return view('admin.catalog.form', [
            'product' => null,
            'details' => [],
            'variants' => [],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        DB::transaction(function () use ($data) {
            $variants = $data['variants'];
            unset($data['variants']);

            $productId = DB::table('products')->insertGetId($data);
            $this->saveVariants($productId, $variants);
        });

        return redirect()
            ->route('admin.catalog.index')
            ->with('success', 'Produk berhasil ditambahkan ke katalog.');
    }

    public function edit($id)
    {
        $product = DB::table('products')->where('id', $id)->first();

        abort_unless($product, 404);

        $variants = DB::table('product_variants')
            ->where('product_id', $id)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($variant) {
                $variant->attributes = json_decode($variant->attributes ?: '{}', true) ?: [];

                return $variant;
            })
            ->toArray();

        return view('admin.catalog.form', [
            'product' => $product,
            'details' => json_decode($product->details ?: '{}', true) ?: [],
            'variants' => $variants,
        ]);
    }

    public function update(Request $request, $id)
    {
        $product = DB::table('products')->where('id', $id)->first();

        abort_unless($product, 404);

        $data = $this->validatedData($request, $product);

        DB::transaction(function () use ($id, $data) {
            $variants = $data['variants'];
            unset($data['variants']);

            DB::table('products')->where('id', $id)->update($data);

            DB::table('product_variants')->where('product_id', $id)->delete();
            $this->saveVariants($id, $variants);
        });

        return redirect()
            ->route('admin.catalog.index')
            ->with('success', 'Perubahan produk berhasil disimpan.');
    }

    public function destroy($id)
    {
        $product = DB::table('products')->where('id', $id)->first();

        abort_unless($product, 404);

        if ($product->cover_image) {
            Storage::disk('public')->delete($product->cover_image);
        }

        DB::table('products')->where('id', $id)->delete();

        return redirect()
            ->route('admin.catalog.index')
            ->with('success', 'Produk berhasil dihapus dari katalog.');
    }

    public function fashion()
    {
        return $this->publicCatalog('fashion', 'Katalog Fashion', 'Pilihan busana muslimah untuk menemani aktivitas Anda.');
    }

    public function books()
    {
        return $this->publicCatalog('book', 'Etalase Buku', 'Buku pilihan beserta informasi harga.');
    }

    private function publicCatalog($type, $heading, $description)
    {
        $products = DB::table('products')
            ->where('catalog_type', $type)
            ->where('is_published', 1)
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->paginate(12);

        $productIds = $products->pluck('id')->all();

        $variants = DB::table('product_variants')
            ->whereIn('product_id', $productIds)
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('product_id');

        $catalogProducts = $products->getCollection()->map(function ($product) use ($variants) {
            $details = json_decode($product->details ?: '{}', true) ?: [];
            $productVariants = $variants->get($product->id, collect())->map(function ($variant) {
                $attributes = json_decode($variant->attributes ?: '{}', true) ?: [];

                return [
                    'id' => $variant->id,
                    'label' => $variant->label,
                    'attributes' => array_values(array_filter($attributes)),
                    'price' => (float) $variant->price,
                ];
            })->values();

            return [
                'id' => $product->id,
                'name' => $product->name,
                'product_code' => $product->product_code,
                'category' => $product->category,
                'description' => Str::limit(strip_tags($product->description), 110),
                'cover_image' => $product->cover_image ? asset('storage/' . $product->cover_image) : null,
                'price' => (float) $product->price,
                'details' => $details,
                'variants' => $productVariants,
            ];
        })->values();

        $isAuthenticated = auth()->check();
        $currentYear = (int) date('Y');

        $publicLayoutRoutes = [
            'home' => route('home'),
            'fashion' => route('catalog.fashion'),
            'books' => route('catalog.books'),
            'dashboard' => route('dashboard'),
            'login' => route('login'),
        ];

        return view('catalog.index', [
            'products' => $products,
            'catalogProducts' => $catalogProducts,
            'heading' => $heading,
            'description' => $description,
            'catalogType' => $type,
            'publicLayoutRoutes' => $publicLayoutRoutes,
            'isAuthenticated' => $isAuthenticated,
            'currentYear' => $currentYear,
        ]);
    }

    private function validatedData(Request $request, $product = null)
    {
        $request->validate([
            'catalog_type' => 'required|in:fashion,book',
            'product_code' => 'nullable|string|max:50',
            'category' => 'nullable|string|max:100',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cost_price' => 'nullable|numeric|min:0',
            'price' => 'nullable|numeric|min:0',
            'sort_order' => 'nullable|integer|min:0',
            'is_published' => 'nullable|boolean',
            'details' => 'nullable|array',
            'details.*' => 'nullable|string|max:1000',
            'variants' => 'nullable|array',
            'variants.*.label' => 'nullable|string|max:150',
            'variants.*.color' => 'nullable|string|max:100',
            'variants.*.material' => 'nullable|string|max:150',
            'variants.*.size' => 'nullable|string|max:100',
            'variants.*.model' => 'nullable|string|max:150',
            'variants.*.price' => 'nullable|numeric|min:0',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $details = array_filter($request->input('details', []), function ($value) {
            return $value !== null && trim($value) !== '';
        });

        $variants = collect($request->input('variants', []))
            ->filter(function ($variant) {
                return collect($variant)->contains(function ($value) {
                    return $value !== null && trim((string) $value) !== '';
                });
            })
            ->values()
            ->all();

        $price = $request->input('price');

        $data = [
            'catalog_type' => $request->input('catalog_type'),
            'product_code' => $request->input('product_code'),
            'category' => $request->input('category'),
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'cost_price' => $request->input('cost_price') === null || $request->input('cost_price') === '' ? 0 : $request->input('cost_price'),
            'price' => $price === null || $price === '' ? 0 : $price,
            'sort_order' => $request->input('sort_order', 0),
            'is_published' => $request->boolean('is_published'),
            'details' => json_encode($details),
            'updated_at' => now(),
            'variants' => $variants,
        ];

        if ($request->hasFile('cover_image')) {
            if ($product && $product->cover_image) {
                Storage::disk('public')->delete($product->cover_image);
            }

            $data['cover_image'] = $request->file('cover_image')->store('catalog', 'public');
        }

        if (!$product) {
            $data['created_at'] = now();
        }

        return $data;
    }

    private function saveVariants($productId, array $variants)
    {
        foreach ($variants as $index => $variant) {
            $attributes = array_filter([
                'color' => $variant['color'] ?? null,
                'material' => $variant['material'] ?? null,
                'size' => $variant['size'] ?? null,
                'model' => $variant['model'] ?? null,
            ], function ($value) {
                return $value !== null && trim($value) !== '';
            });

            $price = $variant['price'] ?? null;

            DB::table('product_variants')->insert([
                'product_id' => $productId,
                'label' => $variant['label'] ?? null,
                'attributes' => json_encode($attributes),
                'price' => $price === '' ? null : $price,
                'sort_order' => $index,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
