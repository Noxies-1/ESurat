@extends('layout')
@section('isi')
@if ($p)
    <h2>Surat terdaftar</h2>
    <p>{{ $p->jenis->nama }}<br>Nomor: {{ $p->nomor_surat }}<br>Tanggal: {{ $p->tanggal_surat->format('d-m-Y') }}<br>
    Atas nama: {{ collect(explode(' ', $p->data_tambahan['nama']))->map(fn ($k) => mb_substr($k, 0, 1).'***')->implode(' ') }}</p>
    <p>Cocokkan data ini dengan surat yang Anda pegang.</p>
@else
    <p class="error">Surat tidak ditemukan. Jangan terima sebelum dikonfirmasi ke kantor desa.</p>
@endif
@endsection
