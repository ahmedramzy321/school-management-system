<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

class AcademicYearFactory extends Factory
{
    protected $model = AcademicYear::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->numerify('20##-20##'),
            'start_date' => now()->subMonths(6),
            'end_date' => now()->addMonths(6),
            'is_active' => false,
            'is_current' => false,
            'status' => 'draft',
        ];
    }
}
