<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@bank.com',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Teller User',
            'username' => 'teller',
            'email' => 'teller@bank.com',
            'role' => 'teller',
        ]);

        $this->call([
            CustomerSeeder::class,
            AccountSeeder::class,
            TransactionSeeder::class,
        ]);
    }
}
