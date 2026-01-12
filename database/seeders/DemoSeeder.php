<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = Company::firstOrCreate(['name' => 'Acme Inc.']);

        Project::firstOrCreate([
            'company_id' => $company->id,
            'name' => 'ServiceHub Core',
        ]);
    }
}
