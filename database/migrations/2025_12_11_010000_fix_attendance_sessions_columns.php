<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('attendance_sessions')) {
            // Nothing to fix if the table does not exist (original migration should have created it).
            return;
        }

        // Add lecturer_id if missing
        if (! Schema::hasColumn('attendance_sessions', 'lecturer_id')) {
            Schema::table('attendance_sessions', function (Blueprint $table) {
                $table->unsignedBigInteger('lecturer_id')->nullable()->after('course_id');
            });
        }

        // Add token column if missing
        if (! Schema::hasColumn('attendance_sessions', 'token')) {
            Schema::table('attendance_sessions', function (Blueprint $table) {
                $table->string('token', 64)->nullable()->after('name');
                $table->index('token');
            });
        }

        // Add expires_at if missing
        if (! Schema::hasColumn('attendance_sessions', 'expires_at')) {
            Schema::table('attendance_sessions', function (Blueprint $table) {
                $table->timestamp('expires_at')->nullable()->after('token');
            });
        }

        // Ensure timestamps exist
        if (! Schema::hasColumn('attendance_sessions', 'created_at') || ! Schema::hasColumn('attendance_sessions', 'updated_at')) {
            Schema::table('attendance_sessions', function (Blueprint $table) {
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        if (! Schema::hasTable('attendance_sessions')) {
            return;
        }

        Schema::table('attendance_sessions', function (Blueprint $table) {
            if (Schema::hasColumn('attendance_sessions', 'lecturer_id')) {
                $table->dropColumn('lecturer_id');
            }
            if (Schema::hasColumn('attendance_sessions', 'token')) {
                $table->dropIndex(['token']);
                $table->dropColumn('token');
            }
            if (Schema::hasColumn('attendance_sessions', 'expires_at')) {
                $table->dropColumn('expires_at');
            }
        });
    }
};
