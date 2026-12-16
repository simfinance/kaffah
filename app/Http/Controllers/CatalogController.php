<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('products');

        if (in_array($request->get('type'), ['fashion', 'book'])) {
            $query->where('catalog_type', $request->get('type'));
        }

        if ($request->filled('search')) {
            $search = $request->get('search');

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $products = $query
            ->orderBy('catalog_type')
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->paginate(12)
            ->appends($request->only(['type', 'search']));

        $summary = [
            'all' => DB::table('products')->count(),
            'fashion' => DB::table('products')->where('catalog_type', 'fashion')->count(),
            'book' => DB::table('products')->where('catalog_type', 'book')->count(),
            'published' => DB::table('products')->where('is_published', 1)->count(),
        ];

        return view('admin.catalog.index', compact('products', 'summary'));
    }

    public function create()
    {
        return view('admin.catalog.form', [
            'product' => null,
            'details' => [],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        DB::table('products')->insert($data);

        return redirect()
            ->route('admin.catalog.index')
            ->with('success', 'Produk berhasil ditambahkan ke katalog.');
    }

    public function edit($id)
    {
        $product = DB::table('products')->where('id', $id)->first();

        abort_unless($product, 404);

        return view('admin.catalog.form', [
            'product' => $product,
            'details' => json_decode($product->details ?: '{}', true) ?: [],
        ]);
    }

    public function update(Request $request, $id)
    {
        $product = DB::table('products')->where('id', $id)->first();

        abort_unless($product, 404);

        $data = $this->validatedData($request, $product);

        DB::table('products')->where('id', $id)->update($data);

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

        return view('catalog.index', [
            'products' => $products,
            'heading' => $heading,
            'description' => $description,
            'catalogType' => $type,
        ]);
    }

    private function validatedData(Request $request, $product = null)
    {
        $request->validate([
            'catalog_type' => 'required|in:fashion,book',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sort_order' => 'nullable|integer|min:0',
            'is_published' => 'nullable|boolean',
            'details' => 'nullable|array',
            'details.*' => 'nullable|string|max:255',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $details = array_filter($request->input('details', []), function ($value) {
            return $value !== null && trim($value) !== '';
        });

        $data = [
            'catalog_type' => $request->input('catalog_type'),
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'price' => $request->input('price'),
            'sort_order' => $request->input('sort_order', 0),
            'is_published' => $request->boolean('is_published'),
            'details' => json_encode($details),
            'updated_at' => now(),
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
}
