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
        Schema::create('archives', function (Blueprint $table) {
         $table->id();
            $table->date('date');         // Sesuai input-date
            $table->string('title');       // Sesuai input-title
            $table->string('link')->nullable(); // Sesuai input-link
            $table->string('status');      // Selesai, Revisi, Pending
            $table->string('category');    // Berita, Program, KMB, dll
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('archives');
    }
};
