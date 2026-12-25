<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanSurat extends Model
{
    protected $table = 'pengajuan_surat';

    protected $guarded = ['id'];

    protected $casts = ['data_tambahan' => 'array', 'tanggal_surat' => 'date'];

    // Format sementara: 001/SKD/DS-SKM/XII/2026
    public function terbitkan(): void
    {
        [$klasifikasi, $bidang, $terakhir] = config("desa.nomor.{$this->jenis->kode}", [$this->jenis->klasifikasi ?: '470', $this->jenis->bidang ?: 'Pem', 0]);
        $urut = ($entahun = now()->year) === 2026 ? $terakhir : 0;
        $urut += static::where('jenis_surat_id', $this->jenis_surat_id)->whereYear('tanggal_surat', $entahun)->lockForUpdate()->count() + 1;
        $romawi = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][now()->month - 1];
        $w = $this->penduduk;

        $this->update([
            'nomor_surat' => sprintf('%s/%03d/%s.%s/%d', $klasifikasi, $urut, $bidang, $romawi, $entahun),
            'tanggal_surat' => today(),
            'token_verifikasi' => (string) \Illuminate\Support\Str::uuid(),
            // salinan data saat terbit, agar isi surat tidak berubah jika data penduduk diedit
            'data_tambahan' => ['isi' => $this->jenis->isi] + $w->only(['nama', 'nik', 'tempat_lahir', 'jenis_kelamin', 'status_perkawinan', 'agama', 'pekerjaan', 'alamat', 'rt', 'rw'])
                + ['tanggal_lahir' => \Illuminate\Support\Carbon::parse($w->tanggal_lahir)->format('d-m-Y')],
        ]);
    }

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class);
    }

    public function jenis()
    {
        return $this->belongsTo(JenisSurat::class, 'jenis_surat_id');
    }

    public function lampiran()
    {
        return $this->hasMany(Lampiran::class);
    }

    public function riwayat()
    {
        return $this->hasMany(Riwayat::class);
    }

    public static function antrean(User $user)
    {
        $status = ['rt_rw' => 'menunggu_rt_rw', 'operator' => 'menunggu_operator', 'sekdes' => 'menunggu_sekdes', 'kades' => 'menunggu_kades'][$user->role] ?? null;
        abort_unless($status, 403);

        return static::where('status', $status)->when($user->role === 'rt_rw', fn ($q) => $q->whereHas('penduduk', fn ($p) => $p
            ->whereRaw('CAST(rt AS UNSIGNED) = ?', [(int) $user->penduduk?->rt])
            ->whereRaw('CAST(rw AS UNSIGNED) = ?', [(int) $user->penduduk?->rw])));
    }
}
