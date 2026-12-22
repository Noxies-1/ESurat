<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $surat = [
            'SKD' => 'Surat Keterangan Domisili',
            'SKU' => 'Surat Keterangan Usaha',
            'SKTM' => 'Surat Keterangan Tidak Mampu',
            'SP' => 'Surat Pengantar',
        ];

        foreach ($surat as $kode => $nama) {
            // firstOrCreate: pengaturan yang sudah diubah Admin tidak ditimpa
            JenisSurat::firstOrCreate(['kode' => $kode], ['nama' => $nama, 'butuh_rt_rw' => $kode === 'SP']);
        }

        // [username, nama, role]
        $perangkat = [
            ['admin', 'Admin Desa Sukamulya', 'admin'],
            ['operator', 'Operator Desa Sukamulya', 'operator'],
            ['sekdes', 'Sekretaris Desa Sukamulya', 'sekdes'],
            ['kades', 'Kepala Desa Sukamulya', 'kades'],
        ];

        foreach ($perangkat as [$username, $nama, $role]) {
            User::firstOrCreate(['username' => $username], [
                'name' => $nama,
                'email' => "{$username}@sukamulya.desa.id",
                'password' => Hash::make('password'), // wajib diganti saat login pertama
                'role' => $role,
            ]);
        }
    }
}