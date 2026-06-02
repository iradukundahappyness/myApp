<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepositController extends Controller
{
    public function create(): View
    {
        $accounts = Account::with('customer')->where('status', 'active')->get();

        return view('deposits.create', compact('accounts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'account_id' => ['required', 'exists:accounts,account_id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $account = Account::findOrFail($validated['account_id']);

        $account->increment('balance', $validated['amount']);

        Transaction::create([
            'account_id' => $account->account_id,
            'type' => 'deposit',
            'amount' => $validated['amount'],
            'description' => $validated['description'] ?? 'Deposit to account',
            'transaction_date' => now(),
        ]);

        return redirect()->route('deposits.create')
            ->with('success', 'Deposit of $'.number_format($validated['amount'], 2).' completed successfully.');
    }
}
