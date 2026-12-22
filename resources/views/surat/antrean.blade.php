@extends('layout')
@section('lebar', '48rem')
@section('isi')
<h2>Pengajuan masuk</h2>
@forelse ($data as $p)
    <h3>{{ $p->jenis->nama }}: {{ $p->penduduk->nama }}</h3>
    <p>NIK {{ $p->penduduk->nik }}, RT {{ $p->penduduk->rt }}/RW {{ $p->penduduk->rw }}<br>Keperluan: {{ $p->keperluan }}</p>
    <p>@foreach ($p->lampiran as $l) <a href="{{ route('lampiran', $l) }}" target="_blank">{{ $l->nama_syarat }}</a> @endforeach</p>
    <form method="post" action="{{ route('antrean.proses', $p->id) }}">
        @csrf
        <input name="catatan" placeholder="Catatan (wajib kalau ditolak)">
        <button name="aksi" value="disetujui">Setujui</button>
        <button name="aksi" value="ditolak">Tolak</button>
    </form>
@empty
    <p>Tidak ada pengajuan yang menunggu.</p>
@endforelse
@if ($selesai->isNotEmpty())
    <h2>Surat terbit</h2>
    @foreach ($selesai as $s)
        <p>{{ $s->nomor_surat }}: {{ $s->penduduk->nama }} <a href="{{ route('surat.pdf', $s) }}" target="_blank">Buka PDF</a></p>
    @endforeach
@endif
@endsection
