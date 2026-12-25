@extends('layout')
@section('lebar', '36rem')
@section('isi')
<h2>Tambah Jenis Surat</h2>
<form method="post" action="{{ route('jenis.store') }}">
    @csrf
    <label>Jenis surat
        <select name="pilihan" required onchange="document.getElementById('lain').hidden = this.value !== 'lain'">
            <option value="">-- Pilih surat --</option>
            @foreach ($pilihan as $kode => [$nama])
                @unless ($ada->contains($kode)) <option value="{{ $kode }}">{{ $nama }}</option> @endunless
            @endforeach
            <option value="lain" @selected(old('pilihan') === 'lain')>Lainnya (ketik sendiri)</option>
        </select>
    </label>
    <div id="lain" class="dua" @if (old('pilihan') !== 'lain') hidden @endif>
        <label>Nama surat <input name="nama" value="{{ old('nama') }}"></label>
        <label>Kode singkat <input name="kode" value="{{ old('kode') }}"></label>
    </div>
    <div class="alat" style="justify-content:flex-end">
        <a class="batal" href="{{ route('jenis.index') }}">✕ Batal</a>
        <button style="width:auto;margin:0">+ Tambah</button>
    </div>
</form>
@endsection
