<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        if (CompanyProfile::count() === 0) {
            CompanyProfile::create(CompanyProfile::defaultAttributes());
        }
    }
}