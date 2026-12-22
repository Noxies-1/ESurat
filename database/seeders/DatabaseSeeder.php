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

        if (! User::where('username', 'admin')->exists()) {
            $password = Str::password(12, symbols: false);
            User::create(['name' => 'Administrator', 'username' => 'admin', 'password' => $password, 'role' => 'admin']);
            $this->command->warn("Login: admin / {$password} (catat, hanya tampil sekali)");
        }
    }
}
