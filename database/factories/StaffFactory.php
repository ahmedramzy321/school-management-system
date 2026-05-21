<?php

namespace Database\Factories;

use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

class StaffFactory extends Factory
{
    protected $model = Staff::class;

    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'employee_code' => 'STF' . $this->faker->unique()->numerify('####'),
            'national_id' => $this->faker->unique()->numerify('##############'),
            'position' => $this->faker->jobTitle(),
            'department' => $this->faker->randomElement(['Admin','Finance','HR','IT','Operations']),
            'salary' => $this->faker->numberBetween(600, 4000),
            'hired_at' => $this->faker->date(),
        ];
    }
}
