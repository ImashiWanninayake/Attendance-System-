<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarkAttendanceMigrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $migration = '2025_11_23_000001_create_attendances_table';
        $exists = DB::table('migrations')->where('migration', $migration)->exists();

        if (! $exists) {
            DB::table('migrations')->insert([
                'migration' => $migration,
                'batch' => DB::table('migrations')->max('batch') + 1,
            ]);
            $this->command->info("Inserted migration record: {$migration}");
        } else {
            $this->command->info("Migration record already exists: {$migration}");
        }
    }
}
