@extends('layout')
@section('lebar', '64rem')
@section('polos')
@php
    $u = auth()->user();
    $q = fn () => match ($u->role) {
        'warga' => \App\Models\PengajuanSurat::where('penduduk_id', $u->penduduk_id),
        'rt_rw' => \App\Models\PengajuanSurat::antrean($u),
        default => \App\Models\PengajuanSurat::query(),
    };
    $tunggu = $q()->whereNotIn('status', ['selesai', 'ditolak'])->count();
    $terbit = $q()->where('status', 'selesai')->count();
    $tolak = $q()->where('status', 'ditolak')->count();
    $total = max($tunggu + $terbit + $tolak, 1);
    $a = $tunggu / $total * 100;
    $b = $a + $terbit / $total * 100;
    $bulan = collect(range(5, 0))->mapWithKeys(function ($i) use ($q) {
        $m = now()->startOfMonth()->subMonths($i);
        return [$m->format('M Y') => $q()->whereBetween('created_at', [$m, $m->copy()->endOfMonth()])->count()];
    });
    $angka = ['Menunggu' => [$tunggu, '#d97706'], 'Diterbitkan' => [$terbit, '#047857'], 'Ditolak' => [$tolak, '#dc2626']];
    if ($u->role === 'admin') $angka = ['Total warga' => [\App\Models\Penduduk::count(), '#6b7280']] + $angka;
@endphp
<div style="background:linear-gradient(100deg,#047857,#0369a1);color:#fff;border-radius:14px;padding:1.5rem;margin-bottom:1.2rem">
    Selamat datang kembali,<h2 style="margin:0">{{ $u->name }}</h2>Desa Sukamulya
</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(11rem,1fr));gap:.8rem;margin-bottom:1.2rem">
    @foreach ($angka as $label => [$n, $warna])
        <div class="kartu" style="margin:0"><span style="color:{{ $warna }}">{{ $label }}</span><br><strong style="font-size:1.5rem">{{ $n }}</strong></div>
    @endforeach
</div>
<div style="display:flex;flex-wrap:wrap;gap:1rem;margin-bottom:1.2rem">
    <div class="kartu" style="flex:2 1 24rem;margin:0">
        <h3>Jumlah pengajuan per bulan</h3>
        <div style="display:flex;align-items:flex-end;gap:1rem;height:11rem">
            @foreach ($bulan as $nama => $n)
                <div style="flex:1;text-align:center;font-size:.75rem">{{ $n }}<div style="height:{{ $n / max($bulan->max(), 1) * 8 }}rem;background:#047857;border-radius:4px 4px 0 0"></div>{{ $nama }}</div>
            @endforeach
        </div>
    </div>
    <div class="kartu" style="flex:1 1 14rem;margin:0;text-align:center">
        <h3>Proporsi status</h3>
        <div style="width:9rem;height:9rem;margin:auto;border-radius:50%;background:{{ $tunggu + $terbit + $tolak ? "conic-gradient(#f59e0b 0 $a%, #047857 $a% $b%, #ef4444 $b%)" : '#e5e7eb' }};-webkit-mask:radial-gradient(circle,transparent 45%,#000 46%);mask:radial-gradient(circle,transparent 45%,#000 46%)"></div>
        <small><span style="color:#d97706">● Menunggu</span> <span style="color:#047857">● Terbit</span> <span style="color:#dc2626">● Ditolak</span></small>
    </div>
</div>
<div class="kartu tabel">
    <h3>Pengajuan terbaru</h3>
    <table>
        <tr><th>Pemohon</th><th>Jenis surat</th><th>Status</th></tr>
        @forelse ($q()->with('penduduk', 'jenis')->latest()->limit(5)->get() as $p)
            <tr><td>{{ $p->penduduk->nama }}</td><td>{{ $p->jenis->nama }}</td><td>{{ ucfirst(str_replace('_', ' ', $p->status)) }}</td></tr>
        @empty
            <tr><td colspan="3">Belum ada pengajuan.</td></tr>
        @endforelse
    </table>
</div>
@endsection
