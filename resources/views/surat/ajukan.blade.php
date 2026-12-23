@extends('layout')
@section('lebar', '36rem')
@section('isi')
<h2>Ajukan Surat Baru</h2>
<label>Jenis surat
    <select onchange="location.href = this.value">
        @foreach (\App\Models\JenisSurat::where('aktif', true)->get() as $j)
            <option value="{{ route('surat.create', $j) }}" @selected($j->is($jenis))>{{ $j->nama }}</option>
        @endforeach
    </select>
</label>
<form method="post" action="{{ route('surat.store', $jenis) }}" enctype="multipart/form-data">
    @csrf
    <label>Keperluan
        <textarea name="keperluan" rows="4" placeholder="Jelaskan untuk keperluan apa surat ini dibutuhkan" required>{{ old('keperluan') }}</textarea>
    </label>
    @foreach ($syarat as $i => $nama)
        <label>{{ $nama }} <small>(JPG, PNG, atau PDF, maks. 2 MB)</small> <input type="file" name="berkas[{{ $i }}]" accept=".jpg,.jpeg,.png,.pdf" required></label>
    @endforeach
    <div class="alat" style="justify-content:flex-start">
        <button style="width:auto;margin:0">Kirim Pengajuan</button>
        <a href="{{ route('surat.index') }}" class="batal">✕ Batal</a>
    </div>
</form>
@endsection
