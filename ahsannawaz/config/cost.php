<?php

/*
|--------------------------------------------------------------------------
| The cost tool (/software-cost-calculator)
|--------------------------------------------------------------------------
| The parts a visitor can tick, with their price in US dollars and their working days.
| Prices saved in the admin settings (Cost Tool Prices) win over the ones here.
|
| "in" names the parts of the package: with exactly these ticked the tool shows the
| starting price and the weeks of the package, whatever the owner sets it to. The price
| of the base is what remains of the package price after these parts.
|
| "parts" is in the order of importance: with a small budget the first ones win.
*/

return [
    // The range ends this much above the sum, because details are open until we talked.
    'spread' => 1.25,

    'kinds' => [
        // key as in config/booking.php: name, icon, package, its price without a saved one, the smallest base price
        'website' => [
            'name' => 'Website', 'icon' => 'globe', 'package' => 'launch-website', 'price' => 900, 'least' => 300, 'weeks' => [2, 3], 'project' => 'crm',
            'title' => 'A business website', 'base' => ['Website with up to 5 pages', 'Design for phone and computer, contact form, WhatsApp, SEO basics, speed and security'],
            'in' => ['panel', 'blog'],
            'parts' => ['panel', 'blog', 'pages', 'booking', 'pay', 'language', 'move', 'login', 'shop', 'connect'],
        ],
        'crm' => [
            'name' => 'CRM', 'icon' => 'people', 'package' => 'business-system', 'price' => 4500, 'least' => 1000, 'weeks' => [3, 6], 'project' => 'crm',
            'title' => 'A custom CRM or business system', 'base' => ['CRM core', 'Contacts, companies, notes, search and a safe login, on your own domain'],
            'in' => ['pipeline', 'roles', 'reports', 'pay', 'mails'],
            'parts' => ['pipeline', 'roles', 'reminders', 'reports', 'mails', 'import', 'pay', 'invoices', 'campaigns', 'inbox', 'portal', 'booking', 'whatsapp', 'connect', 'api'],
        ],
        'saas' => [
            'name' => 'SaaS', 'icon' => 'cloud', 'package' => 'saas-and-crm-platform', 'price' => 9000, 'least' => 2000, 'weeks' => [6, 10], 'project' => 'saas',
            'title' => 'A SaaS product', 'base' => ['SaaS core', 'Sign-up, login, the first main feature of your product, a landing page and going live'],
            'in' => ['tenants', 'plans', 'super', 'roles', 'welcome'],
            'parts' => ['tenants', 'plans', 'super', 'roles', 'welcome', 'trial', 'reports', 'mails', 'import', 'campaigns', 'log', 'connect', 'api', 'domains'],
        ],
        'fix' => [
            'name' => 'Repair', 'icon' => 'tool', 'package' => 'fix-my-laravel', 'price' => 300, 'least' => 100, 'weeks' => [1, 1], 'project' => 'fix',
            'title' => 'Repair of a Laravel system', 'base' => ['Code check and first repairs', 'I read the code, tell you in plain words what shape it is in and fix the most urgent errors'],
            'in' => [],
            'parts' => ['speed', 'safe', 'upgrade', 'mailfix', 'payfix', 'backup', 'tests', 'server'],
        ],
    ],

    // key => name, what it does, price, days, a real screen that shows it (config/screens.php), most pieces
    'parts' => [
        'panel' => ['Admin panel', 'Change texts and pictures yourself, without a developer.', 150, 1],
        'blog' => ['Blog', 'Write articles that people find in Google.', 150, 1],
        'pages' => ['Extra page', 'Each page above the first five.', 60, 0.5, null, 30],
        'booking' => ['Online booking', 'Visitors choose a free time, both sides get an email.', 450, 3],
        'pay' => ['Payments', 'Stripe or PayPal, with a receipt by email.', 500, 3],
        'language' => ['Second language', 'Every page in one more language. You give the translation.', 250, 2],
        'move' => ['Move the old website', 'Texts and pictures come along, old links keep working.', 200, 2],
        'login' => ['Customer login', 'Customers see their own data, files and orders.', 500, 4],
        'shop' => ['Online shop', 'Products, cart, checkout and orders.', 1200, 8, 'l-store'],

        'pipeline' => ['Sales pipeline', 'Every deal on a board, from the first contact to paid.', 700, 4, 'h-pipeline'],
        'roles' => ['Team and roles', 'As many people as you want, and each one sees only their part.', 350, 2],
        'reminders' => ['Follow-up reminders', 'Nobody forgets to call back.', 400, 3],
        'reports' => ['Dashboard and reports', 'The numbers of the week on one screen.', 650, 4, 'h-stats'],
        'mails' => ['Email system', 'Your system sends its own emails, and they arrive.', 300, 2],
        'import' => ['Import of old data', 'From Excel, Google Sheets or your old tool.', 300, 2, 'p-lists'],
        'invoices' => ['Quotes and invoices', 'As a PDF, sent from the system, with a list of what is open.', 600, 4],
        'campaigns' => ['Email campaigns', 'Write to many contacts and see who opened and clicked.', 1100, 7, 'h-campaigns'],
        'inbox' => ['Replies inbox', 'Answers of all mailboxes in one place.', 900, 6, 'h-replies'],
        'portal' => ['Client portal', 'Your clients log in and see their project, files and invoices.', 900, 6],
        'whatsapp' => ['WhatsApp messages', 'Sent from the system over the official service of Meta.', 500, 4],
        'connect' => ['Connect another tool', 'For example QuickBooks, Google Calendar or Zapier.', 350, 3, null, 6],
        'api' => ['API for a mobile app', 'Your app and other systems work with the same data.', 900, 6],

        'tenants' => ['Own space for each customer', 'The data of one customer is never seen by another.', 1500, 7],
        'plans' => ['Plans and billing', 'Monthly and yearly plans with Stripe Billing.', 1000, 5],
        'super' => ['Super admin panel', 'You see all customers, plans and payments.', 900, 4, 'p-dash'],
        'welcome' => ['Guided start', 'New customers set up their account in a few steps.', 450, 3],
        'trial' => ['Free trial and coupons', 'Try first, pay later, and codes for a discount.', 350, 2],
        'log' => ['Activity log', 'Who changed what, and when.', 300, 2],
        'domains' => ['Own domain for each customer', 'Customers use your product under their own address.', 700, 4],

        'speed' => ['Make it fast', 'I find the slow pages and queries and repair them.', 400, 3],
        'safe' => ['Security check', 'The known holes get closed.', 350, 2],
        'upgrade' => ['Laravel upgrade', 'From an old version to a supported one.', 900, 6],
        'mailfix' => ['Emails that arrive', 'SPF, DKIM, DMARC and a sending server that works.', 300, 2],
        'payfix' => ['Payment repair', 'Failed payments and webhooks work again.', 350, 2],
        'backup' => ['Backups and alarm', 'A copy every day, and a message when the site is down.', 200, 1],
        'tests' => ['Tests for the main parts', 'So the next change does not break the old ones.', 500, 4],
        'server' => ['Move to a new server', 'With SSL, and without a long break.', 300, 2],
    ],
];
