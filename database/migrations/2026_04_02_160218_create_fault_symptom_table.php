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
        Schema::create('fault_symptom', function (Blueprint $table) {
                       $table->id();
            $table->foreignId('fault_id')->constrained('faults')->onDelete('cascade');
            $table->foreignId('symptom_id')->constrained('symptoms')->onDelete('cascade');
            $table->decimal('cf', 4, 3)->default(0.500); // contribution weight
            $table->timestamps();
            $table->unique(['fault_id', 'symptom_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fault_symptom');
    }
};
