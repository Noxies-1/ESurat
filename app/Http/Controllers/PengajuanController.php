<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use App\Models\Lampiran;
use App\Models\PengajuanSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PengajuanController extends Controller
{
    public function index()
    {
        $data = PengajuanSurat::with('jenis', 'riwayat')->where('penduduk_id', auth()->user()->penduduk_id)->latest()->get();

        return view('surat.saya', ['data' => $data, 'jenis' => JenisSurat::where('aktif', true)->get()]);
    }

    public function create(JenisSurat $jenis)
    {
        abort_unless($jenis->aktif, 404);

        return view('surat.ajukan', ['jenis' => $jenis, 'syarat' => $jenis->syarat ?: ['KTP', 'Kartu Keluarga']]);
    }

    public function store(Request $request, JenisSurat $jenis)
    {
        abort_unless($jenis->aktif, 404);
        $syarat = $jenis->syarat ?: ['KTP', 'Kartu Keluarga'];
        $aturan = ['keperluan' => 'required|string|max:1000', 'ttd' => 'required|in:kades,sekdes'];
        foreach (array_keys($syarat) as $i) {
            $aturan["berkas.$i"] = 'required|file|mimes:jpg,jpeg,png,pdf|max:2048';
        }
        $user = $request->user();
        if ($jenis->kode === 'SKU') {
            $aturan += ['bidang_usaha' => 'required|string|max:100', 'alamat_usaha' => 'required|string|max:150', 'lama_usaha' => 'required|string|max:30'];
        }
        if ($jenis->kode === 'SKTM') {
            // hanya anggota satu KK
            $aturan['anak_id'] = ['nullable', \Illuminate\Validation\Rule::exists('penduduk', 'id')->where('no_kk', $user->penduduk->no_kk)];
        }
        $request->validate($aturan);

        DB::transaction(function () use ($request, $jenis, $syarat, $user) {
            $p = PengajuanSurat::create([
                'penduduk_id' => $user->penduduk_id,
                'jenis_surat_id' => $jenis->id,
                'dibuat_oleh' => $user->id,
                'keperluan' => $request->keperluan,
                'status' => 'menunggu_operator', // menunggu verifikasi Admin
            ]);
            foreach ($syarat as $i => $nama) {
                $p->lampiran()->create(['nama_syarat' => $nama, 'path' => $request->file("berkas.$i")->store('lampiran', 'local')]);
            }
            $p->riwayat()->create(['user_id' => $user->id, 'aksi' => 'diajukan']);
            $tambahan = ['ttd' => $request->ttd] + $request->only(['bidang_usaha', 'alamat_usaha', 'lama_usaha']);
            if ($jenis->kode === 'SKTM' && $request->anak_id) {
                $a = \App\Models\Penduduk::find($request->anak_id);
                $tambahan['anak'] = $a->only(['nama', 'nik', 'tempat_lahir', 'jenis_kelamin', 'status_perkawinan', 'agama', 'pekerjaan', 'alamat', 'rt', 'rw'])
                    + ['tanggal_lahir' => \Illuminate\Support\Carbon::parse($a->tanggal_lahir)->format('d-m-Y')];
            }
            $p->update(['data_tambahan' => $tambahan]);
        });

        return redirect()->route('surat.index')->with('pesan', 'Pengajuan terkirim. Tunggu verifikasi Admin.');
    }

    public function semua()
    {
        $data = PengajuanSurat::with('penduduk', 'jenis', 'lampiran')->latest()->simplePaginate(10);

        return view('surat.antrean', compact('data'));
    }

    public function proses(Request $request, int $id)
    {
        $data = $request->validate(['aksi' => 'required|in:disetujui,ditolak', 'catatan' => 'nullable|required_if:aksi,ditolak|string|max:500']);

        DB::transaction(function () use ($data, $request, $id) {
            $p = PengajuanSurat::where('status', 'menunggu_operator')->lockForUpdate()->findOrFail($id);
            $p->riwayat()->create(['user_id' => $request->user()->id] + $data);

            if ($data['aksi'] === 'ditolak') {
                $p->update(['status' => 'ditolak']);

                return;
            }
            $isian = $p->data_tambahan ?? [];
            $p->update(['status' => 'selesai']);
            $p->terbitkan(); // nomor, tanggal, QR
            $p->update(['data_tambahan' => $p->data_tambahan + $isian]);
        });
        $this->catat("Verifikasi pengajuan #{$id}: {$data['aksi']}");

        return back()->with('pesan', 'Pengajuan diproses.');
    }

    public function lampiran(Lampiran $lampiran)
    {
        $user = auth()->user();
        $p = PengajuanSurat::findOrFail($lampiran->pengajuan_surat_id);
        $boleh = $user->role === 'admin' || ($user->role === 'warga' && $p->penduduk_id === $user->penduduk_id);
        abort_unless($boleh, 403);

        return Storage::disk('local')->response($lampiran->path);
    }
}
