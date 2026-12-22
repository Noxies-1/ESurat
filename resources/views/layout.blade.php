<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Surat Desa Sukamulya</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #eef3ef; color: #17271d; margin: 0; }
        main { max-width: @yield('lebar', '24rem'); margin: 2rem auto; padding: 1.5rem; background: #fff; border-top: 6px solid #1f6b45; }
        input, select, button { box-sizing: border-box; width: 100%; padding: .6rem; margin: .3rem 0 1rem; font: inherit; }
        button { background: #1f6b45; color: #fff; border: 0; cursor: pointer; }
        td button { width: auto; margin: 0; padding: .3rem .6rem; }
        nav a { margin-right: 1rem; }
        a { color: #1f6b45; }
        .tabel { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: .5rem; border-bottom: 1px solid #d5ded8; }
        td form { display: inline; }
        .error { color: #a12b1f; }
        .pesan { background: #e3f1e8; padding: .8rem; }
    </style>
</head>
<body>
<main>
    <h1>E-Surat Sukamulya</h1>
    @auth
        @if (! auth()->user()->wajib_ganti_password)
            <nav>
                <a href="{{ route('dashboard') }}">Beranda</a>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('penduduk.index') }}">Penduduk</a>
                    <a href="{{ route('akun.index') }}">Akun</a>
                    <a href="{{ route('jenis.index') }}">Jenis surat</a>
                @elseif (auth()->user()->role === 'warga')
                    <a href="{{ route('surat.index') }}">Surat saya</a>
                @else
                    <a href="{{ route('antrean') }}">Pengajuan masuk</a>
                @endif
            </nav>
        @endif
    @endauth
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
