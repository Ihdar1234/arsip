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
        Schema::create('dokumen', function (Blueprint $table) {
              $table->id();
            $table->string('nama_file');
            $table->string('path');
            $table->string('ukuran');
            $table->string('ekstensi');
            $table->string('mime_type')->nullable();
            $table->enum('kategori', ['Naskah', 'Rundown', 'Script', 'Laporan', 'Surat', 'Memo', 'Kontrak', 'Lainnya'])->default('Lainnya');
            $table->enum('tipe', ['Program', 'Berita', 'Umum'])->default('Umum');
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('reference_type')->nullable();
            $table->text('keterangan')->nullable();
            $table->integer('versi')->default(1);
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
        Schema::dropIfExists('dokumen');
    }
};
