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
        Schema::create('faults', function (Blueprint $table) {
            $table->id();
                 $table->string('name');
            $table->string('name_ar');
            $table->text('description')->nullable();
            $table->text('description_ar')->nullable();
            $table->text('repair_steps')->nullable();       // JSON or text
            $table->text('repair_steps_ar')->nullable();
            $table->string('severity')->default('medium'); // low, medium, high, critical
            $table->string('category')->default('engine'); // engine, electrical, brakes, etc.
            $table->decimal('avg_repair_cost_min', 10, 2)->nullable();
            $table->decimal('avg_repair_cost_max', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faults');
    }
};
