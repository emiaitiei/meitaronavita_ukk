<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tambah nilai role superadmin ke enum role users (asumsi MySQL)
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin','admin','petugas','siswa') NOT NULL DEFAULT 'siswa'");

        // Tambah kolom deleted_at untuk soft deletes
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        Schema::table('buku', function (Blueprint $table) {
            if (!Schema::hasColumn('buku', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        Schema::table('kategori', function (Blueprint $table) {
            if (!Schema::hasColumn('kategori', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        Schema::table('transaksi', function (Blueprint $table) {
            if (!Schema::hasColumn('transaksi', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan enum role ke nilai awal tanpa superadmin
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin','petugas','siswa') NOT NULL DEFAULT 'siswa'");

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });

        Schema::table('buku', function (Blueprint $table) {
            if (Schema::hasColumn('buku', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });

        Schema::table('kategori', function (Blueprint $table) {
            if (Schema::hasColumn('kategori', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });

        Schema::table('transaksi', function (Blueprint $table) {
            if (Schema::hasColumn('transaksi', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};

