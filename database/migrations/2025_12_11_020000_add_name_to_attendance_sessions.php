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

        if (! Schema::hasColumn('attendance_sessions', 'name')) {
            Schema::table('attendance_sessions', function (Blueprint $table) {
                $table->string('name')->nullable()->after('lecturer_id');
            });
        }
    }

    public function down()
    {
        if (! Schema::hasTable('attendance_sessions')) {
            return;
        }

        if (Schema::hasColumn('attendance_sessions', 'name')) {
            Schema::table('attendance_sessions', function (Blueprint $table) {
                $table->dropColumn('name');
            });
        }
    }
};
