<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Console\Commands\SendStartExpirationCommand;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command(SendStartExpirationCommand::class)->everyFifteenSeconds()->timezone('Asia/Manila');
//dailyAt('12:00')->timezone('Asia/Manila');