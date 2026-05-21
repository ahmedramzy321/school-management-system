<?php

namespace Database\Factories;

use App\Models\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

class SectionFactory extends Factory
{
    protected $model = Section::class;

    public function definition(): array
    {
        return [
            'classroom_id' => \App\Models\Classroom::factory(),
            'name' => $this->faker->randomElement(['A','B','C','D']),
            'capacity' => 30,
        ];
    }
}
