<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (User::where('email', 'demo@taskflow.test')->exists()) {
            return;
        }

        $user = User::factory()->create([
            'name'     => 'Demo User',
            'email'    => 'demo@taskflow.test',
            'password' => 'password',
        ]);

        $categories = $user->categories()->createMany([
            ['name' => 'Work',     'color' => '#3B6FD4'],
            ['name' => 'Personal', 'color' => '#1F9D74'],
            ['name' => 'Study',    'color' => '#8B5CF6'],
            ['name' => 'Health',   'color' => '#D64550'],
            ['name' => 'Finance',  'color' => '#E0803A'],
        ]);

        Task::factory()
            ->count(40)
            ->for($user)
            ->state(fn () => ['category_id' => $categories->random()->id])
            ->create();
    }
}