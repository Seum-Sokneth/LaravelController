<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Contact;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NewSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            DB::table('contacts')->delete();
            DB::table('companies')->delete();

            $companies = Company::factory()->count(10)->create();

            foreach ($companies as $company) {
                Contact::factory()
                    ->count(5)
                    ->for($company)
                    ->create();
            }
        });
    }
}
