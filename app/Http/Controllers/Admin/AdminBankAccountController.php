<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminBankAccountController extends Controller
{
    public function index(): View
    {
        $bankAccounts = BankAccount::query()->orderByDesc('is_active')->orderBy('bank_name')->get();

        return view('admin.bank-accounts.index', compact('bankAccounts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:150'],
            'account_number' => ['required', 'string', 'max:100'],
            'account_holder' => ['required', 'string', 'max:150'],
            'swift_code' => ['nullable', 'string', 'max:50'],
            'branch' => ['nullable', 'string', 'max:150'],
            'currency' => ['required', 'string', 'size:3'],
            'instructions' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $account = BankAccount::query()->create([
            ...$validated,
            'currency' => strtoupper($validated['currency']),
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLogger::log('admin.bank_account_created', "Admin added destination bank account {$account->bank_name} ({$account->account_number}).", $account);

        return back()->with('success', 'Rekening bank tujuan pembayaran berhasil ditambahkan.');
    }

    public function update(Request $request, BankAccount $bankAccount): RedirectResponse
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:150'],
            'account_number' => ['required', 'string', 'max:100'],
            'account_holder' => ['required', 'string', 'max:150'],
            'swift_code' => ['nullable', 'string', 'max:50'],
            'branch' => ['nullable', 'string', 'max:150'],
            'currency' => ['required', 'string', 'size:3'],
            'instructions' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $bankAccount->update([
            ...$validated,
            'currency' => strtoupper($validated['currency']),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Rekening bank berhasil diperbarui.');
    }

    public function destroy(BankAccount $bankAccount): RedirectResponse
    {
        if ($bankAccount->payments()->exists()) {
            $bankAccount->update(['is_active' => false]);

            return back()->with('success', 'Rekening telah dinonaktifkan karena sudah memiliki riwayat transaksi.');
        }

        $bankAccount->delete();

        return back()->with('success', 'Rekening bank berhasil dihapus.');
    }
}
