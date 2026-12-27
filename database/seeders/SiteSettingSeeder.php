<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SiteSetting;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Personal
            ['key' => 'site_name',            'value' => 'DevPortfolio',               'group' => 'personal'],
            ['key' => 'owner_name',           'value' => 'Syed Mahathir Md. Lenin',                  'group' => 'personal'],
            ['key' => 'designation',          'value' => 'Full Stack Developer','group' => 'personal'],
            ['key' => 'about_bio',            'value' => "Backend Engineer with 3+ years of experience designing, developing, and optimizing scalable server-side systems using Laravel and PHP. Strong expertise in RESTful API design, microservices architecture, database optimization, caching strategies, and event-driven systems.\n\nExperienced in building telecom-integrated insurance systems, healthcare platforms, and high-throughput backend services. Focused on clean architecture, performance tuning, security best practices, and production-grade infrastructure.\n\nRecently completed a Master's in Cyber Security, which strengthened my approach to secure system design and infrastructure resilience.", 'group' => 'personal'],
            ['key' => 'years_experience',     'value' => '3',                          'group' => 'personal'],
            ['key' => 'location',             'value' => 'Dhaka, Bangladesh',           'group' => 'personal'],

            // Contact
            ['key' => 'contact_email',        'value' => 'syedmahathir4554@gmail.com',    'group' => 'contact'],
            ['key' => 'contact_phone',        'value' => '01711313722',            'group' => 'contact'],
            
            // Social
            ['key' => 'github_url',           'value' => 'https://github.com/syedlenin',  'group' => 'social'],
            ['key' => 'linkedin_url',         'value' => 'https://linkedin.com/in/syed-mahathir-md-lenin-115340328', 'group' => 'social'],
            ['key' => 'facebook_url',         'value' => '',                            'group' => 'social'],
            ['key' => 'twitter_url',          'value' => '',                            'group' => 'social'],
            ['key' => 'instagram_url',        'value' => '',                            'group' => 'social'],

            // SEO
            ['key' => 'meta_title',           'value' => 'Syed Mahathir Md. Lenin — Full Stack Developer',  'group' => 'seo'],
            ['key' => 'meta_description',     'value' => 'Full-stack developer focused on Laravel and PHP backends: APIs, queues, payment integrations and database work for production web applications.',  'group' => 'seo'],
            ['key' => 'meta_keywords',        'value' => 'laravel developer, php developer, full stack, web development, bangladesh',  'group' => 'seo'],

            // Appearance
            ['key' => 'footer_text',          'value' => '', 'group' => 'appearance'],
            ['key' => 'copyright_text',       'value' => '© ' . date('Y') . ' Syed Mahathir Md. Lenin. All rights reserved.', 'group' => 'appearance'],
            ['key' => 'maintenance_mode',     'value' => '0',                           'group' => 'appearance'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value'], 'group' => $setting['group']]
            );
        }

        $this->command->info('Site settings seeded.');
    }
}
