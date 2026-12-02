<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplicates = DB::table('ppdb_registrations')
            ->select('period_id', 'nisn')
            ->groupBy('period_id', 'nisn')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        if ($duplicates->isNotEmpty()) {
            $list = $duplicates
                ->map(fn ($row) => "periode {$row->period_id} / NISN {$row->nisn}")
                ->implode(', ');

            throw new RuntimeException(
                'Tidak bisa menambahkan indeks NISN unik karena masih ada pendaftaran ganda: '.$list.
                '. Gabungkan atau hapus data ganda tersebut, lalu jalankan ulang migrasi ini.'
            );
        }

        Schema::table('ppdb_registrations', function (Blueprint $table) {
            $table->unique(['period_id', 'nisn'], 'ppdb_registrations_period_nisn_unique');
        });
    }

    public function down(): void
    {
        Schema::table('ppdb_registrations', function (Blueprint $table) {
            $table->dropUnique('ppdb_registrations_period_nisn_unique');
        });
    }
};
