<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BankAccountController extends Controller
{
    public function index()
    {
        $bankAccounts = DB::table('bank_accounts')
            ->orderByDesc('is_active')
            ->orderBy('bank_name')
            ->get();

        return view('settings.banks.index', compact('bankAccounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bank_name' => 'required|string|max:100',
            'account_holder' => 'required|string|max:150',
            'account_number' => 'required|string|max:50',
            'is_active' => 'required|boolean',
        ], [
            'bank_name.required' => 'Nama bank wajib diisi.',
            'account_holder.required' => 'Nama pemilik rekening wajib diisi.',
            'account_number.required' => 'Nomor rekening wajib diisi.',
        ]);

        DB::table('bank_accounts')->insert([
            'bank_name' => trim($validated['bank_name']),
            'account_holder' => trim($validated['account_holder']),
            'account_number' => trim($validated['account_number']),
            'is_active' => (bool) $validated['is_active'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('settings.bank.index')
            ->with('success', 'Rekening bank berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'bank_name' => 'required|string|max:100',
            'account_holder' => 'required|string|max:150',
            'account_number' => 'required|string|max:50',
            'is_active' => 'required|boolean',
        ], [
            'bank_name.required' => 'Nama bank wajib diisi.',
            'account_holder.required' => 'Nama pemilik rekening wajib diisi.',
            'account_number.required' => 'Nomor rekening wajib diisi.',
        ]);

        $exists = DB::table('bank_accounts')
            ->where('id', $id)
            ->exists();

        abort_unless($exists, 404);

        DB::table('bank_accounts')
            ->where('id', $id)
            ->update([
                'bank_name' => trim($validated['bank_name']),
                'account_holder' => trim($validated['account_holder']),
                'account_number' => trim($validated['account_number']),
                'is_active' => (bool) $validated['is_active'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('settings.bank.index')
            ->with('success', 'Data rekening bank berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $deleted = DB::table('bank_accounts')
            ->where('id', $id)
            ->delete();

        abort_unless($deleted, 404);

        return redirect()
            ->route('settings.bank.index')
            ->with('success', 'Rekening bank berhasil dihapus.');
    }
}
