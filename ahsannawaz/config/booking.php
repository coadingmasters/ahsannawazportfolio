<?php

/*
| The free calls (/book-a-call). The hours, days off and the Google Meet link are
| set in the admin area under Meetings, these are only the values to start with.
*/

return [
    // key => [name, line icon, one line below it]
    'topics' => [
        'website' => ['A New Website', 'screen', 'Fast, clear and easy to find'],
        'crm' => ['A Custom CRM', 'people', 'Leads, clients and deals'],
        'saas' => ['A SaaS Product', 'rocket', 'From idea to first users'],
        'fix' => ['Fix My System', 'tool', 'Errors, speed, old Laravel'],
        'other' => ['Not Sure Yet', 'chat', 'Let’s find out together'],
    ],

    // Every hour here is the hour of this zone.
    'zone' => 'Asia/Karachi',

    'lengths' => [15, 20, 30, 45, 60],

    'defaults' => [
        'on' => true,
        // 1 is Monday, 7 is Sunday. No entry: closed.
        'days' => ['1' => ['17:00', '23:00'], '2' => ['17:00', '23:00'], '3' => ['17:00', '23:00'], '4' => ['17:00', '23:00'], '5' => ['17:00', '23:00'], '6' => ['17:00', '23:00'], '7' => ['17:00', '23:00']],
        'off' => [],
        'minutes' => 30,
        // Free minutes between two calls, hours before a call that can still be booked, days that can be seen.
        'gap' => 15,
        'notice' => 6,
        'ahead' => 30,
        'link' => '',
        'notify' => '',
    ],
];
