<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (! Schema::hasColumn('attendances', 'session_token')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->string('session_token', 64)->nullable()->after('course_id');
                $table->index('session_token');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('attendances', 'session_token')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->dropIndex(['session_token']);
                $table->dropColumn('session_token');
            });
        }
    }
};
