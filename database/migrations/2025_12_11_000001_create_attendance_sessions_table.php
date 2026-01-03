<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        if (Schema::hasTable('attendance_sessions')) {
            // Table already exists (created manually or by a previous attempt).
            return;
        }

        Schema::create('attendance_sessions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('course_id');
            $table->unsignedBigInteger('lecturer_id')->nullable();
            $table->string('name');
            $table->string('token', 64)->nullable()->unique();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['course_id']);
            $table->index(['token']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('attendance_sessions');
    }
};
