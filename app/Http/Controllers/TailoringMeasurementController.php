<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TailoringMeasurementController extends Controller
{
    private $types = [
        'baju' => 'Baju',
        'celana_rok' => 'Celana / Rok',
        'jilbab' => 'Jilbab',
        'custom' => 'Custom',
    ];

    public function index(Request $request)
    {
        $search = trim($request->get('q', ''));

        $measurements = DB::table('tailoring_measurements')
            ->join('customers', 'customers.id', '=', 'tailoring_measurements.customer_id')
            ->select('tailoring_measurements.*', 'customers.name as customer_name', 'customers.phone as customer_phone')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($filter) use ($search) {
                    $filter->where('customers.name', 'like', '%' . $search . '%')
                        ->orWhere('customers.phone', 'like', '%' . $search . '%')
                        ->orWhere('tailoring_measurements.measurement_type', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('measured_at', 'desc')
            ->orderBy('tailoring_measurements.id', 'desc')
            ->paginate(12)
            ->appends($request->only('q'));

        $summary = [
            'total' => DB::table('tailoring_measurements')->count(),
            'customers' => DB::table('tailoring_measurements')->distinct()->count('customer_id'),
            'latest' => DB::table('tailoring_measurements')->max('measured_at'),
        ];

        if ($request->expectsJson())
        {
            return response()->json([
                'summary' => [
                    'total' => $summary['total'],
                    'customers' => $summary['customers'],
                    'latest' => $summary['latest']
                        ? \\Carbon\\Carbon::parse($summary['latest'])->format('d/m/y')
                        : null,
                ],
                'total' => $measurements->total(),
                'measurements' => $measurements->getCollection()->map(function ($item) {
                    $labels = [
                        'baju' => 'Baju',
                        'celana_rok' => 'Celana / Rok',
                        'jilbab' => 'Jilbab',
                        'custom' => 'Custom',
                    ];

                    return [
                        'id' => $item->id,
                        'customer_name' => $item->customer_name,
                        'customer_phone' => $item->customer_phone,
                        'measured_at' => \\Carbon\\Carbon::parse($item->measured_at)->format('d M Y'),
                        'type_label' => $labels[$item->measurement_type] ?? 'Ukuran',
                        'size_label' => $item->size_label_custom ?: $item->size_label,
                    ];
                })->values(),
                'pagination' => (string) $measurements->appends(['q' => $search])->links(),
            ]);
        }

        return view('tailoring.measurements.index', compact('measurements', 'summary', 'search'));
    }

    public function create()
    {
        return $this->form(null);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::table('tailoring_measurements')->insert($this->record($data));

        return redirect()->route('tailoring.measurements.index')
            ->with('success', 'Data ukuran pelanggan berhasil disimpan.');
    }

    public function edit($id)
    {
        $measurement = DB::table('tailoring_measurements')->where('id', $id)->first();
        abort_if(!$measurement, 404);

        $measurement->measurements = json_decode($measurement->measurements, true) ?: [];

        return $this->form($measurement);
    }

    public function update(Request $request, $id)
    {
        abort_unless(DB::table('tailoring_measurements')->where('id', $id)->exists(), 404);

        $data = $this->validated($request);
        $record = $this->record($data);
        unset($record['created_at']);

        DB::table('tailoring_measurements')->where('id', $id)->update($record);

        return redirect()->route('tailoring.measurements.index')
            ->with('success', 'Data ukuran pelanggan berhasil diperbarui.');
    }

    private function form($measurement)
    {
        $customers = DB::table('customers')->orderBy('name')->get(['id', 'name', 'phone']);

        return view('tailoring.measurements.form', [
            'measurement' => $measurement,
            'customers' => $customers,
            'measurementTypes' => $this->types,
            'formAction' => $measurement
                ? route('tailoring.measurements.update', $measurement->id)
                : route('tailoring.measurements.store'),
            'formMethod' => $measurement ? 'PUT' : 'POST',
        ]);
    }

    private function validated(Request $request)
    {
        return $request->validate([
            'customer_id' => 'required|integer|exists:customers,id',
            'measurement_type' => 'required|in:baju,celana_rok,jilbab,custom',
            'size_label' => 'nullable|in:XS,S,M,L,XL,XXL,XXXL',
            'size_label_custom' => 'nullable|string|max:100',
            'measured_at' => 'required|date',
            'measurements' => 'nullable|array',
            'measurements.*' => 'nullable|numeric|min:0|max:9999',
            'custom_measurements' => 'nullable|string|max:4000',
            'notes' => 'nullable|string|max:2000',
        ]);
    }

    private function record(array $data)
    {
        return [
            'customer_id' => $data['customer_id'],
            'measurement_type' => $data['measurement_type'],
            'size_label' => $data['size_label'] ?? null,
            'size_label_custom' => $data['size_label_custom'] ?? null,
            'measured_at' => $data['measured_at'],
            'measurements' => json_encode($data['measurements'] ?? [], JSON_UNESCAPED_UNICODE),
            'custom_measurements' => $data['custom_measurements'] ?? null,
            'notes' => $data['notes'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
