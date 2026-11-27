<?php

use App\Services\VisitReminderService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(fn () => app(VisitReminderService::class)->sendDueNotifications())
    ->name('notificaciones-visitas-tecnicas')
    ->everyMinute()
    ->timezone('America/Caracas');
