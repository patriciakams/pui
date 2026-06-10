<?php

namespace Database\Factories;

use App\Enums\NotificationType;
use App\Models\Notification;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Notification>
 */
class NotificationFactory extends Factory
{
    protected $model = Notification::class;

    public function definition(): array
    {
        return [
            'user_id' => null,
            'type' => fake()->randomElement(NotificationType::values()),
            'message' => fake()->sentence(),
            'payload' => ['source' => 'seed'],
            'is_read' => fake()->boolean(40),
        ];
    }
}
