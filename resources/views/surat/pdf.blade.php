@php
    $kode = $p->jenis->kode;
    $sekdes = ($d['ttd'] ?? 'kades') === 'sekdes';
    $pejabat = config($sekdes ? 'desa.sekretaris_desa' : 'desa.kepala_desa');
    $logo = public_path(config('desa.logo'));
    $tgl = fn ($t) => $t->locale('id')->translatedFormat('d F Y');
    $orang = fn ($o) => [
        'Nama' => mb_strtoupper($o['nama']), 'NIK' => $o['nik'],
        'Tempat/Tanggal lahir' => $o['tempat_lahir'].', '.$o['tanggal_lahir'],
        'Jenis Kelamin' => $o['jenis_kelamin'] === 'L' ? 'Laki-Laki' : 'Perempuan',
        'Status Perkawinan' => ucwords(strtolower($o['status_perkawinan'] ?? '-')),
        'Agama' => $o['agama'] ?? '-', 'Pekerjaan' => $o['pekerjaan'] ?? '-',
        'Alamat' => $o['alamat'].' RT. '.$o['rt'].' RW. '.$o['rw'].' Desa Sukamulya Kec. Warungkondang Kabupaten Cianjur',
    ];
    // SKTM: jenis kelamin di atas tempat/tanggal lahir, sesuai contoh desa
    $urut = fn ($o) => $kode !== 'SKTM' ? $orang($o) : collect(['Nama', 'NIK', 'Jenis Kelamin', 'Tempat/Tanggal lahir', 'Status Perkawinan', 'Agama', 'Pekerjaan', 'Alamat'])
        ->mapWithKeys(fn ($k) => [$k === 'Tempat/Tanggal lahir' ? 'Tempat, tanggal Lahir' : $k => $orang($o)[$k]])->all();
    $penduduk = 'Yang bersangkutan adalah benar penduduk Desa Sukamulya Kecamatan Warungkondang Kabupaten Cianjur yang bertempat tinggal/berdomisili di alamat tersebut diatas.';
@endphp
<style>
    @page { margin: 1.2cm 1.8cm; }
    body { font-family: 'Times New Roman', serif; font-size: 11.5pt; line-height: 1.15; }
    p { margin: 6px 0; text-align: justify; }
    table { width: 100%; border-collapse: collapse; }
    td { vertical-align: top; padding: 0 0 1px; }
    .tengah, p.tengah { text-align: center; }
    .usaha td, .usaha th { border: 1px solid #000; padding: 5px; }
</style>
<div style="border-bottom: 3px double #000; padding-bottom: 6px; position: relative" class="tengah">
    @if (is_file($logo))
        <img src="data:image/png;base64,{{ base64_encode(file_get_contents($logo)) }}" style="position: absolute; left: 0; top: 0; width: 75px">
    @endif
    <span style="font-size: 13pt">PEMERINTAH KABUPATEN CIANJUR<br>KECAMATAN WARUNGKONDANG</span><br>
    <strong style="font-size: 16pt">{{ $sekdes ? 'SEKRETARIAT' : 'KEPALA' }} DESA SUKAMULYA</strong><br>
    <small>Alamat: {{ config('desa.alamat_kop') }}<br>e-mail: {{ config('desa.email') }}</small>
</div>
<p class="tengah"><strong><u>{{ mb_strtoupper($p->jenis->nama) }}</u></strong><br>NOMOR : {{ $p->nomor_surat }}</p>
<p>Yang bertanda tangan di bawah ini :</p>
<table>
    <tr><td style="width: 33%">Nama</td><td style="width: 3%">:</td><td><strong>{{ $pejabat }}</strong></td></tr>
    <tr><td>Jabatan</td><td>:</td><td>{{ $sekdes ? 'SEKRETARIS DESA' : 'KEPALA DESA' }}</td></tr>
</table>
<p>Dengan ini menerangkan bahwa :</p>
<table>
    @foreach ($urut($d) as $k => $isi)
        <tr><td style="width: 33%">{{ $k }}</td><td style="width: 3%">:</td><td>@if ($k === 'Nama') <strong>{{ $isi }}</strong> @else {{ $isi }} @endif</td></tr>
    @endforeach
</table>
@if (! empty($d['anak']))
    <p>Nama tersebut diatas adalah benar orangtua dari :</p>
    <table>
        @foreach ($urut($d['anak']) as $k => $isi)
            <tr><td style="width: 33%">{{ $k }}</td><td style="width: 3%">:</td><td>@if ($k === 'Nama') <strong>{{ $isi }}</strong> @else {{ $isi }} @endif</td></tr>
        @endforeach
    </table>
@endif
@if ($kode === 'SKU')
    <p>{{ $penduduk }} Catatan administrasi / RT / RW mempunyai usaha yang bergerak di bidang :</p>
    <table class="usaha">
        <tr><th>No</th><th>BIDANG USAHA</th><th>ALAMAT USAHA</th><th>LAMA USAHA</th></tr>
        <tr><td>1</td><td>{{ mb_strtoupper($d['bidang_usaha'] ?? '-') }}</td><td>{{ $d['alamat_usaha'] ?? '-' }}</td><td class="tengah">{{ $d['lama_usaha'] ?? '-' }}</td></tr>
    </table>
@elseif ($kode === 'SKTM')
    <p>{{ $penduduk }} Keterangan ini dibuat dengan pertimbangan berdasarkan pengakuan yang bersangkutan tergolong keluarga miskin/tidak mampu.</p>
@else
    <p>{{ $penduduk }} {{ $d['isi'] ?? '' }}</p>
@endif
<p>Surat Keterangan ini dibuat dalam rangka untuk keperluan:</p>
<p class="tengah"><strong>{{ mb_strtoupper($p->keperluan) }}</strong></p>
<p>Berlaku sampai dengan tanggal: &nbsp; {{ $tgl($p->tanggal_surat->copy()->addMonthNoOverflow()) }}<br>
Demikian surat keterangan ini dibuat dan diberikan kepada yang bersangkutan untuk dipergunakan sebagaimana mestinya.</p>
<table style="margin-top: 18px" class="tengah">
    <tr>
        <td style="width: 45%">
            @if ($kode === 'SKD') <br><br>Yang Bersangkutan<br><br><br><br><br><strong><u>{{ mb_strtoupper($d['nama']) }}</u></strong><br>@endif
            @if ($kode !== 'SKD') <img src="{{ $qr }}" width="85"> @endif
        </td>
        <td>
            Sukamulya, {{ $tgl($p->tanggal_surat) }}<br>
            @if ($sekdes) a.n. KEPALA DESA SUKAMULYA<br>SEKRETARIAT DESA SUKAMULYA @else KEPALA DESA SUKAMULYA @endif
            <br><br><br><br><br><br>
            <strong><u>{{ $pejabat }}</u></strong>
            <br><strong>{{ $sekdes ? config('desa.nomor_induk_sekdes') : '-' }}</strong>
        </td>
    </tr>
</table>
@if ($kode === 'SKD')
    <div class="tengah" style="margin-top: 14px"><img src="{{ $qr }}" width="85"></div>
@endif
