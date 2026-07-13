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
        Schema::create('diseases', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Nama penyakit sesuai paper (e.g., Early Blight)
            $table->string('pathogen')->nullable(); // Agen penyebab (e.g., Alternaria solani)
            $table->text('symptoms'); // Gejala visual
            $table->text('treatment'); // Solusi / Rekomendasi penanganan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diseases');
    }
};
