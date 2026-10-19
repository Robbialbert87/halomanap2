<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pengingat WhatsApp 30 menit sebelum jadwal kunjungan bimbingan rohani.
Schedule::command('bimbingan-rohani:reminder')->everyMinute()->withoutOverlapping();
