@extends('layout')
@section('isi')
<p>Ganti password sebelum melanjutkan (minimal 8 karakter, ada huruf dan angka).</p>
<form method="post">
    @csrf
    <label>Password lama <input type="password" name="password_lama" required></label>
    <label>Password baru <input type="password" name="password" required></label>
    <label>Ulangi password baru <input type="password" name="password_confirmation" required></label>
    <button>Simpan password</button>
</form>
<form method="post" action="{{ route('logout') }}">
    @csrf
    <button>Keluar</button>
</form>
@endsection
