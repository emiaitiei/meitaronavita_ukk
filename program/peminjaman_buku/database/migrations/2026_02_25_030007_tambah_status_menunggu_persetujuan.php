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
        Schema::table('transaksi', function (Blueprint $table) {
            // Change status enum to include menunggu_persetujuan
            $table->enum('status', ['dipinjam', 'dikembalikan', 'hilang', 'menunggu_persetujuan'])
                  ->default('dipinjam')
                  ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->enum('status', ['dipinjam', 'dikembalikan', 'hilang'])
                  ->default('dipinjam')
                  ->change();
        });
    }
};
