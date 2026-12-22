@extends('layout')
@section('lebar', '64rem')
@section('polos')
<div class="alat" style="justify-content:flex-end">
    @if ($jenis->isNotEmpty())
        <a class="tombol" href="{{ route('surat.create', $jenis->first()) }}">+ Ajukan Surat Baru</a>
    @endif
</div>
<div class="panel tabel">
    <table>
        <thead><tr><th>Jenis surat</th><th>Keperluan</th><th>Status</th><th>Nomor surat</th><th>Aksi</th></tr></thead>
        @forelse ($data as $p)
            <tr>
                <td>{{ $p->jenis->nama }}<br><small>{{ $p->created_at->format('d-m-Y') }}</small></td>
                <td>{{ $p->keperluan }}</td>
                <td>
                    <span @class(['badge', 'ok' => $p->status === 'selesai', 'no' => $p->status === 'ditolak'])>{{ ['menunggu_rt_rw' => 'Menunggu RT/RW', 'menunggu_operator' => 'Diajukan', 'menunggu_sekdes' => 'Diperiksa Sekdes', 'menunggu_kades' => 'Menunggu Kades', 'selesai' => 'Diterbitkan', 'ditolak' => 'Ditolak'][$p->status] }}</span>
                    @if ($p->status === 'ditolak') <br><small class="error">{{ $p->riwayat->last()?->catatan }}</small> @endif
                </td>
                <td>{{ $p->nomor_surat ?? '-' }}</td>
                <td>@if ($p->nomor_surat) <a class="tombol kecil" href="{{ route('surat.pdf', $p) }}" target="_blank">Download</a> @else <small>Belum tersedia</small> @endif</td>
            </tr>
        @empty
            <tr><td colspan="5">Belum ada pengajuan. Klik “Ajukan Surat Baru”.</td></tr>
        @endforelse
    </table>
</div>
@endsection
