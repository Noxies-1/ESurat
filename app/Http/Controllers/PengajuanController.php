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
        $aturan = ['keperluan' => 'required|string|max:1000'];
        foreach (array_keys($syarat) as $i) {
            $aturan["berkas.$i"] = 'required|file|mimes:jpg,jpeg,png,pdf|max:2048';
        }
        $request->validate($aturan);
        $user = $request->user();

        DB::transaction(function () use ($request, $jenis, $syarat, $user) {
            $p = PengajuanSurat::create([
                'penduduk_id' => $user->penduduk_id,
                'jenis_surat_id' => $jenis->id,
                'dibuat_oleh' => $user->id,
                'keperluan' => $request->keperluan,
                'status' => $jenis->butuh_rt_rw ? 'menunggu_rt_rw' : 'menunggu_operator',
            ]);
            foreach ($syarat as $i => $nama) {
                $p->lampiran()->create(['nama_syarat' => $nama, 'path' => $request->file("berkas.$i")->store('lampiran', 'local')]);
            }
            $p->riwayat()->create(['user_id' => $user->id, 'aksi' => 'diajukan']);
        });

        return redirect()->route('surat.index')->with('pesan', 'Pengajuan terkirim.');
    }

    public function antrean()
    {
        $data = PengajuanSurat::antrean(auth()->user())->with('penduduk', 'jenis', 'lampiran')->oldest()->get();

        $selesai = auth()->user()->role === 'rt_rw' ? collect()
            : PengajuanSurat::with('penduduk', 'jenis')->whereNotNull('nomor_surat')->latest()->limit(20)->get();

        return view('surat.antrean', compact('data', 'selesai'));
    }

    public function proses(Request $request, int $id)
    {
        $data = $request->validate(['aksi' => 'required|in:disetujui,ditolak', 'catatan' => 'nullable|required_if:aksi,ditolak|string|max:500']);
        $user = $request->user();

        DB::transaction(function () use ($data, $user, $id) {
            $p = PengajuanSurat::antrean($user)->lockForUpdate()->findOrFail($id);
            $lanjut = ['rt_rw' => 'menunggu_operator', 'operator' => 'menunggu_sekdes', 'sekdes' => 'menunggu_kades', 'kades' => 'selesai'];
            $p->update(['status' => $data['aksi'] === 'ditolak' ? 'ditolak' : $lanjut[$user->role]]);
            $p->riwayat()->create(['user_id' => $user->id] + $data);
            if ($p->status === 'selesai') {
                $p->terbitkan();
            }
        });

        return back()->with('pesan', 'Pengajuan diproses.');
    }

    public function lampiran(Lampiran $lampiran)
    {
        $user = auth()->user();
        $p = PengajuanSurat::findOrFail($lampiran->pengajuan_surat_id);
        $boleh = $user->role === 'warga'
            ? $p->penduduk_id === $user->penduduk_id
            : PengajuanSurat::antrean($user)->whereKey($p->id)->exists();
        abort_unless($boleh, 403);

        return Storage::disk('local')->response($lampiran->path);
    }
}
