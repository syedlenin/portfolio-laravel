<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

/**
 * Skills taken from the CV, plus HTML/CSS and Blade (this site is hand-built
 * with both). Names only, no self-rated percentages. Safe to re-run.
 */
class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            'backend' => [
                ['PHP'],
                ['Laravel'],
                ['Python'],
                ['RESTful APIs', 'Design and API versioning'],
                ['JWT authentication'],
                ['Microservices'],
                ['Modular monolith'],
                ['Event-driven architecture'],
                ['RabbitMQ'],
                ['Laravel queues'],
                ['SOLID and design patterns'],
            ],
            'frontend' => [
                ['JavaScript'],
                ['HTML/CSS'],
                ['Blade'],
            ],
            'database' => [
                ['MySQL', 'Indexing, query optimization, transactions'],
                ['Redis', 'Caching and Pub/Sub'],
                ['Oracle', 'Production data investigation with raw SQL'],
            ],
            'devops' => [
                ['Docker'],
                ['CI/CD pipelines'],
                ['Nginx'],
                ['Linux server management'],
                ['Git workflow and code review'],
            ],
            'security' => [
                ['OWASP practices'],
                ['Input validation'],
                ['Secure session handling'],
                ['Basic penetration testing', 'In controlled lab environments'],
            ],
        ];

        $count = 0;

        foreach ($skills as $category => $items) {
            foreach ($items as $index => $item) {
                Skill::updateOrCreate(
                    ['name' => $item[0]],
                    [
                        'category'    => $category,
                        'description' => $item[1] ?? null,
                        'is_featured' => true,
                        'sort_order'  => $index + 1,
                    ]
                );
                $count++;
            }
        }

        $this->command->info($count . ' skills seeded.');
    }
}
