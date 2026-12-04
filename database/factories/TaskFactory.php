<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    private const TITLES = [
        'Review pull request', 'Book dentist appointment', 'Prepare weekly report',
        'Update portfolio website', 'Pay electricity bill', 'Plan team offsite',
        'Write blog post', 'Renew car insurance', 'Clean up inbox',
        'Practice React hooks', 'Call the plumber', 'Design landing page',
        'Fix login bug', 'Grocery shopping', 'Read 20 pages',
        'Backup project files', 'Schedule client meeting', 'Revise study notes',
    ];

    public function definition(): array
    {
        $status = fake()->randomElement(['todo', 'todo', 'in_progress', 'done']);

        return [
            'title'        => fake()->randomElement(self::TITLES),
            'description'  => fake()->boolean(65) ? fake()->sentence(10) : null,
            'priority'     => fake()->randomElement(['low', 'medium', 'high']),
            'status'       => $status,
            'due_date'     => fake()->boolean(75)
                ? now()->addDays(fake()->numberBetween(-8, 20))->toDateString()
                : null,
            'completed_at' => $status === 'done'
                ? now()->subDays(fake()->numberBetween(0, 9))->subMinutes(fake()->numberBetween(0, 600))
                : null,
        ];
    }
}