<?php

/*
|--------------------------------------------------------------------------
| Projects
|--------------------------------------------------------------------------
| "types" are the kinds a project can have, with the button name, the icon
| (images/projects/icons.svg) and the drawn screen shown until a project has
| a cover image of its own.
|
| "starters" are shown while the projects table is empty. In the admin area
| they can be copied into the database and edited there.
*/

return [
    'types' => [
        'crm' => ['name' => 'CRM and SaaS', 'icon' => 'cubes', 'screen' => 'crm'],
        'email' => ['name' => 'Email Systems', 'icon' => 'mail', 'screen' => 'email'],
        'data' => ['name' => 'Data Platforms', 'icon' => 'db', 'screen' => 'data'],
        'content' => ['name' => 'Content Tools', 'icon' => 'doc', 'screen' => 'content'],
        'realestate' => ['name' => 'Real Estate', 'icon' => 'home', 'screen' => 'homes'],
        'web' => ['name' => 'Web Apps', 'icon' => 'globe', 'screen' => 'plain'],
        'api' => ['name' => 'APIs', 'icon' => 'code', 'screen' => 'plain'],
        'mobile' => ['name' => 'Mobile Apps', 'icon' => 'phone', 'screen' => 'plain'],
        'wordpress' => ['name' => 'WordPress', 'icon' => 'doc', 'screen' => 'plain'],
    ],

    // Logos of known products, used when no logo was uploaded.
    'logos' => [
        'harboify' => 'images/about/harboify.webp',
        'pargoads' => 'images/services/p.webp',
        'lootism' => 'images/skills/tl.webp',
        'gharro' => 'images/projects/gharro.webp',
        'purrquery' => 'images/about/purrquery.webp',
    ],

    'starters' => [
        [
            'title' => 'Harboify',
            'category' => 'crm',
            'tagline' => 'CRM and Email Outreach SaaS',
            'role' => 'Developer',
            'platform' => 'Multi-Tenant SaaS',
            'focus' => 'CRM and Email Outreach',
            'description' => 'Multi-tenant CRM and email outreach platform for agencies, with lead import, sequences, pipeline, reply handling and reporting.',
            'features' => ['Lead Import', 'Email Sequences', 'Sales Pipeline', 'Reply Handling'],
            'tech_stack' => ['Laravel', 'MySQL', 'Redis', 'REST APIs'],
            'live_url' => 'https://harboify.com',
            'is_featured' => true,
            'story' => [
                'headline' => 'CRM and Email Outreach SaaS for Agencies',
                'intro' => 'A multi-tenant platform where agencies import leads, run email sequences, manage their pipeline and handle replies in one clean system.',
                'chips' => [
                    ['title' => 'Lead Import', 'text' => 'CSV, Lists & Tags'],
                    ['title' => 'Email Sequences', 'text' => 'Multi-Step Follow-Ups'],
                    ['title' => 'Reply Handling', 'text' => 'One Inbox, Clear Status'],
                ],
                'overview' => 'Harboify was built for agencies that live on outreach. Instead of juggling separate tools for lists, sending, follow-ups and pipeline tracking, this platform brings the entire workflow into one workspace. Each agency gets its own isolated space with its own leads, campaigns, templates and pipeline, so teams can work side by side without data ever mixing. The goal was simple: make daily outreach feel organised, visible and calm, from the moment a lead is imported to the moment a reply becomes an opportunity.',
                'points' => [
                    ['title' => 'Built for agencies and small sales teams', 'text' => 'Designed around how small teams actually sell and follow up, not enterprise complexity.'],
                    ['title' => 'Users bring their own leads', 'text' => 'Import CSV files or build lists in-app, then clean, tag and organise them in seconds.'],
                    ['title' => 'One workspace for leads, campaigns, pipeline and replies', 'text' => 'Every step lives together, so nothing falls between tools or inboxes.'],
                ],
                'problem_title' => 'Leads Everywhere, System Nowhere.',
                'problem_text' => 'Agencies were keeping leads in spreadsheets, follow-ups in notebooks and replies across separate inboxes. Nothing was connected, so warm leads went cold, follow-ups were forgotten and no one could see the full picture of a deal. Every tool added another place to check, and every handoff between files and inboxes created more room for mistakes.',
                'problems' => [
                    ['title' => 'Leads in Spreadsheets', 'text' => 'Contact details scattered across files, hard to update, duplicate and keep organised.'],
                    ['title' => 'Follow-Up Forgotten', 'text' => 'No clear sequence or reminders, so warm leads go cold without anyone noticing.'],
                    ['title' => 'Replies Lost in Inboxes', 'text' => 'Responses buried in separate inboxes, with no single place to see and act on them.'],
                ],
                'solution_title' => 'One System From Lead to Reply.',
                'solution_text' => 'We built one connected system where a lead is imported once, cleaned and organized, added to a sequence, tracked when they reply, and moved through the pipeline until the deal closes. Every stage is visible, every action is tied to the contact, and the team always knows what happens next without switching tools.',
                'steps' => [
                    ['title' => 'Import Leads', 'text' => 'Bring contacts in from CSV or lists, clean and ready to use.'],
                    ['title' => 'Clean and Organize', 'text' => 'Deduplicate, tag and segment leads into clear lists.'],
                    ['title' => 'Send Sequences', 'text' => 'Automated emails with timing and personalisation.'],
                    ['title' => 'Track Replies', 'text' => 'See who responded and keep every conversation in context.'],
                    ['title' => 'Move the Pipeline', 'text' => 'Advance deals through stages from New to Qualified.'],
                ],
                'parts_title' => 'Built for Daily Agency Work.',
                'parts_text' => 'Everything an agency team needs to run outreach, every day, without extra tools.',
                'parts' => [
                    ['title' => 'Lead Import and Lists', 'text' => 'CSV import and deduplication; Tags, segments and saved lists'],
                    ['title' => 'Sales Pipeline', 'text' => 'Drag stages from New to Qualified; Deal cards with lead details at a glance'],
                    ['title' => 'Email Sequences', 'text' => 'Multi-step follow-up automation; Delays, personalisation and stop on reply'],
                    ['title' => 'Reply Handling', 'text' => 'Unified inbox for all replies; Status tracking and quick actions'],
                    ['title' => 'Email Verification', 'text' => 'Check addresses before sending; Reduces bounces and protects sender reputation'],
                    ['title' => 'Reports and Dashboard', 'text' => 'Pipeline and campaign overview; Clear activity at a glance, no clutter'],
                ],
                'gallery_text' => 'A look inside Harboify — built for clarity, speed and daily agency work.',
                'for' => 'for my agency',
            ],
        ],
        [
            'title' => 'PargoAds',
            'category' => 'email',
            'tagline' => 'CRM and Email Campaign Platform',
            'role' => 'Lead Developer',
            'platform' => 'Laravel Web App',
            'focus' => 'Email Campaigns',
            'description' => 'Laravel CRM and email campaign platform with Postal SMTP sending servers, SPF DKIM DMARC, queues and bounce handling.',
            'features' => ['Email Campaigns', 'Postal SMTP Servers', 'SPF DKIM DMARC', 'Bounce Handling'],
            'tech_stack' => ['Laravel', 'MySQL', 'REST APIs', 'Redis'],
            'live_url' => 'https://pargoads.com',
            'is_featured' => true,
        ],
        [
            'title' => 'Lootism',
            'category' => 'data',
            'tagline' => 'Deals and Coupons Platform',
            'role' => 'Developer',
            'platform' => 'Data Platform',
            'focus' => 'Deals and Coupons',
            'description' => 'Deals and coupons platform handling large product data, stores, categories and coupons.',
            'features' => ['Product Data', 'Stores', 'Categories', 'Coupons'],
            'tech_stack' => ['Laravel', 'MySQL', 'Data Pipelines'],
            'live_url' => null,
            'is_featured' => true,
        ],
        [
            'title' => 'Gharro.com',
            'category' => 'realestate',
            'tagline' => 'Real Estate Platform',
            'role' => 'Developer',
            'platform' => 'Property Portal',
            'focus' => 'Homes in Pakistan',
            'description' => 'Pakistan real-estate platform with property search, listings and filters.',
            'features' => ['Property Search', 'Listings', 'Filters'],
            'tech_stack' => [],
            'live_url' => 'https://gharro.com',
            'is_featured' => false,
        ],
        [
            'title' => 'PurrQuery',
            'category' => 'content',
            'tagline' => 'Cat Guides and Tools',
            'role' => 'Developer',
            'platform' => 'Custom PHP Website',
            'focus' => 'Guides, Tools and SEO',
            'description' => 'Custom PHP content and tools platform with the Cat Name Generator, data tools and technical SEO.',
            'features' => ['Cat Name Generator', 'Data Tools', 'Technical SEO'],
            'tech_stack' => ['PHP'],
            'live_url' => 'https://purrquery.com',
            'is_featured' => true,
        ],
    ],
];
