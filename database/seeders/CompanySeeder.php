<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [];
        $timestamp = now();

        foreach (range(1, 10) as $index) {
            $companies[] = [
                'name' => "Company $index",
                'address' => "Address $index",
                'website' => "https://company$index.example.com",
                'email' => "info@company$index.example.com",
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        DB::table('companies')->upsert(
            $companies,
            ['email'],
            ['name', 'address', 'website', 'updated_at']
        );
    }
}