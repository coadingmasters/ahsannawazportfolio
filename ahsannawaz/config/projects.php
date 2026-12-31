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

    // Hidden projects whose address leads to another one: old => new. Used only while the old one is not visible.
    'moved' => [
        'laravel-charity' => 'naeem-foundation',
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
                'intro' => 'A full CRM for small agencies that also checks email addresses before sending, and tests after sending if emails land in the inbox or in spam. These are normally separate tools.',
                'chips' => [
                    ['title' => 'Email Verification', 'text' => 'Before You Send'],
                    ['title' => 'Inbox Test', 'text' => 'After You Send'],
                    ['title' => 'Full CRM', 'text' => 'From Lead to Deal'],
                ],
                'client' => 'Our own product. The public launch is planned for January 2027.',
                'overview' => 'Harboify is our own product, so this time the problem was ours too. We wanted one CRM where a small agency can run its whole day: bring in leads, send campaigns, read the answers and follow each deal.

Then came the part that most CRMs leave to others. An agency usually pays for a CRM, for a second website that checks its address list, and for a third one that shows where its emails land. In Harboify these are steps inside the CRM. Every agency has its own closed workspace, so the data of two companies never mixes.',
                'points' => [
                    ['title' => 'Made for small agencies', 'text' => 'One place for leads, campaigns, answers and deals, without a big setup.'],
                    ['title' => 'Check before you send', 'text' => 'Bad addresses are found first, and campaigns skip them.'],
                    ['title' => 'Look after you send', 'text' => 'An inbox test shows if an email reached the inbox or the spam folder.'],
                ],
                'problem_title' => 'One Small Agency, Too Many Tools.',
                'problem_text' => 'A campaign can fail before anybody reads it. The list is old, so emails come back. The domain gets a bad reputation, so the next emails land in spam. And the CRM only says "sent". To see all of this, a small agency needs several websites, several bills and a lot of copying between them.',
                'problems' => [
                    ['title' => 'Old Addresses in the List', 'text' => 'Typos and dead domains make emails come back, and too many of them hurt your sender reputation.'],
                    ['title' => 'Sent, but Where Did It Land?', 'text' => 'Most tools count what goes out. They do not say if it was the inbox or the spam folder.'],
                    ['title' => 'Every Step on Another Website', 'text' => 'Check here, send there, answer in the mailbox and write the deal in a spreadsheet.'],
                ],
                'solution_title' => 'Check, Send, Test and Sell in One CRM.',
                'solution_text' => 'The list is checked where the leads already are, so nobody exports a file to a second website. The campaign skips the bad addresses. The inbox test and the domain checks show how the emails arrive. Every answer goes to the right lead, and from there into the pipeline.',
                'steps' => [
                    ['title' => 'Import Leads', 'text' => 'Bring a CSV file, match the columns and merge duplicates.'],
                    ['title' => 'Verify the List', 'text' => 'Typos, throwaway inboxes and dead domains are marked with the reason.'],
                    ['title' => 'Send the Campaign', 'text' => 'Follow-ups go out by themselves and stop when somebody answers.'],
                    ['title' => 'Test the Inbox', 'text' => 'See if emails land in the inbox or in spam, and what to repair.'],
                    ['title' => 'Win the Deal', 'text' => 'Answers are sorted and each deal moves through the pipeline.'],
                ],
                'parts_title' => 'What Is Inside.',
                'parts_text' => 'Each part works alone. Together they replace a stack of separate tools.',
                'parts' => [
                    ['title' => 'Email Verification', 'text' => 'Finds typos, throwaway inboxes and domains without mail; Campaigns skip bad addresses by themselves; The check of each single mailbox comes next'],
                    ['title' => 'Deliverability', 'text' => 'Checks SPF, DKIM and DMARC of your domain; New mailboxes start slowly; Sending stops by itself when too many emails come back'],
                    ['title' => 'Email Campaigns', 'text' => 'Several steps with your own waiting days; Practice mode that sends nothing'],
                    ['title' => 'Reply Inbox', 'text' => 'All answers in one place, sorted; Each answer is linked to its lead'],
                    ['title' => 'Sales Pipeline', 'text' => 'Drag deals from interested to sold; Reminders so nobody is forgotten'],
                    ['title' => 'Lead Import and Lists', 'text' => 'CSV import with column matching; Tags and lists that update themselves; A sample website for prospects who have none'],
                ],
                'gallery_text' => 'Real Harboify screens with sample data.',
                'for' => 'for my agency',
                'seo_title' => 'Harboify Case Study: CRM With Email Verification | Ahsan Nawaz',
                'seo_text' => 'How we built Harboify: a CRM for small agencies that checks email addresses before sending and tests if emails land in the inbox or in spam.',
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
            // Only what the real screens in public/images/screens show.
            'story' => [
                'intro' => 'A Laravel platform for email campaigns. Contacts, campaigns, sending servers and results sit in one dashboard, so the whole email work has one place.',
                'points' => [
                    ['title' => 'One menu for all email work', 'text' => 'Contacts, campaigns, servers, security and team in the same dashboard.'],
                    ['title' => 'Rates with their counts', 'text' => 'Next to each percentage stands how many people it is.'],
                    ['title' => 'More than one sending server', 'text' => 'Amazon SES, SendGrid and Mailgun can stand side by side.'],
                ],
                'parts_title' => 'What Is Inside.',
                'parts_text' => 'Six parts, one dashboard.',
                'parts' => [
                    ['title' => 'Audience and Contact Lists', 'text' => 'Lists, subscribers and segments; A chart of how the audience grows; Open and click rate for each list'],
                    ['title' => 'Email Campaigns', 'text' => 'Regular or plain text campaigns; Delivery on a set date and time; Paused campaigns can still be edited'],
                    ['title' => 'Campaign Statistics', 'text' => 'Delivered, failed, opened and clicked; Bounced, reported and unsubscribed; Results of today and of the whole campaign'],
                    ['title' => 'Sending Servers', 'text' => 'Amazon SES, SendGrid and Mailgun; Volume limits for campaigns'],
                    ['title' => 'Suppression List', 'text' => 'Addresses that must not get email; Separate from the normal lists'],
                    ['title' => 'Security Center', 'text' => 'Live events and alerts with filters; Failed logins are flagged'],
                ],
                'seo_title' => 'Email Campaign Platform Case Study: PargoAds | Ahsan Nawaz',
                'seo_text' => 'PargoAds is a Laravel platform for email campaigns: contact lists, sending servers, campaign statistics and a security center in one dashboard.',
            ],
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
            'description' => 'Property portal for Pakistan where owners post homes, plots and rooms, buyers search by city and map, and both talk directly.',
            'features' => ['Property Search', 'Wanted Requests', 'Map View', 'Rooms'],
            'tech_stack' => ['JavaScript', 'Google Maps', 'Bootstrap'],
            'live_url' => 'https://gharro.com',
            'is_featured' => false,
            'story' => [
                'headline' => 'A Property Portal for Pakistan',
                'intro' => 'A real estate owner in Islamabad wanted his own property portal, like Zameen.com but better. Owners post their property, buyers search by city, and both talk to each other directly.',
                'chips' => [
                    ['title' => 'Property Search', 'text' => 'City, Size and Price'],
                    ['title' => 'Wanted Requests', 'text' => 'Owners Answer'],
                    ['title' => 'Map View', 'text' => 'Results Next to the Map'],
                ],
                'client' => 'Chaudhry Muhammad Ahsan, CEO of Gharro.com, Islamabad',
                'overview' => 'Chaudhry Muhammad Ahsan works in real estate in Islamabad and is the CEO of Gharro.com. He came with a clear picture. Many people in Pakistan know Zameen.com when they look for a home. He wanted a portal like that, but his own and better: a place where people put their properties online themselves, and where others find real ones.

If you are in the United States, think of a site like Zillow, made for another country. The pages are the easy part. The work is in the search, in the many kinds of property, and in the trust between two people who have never met. We still work together on Gharro.com today.',
                'points' => [
                    ['title' => 'Owners and agents post themselves', 'text' => 'Homes, plots, shops and rooms, for sale or for rent.'],
                    ['title' => 'Buyers find by place', 'text' => 'City, area, size, price and bedrooms in one search.'],
                    ['title' => 'No middle step', 'text' => 'Call or WhatsApp opens right from the property.'],
                ],
                'problem_title' => 'He Wanted the Portal, Not One More Ad.',
                'problem_text' => 'If you only place ads on other portals, you depend on their rules and their visitors. The goal was a portal of his own, open for every owner, agent, buyer and tenant. Three things had to be solved for that.',
                'problems' => [
                    ['title' => 'Real Properties Only', 'text' => 'Wrong photos and bait prices drive people away. The site needs clear rules and a person who looks at each post.'],
                    ['title' => 'A Plot Is Not a Flat', 'text' => 'A plot has no bedrooms, a room has a number of guests, and land is measured in Marla and Kanal.'],
                    ['title' => 'Buyers Who Find Nothing', 'text' => 'Somebody who does not find the right home usually leaves. There had to be a reason to stay.'],
                ],
                'solution_title' => 'Post, Search and Talk in One Place.',
                'solution_text' => 'Owners fill in one form and the team looks at each post before it goes live. Buyers choose a city, set the filters and see the results next to a map. And a buyer who finds nothing can post a Wanted request: what, where and for how much. Then the owners come to the buyer.',
                'steps' => [
                    ['title' => 'Post a Property', 'text' => 'Kind, place, size, price, photos and contact, for sale or for rent.'],
                    ['title' => 'Review the Post', 'text' => 'The posting rules ask for real photos and real prices. Posts without them can be removed.'],
                    ['title' => 'Search by City', 'text' => 'Filters for purpose, category, price, size and bedrooms.'],
                    ['title' => 'Look at the Map', 'text' => 'Each result has its place on the map next to the list.'],
                    ['title' => 'Talk Directly', 'text' => 'WhatsApp opens with the name and the link of the property already written.'],
                ],
                'parts_title' => 'What Is Inside.',
                'parts_text' => 'The parts that make a property portal more than a list of ads.',
                'parts' => [
                    ['title' => 'Property Search', 'text' => 'Homes, plots and commercial; Separate filters for each kind'],
                    ['title' => 'Wanted Requests', 'text' => 'Buyers say what they look for; No account needed to post one'],
                    ['title' => 'Rooms for Rent', 'text' => 'Own search with dates, guests and budget'],
                    ['title' => 'Map Next to the List', 'text' => 'All results at a glance; List or grid view'],
                    ['title' => 'Direct Contact', 'text' => 'Call and WhatsApp on every card'],
                    ['title' => 'Guides and Posting Rules', 'text' => 'Articles for buyers and sellers; Clear rules for photos, prices and contact'],
                ],
                'gallery_text' => 'Real screens of Gharro.com.',
                'for' => 'for my real estate business',
                'seo_title' => 'Property Portal Case Study: Gharro.com | Ahsan Nawaz',
                'seo_text' => 'How I built Gharro.com, a property portal for a real estate owner in Islamabad: search by city, a map, rooms, and Wanted requests from buyers.',
            ],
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
