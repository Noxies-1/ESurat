<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Surat Desa Sukamulya</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600&family=Source+Serif+4:wght@700&display=swap">
    <style>
        :root { --hijau: #175c3a; --tua: #0f3d27; --emas: #d9a520; --latar: #f1f5f2; --garis: #d3ded7; --teks: #1b2a21; }
        * { box-sizing: border-box; }
        body { margin: 0; font: 16px/1.6 'Public Sans', system-ui, sans-serif; background: var(--latar); color: var(--teks); }
        header { background: var(--tua); border-bottom: 4px solid var(--emas); color: #fff; }
        .atas { max-width: 64rem; margin: auto; padding: .8rem 1rem; display: flex; flex-wrap: wrap; align-items: center; gap: .5rem 1.5rem; }
        .merek { font: 700 1.4rem 'Source Serif 4', Georgia, serif; margin-right: auto; }
        .merek small { display: block; font: 400 .8rem 'Public Sans', sans-serif; opacity: .8; }
        nav { display: flex; flex-wrap: wrap; gap: .3rem; }
        nav a { color: #fff; text-decoration: none; padding: .4rem .8rem; border-radius: 6px; }
        nav a:hover, nav a.aktif { background: rgba(255,255,255,.16); }
        header form button { background: transparent; border: 1px solid #fff; margin: 0; width: auto; padding: .35rem .9rem; }
        main { max-width: @yield('lebar', '26rem'); margin: 2rem auto; padding: 1.8rem; background: #fff; border: 1px solid var(--garis); border-radius: 12px; }
        h2, h3 { font-family: 'Source Serif 4', Georgia, serif; line-height: 1.3; margin: 0 0 1rem; }
        h2:not(:first-child) { margin-top: 2rem; }
        h3 { margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--garis); }
        a { color: var(--hijau); }
        label { display: block; font-weight: 600; }
        input, select, textarea { display: block; width: 100%; margin: .3rem 0 1rem; padding: .65rem .8rem; font: inherit; font-weight: 400; border: 1px solid #b7c6bc; border-radius: 8px; background: #fff; }
        input[type=checkbox] { display: inline; width: auto; margin-right: .4rem; }
        button { width: 100%; margin: .3rem 0 1rem; padding: .7rem 1rem; font: 600 1rem 'Public Sans', sans-serif; color: #fff; background: var(--hijau); border: 0; border-radius: 8px; cursor: pointer; }
        button:hover { filter: brightness(1.15); }
        button[value=ditolak] { background: #a12b1f; }
        :focus-visible { outline: 3px solid var(--emas); outline-offset: 2px; }
        ul { list-style: none; padding: 0; }
        li a { display: block; padding: .8rem 1rem; margin-bottom: .5rem; border: 1px solid var(--garis); border-left: 5px solid var(--hijau); border-radius: 8px; text-decoration: none; font-weight: 600; }
        li a:hover { background: var(--latar); }
        .tabel { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: .65rem; border-bottom: 1px solid var(--garis); }
        th { background: var(--latar); }
        td form { display: inline; }
        td button { width: auto; margin: 0 .2rem 0 0; padding: .3rem .7rem; font-size: .85rem; }
        .pesan, p.error { padding: .7rem 1rem; border-radius: 8px; }
        .pesan { background: #e1f2e7; }
        p.error { background: #fbeae8; }
        .error { color: #a12b1f; }
        @media (max-width: 40rem) { main { margin: 1rem .75rem; padding: 1.2rem; } }
    </style>
</head>
<body>
<header>
    <div class="atas">
        <div class="merek">E-Surat Sukamulya<small>Layanan surat desa</small></div>
        @auth
            @if (! auth()->user()->wajib_ganti_password)
                <nav>
                    @php
                        $menu = ['dashboard' => 'Beranda'] + match (auth()->user()->role) {
                            'admin' => ['penduduk.index' => 'Penduduk', 'akun.index' => 'Akun', 'jenis.index' => 'Jenis surat'],
                            'warga' => ['surat.index' => 'Surat saya'],
                            default => ['antrean' => 'Pengajuan masuk'],
                        };
                    @endphp
                    @foreach ($menu as $rute => $nama)
                        <a href="{{ route($rute) }}" @class(['aktif' => request()->routeIs($rute)])>{{ $nama }}</a>
                    @endforeach
                </nav>
            @endif
            <form method="post" action="{{ route('logout') }}">@csrf <button>Keluar</button></form>
        @endauth
    </div>
</header>
<main>
    @if (session('pesan'))
        <p class="pesan">{{ session('pesan') }}</p>
    @endif
    @foreach ($errors->all() as $error)
        <p class="error">{{ $error }}</p>
    @endforeach
    @yield('isi')
</main>
</body>
</html>
