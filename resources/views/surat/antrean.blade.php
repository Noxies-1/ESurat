@extends('layout')
@section('lebar', '64rem')
@section('polos')
<div class="panel tabel">
    <h3>Daftar surat</h3>
    <table>
        <thead><tr><th>Pemohon</th><th>Jenis surat</th><th>Nomor</th><th>Keperluan</th><th>Berkas</th><th>Aksi</th></tr></thead>
        @forelse ($data as $p)
            <tr>
                <td>{{ $p->penduduk->nama }}<br><small>{{ $p->penduduk->nik }}</small></td>
                <td>{{ $p->jenis->nama }}<br><small>{{ $p->created_at->format('d-m-Y') }}</small></td>
                <td>{{ $p->nomor_surat ?? '-' }}</td>
                <td>{{ $p->keperluan }}</td>
                <td>@foreach ($p->lampiran as $l) <a href="{{ route('lampiran', $l) }}" target="_blank">{{ $l->nama_syarat }}</a><br> @endforeach</td>
                <td style="min-width:13rem">
                    @if ($p->status === 'menunggu_operator')
                        <form method="post" action="{{ route('antrean.proses', $p->id) }}">
                            @csrf
                            <input name="catatan" placeholder="Alasan jika ditolak" style="margin:0 0 .4rem">
                            <button name="aksi" value="disetujui">✓ Setujui</button>
                            <button name="aksi" value="ditolak">✕ Tolak</button>
                        </form>
                    @elseif ($p->status === 'ditolak')
                        <span class="badge no">Ditolak</span>
                    @elseif ($p->nomor_surat)
                        <a class="tombol kecil" href="{{ route('surat.pdf', $p) }}" target="_blank">Download</a>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada surat.</td></tr>
        @endforelse
    </table>
    @if ($data->previousPageUrl()) <a href="{{ $data->previousPageUrl() }}">Sebelumnya</a> @endif
    @if ($data->nextPageUrl()) <a href="{{ $data->nextPageUrl() }}">Berikutnya</a> @endif
</div>
@endsection
