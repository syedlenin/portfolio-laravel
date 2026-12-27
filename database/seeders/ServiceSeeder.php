<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Starting content for the services page. Scope matches the CV; no prices
 * are seeded; add them per service in the admin panel if you want them shown.
 * Safe to re-run: rows are matched by title.
 */
class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title'       => 'Laravel application development',
                'icon'        => 'bi bi-server',
                'description' => 'Backend-heavy web applications in Laravel and PHP, from the data model through to the interface.',
                'features'    => "Custom business logic\nAuthentication and authorization\nQueues and scheduled jobs\nAdmin panels",
                'sort_order'  => 1,
            ],
            [
                'title'       => 'API design and integration',
                'icon'        => 'bi bi-diagram-3-fill',
                'description' => 'RESTful APIs with versioning and JWT authentication, and integrations with external services such as payment gateways.',
                'features'    => "REST design and versioning\nJWT authentication\nPayment gateways (AamarPay, SSLCommerz)\nThird-party integrations",
                'sort_order'  => 2,
            ],
            [
                'title'       => 'Database design and optimization',
                'icon'        => 'bi bi-database-fill-gear',
                'description' => 'Schema design for MySQL, plus tuning of slow queries and endpoints.',
                'features'    => "Schema design\nIndexing and query optimization\nTransactions\nRedis caching",
                'sort_order'  => 3,
            ],
            [
                'title'       => 'Microservices and event-driven systems',
                'icon'        => 'bi bi-diagram-2-fill',
                'description' => 'Splitting a system into services, or adding asynchronous processing to an existing one.',
                'features'    => "Service boundaries\nRedis Pub/Sub and Laravel Events\nRabbitMQ\nBackground jobs",
                'sort_order'  => 4,
            ],
            [
                'title'       => 'Deployment and DevOps',
                'icon'        => 'bi bi-gear-wide-connected',
                'description' => 'Containerized deployments and the pipeline around them.',
                'features'    => "Docker\nNginx\nCI/CD pipelines\nLinux server management",
                'sort_order'  => 5,
            ],
            [
                'title'       => 'Security review',
                'icon'        => 'bi bi-shield-fill-check',
                'description' => 'A review of an existing application against common web vulnerabilities, with concrete fixes.',
                'features'    => "OWASP practices\nInput validation\nSession handling\nBasic penetration testing",
                'sort_order'  => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['title' => $service['title']],
                $service + ['is_active' => true, 'is_published' => true]
            );
        }

        $this->command->info(count($services) . ' services seeded.');
    }
}
