<?php

/*
| The emails of the blog. {first_name} becomes the name of the reader and
| [article] the card of the chosen article.
*/

return [
    // Emails per step. A step runs from the open admin page or after a visit to the website.
    'step' => 5,
    // Most hosts allow only a limited number of emails per hour.
    'per_hour' => 90,
    // Without an opened email for this many days somebody counts as quiet.
    'quiet_days' => 90,

    // Where the form stands => its name.
    'sources' => ['blog' => 'Blog page', 'article' => 'Article', 'website' => 'Other page', 'unknown' => 'Before counting'],

    // Off until the owner switches them on.
    'automations' => [
        'welcome' => ['Welcome Email', 'Sent once when someone joins the list', 'Instant', 'mailo'],
        'article' => ['New Article Alert', 'Sent to everyone 10 minutes after a new article is published', 'On publish', 'doco'],
        'back' => ['Re-engagement', 'Sent once to readers who opened nothing for 90 days', 'After 90 days', 'gift'],
    ],

    'texts' => [
        'welcome' => ['Welcome to my list', 'One practical email a week at most.', '<p>Hi {first_name},</p><p>Thank you for joining. I write about Laravel, CRM, SaaS and email systems, and I only send something when it is useful.</p><p>If you have a question, simply answer this email.</p><p>Ahsan Nawaz</p>'],
        'article' => ['New article', 'A new article is on the blog.', '<p>Hi {first_name},</p><p>I published a new article:</p><p>[article]</p><p>Ahsan Nawaz</p>'],
        'back' => ['Do you still want these emails?', 'No hard feelings if not.', '<p>Hi {first_name},</p><p>I have not seen you open my emails for a while. If you still find them useful, have a look at the latest article:</p><p>[article]</p><p>If not, the link below takes you off the list at once.</p><p>Ahsan Nawaz</p>'],
    ],
];
