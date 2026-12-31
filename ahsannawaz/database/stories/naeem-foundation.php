<?php

/*
 * One story for the same system in two countries. Everything here was seen on naeemfoundation.co.uk
 * and naeemfoundation.ca on December 30, 2026, or told by the owner.
 */

return [
    'title' => 'Naeem Foundation',
    'slug' => 'naeem-foundation',
    'tagline' => 'Donation Platform for Two Countries',
    'platform' => 'Donation Platform',
    'focus' => 'Online Giving',
    'description' => 'Donation platform of a charity in the UK and in Canada: appeals, giving schedules, a Zakat calculator and payment, in two currencies.',
    'features' => ['Donation Steps', 'Giving Schedules', 'Zakat Calculator', 'Donor Accounts'],
    'live_url' => 'https://naeemfoundation.co.uk',
    'story' => [
        'headline' => 'One Donation System for Two Countries',
        'intro' => 'A charity in the UK and in Canada takes donations online in both countries. The same Laravel system runs both websites, each with its own currency, payment and pages.',
        'also_url' => 'https://naeemfoundation.ca',
        'also_name' => 'Canadian Website',
        'chips' => [
            ['title' => 'Donation Steps', 'text' => 'Pounds and Dollars'],
            ['title' => 'Giving Schedules', 'text' => 'Daily, Friday, Monthly'],
            ['title' => 'Zakat Calculator', 'text' => 'Result Into the Basket'],
        ],
        'client' => 'Naeem Foundation, a registered charity in the UK and in Canada',
        'overview' => "Naeem Foundation collects donations for food, clean water, education, healthcare and orphans. It is a registered charity in the United Kingdom and in Canada, and people in both countries give online.\n\nMany donation pages know two kinds of gift: once and monthly. Here many gifts follow the religious calendar: a small amount on each night of Ramadan, every Friday, or once a year as Zakat, a fixed share of 2.5 percent of a person’s wealth. The system had to know these habits, and every gift had to carry its cause.",
        'points' => [
            ['title' => 'Same project, two countries', 'text' => 'Pounds and a Gift Aid step in the UK, Canadian dollars in Canada.'],
            ['title' => 'Giving that fits the calendar', 'text' => 'Once, daily, every Friday, monthly or through Ramadan.'],
            ['title' => 'Donors stay in control', 'text' => 'In the UK they sign in with an email link and stop a regular gift themselves.'],
        ],
        'problem_title' => 'One Charity, Two Countries.',
        'problem_text' => 'A donor in London and a donor in Toronto support the same work, but their currency, their payment and their tax rules are different. With two separate systems, each improvement has to be built twice.',
        'problems' => [
            ['title' => 'Every Gift Has a Cause', 'text' => 'Zakat, food, water or orphans: the money has to arrive together with its purpose.'],
            ['title' => 'A Month That Moves', 'text' => 'Ramadan starts on another date each year, and donors want to give more on certain nights.'],
            ['title' => 'A Sum Nobody Knows by Heart', 'text' => 'Zakat depends on savings, gold, shares and debts. People need help to work it out.'],
        ],
        'solution_title' => 'One System, Two Websites.',
        'solution_text' => 'Both websites share the same parts: appeals, donation steps, basket, giving schedules and calculator. Each country keeps its own currency, contact details, payment and extra pages. The UK website adds a shop, donor accounts and Gift Aid.',
        'steps' => [
            ['title' => 'Choose a Cause', 'text' => 'From an appeal page, the menu or the short form on the home page.'],
            ['title' => 'Set the Amount', 'text' => 'A suggested amount or your own, in pounds or Canadian dollars.'],
            ['title' => 'Choose How Often', 'text' => 'Once, monthly, every Friday or each night of Ramadan.'],
            ['title' => 'Agree to Contact', 'text' => 'Email, phone and SMS are three separate boxes, and all of them are optional.'],
            ['title' => 'Payment', 'text' => 'By card, Direct Debit or PayPal, depending on the country and the kind of gift.'],
        ],
        'parts_title' => 'What Is Inside.',
        'parts_text' => 'What donors use on both websites, and what only the UK website has.',
        'parts' => [
            ['title' => 'Donation in Five Steps', 'text' => 'Fund, amount, contact, details, payment; One-off or monthly; A bar shows which step you are on'],
            ['title' => 'Giving Schedules', 'text' => '30 nights, last 10 nights or odd nights; An extra amount for the 27th night; Daily, Friday and monthly plans'],
            ['title' => 'Zakat Calculator', 'text' => 'Cash, gold, shares and business assets; Takes off debts and checks the minimum; The result goes into the basket'],
            ['title' => 'Appeal Pages', 'text' => 'Each appeal has its own donation box; News and a Ramadan timetable beside them'],
            ['title' => 'Donor Accounts in the UK', 'text' => 'Sign in by email link, no password; Donations and orders in one place; Stop a regular gift at any time'],
            ['title' => 'Charity Shop in the UK', 'text' => 'Products with filters and a basket; Search by category, price and stock'],
        ],
        'gallery_text' => 'Real screens of both websites. The amounts are examples.',
        'for' => 'for my nonprofit',
        'seo_title' => 'Charity Donation Website Case Study: UK and Canada | Ahsan Nawaz',
        'seo_text' => 'How one Laravel donation system runs two charity websites, in the UK and in Canada: giving schedules, a Zakat calculator, donor accounts and Gift Aid.',
    ],
];
