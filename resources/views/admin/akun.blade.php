@extends('layout')
@section('lebar', '64rem')
@section('polos')
<div class="kartu">
<h3>Buat akun warga atau RT/RW</h3>
<form method="post" action="{{ route('akun.store') }}">
    @csrf
    <div class="dua">
    <label>Role
        <select name="role">
            @foreach (['warga', 'rt_rw'] as $r)
                <option @selected(old('role') === $r)>{{ $r }}</option>
            @endforeach
        </select>
    </label>
    <label>NIK <input name="nik" value="{{ old('nik') }}"></label>
    <label>Username (kosongkan untuk warga) <input name="username" value="{{ old('username') }}"></label>
    </div>
    <button>Buat akun</button>
</form>
</div>
<div class="panel tabel">
<h3>Daftar akun</h3>
<table>
    <tr><th>Nama</th><th>Username</th><th>Role</th><th>Status</th><th>Aksi</th></tr>
    @foreach ($data as $u)
        <tr><td><span class="avatar">{{ mb_substr($u->name, 0, 1) }}</span>{{ $u->name }}</td><td>{{ $u->username }}</td><td>{{ $u->role }}</td><td><span @class(['badge', 'ok' => $u->aktif, 'no' => ! $u->aktif])>{{ $u->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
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
