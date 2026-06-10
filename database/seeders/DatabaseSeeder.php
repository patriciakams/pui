<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\AIReport;
use App\Models\Comment;
use App\Models\Notification;
use App\Models\OfficialInformation;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::factory()->create([
            'first_name' => 'Admin',
            'last_name' => 'Principal',
            'email' => 'admin@pui.local',
            'role' => Role::ADMIN->value,
            'department' => 'Direction',
        ]);

        $moderator = User::factory()->create([
            'first_name' => 'Modérateur',
            'last_name' => 'Campus',
            'email' => 'moderator@pui.local',
            'role' => Role::MODERATOR->value,
            'department' => 'Communication',
        ]);

        $teacher = User::factory()->create([
            'first_name' => 'Marie',
            'last_name' => 'Dupont',
            'email' => 'enseignant@pui.local',
            'role' => Role::TEACHER->value,
            'department' => 'Informatique',
        ]);

        $student = User::factory()->create([
            'first_name' => 'Luc',
            'last_name' => 'Martin',
            'email' => 'etudiant@pui.local',
            'role' => Role::STUDENT->value,
            'department' => 'Droit',
        ]);

        $adminStaff = User::factory()->create([
            'first_name' => 'Sophie',
            'last_name' => 'Bernard',
            'email' => 'administratif@pui.local',
            'role' => Role::ADMINISTRATIVE->value,
            'department' => 'Services',
        ]);

        Publication::factory()->count(20)->state(function () use ($moderator, $teacher, $student) {
            return ['author_id' => fake()->randomElement([$moderator->id, $teacher->id, $student->id])];
        })->create();

        Comment::factory()->count(40)->state(function () {
            return [
                'publication_id' => Publication::inRandomOrder()->first()->id,
                'user_id' => User::inRandomOrder()->first()->id,
            ];
        })->create();

        Notification::factory()->count(15)->state(function () {
            return [
                'user_id' => User::inRandomOrder()->first()->id,
            ];
        })->create();

        OfficialInformation::factory()->count(8)->state(function () use ($admin) {
            return ['validateur_id' => $admin->id];
        })->create();

        AIReport::factory()->count(20)->state(function () {
            return ['publication_id' => Publication::inRandomOrder()->first()->id];
        })->create();
    }
}
