@extends('layout')
@section('lebar', '64rem')
@section('polos')
<div class="alat">
    <form><input name="cari" value="{{ $cari }}" placeholder="Cari nama / NIK"><button style="width:auto">Cari</button></form>
    <a class="tombol" href="{{ route('penduduk.create') }}">+ Tambah Warga</a>
</div>
<div class="panel tabel">
    <h3>Daftar warga terdaftar</h3>
    <table>
        <thead><tr><th>NIK</th><th>Nama</th><th>Alamat</th><th>RT/RW</th><th>Aksi</th></tr></thead>
        @forelse ($data as $p)
            <tr><td>{{ $p->nik }}</td><td><span class="avatar">{{ mb_substr($p->nama, 0, 1) }}</span>{{ $p->nama }}</td><td>{{ $p->alamat }}</td><td>{{ $p->rt }}/{{ $p->rw }}</td>
                <td><a class="tombol kecil" href="{{ route('penduduk.edit', $p) }}">Edit</a></td></tr>
        @empty
            <tr><td colspan="5">Belum ada data.</td></tr>
        @endforelse
    </table>
    @if ($data->previousPageUrl()) <a href="{{ $data->previousPageUrl() }}">Sebelumnya</a> @endif
    @if ($data->nextPageUrl()) <a href="{{ $data->nextPageUrl() }}">Berikutnya</a> @endif
</div>
@endsection
