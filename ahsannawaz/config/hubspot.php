<?php

/*
|--------------------------------------------------------------------------
| HubSpot vs Custom CRM (/hubspot-vs-custom-crm)
|--------------------------------------------------------------------------
| The prices of HubSpot in US dollars, read on its own pages on the day in "checked".
| When HubSpot changes a price: change it here and set the new day. The page, the table
| and the script (public/js/hubspot.js) take every number from this file.
|
| The price of the own CRM is not here: it comes from the cost tool (config/cost.php and the admin settings).
*/

return [
    'checked' => '2026-12-29',

    'sources' => [
        'sales' => ['HubSpot: Sales Hub pricing', 'https://www.hubspot.com/pricing/sales'],
        'suite' => ['HubSpot: Customer Platform pricing', 'https://www.hubspot.com/pricing/suite'],
        'catalog' => ['HubSpot: Product and Services Catalog', 'https://legal.hubspot.com/hubspot-product-and-services-catalog'],
        'free' => ['HubSpot: CRM pricing and questions', 'https://www.hubspot.com/pricing/crm'],
    ],

    // seat: for each person and month. base: for the whole account and month, with "inside" people. once: the setup HubSpot asks for.
    'products' => [
        'sales' => [
            'name' => 'Sales only', 'full' => 'Sales Hub',
            'plans' => [
                'starter' => ['seat' => 20, 'base' => 0, 'inside' => 0, 'once' => 0, 'text' => 'Deals and simple workflows'],
                'pro' => ['seat' => 90, 'base' => 0, 'inside' => 0, 'once' => 1500, 'text' => 'Full workflows'],
                'top' => ['seat' => 150, 'base' => 0, 'inside' => 0, 'once' => 3500, 'text' => 'More workflows and teams'],
            ],
        ],
        'suite' => [
            'name' => 'Sales, marketing and service', 'full' => 'Customer Platform',
            'plans' => [
                'starter' => ['seat' => 20, 'base' => 0, 'inside' => 0, 'once' => 0, 'text' => 'The simple tools of every part'],
                'pro' => ['seat' => 45, 'base' => 1300, 'inside' => 6, 'once' => 0, 'text' => '6 people are included'],
                'top' => ['seat' => 75, 'base' => 4700, 'inside' => 8, 'once' => 0, 'text' => '8 people are included'],
            ],
        ],
    ],
    'plans' => ['starter' => 'Starter', 'pro' => 'Professional', 'top' => 'Enterprise'],

    // The own CRM: name, text, and the plan of the cost tool behind it.
    'own' => [
        'small' => ['Small', 'Contacts, pipeline and team roles', 'crm.pipeline.roles'],
        'usual' => ['Usual', 'Also reports, payments and emails', 'crm.pipeline.roles.reports.mails.pay'],
        'large' => ['Large', 'Also campaigns, replies inbox, client portal and import', 'crm.pipeline.roles.reminders.reports.mails.import.pay.campaigns.inbox.portal'],
    ],
    'server' => 30, // dollars a month for the server and emails
    'care' => 15,   // updates and small changes in a year, in % of the price
    'start' => ['product' => 'sales', 'plan' => 'pro', 'own' => 'usual', 'team' => 8, 'years' => 3],
    'most' => 100,  // people
];
