<?php

return [
    /*
    | The icons of images/skills/icons.svg: name, own colour (without one it is
    | gold on burgundy) and the big 3D picture for the logo strip, if there is one.
    */
    'icons' => [
        'laravel' => ['Laravel', null, 'skills/laravel'], 'php' => ['PHP', null, 'skills/php'], 'mysql' => ['MySQL', null, 'skills/mysql'],
        'postgresql' => ['PostgreSQL', '#31648c', 'skills/postgresql'], 'redis' => ['Redis', '#c01f2a', 'skills/redis'], 'clickhouse' => ['ClickHouse', null, 'skills/clickhouse'],
        'react' => ['React', '#149eca', 'home/react'], 'vue' => ['Vue', '#35a873', 'skills/vue'], 'js' => ['JavaScript', '#c99a10', 'skills/js'],
        'html' => ['HTML', null, null], 'css' => ['CSS', null, null], 'bootstrap' => ['Bootstrap', null, null], 'tailwind' => ['Tailwind', '#0e9fb8', 'home/tailwind'], 'wordpress' => ['WordPress', '#3b2a26', 'skills/wordpress'],
        'stripe' => ['Stripe', '#635bff', 'skills/stripe'], 'paypal' => ['PayPal', '#0b2f7d', 'skills/paypal'], 'paddle' => ['Paddle', '#4b9b28', 'skills/paddle'],
        'cloudflare' => ['Cloudflare', '#ee7d1b', 'skills/cloudflare'], 'linux' => ['Linux', '#17110f', 'skills/linux'], 'git' => ['Git', '#c8371f', 'skills/git'], 'mautic' => ['Mautic', null, null],
        'api' => ['API', null, 'services/code'], 'mail' => ['Email', null, 'contact/genv'], 'send' => ['Send', null, null], 'mailok' => ['Email check', null, null], 'queue' => ['Queue', null, null],
        'people' => ['People', null, null], 'layers' => ['Layers', null, null], 'rocket' => ['Rocket', null, null], 'dash' => ['Dashboard', null, null], 'badge' => ['Badge', null, null],
        'repeat' => ['Repeat', null, null], 'hook' => ['Webhook', null, null], 'invoice' => ['Invoice', null, null], 'card' => ['Card', null, null], 'plug' => ['Plug', null, null], 'link' => ['Link', null, null],
        'shield' => ['Shield', null, null], 'lock' => ['Lock', null, null], 'phone' => ['Phone', null, null], 'globe' => ['Globe', null, null], 'db' => ['Database', null, null],
        'search' => ['Search', null, null], 'deploy' => ['Deploy', null, null], 'tools' => ['Tools', null, null], 'gauge' => ['Speed', null, null],
    ],

    // The 3D picture of a category: file, name, and the small icon in the admin area.
    'pictures' => [
        'code' => ['about/code', 'Code', 'api'], 'db' => ['services/db', 'Database', 'people'], 'card' => ['services/card', 'Card', 'card'], 'server' => ['skills/srv', 'Server', 'mail'],
        'screen' => ['skills/mon', 'Screen', 'dash'], 'nodes' => ['skills/nodes', 'Connections', 'plug'], 'lock' => ['services/lock', 'Lock', 'lock'], 'rocket' => ['about/rocket', 'Rocket', 'rocket'],
    ],

    // Which choice the contact form starts with after a click on the card.
    'contacts' => ['crm' => 'CRM or custom system', 'saas' => 'SaaS product', 'api' => 'API or integration', 'fix' => 'Fix or improve something'],

    'levels' => ['beginner' => 'Beginner', 'intermediate' => 'Intermediate', 'advanced' => 'Advanced', 'expert' => 'Expert'],

    'strip_max' => 20,

    // What the page starts with: name, picture, contact choice, [icon => name] skills.
    'starters' => [
        ['Backend Development', 'code', 'crm', [['php', 'PHP'], ['laravel', 'Laravel'], ['api', 'REST APIs'], ['mysql', 'MySQL'], ['postgresql', 'PostgreSQL'], ['redis', 'Redis'], ['clickhouse', 'ClickHouse']]],
        ['CRM and SaaS', 'db', 'saas', [['people', 'Custom CRM'], ['layers', 'Multi-Tenant SaaS'], ['rocket', 'SaaS MVP'], ['dash', 'Dashboards'], ['badge', 'Roles and Permissions']]],
        ['Payments and Billing', 'card', 'saas', [['stripe', 'Stripe'], ['paypal', 'PayPal'], ['paddle', 'Paddle'], ['laravel', 'Laravel Cashier'], ['repeat', 'Subscriptions'], ['hook', 'Webhooks'], ['invoice', 'Invoices']]],
        ['Servers and Email', 'server', 'fix', [['linux', 'Linux VPS'], ['mail', 'Postal SMTP'], ['shield', 'SPF DKIM DMARC'], ['mautic', 'Mautic'], ['send', 'Acelle'], ['mailok', 'Email Verification'], ['queue', 'Queues']]],
        ['Frontend', 'screen', 'fix', [['react', 'React'], ['vue', 'Vue'], ['js', 'JavaScript'], ['html', 'HTML and CSS'], ['tailwind', 'Tailwind CSS'], ['bootstrap', 'Bootstrap'], ['wordpress', 'WordPress']]],
        ['APIs and Integrations', 'nodes', 'api', [['api', 'REST APIs'], ['plug', 'Third-Party APIs'], ['hook', 'Webhooks'], ['card', 'Payment Gateways'], ['link', 'CRM Integrations']]],
        ['Security and Access', 'lock', 'fix', [['lock', 'Login Security'], ['phone', 'Two-Step Login'], ['badge', 'Role-Based Access'], ['globe', 'DNS and SSL'], ['cloudflare', 'Cloudflare']]],
        ['Delivery and Quality', 'rocket', 'fix', [['db', 'Database Design'], ['search', 'Technical SEO'], ['git', 'Git'], ['deploy', 'Deployment'], ['tools', 'Maintenance'], ['gauge', 'Performance']]],
    ],
    'strip' => ['Laravel', 'PHP', 'MySQL', 'PostgreSQL', 'Redis', 'ClickHouse', 'React', 'Vue', 'JavaScript', 'WordPress', 'Stripe', 'PayPal', 'Paddle', 'Postal SMTP', 'Cloudflare', 'Linux VPS', 'Git', 'REST APIs'],

    // The ones with a star: they stand on the home page and the about page too.
    'stars' => ['Laravel', 'PHP', 'MySQL', 'REST APIs', 'React', 'JavaScript', 'Tailwind CSS', 'Stripe'],
];
