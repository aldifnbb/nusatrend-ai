<?php

use App\Services\Trend\TrendImporter;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('trends:refresh {--fast : Lewati data harian Wikimedia}', function (TrendImporter $importer) {
    $counts = $importer->refresh(! $this->option('fast'));
    foreach ($counts as $label => $count) {
        $this->info("$label — $count observasi");
    }
    if (! array_sum($counts)) {
        $this->error('Tidak ada data baru. Data sebelumnya dipertahankan.');

        return 1;
    }

    return 0;
})->purpose('Perbarui indeks tren dan pertahankan riwayat per hari');

Schedule::command('trends:refresh --fast')->when(fn () => config('nusatrend.mode') === 'live')->everyFifteenMinutes()->withoutOverlapping(20);
Schedule::command('trends:refresh')->dailyAt('08:05')->timezone('Asia/Jakarta')->withoutOverlapping(30);
