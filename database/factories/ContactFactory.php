<?php

namespace Database\Factories;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContactFactory extends Factory
{
    protected $model = Contact::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'gender' => fake()->randomElement(['Female', 'Male']),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->safeEmail(),
            'company_id' => null,
        ];
    }
}