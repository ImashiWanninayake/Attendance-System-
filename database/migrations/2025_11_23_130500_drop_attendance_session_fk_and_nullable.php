<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Drop the foreign key (name inferred from convention) and make the column nullable.
        // Using raw statements to avoid requiring doctrine/dbal for column changes.
        try {
            DB::statement('ALTER TABLE `attendances` DROP FOREIGN KEY `attendances_attendance_session_id_foreign`');
        } catch (\Exception $e) {
            // ignore if FK doesn't exist
        }

        try {
            DB::statement('ALTER TABLE `attendances` MODIFY `attendance_session_id` bigint unsigned NULL');
        } catch (\Exception $e) {
            // ignore failures in case the column doesn't exist or modification fails
        }
    }

    public function down()
    {
        // Can't reliably restore the FK without knowing referenced table details in all environments.
        // Keep down() empty for safety in this dev-scoped migration.
    }
};
