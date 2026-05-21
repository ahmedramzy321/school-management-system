<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'student_code' => 'STU' . $this->faker->unique()->numerify('#####'),
            'national_id' => $this->faker->unique()->numerify('##############'),
            'date_of_birth' => $this->faker->date(),
            'gender' => $this->faker->randomElement(['male','female']),
            'address' => $this->faker->address(),
            'enrollment_date' => now()->subYears(rand(1,4)),
        ];
    }
}
