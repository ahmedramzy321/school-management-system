<?php

namespace Database\Factories;

use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherFactory extends Factory
{
    protected $model = Teacher::class;

    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'employee_code' => 'TCH' . $this->faker->unique()->numerify('####'),
            'national_id' => $this->faker->unique()->numerify('##############'),
            'specialization' => $this->faker->randomElement(['Math','Physics','English','History']),
            'qualification' => $this->faker->randomElement(['BSc','MSc','PhD']),
            'salary' => $this->faker->numberBetween(800, 5000),
            'hired_at' => $this->faker->date(),
        ];
    }
}
