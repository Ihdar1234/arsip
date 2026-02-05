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
        Schema::create('berita', function (Blueprint $table) {
              $table->id();
            $table->string('kode')->unique();
            $table->string('judul');
            $table->text('lead')->nullable();
            $table->longText('isi')->nullable();
            $table->foreignId('kategori_id')->constrained('kategori_berita')->onDelete('cascade');
            $table->enum('klasifikasi', ['Nasional', 'Daerah', 'Internasional'])->default('Daerah');
            $table->foreignId('reporter_id')->constrained('users')->onDelete('cascade');
            $table->string('kameramen')->nullable();
            $table->string('narasumber')->nullable();
            $table->string('jabatan_narasumber')->nullable();
            $table->string('lokasi')->nullable();
            $table->date('tgl_liputan');
            $table->date('tgl_tayang')->nullable();
            $table->time('jam_tayang')->nullable();
            $table->enum('status', ['Draft', 'Editing', 'Siap Tayang', 'Sudah Tayang', 'Diarsipkan'])->default('Draft');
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
        Schema::dropIfExists('berita');
    }
};
