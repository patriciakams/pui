<?php

namespace Database\Factories;

use App\Models\OfficialInformation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OfficialInformation>
 */
class OfficialInformationFactory extends Factory
{
    protected $model = OfficialInformation::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'content' => fake()->paragraphs(3, true),
            'source' => fake()->company(),
            'validation_date' => now()->subDays(fake()->numberBetween(0, 90)),
            'validateur_id' => null,
        ];
    }
}
