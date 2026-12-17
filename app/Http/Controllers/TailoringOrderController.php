<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TailoringOrderController extends Controller
{
    public function create()
    {
        $expeditions = DB::table('expeditions')
            ->where('is_active', 1)
            ->orderBy('name')
            ->pluck('name');

        return view('tailoring.orders.create', compact('expeditions'));
    }

    public function customerSuggestions(Request $request)
    {
        $query = trim($request->get('q', ''));

        if (mb_strlen($query) < 2)
        {
            return response()->json([]);
        }

        $customers = DB::table('customers')
            ->where('name', 'like', '%' . $query . '%')
            ->orWhere('phone', 'like', '%' . $query . '%')
            ->orderBy('name')
            ->limit(8)
            ->get(['id', 'name', 'phone', 'address']);

        return response()->json($customers);
    }

    private function encodeMeasurements(array $item)
    {
        $values = array_filter($item['measurements'] ?? [], function ($value) {
            return $value !== null && $value !== '';
        });

        $measurementData = [
            'type' => $item['measurement_type'] ?? null,
            'size_label' => $item['size_label'] ?? null,
            'size_label_custom' => $item['size_label_custom'] ?? null,
            'values' => $values,
            'custom' => trim($item['custom_measurements'] ?? ''),
        ];

        if (
            empty($measurementData['type']) &&
            empty($measurementData['size_label']) &&
            empty($measurementData['size_label_custom']) &&
            empty($measurementData['values']) &&
            $measurementData['custom'] === ''
        ) {
            return null;
        }

        return json_encode($measurementData, JSON_UNESCAPED_UNICODE);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|integer|exists:customers,id',
            'customer_name' => 'required_without:customer_id|string|max:255',
            'customer_phone' => 'nullable|string|max:30',
            'customer_address' => 'nullable|string',
            'order_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:order_date',
            'shipping_address' => 'nullable|string',
            'expedition' => 'nullable|string|max:100|exists:expeditions,name',
            'shipping_cost' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product' => 'required|string|max:255',
            'items.*.material' => 'nullable|string|max:255',
            'items.*.description' => 'nullable|string',
            'items.*.measurement_type' => 'nullable|in:baju,celana_rok,jilbab,custom',
            'items.*.size_label' => 'nullable|in:XS,S,M,L,XL,XXL,XXXL',
            'items.*.size_label_custom' => 'nullable|string|max:100',
            'items.*.measurements' => 'nullable|array',
            'items.*.measurements.*' => 'nullable|numeric|min:0|max:9999',
            'items.*.custom_measurements' => 'nullable|string|max:2000',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.discount' => 'nullable|numeric|min:0',
        ], [
            'customer_name.required_without' => 'Pilih customer atau isi nama customer baru.',
            'items.required' => 'Tambahkan minimal satu detail pesanan.',
            'items.min' => 'Tambahkan minimal satu detail pesanan.',
            'items.*.product.required' => 'Nama produk/jahitan pada setiap item wajib diisi.',
        ]);

        foreach ($validated['items'] as $index => $item)
        {
            $subtotal = (float) $item['price'] * (int) $item['qty'];
            $discount = (float) ($item['discount'] ?? 0);

            if ($discount > $subtotal)
            {
                throw ValidationException::withMessages([
                    'items.' . $index . '.discount' => 'Diskon tidak boleh melebihi subtotal item.',
                ]);
            }
        }

        $order = DB::transaction(function () use ($validated) {
            if (!empty($validated['customer_id']))
            {
                $customer = DB::table('customers')
                    ->where('id', $validated['customer_id'])
                    ->first();
            }
            else
            {
                $customerId = DB::table('customers')->insertGetId([
                    'name' => $validated['customer_name'],
                    'phone' => $validated['customer_phone'] ?? null,
                    'address' => $validated['customer_address'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $customer = DB::table('customers')
                    ->where('id', $customerId)
                    ->first();
            }

            $orderId = DB::table('tailoring_orders')->insertGetId([
                'order_code' => 'KFJ-' . date('Ym') . '-' . Str::upper(Str::random(5)),
                'customer_id' => $customer->id,
                'order_date' => $validated['order_date'],
                'due_date' => $validated['due_date'] ?? null,
                'shipping_address' => $validated['shipping_address'] ?? $customer->address,
                'expedition' => $validated['expedition'] ?? null,
                'shipping_cost' => $validated['shipping_cost'] ?? 0,
                'status' => 'Menunggu Antrean',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($validated['items'] as $item)
            {
                $price = (float) $item['price'];
                $qty = (int) $item['qty'];
                $discount = (float) ($item['discount'] ?? 0);

                DB::table('tailoring_order_items')->insert([
                    'tailoring_order_id' => $orderId,
                    'product' => $item['product'],
                    'material' => $item['material'] ?? null,
                    'description' => $item['description'] ?? null,
                    'measurements' => $this->encodeMeasurements($item),
                    'price' => $price,
                    'qty' => $qty,
                    'discount' => $discount,
                    'total' => ($price * $qty) - $discount,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return (object) [
                'id' => $orderId,
                'order_code' => DB::table('tailoring_orders')
                    ->where('id', $orderId)
                    ->value('order_code'),
            ];
        });

        return redirect()
            ->route('tailoring.po.create')
            ->with('success', 'PO Jahit ' . $order->order_code . ' berhasil disimpan.');
    }
}
