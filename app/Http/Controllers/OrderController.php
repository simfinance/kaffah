<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        return view('orders.index');
    }

    public function createBook()
    {
        $products = DB::table('products')
            ->where('catalog_type', 'book')
            ->where('is_published', 1)
            ->where('price', '>', 0)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('orders.books.create', compact('products'));
    }

    public function storeBook(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:30',
            'customer_address' => 'required|string|max:2000',
            'order_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|distinct',
            'items.*.qty' => 'required|integer|min:1|max:999',
        ], [
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp wajib diisi.',
            'customer_address.required' => 'Alamat pengiriman wajib diisi.',
            'items.required' => 'Keranjang masih kosong.',
            'items.min' => 'Tambahkan minimal satu buku ke keranjang.',
            'items.*.product_id.distinct' => 'Produk yang sama tidak boleh dikirim lebih dari satu baris.',
        ]);

        $productIds = collect($validated['items'])
            ->pluck('product_id')
            ->map(function ($id) {
                return (int) $id;
            })
            ->all();

        $products = DB::table('products')
            ->whereIn('id', $productIds)
            ->where('catalog_type', 'book')
            ->where('is_published', 1)
            ->where('price', '>', 0)
            ->get()
            ->keyBy('id');

        if ($products->count() !== count($productIds)) {
            throw ValidationException::withMessages([
                'items' => 'Ada produk yang sudah tidak tersedia. Muat ulang halaman katalog dan periksa keranjang.',
            ]);
        }

        $order = DB::transaction(function () use ($validated, $products) {
            $phone = trim($validated['customer_phone']);

            $customer = DB::table('customers')
                ->where('phone', $phone)
                ->first();

            if ($customer) {
                DB::table('customers')
                    ->where('id', $customer->id)
                    ->update([
                        'name' => $validated['customer_name'],
                        'address' => $validated['customer_address'],
                        'updated_at' => now(),
                    ]);

                $customerId = $customer->id;
            } else {
                $customerId = DB::table('customers')->insertGetId([
                    'name' => $validated['customer_name'],
                    'phone' => $phone,
                    'address' => $validated['customer_address'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $orderId = DB::table('orders')->insertGetId([
                'order_number' => 'KFB-' . date('Ymd') . '-' . Str::upper(Str::random(5)),
                'customer_id' => $customerId,
                'order_date' => $validated['order_date'],
                'total_amount' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $totalAmount = 0;

            foreach ($validated['items'] as $item) {
                $product = $products->get((int) $item['product_id']);
                $price = (float) $product->price;
                $qty = (int) $item['qty'];
                $subtotal = $price * $qty;

                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_code' => $product->product_code,
                    'price' => $price,
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $totalAmount += $subtotal;
            }

            DB::table('orders')
                ->where('id', $orderId)
                ->update([
                    'total_amount' => $totalAmount,
                    'updated_at' => now(),
                ]);

            return (object) [
                'id' => $orderId,
                'order_number' => DB::table('orders')
                    ->where('id', $orderId)
                    ->value('order_number'),
            ];
        });

        return redirect()
            ->route('orders.invoices.show', $order->id)
            ->with('success', 'Order buku ' . $order->order_number . ' berhasil dibuat.');
    }

    public function invoices()
    {
        $orders = DB::table('orders')
            ->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')
            ->select('orders.*', 'customers.name as customer_name', 'customers.phone as customer_phone')
            ->orderByDesc('orders.order_date')
            ->orderByDesc('orders.id')
            ->paginate(15);

        return view('orders.invoices.index', compact('orders'));
    }

    public function invoice($id)
    {
        $order = DB::table('orders')
            ->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')
            ->where('orders.id', $id)
            ->select('orders.*', 'customers.name as customer_name', 'customers.phone as customer_phone', 'customers.address as customer_address')
            ->first();

        abort_unless($order, 404);

        $items = DB::table('order_items')
            ->where('order_id', $id)
            ->orderBy('id')
            ->get();

        return view('orders.invoices.show', compact('order', 'items'));
    }
}
