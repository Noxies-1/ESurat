<style>
    body { font-family: 'Times New Roman', serif; font-size: 12pt; margin: 1.5cm; line-height: 1.5; }
    .tengah { text-align: center; }
    td { vertical-align: top; padding-right: 8px; }
</style>
@php $logo = public_path(config('desa.logo')); @endphp
<div class="tengah" style="border-bottom: 3px double #000; padding-bottom: 6px; position: relative">
    @if (is_file($logo))
        <img src="data:image/png;base64,{{ base64_encode(file_get_contents($logo)) }}" style="position: absolute; left: 0; top: 0; width: 70px">
    @endif
    <strong>PEMERINTAH KABUPATEN CIANJUR</strong><br>
    <strong>KECAMATAN WARUNGKONDANG</strong><br>
    <strong style="font-size: 16pt">DESA SUKAMULYA</strong>
    @if (config('desa.alamat')) <br><small>{{ config('desa.alamat') }}</small> @endif
</div>
<p class="tengah"><strong><u>{{ strtoupper($p->jenis->nama) }}</u></strong><br>Nomor: {{ $p->nomor_surat }}</p>
<p>Yang bertanda tangan di bawah ini Kepala Desa Sukamulya menerangkan bahwa:</p>
<table>
    @foreach (['Nama' => $d['nama'], 'NIK' => $d['nik'], 'Tempat/tanggal lahir' => $d['tempat_lahir'].', '.$d['tanggal_lahir'], 'Jenis kelamin' => $d['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan', 'Pekerjaan' => $d['pekerjaan'] ?? '-', 'Alamat' => $d['alamat'].', RT '.$d['rt'].' RW '.$d['rw']] as $label => $isi)
        <tr><td>{{ $label }}</td><td>:</td><td>{{ $isi }}</td></tr>
    @endforeach
</table>
<p>{{ [
    'SKD' => 'Nama tersebut benar berdomisili di Desa Sukamulya pada alamat di atas.',
    'SKU' => 'Nama tersebut benar warga Desa Sukamulya dan memiliki usaha sebagaimana disampaikan dalam permohonannya.',
    'SKTM' => 'Nama tersebut benar warga Desa Sukamulya yang tergolong keluarga tidak mampu.',
    'SP' => 'Surat pengantar ini diberikan untuk mengurus keperluan tersebut pada instansi terkait.',
][$p->jenis->kode] ?? '' }}</p>
<p>Keperluan: {{ $p->keperluan }}</p>
<p>Demikian surat ini dibuat untuk dipergunakan sebagaimana mestinya.</p>
<table style="width: 100%; margin-top: 30px">
    <tr>
        <td style="width: 55%"><img src="{{ $qr }}" width="100"><br><small>Pindai untuk cek keaslian</small></td>
        <td class="tengah">Sukamulya, {{ $p->tanggal_surat->format('d-m-Y') }}<br>Kepala Desa<br><br><br><br><strong>{{ config('desa.kepala_desa') ?: '(........................)' }}</strong></td>
    </tr>
</table>
<p class="tengah" style="color: #999">CONTOH, format sementara</p>
