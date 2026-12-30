<?php

/*
|--------------------------------------------------------------------------
| The live CRM demo (/crm-demo)
|--------------------------------------------------------------------------
| Everything here is invented: the people, the deals and the sums. The page says so.
| js/demo.js runs the demo in the browser of the visitor. Nothing is sent or saved.
*/

return [
    // Built like this for real: a plan of the cost tool (config/cost.php), so the price on the page is always the right one.
    'plan' => 'crm.pipeline.roles.reminders.reports.mails',

    // The same CRM for three kinds of business: other steps, other words. "what" has one line for each deal below.
    'kinds' => [
        'agency' => [
            'name' => 'Agency', 'company' => 'Your Agency', 'one' => 'deal', 'many' => 'deals',
            'steps' => ['New lead', 'First call', 'Offer sent', 'Deciding', 'Won'],
            'what' => ['Website relaunch', 'Monthly SEO', 'Online shop', 'Brand design', 'Ads for spring', 'Booking website', 'Email campaign', 'Landing page', 'App design', 'Yearly care plan', 'Product video', 'New logo'],
        ],
        'homes' => [
            'name' => 'Real estate', 'company' => 'Your Realty', 'one' => 'client', 'many' => 'clients',
            'steps' => ['New inquiry', 'Viewing booked', 'Offer made', 'Under contract', 'Closed'],
            'what' => ['3-bed house', 'Downtown condo', 'Family home, garden', 'Small office', 'Lake cabin', 'Townhouse', 'First apartment', 'Corner store', 'House with pool', 'Two-family home', 'Loft', 'Building lot'],
        ],
        'builder' => [
            'name' => 'Contractor', 'company' => 'Your Construction', 'one' => 'job', 'many' => 'jobs', 'done' => 'Jobs won',
            'steps' => ['New request', 'Site visit', 'Estimate sent', 'Deciding', 'Job won'],
            'what' => ['Kitchen remodel', 'New deck', 'Roof repair', 'Bathroom', 'Garage doors', 'Basement', 'Window change', 'Fence, 120 ft', 'Attic insulation', 'Driveway', 'Porch', 'Painting, 4 rooms'],
        ],
    ],

    // person, value in dollars, step, who works on it, where it came from, days since the last contact, days until the next one
    'deals' => [
        ['Laura Benson', 6400, 0, 'jake', 'Website', 0, 1],
        ['Marcus Hill', 2800, 0, 'priya', 'Referral', 1, 0],
        ['Dana Whitfield', 9200, 1, 'jake', 'Google', 2, 0],
        ['Owen Park', 3600, 1, 'priya', 'Website', 9, null],
        ['Nina Castillo', 5200, 1, 'jake', 'Referral', 3, 2],
        ['Greg Sutton', 7800, 2, 'priya', 'Google', 4, 0],
        ['Helen Brooks', 4300, 2, 'jake', 'Website', 11, null],
        ['Tariq Aziz', 11500, 3, 'priya', 'Referral', 1, 3],
        ['Megan Doyle', 6900, 3, 'jake', 'Google', 2, 1],
        ['Paul Reyes', 8400, 4, 'priya', 'Referral', 5, null],
        ['Sofia Lind', 3900, 4, 'jake', 'Website', 6, null],
        ['Ben Carter', 2200, 0, 'jake', 'Google', 8, null],
    ],

    'team' => ['jake' => 'Jake', 'priya' => 'Priya'],
    'roles' => [
        'owner' => ['Owner', 'Sees and changes everything'],
        'sales' => ['Sales person', 'You are Jake now: only his own work, no reports'],
        'books' => ['Bookkeeper', 'Sees what is won and the reports, changes nothing'],
    ],
    // What was won in the five months before this one, in dollars. Invented like the rest.
    'before' => [9800, 13400, 11200, 16900, 14300],

    'rules' => [
        'lead' => ['A new lead comes in', 'Prepare a welcome email and a reminder for tomorrow'],
        'offer' => ['An offer goes out', 'Remind me after 3 days'],
        'quiet' => ['Nobody wrote for 7 days', 'Put it on the list for today'],
        'won' => ['It is won', 'Prepare the invoice and tell the owner'],
    ],

    // Articles that explain the demo. The page shows the ones that are published.
    'read' => ['what-does-a-crm-look-like', 'crm-requirements-checklist', 'how-long-does-it-take-to-build-a-crm', 'crm-for-contractors'],

    'try' => ['won' => 'Move a card to the last step', 'role' => 'See it as a sales person', 'lead' => 'Add your own lead'],
];
