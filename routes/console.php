<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Re-match Bookverse books to Novelite genres (books_cache changes when Bookverse caches new books).
Artisan::command('novelite:refresh-subjects', function () {
    \Illuminate\Support\Facades\DB::statement('REFRESH MATERIALIZED VIEW CONCURRENTLY novelite.book_related_subjects');
    $this->info('Genre links refreshed.');
})->purpose('Refresh novelite.book_related_subjects');

\Illuminate\Support\Facades\Schedule::command('novelite:refresh-subjects')->hourly();
