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
        Schema::create('diagnosis_logs', function (Blueprint $table) {
            $table->id();
                    $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->json('selected_symptom_ids');          // Symptoms user chose
            $table->json('result');                        // Ranked faults with CF scores
            $table->string('top_fault_name')->nullable();  // For quick stats
            $table->decimal('top_cf', 4, 3)->nullable();
            $table->string('session_id')->nullable();      // for guests
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diagnosis_logs');
    }
};
