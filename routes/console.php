<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Existing business schedulers
Schedule::command('app:expire-offers')->everyMinute();
Schedule::command('app:cleanup-chat-assistance')->daily();

// FCM & Push Notification Maintenance
Schedule::command('fcm:prune-devices')->daily();

// Live Session Reminders Scheduler
Schedule::command('live:send-scheduled-reminders')->everyMinute();

// Auto-publish scheduled blogs whose published_at time has arrived
Schedule::command('blogs:publish-scheduled')->everyMinute()->withoutOverlapping();

// Package Session Inactivity Watchdog
Schedule::command('packages:inactivity-watchdog')->everyMinute();

// Call Session Inactivity Watchdog (Terminates hanging/abandoned calls)
Schedule::command('calls:inactivity-watchdog')->everyMinute();

// Prune stale WebRTC ICE candidates (keeps table lean & fast)
Schedule::command('calls:prune-ice-candidates')->daily();

// Queue worker safety net (processes high-priority 'calls' queue before 'default')
Schedule::command('queue:work --queue=calls,default --stop-when-empty --tries=3 --timeout=60')
    ->everyMinute()
    ->withoutOverlapping();
