<?php

/*
|--------------------------------------------------------------------------
| Portfolio content
|--------------------------------------------------------------------------
| Content that has no database table (experience, education, hero copy).
| Everything here comes from the CV. If the `experiences` / `education`
| site settings (JSON) are filled in from the admin panel, those win and
| this file is only the fallback.
*/

return [

    // Show the blog in navigation/footer. The routes always exist.
    'show_blog' => false,

    'designation' => 'Full Stack Developer',

    'hero' => [
        'headline' => 'Full-stack developer, focused on Laravel backends.',
        'intro'    => 'I design APIs, queue workers, payment integrations and database schemas for production web applications, and build the interface on top when a project needs one.',
        'current'  => 'Lead developer on a live academic ERP at EBSSL. Before that, two years on an insurance and healthcare platform at DNS Software.',
    ],

    // Short facts shown beside the hero text.
    'facts' => [
        'stack'     => 'Laravel, PHP, MySQL, Redis, Docker',
        'education' => 'MSc Cyber Security, University of Dhaka',
    ],

    'experience' => [
        [
            'period'  => '2026 – Present',
            'title'   => 'Lead Developer, Academic ERP System',
            'company' => 'EBSSL',
            'note'    => 'Live production',
            'points'  => [
                'Maintain and extend a live academic ERP used by 10,000+ students across all faculties, working under the university exam controller.',
                'Found and fixed a CGPA bug affecting 300+ students with a single DDL change that restored every record.',
                'Implemented three-tier sorting for result notices (CGPA, then TPS, then roll number) across all five exam types so rankings are deterministic.',
                'Investigated Oracle production data with DBeaver and raw SQL: orphaned course codes, stale BLOB data and misassigned NCC courses.',
            ],
        ],
        [
            'period'  => 'Jan 2024 – Dec 2025',
            'title'   => 'Backend Developer, Insurance Platform',
            'company' => 'DNS Software LTD, Banani, Dhaka',
            'note'    => '',
            'points'  => [
                'Worked on backend microservices for a telecom-integrated insurance platform.',
                'Built healthcare workflow modules connecting 100+ hospitals, with automated eligibility verification and billing.',
                'Implemented JWT-based authentication and authorization.',
                'Integrated PCI-compliant payment gateways (AamarPay, SSLCommerz) on the backend.',
                'Cut API response time by roughly 40% with Redis caching, database indexing and query optimization.',
                'Moved background work to Laravel queues on Redis; containerized services with Docker and supported CI/CD deployments.',
            ],
        ],
        [
            'period'  => '',
            'title'   => 'Backend Developer, Live Sports Messaging System',
            'company' => '',
            'note'    => '',
            'points'  => [
                'Built a real-time, event-driven backend in Laravel, broadcasting with Redis Pub/Sub and Laravel Events.',
                'Wrote the REST APIs for live score updates and data synchronization.',
                'Designed role-based authentication and session handling, and tuned concurrency for low-latency message delivery.',
            ],
        ],
        [
            'period'  => 'Apr 2020 – Dec 2022',
            'title'   => 'Software Engineer, Backend-focused',
            'company' => 'Quantigo AI (Remote)',
            'note'    => '',
            'points'  => [
                'Built and maintained backend API endpoints for AI-driven applications.',
                'Designed database schemas and optimized queries for performance and scalability.',
                'Integrated third-party services and handled backend data processing workflows.',
            ],
        ],
    ],

    'education' => [
        ['period' => '2026', 'degree' => "Master's in Cyber Security", 'institution' => 'University of Dhaka', 'detail' => 'CGPA 3.31 / 4.00'],
        ['period' => '2023', 'degree' => 'B.Sc. in Computer Science and Engineering', 'institution' => 'BRAC University', 'detail' => 'CGPA 3.39 / 4.00'],
        ['period' => '2017', 'degree' => 'HSC', 'institution' => 'Dhaka Residential Model College', 'detail' => 'GPA 5.0'],
        ['period' => '2015', 'degree' => 'SSC', 'institution' => 'Dhaka Residential Model College', 'detail' => 'GPA 5.0'],
    ],

    'study' => [
        'Backend security testing in controlled lab environments: network vulnerability analysis and basic penetration testing.',
        'Advanced system design, scalable backend architectures and distributed systems.',
        'Data structures and algorithms, with a focus on performance-oriented backend work.',
    ],

    'process' => [
        ['title' => 'Requirements',  'text' => 'Work out what the system has to do, who uses it and what it has to integrate with before writing code.'],
        ['title' => 'Design',        'text' => 'Database schema, API contracts and the boundaries between modules or services.'],
        ['title' => 'Build',         'text' => 'Laravel and PHP, small reviewed changes, validation and authorization at the edges.'],
        ['title' => 'Test and tune', 'text' => 'Feature tests for the critical paths, then query and cache work where the numbers say it is needed.'],
        ['title' => 'Ship',          'text' => 'Containerized deployment behind Nginx, CI/CD where the project has it, and a handover that others can maintain.'],
    ],
];
