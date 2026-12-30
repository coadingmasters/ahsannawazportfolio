<?php

/*
|--------------------------------------------------------------------------
| Real screens
|--------------------------------------------------------------------------
| Pictures of systems that are really built: public/images/screens/{key}-1200.webp
| and {key}-600.webp (16:9). Each one: name of the project, what it shows, and the
| name in the address of the project (App\Models\Project::key_name).
*/

return [
    'h-dash' => ['Harboify', 'Dashboard', 'harboify'],
    'h-pipeline' => ['Harboify', 'Sales Pipeline', 'harboify'],
    'h-campaigns' => ['Harboify', 'Email Campaigns', 'harboify'],
    'h-results' => ['Harboify', 'Campaign Results', 'harboify'],
    'h-replies' => ['Harboify', 'Replies Inbox', 'harboify'],
    'h-stats' => ['Harboify', 'Reports', 'harboify'],
    'p-dash' => ['PargoAds', 'Dashboard', 'pargoads'],
    'p-audience' => ['PargoAds', 'Audience Overview', 'pargoads'],
    'p-campaigns' => ['PargoAds', 'All Campaigns', 'pargoads'],
    'p-statistics' => ['PargoAds', 'Campaign Statistics', 'pargoads'],
    'p-lists' => ['PargoAds', 'Contact Lists', 'pargoads'],
    'p-templates' => ['PargoAds', 'Template Library', 'pargoads'],
    'l-store' => ['Lootism', 'Store Page', 'lootism'],
    'g-home' => ['Gharro.com', 'Property Website', 'gharro'],
    'g-wanted' => ['Gharro.com', 'Wanted Requests with Map', 'gharro'],
    'g-post' => ['Gharro.com', 'Form for a Wanted Request', 'gharro'],
];
