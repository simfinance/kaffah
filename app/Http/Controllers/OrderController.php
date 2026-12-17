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
        $expeditions = DB::table('expeditions')
            ->where('is_active', 1)
            ->orderBy('name')
            ->pluck('name');

        $products = DB::table('products')
            ->where('catalog_type', 'book')
            ->where('is_published', 1)
            ->where('price', '>', 0)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('orders.books.create', compact('products', 'expeditions'));
    }

    public function storeBook(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|integer|exists:customers,id',
            'customer_name' => 'required_without:customer_id|string|max:255',
            'customer_phone' => 'required_without:customer_id|string|max:30',
            'customer_address' => 'required_without:customer_id|string|max:2000',
            'order_date' => 'required|date',
            'expedition' => 'nullable|string|max:100|exists:expeditions,name',
            'shipping_cost' => 'nullable|numeric|min:0|max:999999999',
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
            if (!empty($validated['customer_id'])) {
                $customerId = (int) $validated['customer_id'];
            } else {
                $customerId = DB::table('customers')->insertGetId([
                    'name' => $validated['customer_name'],
                    'phone' => trim($validated['customer_phone']),
                    'address' => $validated['customer_address'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $orderId = DB::table('orders')->insertGetId([
                'order_number' => 'KFB-' . date('Ymd') . '-' . Str::upper(Str::random(5)),
                'customer_id' => $customerId,
                'order_date' => $validated['order_date'],
                'expedition' => $validated['expedition'] ?? null,
                'shipping_cost' => $validated['shipping_cost'] ?? 0,
                'total_amount' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $totalAmount = 0;

            foreach ($validated['items'] as $item) {
                $product = $products->get((int) $item['product_id']);
                $salePrice = (float) $product->price;
                $qty = (int) $item['qty'];
                $subtotal = $salePrice * $qty;

                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_code' => $product->product_code,
                    'price' => $salePrice,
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
            ->route('orders.invoices.show', ['type' => 'buku', 'id' => $order->id])
            ->with('success', 'Order buku ' . $order->order_number . ' berhasil dibuat.');
    }

    public function invoices()
    {
        $bookOrders = DB::table('orders')
            ->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')
            ->select('orders.id', 'orders.order_number', 'orders.order_date', 'orders.total_amount', 'orders.shipping_cost', 'customers.name as customer_name', 'customers.phone as customer_phone')
            ->orderByDesc('orders.order_date')
            ->orderByDesc('orders.id')
            ->paginate(10, ['*'], 'buku_page');

        $tailoringOrders = DB::table('tailoring_orders')
            ->join('customers', 'customers.id', '=', 'tailoring_orders.customer_id')
            ->leftJoin('tailoring_order_items', 'tailoring_order_items.tailoring_order_id', '=', 'tailoring_orders.id')
            ->select(
                'tailoring_orders.id',
                'tailoring_orders.order_code as order_number',
                'tailoring_orders.order_date',
                'tailoring_orders.shipping_cost',
                'customers.name as customer_name',
                'customers.phone as customer_phone',
                DB::raw('COALESCE(SUM(tailoring_order_items.total), 0) as total_amount')
            )
            ->groupBy(
                'tailoring_orders.id',
                'tailoring_orders.order_code',
                'tailoring_orders.order_date',
                'tailoring_orders.shipping_cost',
                'customers.name',
                'customers.phone'
            )
            ->orderByDesc('tailoring_orders.order_date')
            ->orderByDesc('tailoring_orders.id')
            ->paginate(10, ['*'], 'jahit_page');

        return view('orders.invoices.index', compact('bookOrders', 'tailoringOrders'));
    }

    public function invoice($type, $id)
    {
        if ($type === 'buku') {
            $order = DB::table('orders')
                ->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')
                ->where('orders.id', $id)
                ->select(
                    'orders.*',
                    'customers.name as customer_name',
                    'customers.phone as customer_phone',
                    'customers.address as customer_address'
                )
                ->first();

            abort_unless($order, 404);

            $items = DB::table('order_items')
                ->where('order_id', $id)
                ->orderBy('id')
                ->get();

            $order->invoice_type = 'buku';
            $order->discount_total = 0;
            $order->shipping_cost = (float) ($order->shipping_cost ?? 0);
            $order->expedition = $order->expedition ?? null;
            $order->grand_total = (float) $order->total_amount + $order->shipping_cost;
        } elseif ($type === 'jahit') {
            $order = DB::table('tailoring_orders')
                ->join('customers', 'customers.id', '=', 'tailoring_orders.customer_id')
                ->where('tailoring_orders.id', $id)
                ->select(
                    'tailoring_orders.*',
                    'tailoring_orders.order_code as order_number',
                    DB::raw('COALESCE(tailoring_orders.shipping_address, customers.address) as customer_address'),
                    'customers.name as customer_name',
                    'customers.phone as customer_phone'
                )
                ->first();

            abort_unless($order, 404);

            $items = DB::table('tailoring_order_items')
                ->where('tailoring_order_id', $id)
                ->orderBy('id')
                ->get();

            $order->invoice_type = 'jahit';
            $order->total_amount = (float) $items->sum(function ($item) {
                return (float) $item->price * (int) $item->qty;
            });
            $order->discount_total = (float) $items->sum('discount');
            $order->grand_total = (float) $items->sum('total') + (float) $order->shipping_cost;
        } else {
            abort(404);
        }

        $bankAccounts = DB::table('bank_accounts')
            ->where('is_active', 1)
            ->orderBy('bank_name')
            ->get();

        return view('orders.invoices.show', compact('order', 'items', 'bankAccounts'));
    }
}
