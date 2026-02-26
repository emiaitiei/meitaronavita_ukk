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
        Schema::table('users', function (Blueprint $table) {
            $table->string('kelas')->nullable()->after('no_induk')->comment('Kelas untuk siswa (contoh: 6A, 5B)');
            $table->string('alamat')->nullable()->after('kelas')->comment('Alamat rumah');
            $table->string('no_telepon')->nullable()->after('alamat')->comment('Nomor telepon');
            $table->string('foto_profil')->nullable()->after('no_telepon')->comment('Path foto profil');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['kelas', 'alamat', 'no_telepon', 'foto_profil']);
        });
    }
};
