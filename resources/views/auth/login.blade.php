@extends('layout')
@section('lebar', '30rem')
@section('polos')
<div style="text-align:center">
    <img src="{{ asset(config('desa.logo')) }}" alt="Lambang Kabupaten Cianjur" style="height:120px">
    <p style="color:#6b7280"><em>“Sugih Mukti”, makmur dalam kesejahteraan dan budi pekerti</em></p>
</div>
<div class="panel">
    <h2 style="text-align:center;margin-bottom:0">Masuk ke Akun Anda</h2>
    <p style="text-align:center;color:#6b7280">Layanan Surat Menyurat Digital Desa Sukamulya</p>
    <form method="post" action="{{ route('login') }}">
        @csrf
        <label>NIK atau username <input name="username" value="{{ old('username') }}" required autofocus></label>
        <label>Kata sandi <input type="password" name="password" id="sandi" required></label>
        <label style="font-weight:400"><input type="checkbox" onclick="sandi.type = this.checked ? 'text' : 'password'">Tampilkan kata sandi</label>
        <button>Masuk</button>
    </form>
    <small>Lupa kata sandi? Hubungi admin di kantor desa.</small>
</div>
<p style="text-align:center;color:#9ca3af">Pemerintah Desa Sukamulya © {{ date('Y') }}</p>
@endsection
