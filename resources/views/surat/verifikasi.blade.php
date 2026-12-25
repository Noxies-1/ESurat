<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Surat</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap">
    <style>
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; font: 16px/1.5 Inter, system-ui, sans-serif; background: #f2f5fd; color: #111827; }
        .kartu { box-sizing: border-box; width: calc(100% - 1.5rem); max-width: 28rem; padding: 2rem 1.5rem 2.5rem; background: #fff; border-radius: 12px; box-shadow: 0 10px 30px rgba(30,41,99,.06); }
        h1 { margin: 0 0 1.5rem; text-align: center; font-size: 1.25rem; font-weight: 400; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: .75rem .5rem; border-bottom: 1px solid #e5e7eb; }
        td + td { text-align: center; font-weight: 700; overflow-wrap: anywhere; }
        .status { display: inline-block; padding: .2rem .7rem; border-radius: 6px; color: #fff; background: #4cc75a; }
        .lewat { background: #d97706; }
        .gagal { text-align: center; color: #b91c1c; }
    </style>
</head>
<body>
<main class="kartu">
    <h1>Verifikasi Surat</h1>
    @if ($p)
        @php $lewat = $p->tanggal_surat->copy()->addMonthNoOverflow()->endOfDay()->isPast(); @endphp
        <table>
            @foreach (['Nomor' => $p->nomor_surat, 'Jenis Surat' => trim(str_replace(['Surat Keterangan', 'Surat'], '', $p->jenis->nama)).' ('.$p->jenis->kode.')', 'Desa' => 'Sukamulya', 'Kecamatan' => 'Warungkondang', 'Kabupaten' => 'Cianjur'] as $k => $v)
                <tr><td>{{ $k }}</td><td>{{ $v }}</td></tr>
            @endforeach
            <tr><td>Status</td><td><span @class(['status', 'lewat' => $lewat])>{{ $lewat ? 'Masa berlaku habis' : 'Terverifikasi' }}</span></td></tr>
        </table>
    @else
        <p class="gagal"><strong>Surat tidak ditemukan.</strong><br>Konfirmasikan ke kantor Desa Sukamulya.</p>
    @endif
</main>
</body>
</html>
