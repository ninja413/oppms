<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::dropIfExists('tasks');

        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('task_id')->unique();
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
            // Add a foreign key for plantation_id
            $table->foreignId('plantation_id')->constrained('plantations')->onDelete('cascade');
            // Add a foreign key for worker_id
            $table->foreignId('worker_id')->constrained('workers')->onDelete('cascade');
            $table->string('task_description');
            $table->string('task_category');
            $table->string('task_area');
            $table->string('task_status');
            $table->string('task_picture')->nullable();
            $table->string('start_long')->nullable();
            $table->string('start_lat')->nullable();
            $table->string('end_long')->nullable();
            $table->string('end_lat')->nullable();
            $table->dateTime('task_startDate')->nullable();
            $table->dateTime('task_dueDate');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tasks');
    }
};
