@extends('layout')
@section('lebar', '40rem')
@section('isi')
<h2>Halo, {{ auth()->user()->name }}</h2>
<p>Pilih yang ingin Anda kerjakan.</p>
<ul>
    @if (auth()->user()->role === 'admin')
        <li><a href="{{ route('penduduk.index') }}">Kelola data penduduk</a></li>
        <li><a href="{{ route('akun.index') }}">Kelola akun</a></li>
        <li><a href="{{ route('jenis.index') }}">Atur jenis surat</a></li>
    @elseif (auth()->user()->role === 'warga')
        <li><a href="{{ route('surat.index') }}">Ajukan surat atau cek status</a></li>
    @else
        <li><a href="{{ route('antrean') }}">Periksa pengajuan masuk</a></li>
    @endif
</ul>
@endsection
