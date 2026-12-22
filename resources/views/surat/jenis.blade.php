@extends('layout')
@section('lebar', '40rem')
@section('isi')
<h2>Jenis surat</h2>
@foreach ($data as $j)
    <form method="post" action="{{ route('jenis.update', $j) }}">
        @csrf
        <h3>{{ $j->nama }}</h3>
        <label>Syarat, pisahkan dengan koma <input name="syarat" value="{{ implode(', ', $j->syarat ?? []) }}" placeholder="KTP, Kartu Keluarga"></label>
        <label><input type="checkbox" name="butuh_rt_rw" value="1" style="width:auto" @checked($j->butuh_rt_rw)> Perlu persetujuan RT/RW</label>
        <button>Simpan</button>
    </form>
@endforeach
@endsection
