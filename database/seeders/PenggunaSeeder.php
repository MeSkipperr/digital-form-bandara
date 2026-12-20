<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;

class PenggunaSeeder extends Seeder
{
    /**
     * Seed the default admin and petugas accounts.
     */
    public function run(): void
    {
        $daftarPengguna = [
            ['id' => 'YOLA001', 'nama' => 'Admin Yola', 'peran' => 'admin'],
            ['id' => 'EDYJJ', 'nama' => 'Petugas Edy', 'peran' => 'petugas'],
        ];

        foreach ($daftarPengguna as $pengguna) {
            Pengguna::updateOrCreate(
                ['id' => $pengguna['id']],
                [
                    'nama' => $pengguna['nama'],
                    'peran' => $pengguna['peran'],
                    'kata_sandi_hash' => 'admin123',
                    'aktif' => true,
                ],
            );
        }
    }
}
