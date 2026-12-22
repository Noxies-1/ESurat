<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisSurat extends Model
{
    protected $table = 'jenis_surat';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['syarat' => 'array', 'butuh_rt_rw' => 'boolean', 'aktif' => 'boolean'];
    }
}
