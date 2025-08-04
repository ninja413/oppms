<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('worker_expenses', function (Blueprint $table) {
            $table->id();
            $table->string('expenses_id')->unique();
            $table->foreignId('owner_id')->constrained('workers')->onDelete('cascade'); // Links to the users table
            $table->foreignId('worker_id')->nullable()->constrained('workers')->onDelete('cascade');
            $table->string('expenses_title');
            $table->string('expenses_description');
            $table->string('expenses_category');
            $table->date('expenses_date');
            $table->double('expenses_amount');
            $table->string('expenses_prove');
            $table->string('expenses_status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('worker_expenses');
    }
};
