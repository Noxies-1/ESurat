@extends('layout')
@section('lebar', '60rem')
@section('isi')
<h2>Data penduduk</h2>
<p><a href="{{ route('penduduk.create') }}">Tambah penduduk</a></p>
<form>
    <input name="cari" value="{{ $cari }}" placeholder="Cari nama atau NIK">
</form>
<div class="tabel">
<table>
    <tr><th>NIK</th><th>Nama</th><th>RT/RW</th><th></th></tr>
    @forelse ($data as $p)
        <tr><td>{{ $p->nik }}</td><td>{{ $p->nama }}</td><td>{{ $p->rt }}/{{ $p->rw }}</td>
            <td><a href="{{ route('penduduk.edit', $p) }}">Ubah</a></td></tr>
    @empty
        <tr><td colspan="4">Belum ada data.</td></tr>
    @endforelse
</table>
</div>
@if ($data->previousPageUrl()) <a href="{{ $data->previousPageUrl() }}">Sebelumnya</a> @endif
@if ($data->nextPageUrl()) <a href="{{ $data->nextPageUrl() }}">Berikutnya</a> @endif
@endsection
