<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $fashionProducts = DB::table('products')
            ->where('catalog_type', 'fashion')
            ->where('is_published', 1)
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        $bookProducts = DB::table('products')
            ->where('catalog_type', 'book')
            ->where('is_published', 1)
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->limit(4)
            ->get();

        return view('home', compact('fashionProducts', 'bookProducts'));
    }
}
