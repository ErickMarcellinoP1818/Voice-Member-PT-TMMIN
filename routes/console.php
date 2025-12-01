<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Schedule periodic tasks
Schedule::command('inspire')->hourly();

// Voice data maintenance commands
Artisan::command('voice:cleanup-old-images', function () {
    $this->comment('Cleaning up old voice images...');
    // Add logic to clean up orphaned images
})->purpose('Clean up orphaned voice images')->hourly();

Artisan::command('voice:generate-monthly-report', function () {
    $this->comment('Generating monthly voice report...');
    // Add logic to generate monthly reports
})->purpose('Generate monthly voice submission reports')->monthly();

Artisan::command('voice:cache-dashboard-data', function () {
    $this->comment('Caching dashboard data...');
    // Add logic to cache frequently accessed dashboard data
})->purpose('Cache dashboard statistics for better performance')->daily();

Artisan::command('voice:send-progress-reminders', function () {
    $this->comment('Sending progress reminders...');
    // Add logic to send reminders for pending voice items
})->purpose('Send reminders for pending voice progress updates')->weekly();

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');