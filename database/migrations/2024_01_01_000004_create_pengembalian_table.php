<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjaman_id')->constrained('peminjaman')->onDelete('cascade');
            $table->date('tgl_pengembalian');
            $table->enum('kondisi_alat', ['baik', 'cacat', 'rusak', 'hilang'])->default('baik');
            $table->text('deskripsi_kerusakan')->nullable();
            $table->string('foto')->nullable()->comment('Foto kondisi saat dikembalikan');
            $table->text('catatan_petugas')->nullable();
            $table->foreignId('processed_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
