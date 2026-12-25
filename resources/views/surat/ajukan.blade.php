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
    @if ($jenis->kode === 'SKU')
        @foreach (['bidang_usaha' => 'Bidang usaha (contoh: Ternak ayam)', 'alamat_usaha' => 'Alamat usaha', 'lama_usaha' => 'Lama usaha (contoh: 5 Tahun)'] as $f => $t)
            <label>{{ $t }} <input name="{{ $f }}" value="{{ old($f) }}" required></label>
        @endforeach
    @endif
    @if ($jenis->kode === 'SKTM')
        @php $saya = auth()->user()->penduduk; @endphp
        <label>Surat ini untuk
            <select name="anak_id">
                <option value="">Saya sendiri</option>
                @foreach (\App\Models\Penduduk::where('no_kk', $saya->no_kk)->whereKeyNot($saya->id)->where('tanggal_lahir', '>', $saya->tanggal_lahir)->get() as $a)
                    <option value="{{ $a->id }}" @selected(old('anak_id') == $a->id)>Anak saya: {{ $a->nama }}</option>
                @endforeach
            </select>
        </label>
    @endif
    <label>Ditandatangani oleh
        <select name="ttd" required>
            <option value="">-- Pilih --</option>
            <option value="kades" @selected(old('ttd') === 'kades')>Kepala Desa</option>
            <option value="sekdes" @selected(old('ttd') === 'sekdes')>Sekretaris Desa</option>
        </select>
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
