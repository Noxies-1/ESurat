@extends('layout')
@section('lebar', '40rem')
@section('isi')
<h2>Edit {{ $j->nama }}</h2>
<form method="post" action="{{ route('jenis.update', $j) }}">
    @csrf
    <label>Syarat, pisahkan dengan koma <input name="syarat" value="{{ old('syarat', implode(', ', $j->syarat ?? [])) }}" required></label>
    @unless (in_array($j->kode, ['SKD', 'SKU', 'SKTM']))
        <label>Kalimat isi surat <textarea name="isi" rows="4">{{ old('isi', $j->isi) }}</textarea></label>
        <div class="dua">
            <label>Kode klasifikasi nomor <input name="klasifikasi" value="{{ old('klasifikasi', $j->klasifikasi) }}" placeholder="tanyakan ke desa"></label>
            <label>Kode bidang <input name="bidang" value="{{ old('bidang', $j->bidang) }}" placeholder="Pem / KS"></label>
        </div>
    @endunless
    <label style="font-weight:400"><input type="checkbox" name="aktif" value="1" @checked($j->aktif)>Aktif (muncul di pilihan warga)</label>
    <div class="alat" style="justify-content:flex-end">
        <a class="batal" href="{{ route('jenis.index') }}">✕ Batal</a>
        <button style="width:auto;margin:0">✓ Simpan</button>
    </div>
</form>
@endsection
