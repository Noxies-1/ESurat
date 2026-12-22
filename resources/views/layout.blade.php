<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Surat Desa Sukamulya</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #eef3ef; color: #17271d; margin: 0; }
        main { max-width: 24rem; margin: 3rem auto; padding: 1.5rem; background: #fff; border-top: 6px solid #1f6b45; }
        input, button { box-sizing: border-box; width: 100%; padding: .7rem; margin: .3rem 0 1rem; font: inherit; }
        button { background: #1f6b45; color: #fff; border: 0; cursor: pointer; }
        .error { color: #a12b1f; }
    </style>
</head>
<body>
<main>
    <h1>E-Surat Sukamulya</h1>
    @foreach ($errors->all() as $error)
        <p class="error">{{ $error }}</p>
    @endforeach
    @yield('isi')
</main>
</body>
</html>
