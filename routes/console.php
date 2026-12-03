<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Fuel Surcharge: ogni mattina prende dal MASE i prezzi del gasolio e calcola i mesi nuovi.
// Il Ministero pubblica la media di un mese nel corso del mese dopo: lanciarlo ogni giorno non cambia nulla
// finché non arriva un dato nuovo. In produzione serve il cron dello scheduler (schedule:run ogni minuto).
Schedule::command('fuel-surcharge:sync')
    ->dailyAt('07:00')
    ->timezone('Europe/Rome')
    ->withoutOverlapping()
    ->onOneServer();

// Privacy: cancella le richieste di contatto più vecchie del periodo di conservazione dichiarato nell'informativa
// (ContactRequest::RETENTION_MONTHS).
Schedule::command('model:prune')
    ->dailyAt('03:30')
    ->timezone('Europe/Rome')
    ->onOneServer();
