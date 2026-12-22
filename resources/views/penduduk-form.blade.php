@extends('layout')
@section('lebar', '60rem')
@section('isi')
<h2>Buat akun</h2>
<form method="post" action="{{ route('akun.store') }}">
    @csrf
    <label>Role
        <select name="role">
            @foreach (['warga', 'rt_rw', 'operator', 'sekdes', 'kades', 'admin'] as $r)
                <option @selected(old('role') === $r)>{{ $r }}</option>
            @endforeach
        </select>
    </label>
    <label>NIK (wajib untuk warga dan rt_rw) <input name="nik" value="{{ old('nik') }}"></label>
    <label>Nama (untuk perangkat desa) <input name="name" value="{{ old('name') }}"></label>
    <label>Username (kosongkan untuk warga) <input name="username" value="{{ old('username') }}"></label>
    <button>Buat akun</button>
</form>
<h2>Daftar akun</h2>
<div class="tabel">
<table>
    <tr><th>Nama</th><th>Username</th><th>Role</th><th>Status</th><th>Aksi</th></tr>
    @foreach ($data as $u)
        <tr><td>{{ $u->name }}</td><td>{{ $u->username }}</td><td>{{ $u->role }}</td><td>{{ $u->aktif ? 'Aktif' : 'Nonaktif' }}</td>
            <td>
                @unless ($u->is(auth()->user()))
                    <form method="post" action="{{ route('akun.reset', $u) }}">@csrf <button>Reset password</button></form>
                    <form method="post" action="{{ route('akun.status', $u) }}">@csrf <button>{{ $u->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
                @endunless
            </td></tr>
    @endforeach
</table>
</div>
@if ($data->previousPageUrl()) <a href="{{ $data->previousPageUrl() }}">Sebelumnya</a> @endif
@if ($data->nextPageUrl()) <a href="{{ $data->nextPageUrl() }}">Berikutnya</a> @endif
@endsection
