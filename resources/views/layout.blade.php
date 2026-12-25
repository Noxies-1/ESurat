<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Surat Desa Sukamulya</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap">
    <style>
        :root { --hijau: #047857; --garis: #e5e7eb; --teks: #1f2937; --abu: #6b7280; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; font: 15px/1.6 Figtree, system-ui, sans-serif; color: var(--teks); background: linear-gradient(135deg, #ecfdf5, #fff 45%, #eff6ff); }
        .lebar { max-width: 64rem; margin: auto; padding: 0 1rem; }
        header, .judul { background: #fff; border-bottom: 1px solid var(--garis); }
        header .lebar { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem 1.5rem; min-height: 3.8rem; }
        header img { height: 36px; }
        nav { display: flex; flex-wrap: wrap; gap: 1.5rem; margin-right: auto; }
        nav a { color: var(--abu); text-decoration: none; padding: 1rem 0; font-weight: 500; border-bottom: 2px solid transparent; }
        nav a.aktif { color: var(--teks); border-color: var(--hijau); }
        header form { margin-left: auto; }
        header form button { width: auto; margin: 0; padding: .35rem .9rem; background: #fff; color: var(--teks); border: 1px solid var(--garis); }
        .judul { padding: .9rem 0; font-size: 1.15rem; font-weight: 600; }
        main { max-width: @yield('lebar', '28rem'); margin: 2rem auto; padding: 0 1rem; }
        .panel, .isi, .kartu { background: #fff; border-radius: 14px; box-shadow: 0 2px 10px rgba(0,0,0,.07); padding: 1.5rem; }
        .kartu { margin-bottom: 1rem; }
        h2 { font-size: 1.25rem; margin: 0 0 1rem; } h2:not(:first-child) { margin-top: 2rem; } h3 { margin: 0 0 .5rem; font-size: 1.05rem; }
        a { color: var(--hijau); }
        label { display: block; font-weight: 500; }
        input, select, textarea { display: block; width: 100%; margin: .3rem 0 1rem; padding: .7rem .85rem; font: inherit; border: 1px solid #d1d5db; border-radius: 10px; background: #fff; }
        input[type=checkbox] { display: inline; width: auto; margin-right: .4rem; }
        button { width: 100%; margin: .3rem 0 1rem; padding: .75rem 1rem; font: 600 1rem Figtree, sans-serif; color: #fff; background: var(--hijau); border: 0; border-radius: 10px; cursor: pointer; }
        button[value=ditolak] { background: #dc2626; }
        :focus-visible { outline: 3px solid #34d399; outline-offset: 2px; }
        ul { padding-left: 1.2rem; }
        .tabel { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: .7rem; border-bottom: 1px solid #f3f4f6; }
        th { background: #f9fafb; color: var(--abu); font-weight: 500; }
        td form { display: inline; } td button { width: auto; margin: 0 .2rem 0 0; padding: .3rem .7rem; font-size: .85rem; }
        .pesan, p.error { padding: .7rem 1rem; border-radius: 10px; } .pesan { background: #d1fae5; } p.error { background: #fee2e2; } .error { color: #b91c1c; }
        .tahap { display: flex; gap: 4px; padding: 0; margin: .6rem 0; list-style: none; }
        .tahap li { flex: 1; text-align: center; font-size: .75rem; padding-top: .4rem; border-top: 5px solid var(--garis); color: var(--abu); }
        .tahap li.lewat { border-color: var(--hijau); color: var(--teks); font-weight: 600; }
        .alat { display: flex; flex-wrap: wrap; gap: .8rem; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
        .alat form { display: flex; gap: .5rem; } .alat input, .alat button { margin: 0; }
        .tombol, summary { display: inline-block; padding: .6rem 1.1rem; border-radius: 10px; background: var(--hijau); color: #fff; font-weight: 600; text-decoration: none; cursor: pointer; }
        .kecil { padding: .3rem .8rem; font-size: .85rem; background: #ecfdf5; color: var(--hijau); }
        .badge { display: inline-block; padding: .15rem .7rem; border-radius: 99px; font-size: .8rem; font-weight: 600; background: #fef3c7; color: #b45309; }
        .badge.ok { background: #d1fae5; color: #047857; } .badge.no { background: #fee2e2; color: #b91c1c; }
        .avatar { display: inline-block; width: 2rem; height: 2rem; line-height: 2rem; margin-right: .5rem; text-align: center; border-radius: 50%; background: #dbeafe; color: #1d4ed8; font-weight: 700; }
        .dua { display: grid; grid-template-columns: repeat(auto-fit, minmax(14rem, 1fr)); gap: 0 1rem; }
        tbody tr:hover { background: #f9fafb; }
        .batal { padding: .7rem 1.6rem; border: 1px solid #d1d5db; border-radius: 10px; background: #fff; color: #374151; font-weight: 600; text-decoration: none; transition: .15s; }
        .batal:hover { border-color: #dc2626; background: #fef2f2; color: #b91c1c; }
        footer { margin-top: 3rem; background: #fff; border-top: 3px solid; border-image: linear-gradient(90deg, #059669, #0ea5e9, #fbbf24) 1; color: var(--abu); font-size: .9rem; }
        footer .lebar { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 1.5rem; padding-top: 1.5rem; padding-bottom: 1.5rem; }
        footer .lebar > div { max-width: 24rem; }
    </style>
</head>
<body>
@auth
    <header>
        <div class="lebar">
            <img src="{{ asset(config('desa.logo')) }}" alt="Lambang Kabupaten Cianjur">
            <nav>
                @unless (auth()->user()->wajib_ganti_password)
                    @php
                        $menu = ['dashboard' => 'Dashboard'] + match (auth()->user()->role) {
                            'admin' => ['antrean' => 'Kelola Surat', 'penduduk.index' => 'Data Warga', 'akun.index' => 'Akun', 'jenis.index' => 'Jenis Surat'],
                            'warga' => ['surat.index' => 'Surat Saya'],
                            default => [],
                        };
                    @endphp
                    @foreach ($menu as $rute => $nama)
                        <a href="{{ route($rute) }}" @class(['aktif' => request()->routeIs($rute)])>{{ $nama }}</a>
                    @endforeach
                @endunless
            </nav>
            <span>{{ auth()->user()->name }}</span>
            <form method="post" action="{{ route('logout') }}">@csrf <button>Keluar</button></form>
        </div>
    </header>
    @isset($menu)
        <div class="judul"><div class="lebar">{{ $menu[request()->route()?->getName()] ?? 'Layanan Surat' }}</div></div>
    @endisset
@endauth
<main>
    @if (session('pesan')) <p class="pesan">{{ session('pesan') }}</p> @endif
    @foreach ($errors->all() as $error) <p class="error">{{ $error }}</p> @endforeach
    @hasSection('polos') @yield('polos') @else <div class="isi">@yield('isi')</div> @endif
</main>
@auth
    <footer>
        <div class="lebar">
            <div><strong>Pemerintah Desa Sukamulya</strong><br><em>“Sugih Mukti”, makmur dalam kesejahteraan dan budi pekerti</em></div>
            <div><strong>Kantor Desa</strong><br>{{ config('desa.alamat') }}<br>{{ config('desa.telepon') }}<br>{{ config('desa.email') }}</div>
        </div>
    </footer>
@endauth
</body>
</html>
