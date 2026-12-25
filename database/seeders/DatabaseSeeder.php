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
        ];

        foreach ($surat as $kode => $nama) {
            // firstOrCreate: pengaturan yang sudah diubah Admin tidak ditimpa
            JenisSurat::firstOrCreate(['kode' => $kode], ['nama' => $nama]);
        }

        // Surat Pengantar dan akun selain admin/warga tidak dipakai lagi (dinonaktifkan agar riwayat aman)
        JenisSurat::where('kode', 'SP')->update(['aktif' => false]);
        User::whereIn('role', ['rt_rw', 'operator', 'sekdes', 'kades'])->update(['aktif' => false]);

        // [username, nama, role]
        $perangkat = [
            ['admin', 'Admin Desa Sukamulya', 'admin'],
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
