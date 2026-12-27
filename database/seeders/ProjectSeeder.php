<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Projects taken from the CV. Only facts stated there are used here.
 * Safe to re-run: rows are matched by slug.
 */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title'             => 'Academic ERP System',
                'short_description' => 'Live academic ERP serving 10,000+ students across all faculties, maintained under the university exam controller.',
                'full_description'  => "Lead developer on a production academic ERP at EBSSL. The system serves 10,000+ students across all faculties and produces CGPA figures and result notices for five exam types. Changes are made under the direct supervision of the university exam controller.\n\nMy work is maintaining and extending it: fixing data defects, result-notice logic, and tracing inconsistencies in the live Oracle database.",
                'category'          => 'erp',
                'technologies'      => ['Oracle', 'SQL'],
                'features'          => [
                    'Result notices sorted by CGPA, then TPS, then roll number, across all five exam types',
                    'CGPA defect fixed for 300+ students with a single DDL change',
                    'Production data investigation: orphaned course codes, stale BLOB data and misassigned NCC courses',
                ],
                'challenges'        => 'A CGPA defect on the live system affected 300+ students, and result notice rankings had to be deterministic.',
                'solutions'         => 'Traced the defect in the production Oracle tables and corrected it with one DDL change that restored every affected record. Added a fixed three-level sort (CGPA, TPS, roll number) to result notices for all exam types.',
                'is_featured'       => true,
                'sort_order'        => 1,
            ],
            [
                'title'             => 'Enterprise Insurance Platform',
                'short_description' => 'Telecom-integrated insurance platform built as Laravel microservices, with JWT auth, payment gateways and Redis-backed queues.',
                'full_description'  => "Backend services for an insurance platform integrated with telecom operators, built with Laravel and MySQL in a microservices architecture to support high-volume transactions.\n\nI worked on the backend at DNS Software from January 2024 to December 2025: authentication, payment gateway integration, background processing and performance tuning.",
                'category'          => 'laravel',
                'technologies'      => ['Laravel', 'MySQL', 'Redis', 'Docker', 'JWT'],
                'features'          => [
                    'JWT-based authentication and authorization',
                    'PCI-compliant payment gateway integration (AamarPay, SSLCommerz)',
                    'Background job processing with Laravel queues on Redis',
                    'Containerized services with Docker and CI/CD deployment workflows',
                ],
                'solutions'         => 'Improved API response time by roughly 40% through Redis caching, database indexing and query optimization.',
                'live_demo_url'     => 'https://instasure.xyz',
                'is_featured'       => true,
                'sort_order'        => 3,
            ],
            [
                'title'             => 'Healthcare Network Platform',
                'short_description' => 'Hospital network backend with eligibility verification, discount logic and automated billing across 100+ hospitals.',
                'full_description'  => 'Backend for a healthcare network platform connecting 100+ hospitals. I implemented the validation, discount logic and automated billing workflows, plus the secure integrations with partner systems.',
                'category'          => 'laravel',
                'technologies'      => ['Laravel', 'MySQL'],
                'features'          => [
                    'Automated eligibility verification',
                    'Discount logic and automated billing workflows',
                    'Backend validation',
                    'Secure partner integrations',
                ],
                'live_demo_url'     => 'https://instasure.xyz/card-insurance',
                'is_featured'       => true,
                'sort_order'        => 5,
            ],
            [
                'title'             => 'Telemedicine Platform',
                'short_description' => 'EHR modules, appointment management and prescription workflows, with secure handling of patient data.',
                'full_description'  => 'Telemedicine features on the same insurance platform: electronic health record modules, appointment management and prescription workflows, with secure backend handling of data.',
                'category'          => 'laravel',
                'technologies'      => ['Laravel', 'MySQL'],
                'features'          => [
                    'Electronic health record (EHR) modules',
                    'Appointment management',
                    'Prescription workflows',
                ],
                'live_demo_url'     => 'https://instasure.xyz/tele_medicine_pkg_list',
                'is_featured'       => true,
                'sort_order'        => 6,
            ],
            [
                'title'             => 'Live Sports Messaging System',
                'short_description' => 'Real-time, event-driven backend that broadcasts live score updates with Redis Pub/Sub and Laravel Events.',
                'full_description'  => 'A real-time backend in Laravel. Score updates are published as events and broadcast over Redis Pub/Sub, while REST APIs handle updates and data synchronization. Authentication is role-based, with its own session handling.',
                'category'          => 'laravel',
                'technologies'      => ['Laravel', 'Redis Pub/Sub', 'REST'],
                'features'          => [
                    'Message broadcasting with Redis Pub/Sub and Laravel Events',
                    'Secure REST APIs for real-time score updates and data synchronization',
                    'Role-based authentication and session management',
                    'Concurrency handling tuned for low-latency delivery',
                ],
                'is_featured'       => true,
                'sort_order'        => 7,
            ],
            [
                'title'             => 'LOVE CITY: DHAKA',
                'short_description' => 'Multi-tenant location-based gamification and rewards SaaS built with Laravel 12, featuring an ACID-compliant points ledger, Leaflet.js geocoding, OWASP-hardened media security, and SSLCommerz billing.',
                'full_description'  => "A multi-tenant location-based gamification and rewards SaaS platform designed around isolated couple workspaces and many-to-many memberships (`couple_members` pivot). Built end-to-end with Laravel 12, MySQL/MariaDB, REST APIs, Leaflet.js, and SSLCommerz.\n\nEvery layer is engineered for production security and correctness: strict tenant isolation via Eloquent global scopes and authorization policies, ULID public route identifiers, server-side RBAC (Admin, Player, Platform Owner), RFC 6238 TOTP Two-Factor Authentication with recovery codes, and SHA-256 Bearer API tokens.\n\nThe virtual economy runs on an append-only `point_transactions` ledger using database transactions, `SELECT ... FOR UPDATE` row-level locking, and composite unique idempotency keys to eliminate double-awards, negative balances, and concurrent redemption race conditions.",
                'category'          => 'laravel',
                'technologies'      => ['Laravel 12', 'PHP 8.2', 'MySQL', 'REST API', 'Leaflet.js', 'SSLCommerz', 'Google Places API', 'Mapbox', 'GitHub Actions', 'PHPUnit', 'k6'],
                'features'          => [
                    'Multi-tenant isolation with Eloquent global scopes, policies, ULID routing, and RBAC (Admin, Player, Platform Owner)',
                    'ACID-compliant append-only points ledger (`point_transactions`) with `lockForUpdate()` and composite unique idempotency keys',
                    'Interactive Leaflet.js geospatial mission engine with Google Places (New), Mapbox v6, and Nominatim fallback + 30-day DB caching',
                    'OWASP-aligned hardening: TOTP 2FA with recovery codes, SHA-256 Bearer tokens, CSP headers, and rate-limited endpoints',
                    'Media security pipeline: magic-byte/payload scanning, 36MP decompression-bomb guards, EXIF/GPS stripping via GD, and expiring signed URLs',
                    'SSLCommerz server-to-server payment validation with replay protection and configurable monthly workspace/player quotas',
                    'Real-time SSE HUD streaming, queueable jobs, structured JSON logging, `/healthz` readiness probes, Sentry, and GitHub Actions CI (Pint)',
                    '34 automated PHPUnit feature tests (319 assertions) covering IDOR/BOLA, XSS, SQLi, concurrency races, and payment fraud',
                ],
                'challenges'        => 'Preventing concurrent double-spending/race conditions in the virtual economy, guaranteeing strict tenant isolation against IDOR/BOLA attacks, and securing user-uploaded location photos without leaking GPS/EXIF metadata or allowing polyglot/script payloads.',
                'solutions'         => 'Replaced mutable balance columns with an append-only `point_transactions` ledger inside `DB::transaction` with `lockForUpdate()` and unique idempotency keys. Enforced `BelongsToCouple` global scopes with ULID routing and policies. Moved uploads to private storage with GD re-encoding (stripping EXIF/GPS), magic-byte scanning, and expiring signed URLs.',
                'is_featured'       => true,
                'sort_order'        => 2,
            ],
        ];

        foreach ($projects as $data) {
            $data['slug'] = Str::slug($data['title']);
            $data += ['is_published' => true, 'view_count' => 0];
            Project::updateOrCreate(['slug' => $data['slug']], $data);
        }

        $this->command->info(count($projects) . ' projects seeded.');
    }
}
