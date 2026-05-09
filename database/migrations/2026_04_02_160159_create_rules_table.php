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
        Schema::create('rules', function (Blueprint $table) {
            $table->id();
                 $table->string('name')->nullable();
            $table->json('condition_symptom_ids');  // Array of symptom IDs required
            $table->foreignId('fault_id')->constrained('faults')->onDelete('cascade');
            $table->decimal('cf', 4, 3);           // Certainty Factor 0.000 - 1.000
            $table->string('logic')->default('AND'); // AND / OR
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rules');
    }
};
