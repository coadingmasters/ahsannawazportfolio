<?php

/*
| The visitor counter of the admin area. A visit is counted by js/visit.js,
| which sends the page, where the visit came from and the time zone.
*/

return [
    // "Today" on the dashboard starts at midnight here.
    'timezone' => 'Asia/Karachi',

    // Someone counts as online for this many minutes after the last sign of life.
    'online_minutes' => 3,

    // Older visits are deleted.
    'keep_days' => 400,

    // The address a visit came from => its name.
    'sources' => [
        'google.' => 'Google', 'bing.' => 'Bing', 'duckduckgo.' => 'DuckDuckGo', 'yahoo.' => 'Yahoo',
        'linkedin.' => 'LinkedIn', 'lnkd.in' => 'LinkedIn', 'github.' => 'GitHub', 'upwork.' => 'Upwork', 'fiverr.' => 'Fiverr',
        'facebook.' => 'Facebook', 'fb.' => 'Facebook', 'instagram.' => 'Instagram', 't.co' => 'X', 'x.com' => 'X', 'twitter.' => 'X',
        'youtube.' => 'YouTube', 'whatsapp.' => 'WhatsApp', 'chatgpt.' => 'ChatGPT', 'openai.' => 'ChatGPT', 'perplexity.' => 'Perplexity', 'claude.ai' => 'Claude',
    ],

    // First part of the address => [kind, name on the dashboard].
    'pages' => [
        '' => ['home', 'Home'], 'about' => ['about', 'About'], 'services' => ['services', 'Services'], 'skills' => ['skills', 'Skills'],
        'process' => ['process', 'Process'], 'projects' => ['projects', 'Projects'], 'blog' => ['blog', 'Blog'], 'contact' => ['contact', 'Contact'],
        'faq' => ['faq', 'FAQ'], 'packages' => ['packages', 'Packages'], 'book-a-call' => ['book', 'Book a Call'],
    ],
];
