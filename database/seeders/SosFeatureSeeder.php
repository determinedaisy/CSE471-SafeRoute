<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Loads database/seeders/data/<table>.json (made by "php artisan db:export-seed").
 *
 * Rows are matched by id: a row that already exists is updated, a new one is
 * added, and nothing else in the table is deleted, so groupmates keep their data.
 * Foreign key checks are off while loading, so table order does not matter.
 */
class SosFeatureSeeder extends Seeder
{
    public function run(): void
    {
        $files = glob(database_path('seeders/data/*.json'));

        if (! $files) {
            $this->command->warn('No files in database/seeders/data.');
            return;
        }

        Schema::disableForeignKeyConstraints();

        foreach ($files as $file) {
            $table = basename($file, '.json');

            if (! Schema::hasTable($table)) {
                $this->command->warn("Skipped {$table}: table missing. Run php artisan migrate first.");
                continue;
            }

            $rows = json_decode(file_get_contents($file), true) ?? [];
            $hasId = Schema::hasColumn($table, 'id');

            foreach (array_chunk($rows, 200) as $chunk) {
                if ($hasId) {
                    $columns = array_diff(array_keys($chunk[0]), ['id']);
                    DB::table($table)->upsert($chunk, ['id'], $columns);
                } else {
                    DB::table($table)->insertOrIgnore($chunk);
                }
            }

            $this->command->info(str_pad($table, 32) . count($rows) . ' rows');
        }

        Schema::enableForeignKeyConstraints();
    }
}
