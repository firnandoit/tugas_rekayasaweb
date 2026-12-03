<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Penghitung nomor pendaftaran per gelombang. Sebelumnya nomor dihitung dari
 * jumlah pendaftar, sehingga nomor yang sudah diberikan ke orang tua bisa
 * dipakai ulang setelah pendaftar terakhir dihapus.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ppdb_periods', function (Blueprint $table) {
            $table->unsignedInteger('last_sequence')->default(0)->after('quota');
        });
    }

    public function down(): void
    {
        Schema::table('ppdb_periods', function (Blueprint $table) {
            $table->dropColumn('last_sequence');
        });
    }
};
