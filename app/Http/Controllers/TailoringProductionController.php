<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TailoringProductionController extends Controller
{
    private $statuses = [
        'Menunggu Antrean',
        'Persiapan',
        'Pemotongan',
        'Penjahitan',
        'Finishing',
        'Siap Diambil',
        'Selesai',
        'Dibatalkan',
    ];

    public function index(Request $request)
    {
        $search = trim($request->get('q', ''));
        $status = $request->get('status', '');

        $orders = DB::table('tailoring_orders')
            ->join('customers', 'customers.id', '=', 'tailoring_orders.customer_id')
            ->select(
                'tailoring_orders.*',
                'customers.name as customer_name',
                'customers.phone as customer_phone'
            )
            ->selectSub(function ($query) {
                $query->from('tailoring_order_items')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('tailoring_order_items.tailoring_order_id', 'tailoring_orders.id');
            }, 'items_count')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($filter) use ($search) {
                    $filter->where('tailoring_orders.order_code', 'like', '%' . $search . '%')
                        ->orWhere('customers.name', 'like', '%' . $search . '%')
                        ->orWhere('customers.phone', 'like', '%' . $search . '%');
                });
            })
            ->when($status !== '', function ($query) use ($status) {
                $query->where('tailoring_orders.status', $status);
            })
            ->orderByRaw("CASE
                WHEN tailoring_orders.status IN ('Selesai', 'Dibatalkan') THEN 1
                ELSE 0
            END")
            ->orderByRaw('CASE WHEN tailoring_orders.due_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('tailoring_orders.due_date')
            ->orderByDesc('tailoring_orders.created_at')
            ->paginate(12)
            ->appends($request->only('q', 'status'));

        $summary = [
            'total' => DB::table('tailoring_orders')->count(),
            'active' => DB::table('tailoring_orders')
                ->whereNotIn('status', ['Selesai', 'Dibatalkan', 'delivered', 'cancelled'])
                ->count(),
            'ready' => DB::table('tailoring_orders')->where('status', 'Siap Diambil')->count(),
            'completed' => DB::table('tailoring_orders')->where('status', 'Selesai')->count(),
        ];

        if ($request->expectsJson())
        {
            return response()->json([
                'summary' => $summary,
                'orders' => $orders->getCollection()->map(function ($order) {
                    return [
                        'id' => $order->id,
                        'order_code' => $order->order_code,
                        'status' => $order->status,
                        'customer_name' => $order->customer_name,
                        'customer_phone' => $order->customer_phone,
                        'order_date' => \\Carbon\\Carbon::parse($order->order_date)->format('d M Y'),
                        'due_date' => $order->due_date ? \\Carbon\\Carbon::parse($order->due_date)->format('d M Y') : null,
                        'items_count' => (int) $order->items_count,
                    ];
                })->values(),
                'pagination' => (string) $orders->links(),
            ]);
        }

        return view('tailoring.production.index', [
            'orders' => $orders,
            'summary' => $summary,
            'statuses' => $this->statuses,
            'search' => $search,
            'selectedStatus' => $status,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', $this->statuses),
        ]);

        $exists = DB::table('tailoring_orders')->where('id', $id)->exists();

        abort_unless($exists, 404);

        DB::table('tailoring_orders')
            ->where('id', $id)
            ->update([
                'status' => $validated['status'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('tailoring.production.index', [
                'q' => $request->input('q'),
                'status' => $request->input('status_filter'),
            ])
            ->with('success', 'Status pengerjaan berhasil diperbarui.');
    }
}
