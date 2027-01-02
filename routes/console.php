<?php

use App\Console\Commands\GenerateRiwayatPengecekanHarian;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

$generateRiwayatPengecekan = Schedule::command('riwayat-pengecekan:generate')
    ->withoutOverlapping()
    ->onOneServer();

if (GenerateRiwayatPengecekanHarian::simulasiHari()) {
    $generateRiwayatPengecekan->everyTenSeconds();
} else {
    $generateRiwayatPengecekan->dailyAt('00:00')->timezone(GenerateRiwayatPengecekanHarian::ZONA_WAKTU);
}
