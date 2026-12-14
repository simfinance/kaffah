<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class CatalogController extends Controller
{
    public function fashion()
    {
        $products = DB::table('products')
            ->where('catalog_type', 'fashion')
            ->where('is_published', 1)
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('catalog.index', [
            'products' => $products,
            'heading' => 'Katalog Fashion',
            'description' => 'Pilihan busana muslimah untuk menemani aktivitas Anda.',
            'catalogType' => 'fashion',
        ]);
    }

    public function books()
    {
        $products = DB::table('products')
            ->where('catalog_type', 'book')
            ->where('is_published', 1)
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('catalog.index', [
            'products' => $products,
            'heading' => 'Etalase Buku',
            'description' => 'Buku pilihan beserta informasi harga.',
            'catalogType' => 'book',
        ]);
    }
}
