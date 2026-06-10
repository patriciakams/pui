<?php

namespace Database\Factories;

use App\Models\AIReport;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AIReport>
 */
class AIReportFactory extends Factory
{
    protected $model = AIReport::class;

    public function definition(): array
    {
        return [
            'publication_id' => null,
            'score' => fake()->numberBetween(40, 95),
            'decision' => fake()->randomElement(['EN_ATTENTE', 'CONFIRMEE', 'NON_CONFIRMEE', 'FAUSSE_INFO', 'HORS_CAMPUS']),
            'justification' => fake()->sentence(),
        ];
    }
}
