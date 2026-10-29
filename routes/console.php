<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Synchronisation automatique des boutiques Shopify toutes les 15 minutes
Schedule::command('shopify:sync')->everyFifteenMinutes()->runInBackground();

