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

    public function antrean(Request $request)
    {
        $user = $request->user();
        $bisaProses = PengajuanSurat::antrean($user)->pluck('id')->all();
        $cari = $request->query('cari');
        $status = $request->query('status');

        $data = PengajuanSurat::with('penduduk', 'jenis', 'lampiran', 'riwayat')
            ->when($user->role === 'rt_rw', fn ($q) => $q
                ->whereHas('jenis', fn ($j) => $j->where('butuh_rt_rw', true))
                ->whereHas('penduduk', fn ($w) => $w
                    ->whereRaw('CAST(rt AS UNSIGNED) = ?', [(int) $user->penduduk?->rt])
                    ->whereRaw('CAST(rw AS UNSIGNED) = ?', [(int) $user->penduduk?->rw])))
            ->when($status === 'proses', fn ($q) => $q->whereNotIn('status', ['selesai', 'ditolak']))
            ->when(in_array($status, ['selesai', 'ditolak']), fn ($q) => $q->where('status', $status))
            ->when($cari, fn ($q) => $q->where(fn ($w) => $w
                ->where('nomor_surat', 'like', "%$cari%")
                ->orWhereHas('penduduk', fn ($x) => $x->where('nama', 'like', "%$cari%"))))
            ->latest()->simplePaginate(10)->withQueryString();

        return view('surat.antrean', compact('data', 'bisaProses', 'cari', 'status'));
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
