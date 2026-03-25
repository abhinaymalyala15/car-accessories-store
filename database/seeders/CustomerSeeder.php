<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::create([
            'name' => 'John Doe',
            'phone' => '+1 555-0100',
            'email' => 'john@example.com',
            'password' => 'password',
        ]);

        Customer::create([
            'name' => 'Jane Smith',
            'phone' => '+1 555-0101',
            'email' => 'jane@example.com',
            'password' => 'password',
        ]);
    }
}
