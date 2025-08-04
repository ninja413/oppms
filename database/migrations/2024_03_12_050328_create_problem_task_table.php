<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('problem_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('problem_category_id')->nullable()->constrained('problem_categories')->onDelete('set null');
            $table->tinyInteger('important')->default(1);
            $table->text('solution')->nullable();
            $table->string('recording')->nullable();
            $table->decimal('money_expected', 10, 2)->default(0.00);
            $table->decimal('money_used', 10, 2)->default(0.00);
            $table->tinyInteger('status')->default(1);
            $table->morphs('creator');
            $table->foreignId('plantation_id')->constrained()->onDelete('cascade');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('problem_tasks');
    }
};
