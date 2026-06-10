<?php

namespace Database\Factories;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition(): array
    {
        return [
            'publication_id' => null,
            'user_id' => null,
            'content' => fake()->paragraph(),
            'status' => fake()->randomElement(['published', 'pending']),
        ];
    }
}
