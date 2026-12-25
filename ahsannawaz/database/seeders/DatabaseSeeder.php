<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::firstOrCreate(
            ['email' => 'admin@ahsannawaz.dev'],
            [
                'name' => 'Ahsan Nawaz',
                'password' => Hash::make('Admin@123'),
            ]
        );

        // ── Projects ─────────────────────────────────────────────────
        $projects = [
            [
                'title' => 'SaaS CRM Platform',
                'description' => 'A full-scale multi-tenant CRM built with Laravel 11, featuring role-based access, Stripe billing, REST API, and real-time notifications.',
                'image' => null,
                'tech_stack' => ['Laravel', 'MySQL', 'Stripe API', 'React JS', 'Tailwind CSS'],
                'live_url' => '#',
                'github_url' => '#',
                'category' => 'web',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'WooCommerce Custom Plugin',
                'description' => 'Custom WordPress plugin extending WooCommerce with advanced product configurator, custom checkout flow, and PayPal integration.',
                'image' => null,
                'tech_stack' => ['WordPress', 'PHP', 'WooCommerce', 'jQuery', 'MySQL'],
                'live_url' => '#',
                'github_url' => '#',
                'category' => 'wordpress',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'React Admin Dashboard',
                'description' => 'A feature-rich admin dashboard with charts, CRUD tables, role management, dark/light modes, and REST API consumption.',
                'image' => null,
                'tech_stack' => ['React JS', 'Redux', 'Tailwind CSS', 'REST API', 'Chart.js'],
                'live_url' => '#',
                'github_url' => '#',
                'category' => 'web',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Laravel REST API',
                'description' => 'Scalable REST API with Sanctum auth, versioning, rate limiting, Postman docs, and third-party integrations (Stripe, Twilio, SendGrid).',
                'image' => null,
                'tech_stack' => ['Laravel', 'PHP', 'MySQL', 'Sanctum', 'Postman'],
                'live_url' => '#',
                'github_url' => '#',
                'category' => 'api',
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'title' => 'E-Commerce Store',
                'description' => 'Full-featured e-commerce platform with product management, cart, checkout, payment gateway, and order tracking built on Laravel.',
                'image' => null,
                'tech_stack' => ['Laravel', 'MySQL', 'Stripe', 'Bootstrap', 'jQuery'],
                'live_url' => '#',
                'github_url' => '#',
                'category' => 'web',
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'title' => 'WordPress Theme',
                'description' => 'Custom WordPress theme with Elementor compatibility, performance optimisation (99 PageSpeed), WPML multi-language, and WooCommerce support.',
                'image' => null,
                'tech_stack' => ['WordPress', 'PHP', 'CSS3', 'Elementor', 'ACF Pro'],
                'live_url' => '#',
                'github_url' => '#',
                'category' => 'wordpress',
                'is_featured' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($projects as $project) {
            Project::firstOrCreate(['title' => $project['title']], $project);
        }
    }
}
