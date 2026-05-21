<?php

namespace Database\Factories;

use App\Models\Classroom;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClassroomFactory extends Factory
{
    protected $model = Classroom::class;

    public function definition(): array
    {
        return [
            'academic_year_id' => \App\Models\AcademicYear::factory(),
            'name' => 'Grade ' . $this->faker->numberBetween(1, 12),
            'grade_level' => (string) $this->faker->numberBetween(1, 12),
            'capacity' => 30,
        ];
    }
}
