<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompaniesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = [
            ['company_name' => 'TNG'],
            ['company_name' => 'Cytech'],
        ];
        foreach ($companies as $row) {
            Company::create($row);
        }
    }
}
