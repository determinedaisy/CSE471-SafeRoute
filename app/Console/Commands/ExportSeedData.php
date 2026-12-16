<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

/**
 * php artisan db:export-seed trusted_contacts sos_alerts notifications trips --scrub
 *
 * Saves every row of the tables you name to database/seeders/data/<table>.json.
 * SosFeatureSeeder reads those files back on a groupmate's PC.
 */
class ExportSeedData extends Command
{
    protected $signature = 'db:export-seed
                            {tables* : The tables to export}
                            {--scrub : Blank Telegram chat ids so real people are not messaged from a groupmate\'s PC}';

    protected $description = 'Export rows of the given tables to database/seeders/data/*.json';

    public function handle(): int
    {
        $dir = database_path('seeders/data');
        File::ensureDirectoryExists($dir);

        foreach ($this->argument('tables') as $table) {
            if (! Schema::hasTable($table)) {
                $this->error("Table {$table} does not exist, skipped.");
                continue;
            }

            $rows = DB::table($table)->get()->map(function ($row) {
                $row = (array) $row;

                // "Remember me" cookies are per-browser; never share them.
                if (array_key_exists('remember_token', $row)) {
                    $row['remember_token'] = null;
                }

                if ($this->option('scrub')) {
                    foreach ($row as $col => $value) {
                        if (str_contains($col, 'telegram_chat')) {
                            $row[$col] = null;
                        }
                    }
                }

                return $row;
            })->all();

            File::put(
                "{$dir}/{$table}.json",
                json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE)
            );

            $this->line(str_pad($table, 32) . count($rows) . ' rows');
        }

        $this->info('Done. Check database/seeders/data/ for private data before you commit.');

        return self::SUCCESS;
    }
}
