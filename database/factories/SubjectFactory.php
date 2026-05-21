<?php

namespace Database\Factories;

use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubjectFactory extends Factory
{
    protected $model = Subject::class;

    public function definition(): array
    {
        return [
            'academic_year_id' => \App\Models\AcademicYear::factory(),
            'code' => strtoupper($this->faker->bothify('??-###')),
            'name' => $this->faker->randomElement(['Math','Science','English','History','Physics','Chemistry']),
            'credits' => $this->faker->numberBetween(1, 5),
        ];
    }
}
