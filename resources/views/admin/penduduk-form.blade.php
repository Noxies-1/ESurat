@extends('layout')
@section('lebar', '32rem')
@section('isi')
<h2>{{ $p->exists ? 'Ubah' : 'Tambah' }} penduduk</h2>
<form method="post" action="{{ $p->exists ? route('penduduk.update', $p) : route('penduduk.store') }}">
    @csrf
    @if ($p->exists) @method('PUT') @endif
    <div class="dua">
    @foreach (['nik' => 'NIK', 'no_kk' => 'Nomor KK', 'nama' => 'Nama', 'tempat_lahir' => 'Tempat lahir', 'tanggal_lahir' => 'Tanggal lahir', 'alamat' => 'Alamat', 'rt' => 'RT', 'rw' => 'RW', 'agama' => 'Agama', 'pekerjaan' => 'Pekerjaan'] as $f => $label)
        <label>{{ $label }} <input name="{{ $f }}" type="{{ $f === 'tanggal_lahir' ? 'date' : 'text' }}" value="{{ old($f, $p->$f) }}"></label>
    @endforeach
    <label>Status perkawinan
        <select name="status_perkawinan" required>
            <option value="">-- Pilih status --</option>
            @foreach (['BELUM KAWIN', 'KAWIN', 'CERAI HIDUP', 'CERAI MATI'] as $s)
                <option @selected(strtoupper(old('status_perkawinan', $p->status_perkawinan ?? '')) === $s)>{{ $s }}</option>
            @endforeach
        </select>
    </label>
    <label>Jenis kelamin
        <select name="jenis_kelamin">
            <option value="L">Laki-laki</option>
            <option value="P" @selected(old('jenis_kelamin', $p->jenis_kelamin) === 'P')>Perempuan</option>
        </select>
    </label>
    </div>
    <p id="info-nik" aria-live="polite"></p>
    <label style="font-weight:400"><input type="checkbox" name="sesuai_dokumen" value="1" @checked(old('sesuai_dokumen'))>NIK/No KK di dokumen asli memang berbeda dari format (misalnya warga pindahan)</label>
    <div style="display:flex;justify-content:flex-end;gap:.75rem;border-top:1px solid #e5e7eb;padding-top:1rem">
        <a href="{{ route('penduduk.index') }}" class="batal">✕ Batal</a>
        <button style="width:auto;margin:0;padding:.7rem 1.6rem">✓ Simpan</button>
    </div>
</form>
<script>
(() => {
    const el = (n) => document.querySelector(`[name="${n}"]`);
    const nik = el('nik'), lahir = el('tanggal_lahir'), jk = el('jenis_kelamin'), info = document.getElementById('info-nik');
    nik.maxLength = 16;
    nik.inputMode = 'numeric';
    nik.placeholder = '320302 + DDMMYY + 4 digit';

    // 12 digit awal: kode wilayah + tanggal lahir (perempuan: tanggal + 40)
    const awalan = () => {
        if (!lahir.value) return '';
        const [y, m, d] = lahir.value.split('-');
        const tgl = String(Number(d) + (jk.value === 'P' ? 40 : 0)).padStart(2, '0');
        return '320302' + tgl + m + y.slice(2);
    };

    const periksa = () => {
        const a = awalan(), v = nik.value;
        let pesan = 'Format: 320302 (Warungkondang), tanggal lahir 6 digit, nomor urut 4 digit.';
        if (v && !/^\d{16}$/.test(v)) pesan = `NIK harus 16 angka, sekarang ${v.length}.`;
        else if (v && a && v.slice(6, 12) !== a.slice(6)) pesan = 'Perhatian: tanggal lahir di NIK tidak cocok. Periksa lagi KTP/KK.';
        else if (v && !v.startsWith('320302')) pesan = 'Info: NIK ini terbit di luar Warungkondang (misalnya warga pindahan). Centang kotak di bawah jika sesuai dokumen asli.';
        info.textContent = pesan;
    };
    const isiOtomatis = () => {
        const a = awalan(), v = nik.value;
        // ganti 12 digit awal, nomor urut tetap dipertahankan
        if (a && (v === '' || v.startsWith('320302'))) nik.value = a + v.slice(12);
        periksa();
    };

    lahir.addEventListener('change', isiOtomatis);
    jk.addEventListener('change', isiOtomatis);
    nik.addEventListener('input', periksa);
    const kk = el('no_kk');
    kk.maxLength = 16;
    kk.inputMode = 'numeric';
    kk.placeholder = '320302 + DDMMYY terbit + 4 digit';
    if (kk.value === '') kk.value = '320302';

    periksa();
})();
</script>
@endsection
