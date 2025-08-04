<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProblemTaskWorkerTable extends Migration
{
    public function up()
    {
        Schema::create('problem_task_worker', function (Blueprint $table) {
            $table->unsignedBigInteger('problem_task_id');
            $table->unsignedBigInteger('worker_id');
            $table->foreign('problem_task_id')->references('id')->on('problem_tasks')->onDelete('cascade');
            $table->foreign('worker_id')->references('id')->on('workers')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('problem_task_worker');
    }
}

