<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = Account::all();

        $descriptions = [
            'deposit' => [
                'Salary deposit',
                'Cash deposit at branch',
                'Mobile money transfer',
                'Check deposit',
                'Interest payment',
                'International wire transfer',
                'Business revenue deposit',
                'Government payment',
                'Dividend payment',
                'Online transfer from external bank',
            ],
            'withdrawal' => [
                'ATM withdrawal',
                'Branch cash withdrawal',
                'Online payment',
                'Utility bill payment',
                'POS payment at supermarket',
                'School fees payment',
                'Rent payment',
                'Transfer to external bank',
                'Mobile money withdrawal',
                'Supplier payment',
            ],
        ];

        foreach ($accounts as $account) {
            // Create 3-6 deposits for each account
            $numDeposits = rand(3, 6);
            for ($i = 0; $i < $numDeposits; $i++) {
                $daysAgo = rand(1, 90);
                $amount = rand(50000, 500000) / 100 * 100;

                Transaction::create([
                    'account_id' => $account->account_id,
                    'type' => 'deposit',
                    'amount' => $amount,
                    'description' => $descriptions['deposit'][array_rand($descriptions['deposit'])],
                    'transaction_date' => now()->subDays($daysAgo)->addHours(rand(8, 17))->addMinutes(rand(0, 59)),
                ]);
            }

            // Create 2-4 withdrawals for each account
            $numWithdrawals = rand(2, 4);
            for ($i = 0; $i < $numWithdrawals; $i++) {
                $daysAgo = rand(1, 90);
                $amount = rand(10000, 300000) / 100 * 100;

                Transaction::create([
                    'account_id' => $account->account_id,
                    'type' => 'withdrawal',
                    'amount' => $amount,
                    'description' => $descriptions['withdrawal'][array_rand($descriptions['withdrawal'])],
                    'transaction_date' => now()->subDays($daysAgo)->addHours(rand(8, 17))->addMinutes(rand(0, 59)),
                ]);
            }
        }
    }
}
