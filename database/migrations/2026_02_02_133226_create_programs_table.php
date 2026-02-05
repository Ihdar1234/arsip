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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('judul');
            $table->foreignId('kategori_id')->constrained('kategori_program')->onDelete('cascade');
            $table->enum('jenis', ['Live', 'Rekaman'])->default('Rekaman');
            $table->time('durasi')->nullable();
            $table->date('tgl_produksi')->nullable();
            $table->date('tgl_tayang')->nullable();
            $table->time('jam_tayang')->nullable();
            $table->foreignId('produser_id')->constrained('users')->onDelete('cascade');
            $table->text('deskripsi')->nullable();
            $table->text('sinopsis')->nullable();
            $table->string('tags')->nullable();
            $table->enum('status', ['Draft', 'Produksi', 'Editing', 'Siap Tayang', 'Sudah Tayang', 'Diarsipkan'])->default('Draft');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
