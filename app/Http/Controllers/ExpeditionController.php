<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpeditionController extends Controller
{
    public function index()
    {
        $expeditions = DB::table('expeditions')
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get();

        return view('settings.expeditions.index', compact('expeditions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:expeditions,name',
            'is_active' => 'required|boolean',
        ], [
            'name.required' => 'Nama ekspedisi wajib diisi.',
            'name.unique' => 'Nama ekspedisi sudah terdaftar.',
        ]);

        DB::table('expeditions')->insert([
            'name' => trim($validated['name']),
            'is_active' => (bool) $validated['is_active'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('settings.expeditions.index')
            ->with('success', 'Ekspedisi berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:expeditions,name,' . $id,
            'is_active' => 'required|boolean',
        ], [
            'name.required' => 'Nama ekspedisi wajib diisi.',
            'name.unique' => 'Nama ekspedisi sudah terdaftar.',
        ]);

        $exists = DB::table('expeditions')
            ->where('id', $id)
            ->exists();

        abort_unless($exists, 404);

        DB::table('expeditions')
            ->where('id', $id)
            ->update([
                'name' => trim($validated['name']),
                'is_active' => (bool) $validated['is_active'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('settings.expeditions.index')
            ->with('success', 'Data ekspedisi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $deleted = DB::table('expeditions')
            ->where('id', $id)
            ->delete();

        abort_unless($deleted, 404);

        return redirect()
            ->route('settings.expeditions.index')
            ->with('success', 'Ekspedisi berhasil dihapus.');
    }
}
