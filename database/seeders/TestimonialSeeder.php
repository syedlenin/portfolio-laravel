<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'client_name' => 'Ahmed Hassan',
                'client_position' => 'CEO',
                'client_company' => 'TechVentures BD',
                'content' => 'Exceptional work! The e-commerce platform delivered was beyond our expectations. Clean code, on-time delivery, and outstanding support. Will definitely hire again for our next project.',
                'rating' => 5,
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'client_name' => 'Sarah Mitchell',
                'client_position' => 'Product Manager',
                'client_company' => 'StartupHub',
                'content' => 'The Laravel API boilerplate saved us weeks of development time. Excellent documentation and very responsive to our custom requirements. Highly professional.',
                'rating' => 5,
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 2,
            ],
            [
                'client_name' => 'Rahim Chowdhury',
                'client_position' => 'Director',
                'client_company' => 'Grand Palace Hotel',
                'content' => 'Our hotel management system is now running flawlessly. The developer understood our complex requirements perfectly and delivered a robust, user-friendly solution.',
                'rating' => 5,
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 3,
            ],
            [
                'client_name' => 'Jennifer Wong',
                'client_position' => 'CTO',
                'client_company' => 'Nexus Solutions',
                'content' => 'Outstanding technical skills and professionalism. The security audit revealed and resolved critical vulnerabilities we had missed. Worth every penny.',
                'rating' => 5,
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(['client_name' => $t['client_name']], $t);
        }

        $this->command->info(count($testimonials) . ' testimonials seeded.');
    }
}
