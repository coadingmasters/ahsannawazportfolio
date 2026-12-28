<?php

/*
|--------------------------------------------------------------------------
| Packages
|--------------------------------------------------------------------------
| Everything the Packages page offers. Prices are not written here: the owner
| fills them in under Admin, Settings, Package Prices. Without a price the
| page says that the price comes with the quote.
|
| project: the choice the contact form starts with.
*/

return [

    'packages' => [
        'launch-website' => [
            'name' => 'Launch Website', 'icon' => 'pages', 'project' => 'crm',
            'for' => 'For businesses that need a professional online presence.',
            'points' => ['Laravel Website (Up to 5 Pages)', 'Responsive and SEO-Friendly Design', 'Contact Form and WhatsApp Integration', 'Basic Admin Panel', 'Blog and CMS Setup', 'Speed and Security Setup', '1 Month Support'],
            'time' => '2–3 Weeks',
            // On the card of the Packages page: a real screen (config/screens.php) and only the main points.
            'shot' => 'g-home', 'short' => 'A fast, professional business website.',
            'best' => ['Up to 5 pages', 'SEO-friendly design', 'Admin panel and blog', '1 month support'],
        ],
        'business-system' => [
            'name' => 'Business System', 'icon' => 'bars', 'project' => 'crm', 'popular' => true,
            'for' => 'For growing businesses that need more than a website.',
            'points' => ['Everything in Launch Website', 'Custom Web App or CRM', 'User Roles and Login System', 'Admin Dashboard and Reports', 'Payments (Stripe and PayPal)', 'Email System Setup', 'API Ready Architecture', '3 Months Priority Support'],
            'time' => '3–6 Weeks',
            // On the card of the Packages page: a real screen (config/screens.php) and only the main points.
            'shot' => 'h-dash', 'short' => 'Website, CRM and payments in one system.',
            'best' => ['Custom CRM or web app', 'Dashboard and reports', 'Stripe and PayPal', '3 months support'],
        ],
        'saas-and-crm-platform' => [
            'name' => 'SaaS and CRM Platform', 'icon' => 'cloud', 'project' => 'saas',
            'for' => 'For multi-tenant products and complete business systems.',
            'points' => ['Everything in Business System', 'Multi-Tenant Architecture', 'Subscription and Billing Plans', 'Stripe Billing Integration', 'Super Admin Panel', 'Tenant Onboarding', 'Deployment and Handover', '3 Months Dedicated Support'],
            'time' => '6–10 Weeks',
            // On the card of the Packages page: a real screen (config/screens.php) and only the main points.
            'shot' => 'p-dash', 'short' => 'A full product for many customers.',
            'best' => ['Multi-tenant workspaces', 'Plans and Stripe Billing', 'Super admin panel', '3 months support'],
        ],
    ],

    'addons' => [
        'postal-smtp-setup' => ['name' => 'Postal SMTP Setup', 'icon' => 'mail', 'project' => 'fix', 'text' => 'Reliable email delivery for your Laravel app.'],
        'stripe-billing' => ['name' => 'Stripe Billing', 'icon' => 'bill', 'project' => 'saas', 'text' => 'Subscriptions, invoices and customer portal.'],
        'fix-my-laravel' => ['name' => 'Fix My Laravel', 'icon' => 'tool', 'project' => 'fix', 'text' => 'Bug fixing, performance and code cleanup.'],
        'admin-dashboard' => ['name' => 'Admin Dashboard', 'icon' => 'screen', 'project' => 'crm', 'text' => 'Modern, clean admin panel for your system.'],
    ],

    // Two more add-ons, offered on the pages of the packages.
    'extras' => [
        'extra-pages' => ['name' => 'Extra Pages', 'icon' => 'doc', 'project' => 'crm', 'text' => 'Additional pages beyond the included scope.'],
        'api-integration' => ['name' => 'API Integration', 'icon' => 'gear', 'project' => 'api', 'text' => 'Connect a third-party service to your system.'],
    ],

    // The switch above the packages: name, icon, the package or add-on it points to, and why.
    'needs' => [
        ['Website', 'globe', 'launch-website', 'You need a professional website that brings in leads.'],
        ['CRM', 'people', 'business-system', 'You want leads, clients and payments in one system.'],
        ['SaaS', 'cloud', 'saas-and-crm-platform', 'You are building a product that many customers log in to.'],
        ['Fix and Grow', 'tool', 'fix-my-laravel', 'You already have a system that needs repair or more speed.'],
    ],

    // The fourth card next to the packages: not a package but a service with its own page.
    'fix' => [
        'name' => 'Fix My Laravel', 'link' => 'fix-and-rescue-laravel', 'time' => 'Set After a Check',
        'shot' => 'l-store', 'short' => 'Repair and speed up the system you have.',
        'best' => ['Code check in plain words', 'Bugs and errors fixed', 'Faster pages', 'Laravel upgrade'],
    ],

    // name, icon, text, and the detail page it leads to (config/details.php)
    'services' => [
        ['Laravel Website', 'globe', 'Fast, secure, SEO-friendly business website.', 'launch-website'],
        ['Web App', 'grid', 'Custom portals, booking and business tools.', 'web-app-development'],
        ['SaaS MVP', 'cloud', 'Multi-tenant product from idea to launch.', 'saas-mvp'],
        ['CRM', 'people', 'Leads, clients, pipeline and follow-ups.', 'custom-crm'],
        ['Admin Dashboard', 'bars', 'Modern, clean panel for your system.', 'admin-dashboards'],
        ['REST API', 'code', 'Secure APIs for web and mobile apps.', 'rest-apis'],
        ['Email System', 'mail', 'Reliable transactional and SMTP setup.', 'postal-smtp'],
        ['Stripe and PayPal', 'bill', 'Payments, invoices and subscriptions.', 'stripe-billing'],
    ],

    // true is a tick, false a dash
    'compare' => [
        'Core Pages and Modules' => ['Up to 5', 'Custom', 'Custom'],
        'User Roles' => [false, true, true],
        'CRM and Pipeline' => [false, true, true],
        'Payments' => ['Add-on', true, true],
        'Multi-Tenant' => [false, false, true],
        'Reports and Automation' => [false, true, true],
        'Support' => ['1 Month', '3 Months', '3 Months'],
    ],

    'steps' => [
        ['Discuss', 'chat', 'Tell me your idea on a short call.'],
        ['Design', 'brush', 'You get the plan and the price.'],
        ['Build', 'code', 'You see progress every week.'],
        ['Launch', 'rocket', 'Tested, live and handed over.'],
        ['Grow', 'grow', 'Support and new features.'],
    ],

];
