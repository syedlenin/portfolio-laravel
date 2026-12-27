<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BlogPost;
use App\Models\User;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();

        $posts = [
            [
                'title'        => 'Building a REST API with Laravel 12 — A Complete Guide',
                'excerpt'      => 'Learn how to build production-ready REST APIs using Laravel 12, including authentication, versioning, rate limiting, and best practices.',
                'content'      => '<h2>Introduction</h2><p>Laravel continues to be the gold standard for PHP web development. In this guide, we will build a fully featured REST API from scratch.</p><h2>Setting Up the Project</h2><p>Start by creating a new Laravel project with Composer and configuring your environment. Laravel\'s built-in API support makes this straightforward.</p><h2>Authentication with Sanctum</h2><p>Laravel Sanctum provides a lightweight API authentication system perfect for SPAs and mobile apps. We will implement token-based authentication for our API.</p><h2>Resource Controllers</h2><p>Using resource controllers, we can quickly scaffold CRUD operations. Laravel\'s convention-over-configuration approach keeps code clean and predictable.</p><h2>Conclusion</h2><p>Building APIs with Laravel is a joy. The framework\'s tools, combined with good architecture, make it easy to ship reliable, maintainable APIs.</p>',
                'category'     => 'Laravel',
                'tags'         => 'Laravel, PHP, REST API, Sanctum',
                'is_published' => true,
                'is_featured'  => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title'        => 'MySQL Performance Optimization: Tips I Use in Production',
                'excerpt'      => 'A deep dive into MySQL query optimization, indexing strategies, and configuration tweaks that can dramatically speed up your Laravel applications.',
                'content'      => '<h2>Why Query Optimization Matters</h2><p>Slow database queries are often the biggest bottleneck in web applications. Understanding how to write efficient queries and use indexes properly can make orders-of-magnitude differences in performance.</p><h2>The EXPLAIN Statement</h2><p>Always start with EXPLAIN. This shows MySQL\'s query execution plan and reveals missing indexes, full table scans, and other expensive operations.</p><h2>Indexing Strategies</h2><p>Composite indexes, covering indexes, and understanding cardinality are key to proper indexing. Not every column needs an index — the wrong indexes slow down writes.</p><h2>Laravel Query Builder Tips</h2><p>Use eager loading to avoid N+1 queries, leverage chunking for large datasets, and take advantage of query caching where appropriate.</p>',
                'category'     => 'Database',
                'tags'         => 'MySQL, Performance, Laravel, Indexing',
                'is_published' => true,
                'is_featured'  => false,
                'published_at' => now()->subDays(12),
            ],
            [
                'title'        => 'Vue 3 Composition API vs Options API: Which Should You Choose?',
                'excerpt'      => 'A practical comparison of Vue 3\'s Composition API and Options API with real-world examples to help you make the right architectural decision.',
                'content'      => '<h2>The Two APIs</h2><p>Vue 3 gives developers a choice: the familiar Options API or the new Composition API. Both are fully supported, but they have different strengths.</p><h2>Options API Strengths</h2><p>The Options API is great for simpler components and teams coming from Vue 2. Its structured approach (data, methods, computed, watch) makes components easy to read for beginners.</p><h2>Composition API Strengths</h2><p>The Composition API shines for complex logic reuse via composables, TypeScript integration, and tree-shaking. It is the recommended approach for new projects.</p><h2>My Recommendation</h2><p>For new projects, go with the Composition API. For existing Vue 2 codebases being migrated, the Options API reduces friction during transition.</p>',
                'category'     => 'Vue.js',
                'tags'         => 'Vue 3, JavaScript, Frontend, Composition API',
                'is_published' => true,
                'is_featured'  => false,
                'published_at' => now()->subDays(20),
            ],
        ];

        foreach ($posts as $data) {
            BlogPost::create(array_merge($data, ['user_id' => $admin?->id]));
        }

        $this->command->info('Blog posts seeded: ' . count($posts));
    }
}
