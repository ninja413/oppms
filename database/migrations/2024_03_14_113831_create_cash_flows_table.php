<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cashFlows', function (Blueprint $table) {
            $table->id();
            $table->string('cashFlow_id')->unique(); 
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('worker_id')->constrained('workers')->onDelete('cascade');
            $table->string('cashFlow_title');
            $table->string('cashFlow_description');
            $table->string('cashFlow_category');
            $table->date('cashFlow_date');
            $table->double('cashFlow_amount');
            $table->string('cashFlow_status')->nullable();
            $table->string('cashFlow_prove');
            $table->timestamps(); 
        });

   
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cashFlows');
    }
};
