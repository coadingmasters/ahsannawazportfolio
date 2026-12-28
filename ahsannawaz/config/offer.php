<?php

/*
|--------------------------------------------------------------------------
| Services and steps
|--------------------------------------------------------------------------
| One list for every page, so Home, Services, Projects and Process always
| show the same services and the same six steps.
|
| services: picture (public/images), title in two lines, text, points, and
| the choice the contact form starts with. The key is the address of the
| card: /services#custom-crm
*/

return [

    'services' => [
        'custom-crm' => ['services/team', ['Custom CRM', 'Systems'], 'Leads, pipelines and follow-up in one clean system.', ['Lead Management', 'Sales Pipeline', 'Follow-Up Reminders'], 'crm'],
        'multi-tenant-saas' => ['about/layers', ['Multi-Tenant', 'SaaS'], 'Secure SaaS products ready for many teams.', ['Workspaces', 'Roles and Permissions', 'Subscriptions'], 'saas'],
        'saas-mvp' => ['about/rocket', ['SaaS MVP', 'Development'], 'From idea to a launch-ready product.', ['Idea to Launch', 'Core Features First', 'Clean Architecture'], 'saas'],
        'rest-apis' => ['about/code', ['REST APIs', 'and Integrations'], 'Connect your tools with reliable APIs.', ['API Development', 'Third-Party Integrations', 'Webhooks'], 'api'],
        'admin-dashboards' => ['about/chart', ['Admin Panels', 'and Dashboards'], 'Clear control and insight at a glance.', ['Reports', 'User Management', 'Data Views'], 'admin'],
        'email-outreach' => ['contact/genv', ['Email Outreach', 'Systems'], 'Campaigns, replies and tracking in one place.', ['Campaigns', 'Reply Tracking', 'Email Verification'], 'crm'],
        'stripe-billing' => ['services/card', ['Stripe Billing', 'and Subscriptions'], 'Plans, checkout and billing without friction.', ['Plans and Pricing', 'Checkout', 'Invoices'], 'saas'],
        'paypal-and-paddle' => ['skills/tpay', ['PayPal and Paddle', 'Payments'], 'More ways to pay, handled in one system.', ['PayPal Checkout', 'Paddle Billing', 'Payment Webhooks'], 'saas'],
        'login-security' => ['services/lock', ['Login Security', 'and Access'], 'Protect accounts and control who sees what.', ['Two-Step Login', 'Role-Based Access', 'Secure Sessions'], 'fix'],
        'postal-smtp' => ['contact/genv', ['Postal SMTP', 'and Deliverability'], 'Send more emails that actually land.', ['SPF DKIM DMARC', 'Sending Servers', 'Inbox Placement'], 'fix'],
        'database-and-speed' => ['services/db', ['Database Design', 'and Speed'], 'Faster queries and data that scales.', ['MySQL and PostgreSQL', 'Redis and Queues', 'Query Optimization'], 'fix'],
        'server-deployment' => ['services/cloud', ['Server Setup', 'and Deployment'], 'Reliable hosting, secured and monitored.', ['Linux VPS', 'Cloudflare and SSL', 'Backups and Monitoring'], 'fix'],
    ],

    // Shown as wide cards below the services.
    'wide' => [
        'web-app-development' => ['contact/screen', ['Web App', 'Development'], 'Portals, booking and internal tools.', ['Client Portals', 'Booking Systems', 'Internal Tools'], 'saas'],
        'fix-and-rescue-laravel' => ['services/tools', ['Fix and Rescue', 'Laravel'], 'Repair, speed up and extend existing systems.', ['Bug Fixes', 'Performance', 'New Features'], 'fix'],
    ],

    // name, short text, picture on Home, picture on Services, icon on Projects
    'steps' => [
        ['Understand', 'Goals, users and workflow.', 'home/search', 'about/target', 'bulb'],
        ['Plan', 'Features, scope and milestones.', 'services/doc', 'services/doc', 'list'],
        ['Design', 'Clean screens and clear flows.', 'home/design', 'home/design', 'pencil'],
        ['Build', 'Laravel, in stages you can see.', 'home/code', 'about/code', 'code'],
        ['Test and Launch', 'Security, speed, then go live.', 'home/shield', 'about/rocket', 'rocket'],
        ['Support and Grow', 'Fixes and new features.', 'home/rocket', 'about/chart', 'grow'],
    ],

    // Which service and which project an article links to, by its topic.
    'reading' => [
        'crm' => ['custom-crm', 'harboify'],
        'saas' => ['multi-tenant-saas', 'harboify'],
        'email' => ['postal-smtp', 'pargoads'],
        'laravel' => ['admin-dashboards', 'harboify'],
        'api' => ['rest-apis', 'lootism'],
        'server' => ['server-deployment', 'purrquery'],
        'database' => ['database-and-speed', 'lootism'],
        'wordpress' => ['database-and-speed', 'lootism'],
        'javascript' => ['admin-dashboards', 'gharro'],
        'php' => ['rest-apis', 'lootism'],
        'career' => ['saas-mvp', 'harboify'],
    ],

];
