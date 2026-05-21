<?php

namespace Database\Factories;

use App\Models\Exam;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExamFactory extends Factory
{
    protected $model = Exam::class;

    public function definition(): array
    {
        return [
            'subject_id' => \App\Models\Subject::factory(),
            'title' => $this->faker->sentence(3),
            'exam_date' => now()->addDays(rand(1,30)),
            'total_marks' => 100,
            'pass_marks' => 50,
            'type' => $this->faker->randomElement(['quiz','midterm','final','assignment']),
        ];
    }
}
