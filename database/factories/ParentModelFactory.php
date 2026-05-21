<?php

namespace Database\Factories;

use App\Models\ParentModel;
use Illuminate\Database\Eloquent\Factories\Factory;

class ParentModelFactory extends Factory
{
    protected $model = ParentModel::class;

    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'national_id' => $this->faker->unique()->numerify('##############'),
            'occupation' => $this->faker->jobTitle(),
            'relation' => $this->faker->randomElement(['father','mother','guardian']),
        ];
    }
}
