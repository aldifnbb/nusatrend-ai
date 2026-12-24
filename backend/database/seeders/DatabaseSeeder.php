<?php

namespace Database\Seeders;

use App\Services\Trend\TrendImporter;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(TrendImporter $importer): void
    {
        $importer->refresh();
    }
}
