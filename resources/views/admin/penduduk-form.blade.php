@extends('layout')
@section('lebar', '32rem')
@section('isi')
<h2>{{ $p->exists ? 'Ubah' : 'Tambah' }} penduduk</h2>
<form method="post" action="{{ $p->exists ? route('penduduk.update', $p) : route('penduduk.store') }}">
    @csrf
    @if ($p->exists) @method('PUT') @endif
    <div class="dua">
    @foreach (['nik' => 'NIK', 'no_kk' => 'Nomor KK', 'nama' => 'Nama', 'tempat_lahir' => 'Tempat lahir', 'tanggal_lahir' => 'Tanggal lahir', 'alamat' => 'Alamat', 'rt' => 'RT', 'rw' => 'RW', 'agama' => 'Agama', 'pekerjaan' => 'Pekerjaan', 'status_perkawinan' => 'Status perkawinan'] as $f => $label)
        <label>{{ $label }} <input name="{{ $f }}" type="{{ $f === 'tanggal_lahir' ? 'date' : 'text' }}" value="{{ old($f, $p->$f) }}"></label>
    @endforeach
    <label>Jenis kelamin
        <select name="jenis_kelamin">
            <option value="L">Laki-laki</option>
            <option value="P" @selected(old('jenis_kelamin', $p->jenis_kelamin) === 'P')>Perempuan</option>
        </select>
    </label>
    </div>
    <button>Simpan</button>
</form>
@endsection
