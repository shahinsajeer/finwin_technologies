<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExpenseType;

class ExpenseTypeSeeder extends Seeder
{
    public function run(): void
    {
        ExpenseType::insert([
            ['name' => 'Travel'],
            ['name' => 'Food'],
            ['name' => 'Accommodation'],
            ['name' => 'Other'],
        ]);
    }
}
