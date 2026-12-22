@extends('layout')
@section('lebar', '72rem')
@section('polos')
<form class="kartu" style="display:flex;flex-wrap:wrap;gap:.6rem">
    <input name="cari" value="{{ $cari }}" placeholder="Cari nama pemohon / nomor surat" style="flex:1 1 16rem;width:auto;margin:0">
    <select name="status" style="width:auto;margin:0">
        @foreach (['' => 'Semua status', 'proses' => 'Diproses', 'selesai' => 'Diterbitkan', 'ditolak' => 'Ditolak'] as $v => $t)
            <option value="{{ $v }}" @selected($status === $v)>{{ $t }}</option>
        @endforeach
    </select>
    <button style="width:auto;margin:0">Terapkan</button>
</form>
<div class="panel tabel">
    <h3>Daftar pengajuan surat <span class="badge">{{ count($bisaProses) }} menunggu Anda</span></h3>
    <table>
        <thead><tr><th>Pemohon</th><th>Jenis surat</th><th>Keperluan</th><th>Berkas</th><th>Status</th><th>Aksi</th></tr></thead>
        @forelse ($data as $p)
            @php $giliran = in_array($p->id, $bisaProses); @endphp
            <tr style="vertical-align:top">
                <td><span class="avatar">{{ mb_substr($p->penduduk->nama, 0, 1) }}</span>{{ $p->penduduk->nama }}<br><small>{{ $p->penduduk->nik }}<br>RT {{ $p->penduduk->rt }} / RW {{ $p->penduduk->rw }}</small></td>
                <td>{{ $p->jenis->nama }}<br><small>{{ $p->created_at->format('d-m-Y') }}</small></td>
                <td style="max-width:14rem">{{ $p->keperluan }}</td>
                <td>
                    @if ($giliran)
                        @foreach ($p->lampiran as $l) <a href="{{ route('lampiran', $l) }}" target="_blank">{{ $l->nama_syarat }}</a><br> @endforeach
                    @else - @endif
                </td>
                <td>
                    <span @class(['badge', 'ok' => $p->status === 'selesai', 'no' => $p->status === 'ditolak'])>{{ ['menunggu_rt_rw' => 'Di RT/RW', 'menunggu_operator' => 'Di Operator', 'menunggu_sekdes' => 'Di Sekdes', 'menunggu_kades' => 'Di Kades', 'selesai' => 'Diterbitkan', 'ditolak' => 'Ditolak'][$p->status] }}</span>
                    @if ($p->status === 'ditolak') <br><small class="error">{{ $p->riwayat->last()?->catatan }}</small> @endif
                </td>
                <td style="min-width:13rem">
                    @if ($giliran)
                        <form method="post" action="{{ route('antrean.proses', $p->id) }}">
                            @csrf
                            <input name="catatan" placeholder="Alasan jika ditolak" style="margin:0 0 .4rem">
                            <button name="aksi" value="disetujui">✓ {{ auth()->user()->role === 'kades' ? 'Terbitkan' : 'Setujui' }}</button>
                            <button name="aksi" value="ditolak">✕ Tolak</button>
                        </form>
                    @elseif ($p->nomor_surat && auth()->user()->role !== 'rt_rw')
                        <small>{{ $p->nomor_surat }}</small><br><a class="tombol kecil" href="{{ route('surat.pdf', $p) }}" target="_blank">Download</a>
                    @else
                        <small>Tidak ada aksi</small>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Tidak ada pengajuan.</td></tr>
        @endforelse
    </table>
    @if ($data->previousPageUrl()) <a href="{{ $data->previousPageUrl() }}">Sebelumnya</a> @endif
    @if ($data->nextPageUrl()) <a href="{{ $data->nextPageUrl() }}">Berikutnya</a> @endif
</div>
@endsection
