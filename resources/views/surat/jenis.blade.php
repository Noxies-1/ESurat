@extends('layout')
@section('lebar', '52rem')
@section('polos')
@foreach ($data as $j)
    <div class="kartu">
    <form method="post" action="{{ route('jenis.update', $j) }}">
        @csrf
        <h3><span class="badge ok">{{ $j->kode }}</span> {{ $j->nama }}</h3>
        <label>Syarat, pisahkan dengan koma <input name="syarat" value="{{ implode(', ', $j->syarat ?? []) }}" placeholder="KTP, Kartu Keluarga"></label>
        <label><input type="checkbox" name="butuh_rt_rw" value="1" style="width:auto" @checked($j->butuh_rt_rw)> Perlu persetujuan RT/RW</label>
        <button>Simpan</button>
    </form>
    </div>
@endforeach
@endsection
