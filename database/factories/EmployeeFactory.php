<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        $firstName = $this->faker->firstName();
        $lastName = $this->faker->lastName();
        $email = $firstName . '.' . $lastName . '@company.com';

        return [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'phone' => $this->faker->phoneNumber(),
            'date_of_birth' => $this->faker->dateTimeBetween('-50 years', '-20 years'),
            'position' => $this->faker->randomElement(['Software Engineer', 'Product Manager', 'Designer', 'QA Engineer', 'DevOps Engineer']),
            'salary' => $this->faker->randomFloat(2, 40000, 150000),
            'department' => $this->faker->randomElement(['Engineering', 'Product', 'Design', 'QA', 'Operations']),
            'address' => $this->faker->address(),
        ];
    }
}