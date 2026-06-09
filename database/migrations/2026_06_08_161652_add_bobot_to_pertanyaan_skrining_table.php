<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pertanyaan_skrining', function (Blueprint $table) {
            $table->unsignedTinyInteger('bobot')->default(1)->after('pertanyaan');
        });
    }

    public function down(): void
    {
        Schema::table('pertanyaan_skrining', function (Blueprint $table) {
            $table->dropColumn('bobot');
        });
    }
};
