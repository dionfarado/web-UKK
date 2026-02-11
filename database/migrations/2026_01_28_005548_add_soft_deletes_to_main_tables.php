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
        Schema::table('kategori_sarpras', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('sarpras', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('pengembalian', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('pengaduan', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('kategori_sarpras', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('sarpras', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('pengembalian', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::table('pengaduan', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
