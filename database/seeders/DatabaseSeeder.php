<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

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
            JenisSurat::updateOrCreate(['kode' => $kode], ['nama' => $nama, 'butuh_rt_rw' => $kode === 'SP']);
        }

        $akun = [
            'admin' => ['Administrator', 'admin'],
            'operator' => ['Operator Desa', 'operator'],
            'sekdes' => ['Sekretaris Desa', 'sekdes'],
            'kades' => ['Kepala Desa', 'kades'],
        ];

        foreach ($akun as $username => [$nama, $role]) {
            if (User::where('username', $username)->orWhere('role', $role)->exists()) {
                continue;
            }
            $password = Str::password(12, symbols: false);
            User::create(['name' => $nama, 'username' => $username, 'password' => $password, 'role' => $role]);
            $this->command->warn("Login: {$username} / {$password} (catat, hanya tampil sekali)");
        }
    }
}
