<?php

namespace Database\Factories;

use App\Enums\IaStatus;
use App\Enums\PublicationCategory;
use App\Models\Publication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Publication>
 */
class PublicationFactory extends Factory
{
    protected $model = Publication::class;

    public function definition(): array
    {
        return [
            'author_id' => null,
            'title' => fake()->sentence(6),
            'content' => fake()->paragraphs(4, true),
            'category' => fake()->randomElement(PublicationCategory::values()),
            'image' => null,
            'document_pdf' => null,
            'ai_status' => fake()->randomElement(IaStatus::values()),
            'status' => fake()->randomElement(['published', 'draft']),
            'published_at' => now()->subDays(fake()->numberBetween(0, 30)),
        ];
    }
}
