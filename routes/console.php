<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('seo:generate', function () {
    $this->info('Generating physical sitemap.xml and robots.txt...');
    (new \App\Http\Controllers\SeoController)->generatePhysicalSitemap();
    $this->info('Sitemap and robots.txt generated successfully!');
})->purpose('Generate physical sitemap.xml and robots.txt in the public directory');

// Schedule automated daily Current Affairs RSS fetcher (Runs every 6 hours)
\Illuminate\Support\Facades\Schedule::command('fetch:current-affairs')->everySixHours();

