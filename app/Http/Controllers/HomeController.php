<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index()
    {
        $fashionProducts = collect();
        $bookProducts = collect();

        if (Schema::hasTable('products'))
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
        }

        return view('home', compact('fashionProducts', 'bookProducts'));
    }
}
