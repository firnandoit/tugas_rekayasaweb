<?php

namespace Database\Seeders;

use App\Models\PpdbPeriod;
use App\Models\PpdbRegistration;
use Illuminate\Database\Seeder;

class PpdbSeeder extends Seeder
{
    public function run(): void
    {
        $period = PpdbPeriod::updateOrCreate(
            ['name' => 'PPDB 2026/2027'],
            [
                'start_date' => now()->subDays(45),
                'end_date' => now()->addDays(75),
                'quota' => 200,
                'is_active' => true,
            ]
        );

        $registrations = [
            ['Ahmad Fadlan', 'L', 'baru', 3],
            ['Nabila Putri', 'P', 'diterima', 8],
            ['Muhammad Farhan', 'L', 'baru', 12],
            ['Aisyah Nur', 'P', 'diterima', 25],
            ['Rizky Maulana', 'L', 'ditolak', 40],
            ['Salsabila Zahra', 'P', 'baru', 55],
            ['Fikri Haikal', 'L', 'diterima', 70],
            ['Khoirunnisa', 'P', 'baru', 95],
        ];

        foreach ($registrations as $index => [$nama, $jk, $status, $daysAgo]) {
            $no = 'PPDB2026'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT);

            $registration = PpdbRegistration::updateOrCreate(
                ['no_pendaftaran' => $no],
                [
                    'period_id' => $period->id,
                    'nama' => $nama,
                    'nisn' => '00'.str_pad((string) (10000000 + $index), 8, '0', STR_PAD_LEFT),
                    'tempat_lahir' => 'Kudus',
                    'tgl_lahir' => now()->subYears(16)->subDays($index * 30),
                    'jk' => $jk,
                    'asal_sekolah' => 'MTs NU Raden Umar Said',
                    'nama_ortu' => 'Bapak '.explode(' ', $nama)[0],
                    'no_hp' => '0812'.str_pad((string) (34567800 + $index), 8, '0', STR_PAD_LEFT),
                    'alamat' => 'Desa Ngembalrejo, Kecamatan Bae, Kabupaten Kudus',
                    'status' => $status,
                ]
            );

            $registration->forceFill([
                'created_at' => now()->subDays($daysAgo),
                'updated_at' => now()->subDays($daysAgo),
            ])->save();
        }
    }
}
