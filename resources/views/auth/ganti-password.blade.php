@extends('layout')
@section('isi')
<h2>Buat password baru</h2>
<p>Minimal 8 karakter, ada huruf dan angka.</p>
<form method="post" action="{{ route('password.ganti') }}">
    @csrf
    <label>Username
        <input type="text" name="username" value="{{ auth()->user()->username }}" autocomplete="username" readonly tabindex="-1" style="background:#f3f4f6;color:#6b7280;pointer-events:none">
    </label>
    <label>Password lama <input type="password" name="password_lama" class="sandi" autocomplete="current-password" required></label>
    <label>Password baru <input type="password" name="password" class="sandi" autocomplete="new-password" required></label>
    <label>Ulangi password baru <input type="password" name="password_confirmation" class="sandi" autocomplete="new-password" required></label>
    <label style="font-weight:400">
        <input type="checkbox" onclick="document.querySelectorAll('.sandi').forEach((i) => i.type = this.checked ? 'text' : 'password')">Tampilkan password
    </label>
    <button>Simpan password</button>
</form>
@endsection