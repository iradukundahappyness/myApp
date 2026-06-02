<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $query = Account::with('customer');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('account_number', 'like', "%{$search}%")
                    ->orWhere('account_type', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $accounts = $query->latest()->paginate(10);

        return view('accounts.index', compact('accounts'));
    }

    public function create(): View
    {
        $customers = Customer::all();

        return view('accounts.create', compact('customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cust_id' => ['required', 'exists:customers,cust_id'],
            'account_type' => ['required', 'string', 'in:savings,checking,current'],
            'balance' => ['required', 'numeric', 'min:0'],
        ]);

        $validated['account_number'] = 'ACC-'.strtoupper(uniqid());
        $validated['status'] = 'active';

        Account::create($validated);

        return redirect()->route('accounts.index')
            ->with('success', 'Account created successfully.');
    }

    public function show(Account $account): View
    {
        $account->load('customer', 'transactions');

        return view('accounts.show', compact('account'));
    }

    public function edit(Account $account): View
    {
        $customers = Customer::all();

        return view('accounts.edit', compact('account', 'customers'));
    }

    public function update(Request $request, Account $account): RedirectResponse
    {
        $validated = $request->validate([
            'cust_id' => ['required', 'exists:customers,cust_id'],
            'account_type' => ['required', 'string', 'in:savings,checking,current'],
            'status' => ['required', 'string', 'in:active,inactive,frozen'],
        ]);

        $account->update($validated);

        return redirect()->route('accounts.index')
            ->with('success', 'Account updated successfully.');
    }

    public function destroy(Account $account): RedirectResponse
    {
        $account->delete();

        return redirect()->route('accounts.index')
            ->with('success', 'Account deleted successfully.');
    }
}
