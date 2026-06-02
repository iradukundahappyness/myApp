<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Customer;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::all();
        $accountTypes = ['savings', 'checking', 'current'];

        $accountData = [
            ['balance' => 1500000, 'type' => 'savings', 'status' => 'active'],
            ['balance' => 850000, 'type' => 'checking', 'status' => 'active'],
            ['balance' => 2500000, 'type' => 'current', 'status' => 'active'],
            ['balance' => 500000, 'type' => 'savings', 'status' => 'active'],
            ['balance' => 3200000, 'type' => 'current', 'status' => 'active'],
            ['balance' => 1200000, 'type' => 'savings', 'status' => 'active'],
            ['balance' => 950000, 'type' => 'checking', 'status' => 'active'],
            ['balance' => 4100000, 'type' => 'current', 'status' => 'active'],
            ['balance' => 780000, 'type' => 'savings', 'status' => 'active'],
            ['balance' => 1600000, 'type' => 'checking', 'status' => 'active'],
            ['balance' => 2200000, 'type' => 'current', 'status' => 'active'],
            ['balance' => 650000, 'type' => 'savings', 'status' => 'active'],
            ['balance' => 3800000, 'type' => 'current', 'status' => 'active'],
            ['balance' => 1100000, 'type' => 'savings', 'status' => 'active'],
            ['balance' => 5400000, 'type' => 'current', 'status' => 'active'],
            ['balance' => 890000, 'type' => 'checking', 'status' => 'active'],
            ['balance' => 1750000, 'type' => 'savings', 'status' => 'active'],
            ['balance' => 2950000, 'type' => 'current', 'status' => 'active'],
            ['balance' => 720000, 'type' => 'checking', 'status' => 'active'],
            ['balance' => 4500000, 'type' => 'current', 'status' => 'active'],
        ];

        foreach ($customers as $index => $customer) {
            $data = $accountData[$index % count($accountData)];

            Account::create([
                'cust_id' => $customer->cust_id,
                'account_number' => 'BANK-'.date('Y').'-'.str_pad($customer->cust_id, 6, '0', STR_PAD_LEFT),
                'account_type' => $data['type'],
                'balance' => $data['balance'],
                'status' => $data['status'],
            ]);

            // Some customers get a second account
            if ($index % 3 === 0) {
                Account::create([
                    'cust_id' => $customer->cust_id,
                    'account_number' => 'BANK-'.date('Y').'-'.str_pad($customer->cust_id + 100, 6, '0', STR_PAD_LEFT),
                    'account_type' => $accountTypes[($index + 1) % 3],
                    'balance' => round($data['balance'] * 0.4),
                    'status' => 'active',
                ]);
            }
        }
    }
}
