<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('attendance_sessions')) {
            return;
        }

        if (Schema::hasColumn('attendance_sessions', 'token')) {
            // Try to find any index on the `token` column and drop it first
            try {
                $rows = \DB::select("SHOW INDEX FROM `attendance_sessions` WHERE Column_name = 'token'");
                foreach ($rows as $r) {
                    $key = $r->Key_name ?? $r->key_name ?? null;
                    if ($key) {
                        try { \DB::statement("ALTER TABLE `attendance_sessions` DROP INDEX `".$key."`"); } catch (\Exception $e) { }
                    }
                }
            } catch (\Exception $e) {
                // ignore if SHOW INDEX fails
            }

            // Drop column if present
            try {
                Schema::table('attendance_sessions', function (Blueprint $table) {
                    $table->dropColumn('token');
                });
            } catch (\Exception $e) {
                // ignore
            }
        }

        Schema::table('attendance_sessions', function (Blueprint $table) {
            $table->string('token', 64)->nullable()->after('name');
            $table->index('token');
        });
    }

    public function down()
    {
        if (! Schema::hasTable('attendance_sessions')) {
            return;
        }

        Schema::table('attendance_sessions', function (Blueprint $table) {
            if (Schema::hasColumn('attendance_sessions', 'token')) {
                $table->dropIndex(['token']);
                $table->dropColumn('token');
            }
        });
    }
};
