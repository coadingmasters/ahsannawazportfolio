<?php

use App\Support\Booking;
use App\Support\IndexNow;
use App\Support\Newsletter;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// For a cron job on the server, every 10 minutes: reminders before a call and the newsletter.
// Without it a visit to the website does the same, only less exactly.
Artisan::command('site:tick', function () {
    $sent = Booking::remind();
    Newsletter::work();
    IndexNow::work();
    $this->info("Reminders sent: {$sent}");
})->purpose('Send the emails that are due');

Artisan::command('site:announce', function () {
    $this->info('Bing and others were told about '.IndexNow::work().' new or changed pages');
})->purpose('Tell the search engines of indexnow.org what is new');
