<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sarpras', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->foreignId('kategori_id')->constrained('kategori_sarpras')->onDelete('cascade');
            $table->string('lokasi')->comment('Ruang/tempat penyimpanan');
            $table->integer('jumlah_stok')->default(1);
            $table->enum('kondisi', ['baik', 'cacat', 'rusak', 'butuh_maintenance'])->default('baik');
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->date('tanggal_perolehan')->nullable();
            $table->decimal('nilai_perolehan', 15, 2)->nullable()->comment('Harga/nilai aset');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sarpras');
    }
};
