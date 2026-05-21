<?php

namespace Database\Factories;

use App\Models\Attendance;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    public function definition(): array
    {
        return [
            'student_id' => \App\Models\Student::factory(),
            'date' => $this->faker->dateTimeBetween('-30 days','now'),
            'status' => $this->faker->randomElement(['present','absent','late','excused']),
            'notes' => null,
        ];
    }
}
