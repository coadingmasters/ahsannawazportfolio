<?php

/*
|--------------------------------------------------------------------------
| Topics of the blog
|--------------------------------------------------------------------------
| 'words'  put an article under a topic when one of them is in its title.
| 'art'    the 3D pictures of the article when it has no cover of its own:
|          the big one, then the small one next to it.
| 'screen' the drawn example screen used when the article is the big one.
| 'card'   title and text on the dark "Topics I Write About" cards; topics
|          with articles come first, in the order of this list.
*/

return [

    'topics' => [
        'crm' => ['name' => 'CRM', 'icon' => 'people', 'words' => ['crm', 'pipeline', 'lead', 'spreadsheet'], 'art' => ['home/crm', 'about/chart'], 'screen' => 'crm',
            'card' => ['CRM Systems', 'Pipelines, automation, reporting and tools that help agencies sell and deliver better.']],
        'saas' => ['name' => 'SaaS', 'icon' => 'cubes', 'words' => ['saas', 'tenant', 'workspace', 'subscription'], 'art' => ['services/layers', 'services/lock'], 'screen' => 'saas',
            'card' => ['SaaS Architecture', 'Workspaces, billing, roles, scaling and building products people pay for.']],
        'email' => ['name' => 'Email Deliverability', 'icon' => 'mail', 'words' => ['email', 'smtp', 'spf', 'dkim', 'dmarc', 'deliverab'], 'art' => ['contact/env', 'about/shield'], 'screen' => 'email',
            'card' => ['Email Infrastructure', 'Deliverability, SMTP, sending setup and systems that land in the inbox.']],
        'laravel' => ['name' => 'Laravel', 'icon' => 'code', 'words' => ['laravel', 'eloquent', 'blade', 'artisan'], 'art' => ['skills/laravel', 'services/db'], 'screen' => 'backend',
            'card' => ['Laravel Performance', 'Queries, queues, caching and clean patterns for faster applications.']],
        'api' => ['name' => 'APIs', 'icon' => 'flow', 'words' => ['api', 'webhook', 'endpoint'], 'art' => ['services/code', 'contact/gear'], 'screen' => 'api',
            'card' => ['REST APIs', 'Clean endpoints, safe logins and answers your frontend can trust.']],
        'server' => ['name' => 'Servers', 'icon' => 'shieldcheck', 'words' => ['server', 'hosting', 'deploy', 'vps', 'queue', 'redis', 'linux'], 'art' => ['skills/srv', 'services/cloud'], 'screen' => 'security',
            'card' => ['Server Setup', 'Hosting, releases, caches and the small settings that break a launch.']],
        'database' => ['name' => 'Databases', 'icon' => 'db', 'words' => ['mysql', 'database', 'postgres', 'index', 'n+1', 'quer'], 'art' => ['home/mysql', 'contact/clock'], 'screen' => 'reports',
            'card' => ['Database Design', 'Indexes, queries and structures that stay fast while the data grows.']],
        'wordpress' => ['name' => 'WordPress', 'icon' => 'globe', 'words' => ['wordpress', 'woocommerce'], 'art' => ['skills/wordpress', 'services/bag'], 'screen' => 'checkout',
            'card' => ['WordPress and Shops', 'Faster stores and sites without another pile of plugins.']],
        'javascript' => ['name' => 'JavaScript', 'icon' => 'bolt', 'words' => ['javascript', 'react', 'vue'], 'art' => ['skills/js', 'about/code'], 'screen' => 'backend',
            'card' => ['Frontend Work', 'Interfaces that feel quick and stay easy to change.']],
        'php' => ['name' => 'PHP', 'icon' => 'code', 'words' => ['php'], 'art' => ['skills/php', 'contact/gear'], 'screen' => 'backend',
            'card' => ['Modern PHP', 'Language features and habits that keep old and new code healthy.']],
        'career' => ['name' => 'Career', 'icon' => 'target', 'words' => ['career', 'freelanc', 'client'], 'art' => ['about/target', 'about/rocket'], 'screen' => 'crm',
            'card' => ['Working With Clients', 'Scope, talks and the habits that keep a project calm.']],
    ],

];
