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
                ->get()
                ->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => (float) $product->price,
                        'cover_image' => $product->cover_image
                            ? asset('storage/' . $product->cover_image)
                            : null,
                    ];
                })
                ->values();

            $bookProducts = DB::table('products')
                ->where('catalog_type', 'book')
                ->where('is_published', 1)
                ->orderBy('sort_order')
                ->orderByDesc('created_at')
                ->limit(4)
                ->get();
        }

        $isAuthenticated = auth()->check();
        $currentYear = (int) date('Y');

        $publicLayoutRoutes = [
            'home' => route('home'),
            'fashion' => route('catalog.fashion'),
            'books' => route('catalog.books'),
            'dashboard' => route('dashboard'),
            'login' => route('login'),
        ];

        return view('home', compact('fashionProducts', 'bookProducts', 'publicLayoutRoutes', 'isAuthenticated', 'currentYear'));
    }
}
