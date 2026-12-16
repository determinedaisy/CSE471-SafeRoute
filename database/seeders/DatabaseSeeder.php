<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Loads database/seeders/data/<table>.json (made by "php artisan db:export-seed").
 * Foreign key checks are switched off while loading, so table order does not matter.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $files = glob(database_path('seeders/data/*.json'));

        if (! $files) {
            $this->command->warn('No files in database/seeders/data. Run "php artisan db:export-seed" first.');
            return;
        }

        Schema::disableForeignKeyConstraints();

        foreach ($files as $file) {
            $table = basename($file, '.json');

            if (! Schema::hasTable($table)) {
                $this->command->warn("Skipped {$table}: table does not exist (missing migration?)");
                continue;
            }

            $rows = json_decode(file_get_contents($file), true) ?? [];

            DB::table($table)->truncate();

            foreach (array_chunk($rows, 200) as $chunk) {
                DB::table($table)->insert($chunk);
            }

            $this->command->info(str_pad($table, 32) . count($rows) . ' rows');
        }

        Schema::enableForeignKeyConstraints();
    }
}
