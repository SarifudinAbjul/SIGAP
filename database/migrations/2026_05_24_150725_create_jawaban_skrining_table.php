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
        Schema::create('jawaban_skrining', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skrining_id')->nullable()->constrained(table: 'skrining')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('pertanyaan_skrining_id')->nullable()->constrained(table: 'pertanyaan_skrining')->nullOnDelete()->cascadeOnUpdate();  
            $table->boolean('jawaban');
            $table->timestamps();
            $table->unique(['skrining_id', 'pertanyaan_skrining_id'], 'uq_skrining_pertanyaan_jawaban');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jawaban_skrining');
    }
};
