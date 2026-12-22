<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TailoringCustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->get('q', ''));

        $customers = DB::table('customers')
            ->select('customers.*')
            ->selectSub(function ($query) {
                $query->from('tailoring_orders')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('tailoring_orders.customer_id', 'customers.id');
            }, 'orders_count')
            ->selectSub(function ($query) {
                $query->from('tailoring_orders')
                    ->selectRaw('MAX(order_date)')
                    ->whereColumn('tailoring_orders.customer_id', 'customers.id');
            }, 'last_order_date')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($filter) use ($search) {
                    $filter->where('customers.name', 'like', '%' . $search . '%')
                        ->orWhere('customers.phone', 'like', '%' . $search . '%')
                        ->orWhere('customers.address', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('customers.name')
            ->paginate(12)
            ->appends($request->only('q'));

        $summary = [
            'total' => DB::table('customers')->count(),
            'with_phone' => DB::table('customers')
                ->whereNotNull('phone')
                ->where('phone', '<>', '')
                ->count(),
            'with_orders' => DB::table('customers')
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('tailoring_orders')
                        ->whereColumn('tailoring_orders.customer_id', 'customers.id');
                })
                ->count(),
        ];

        if ($request->expectsJson())
        {
            return response()->json([
                'summary' => $summary,
                'total' => $customers->total(),
                'customers' => $customers->getCollection()->map(function ($customer) {
                    return [
                        'id' => $customer->id,
                        'name' => $customer->name,
                        'phone' => $customer->phone,
                        'address' => $customer->address,
                        'orders_count' => (int) $customer->orders_count,
                        'last_order_date' => $customer->last_order_date
                            ? \\Carbon\\Carbon::parse($customer->last_order_date)->format('d/m/Y')
                            : null,
                    ];
                })->values(),
                'pagination' => (string) $customers->links(),
            ]);
        }

        return view('tailoring.customers.index', compact('customers', 'summary', 'search'));
    }

    public function create()
    {
        return view('tailoring.customers.form', [
            'customer' => null,
            'formAction' => route('tailoring.customers.store'),
            'formMethod' => 'POST',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
        ]);

        DB::table('customers')->insert([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('tailoring.customers.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $customer = DB::table('customers')->where('id', $id)->first();

        abort_if(!$customer, 404);

        return view('tailoring.customers.form', [
            'customer' => $customer,
            'formAction' => route('tailoring.customers.update', $customer->id),
            'formMethod' => 'PUT',
        ]);
    }

    public function update(Request $request, $id)
    {
        $customer = DB::table('customers')->where('id', $id)->first();

        abort_if(!$customer, 404);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
        ]);

        DB::table('customers')
            ->where('id', $id)
            ->update([
                'name' => $validated['name'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('tailoring.customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }
}
