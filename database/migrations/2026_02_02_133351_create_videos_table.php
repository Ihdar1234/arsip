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
        Schema::create('videos', function (Blueprint $table) {
             $table->id();
            $table->string('nama_file');
            $table->string('path');
            $table->string('ukuran');
            $table->string('durasi')->nullable();
            $table->string('resolusi')->nullable();
            $table->string('bitrate')->nullable();
            $table->string('format')->nullable();
            $table->string('thumbnail')->nullable();
            $table->enum('tipe', ['Program', 'Berita', 'Dokumenter', 'Iklan', 'Lainnya'])->default('Program');
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('reference_type')->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
