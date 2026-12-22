@extends('layout')
@section('lebar', '32rem')
@section('isi')
<h2>{{ $jenis->nama }}</h2>
<form method="post" action="{{ route('surat.store', $jenis) }}" enctype="multipart/form-data">
    @csrf
    <label>Keperluan <textarea name="keperluan" rows="3" style="width:100%" required>{{ old('keperluan') }}</textarea></label>
    @foreach ($syarat as $i => $nama)
        <label>{{ $nama }} (JPG, PNG, atau PDF, maks. 2 MB) <input type="file" name="berkas[{{ $i }}]" required></label>
    @endforeach
    <button>Kirim pengajuan</button>
</form>
@endsection
