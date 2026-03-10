<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Command bawaan Laravel (boleh dibiarkan)
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// JADWALKAN AUTO BLOCK ADMIN TIDAK AKTIF 7 HARI
Schedule::command('admins:block-inactive')->daily();
