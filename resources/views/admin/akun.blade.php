@extends('layout')
@section('lebar', '64rem')
@section('polos')
@if (session('sandi'))
<div class="kartu" style="border:2px solid #f59e0b">
    <strong>Password awal (hanya tampil sekali)</strong>
    <div style="display:flex;gap:.5rem;margin-top:.5rem">
        <input id="sandi-baru" value="{{ session('sandi') }}" readonly style="margin:0">
        <button type="button" id="salin" style="width:auto;margin:0">Salin</button>
    </div>
</div>
@endif
<div class="kartu">
<h3>Buat akun warga</h3>
<form method="post" action="{{ route('akun.store') }}">
    @csrf
    <div class="dua">
    <input type="hidden" name="role" value="warga">
    <label>Nama warga
        <select name="nik" required>
            <option value="">-- Pilih warga --</option>
            @foreach ($warga as $w)
                <option value="{{ $w->nik }}" @selected(old('nik') === $w->nik)>{{ $w->nama }} ({{ $w->nik }})</option>
            @endforeach
        </select>
    </label>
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
                    <form method="post" action="{{ route('akun.reset', $u) }}" data-tanya="Reset password {{ $u->username }}?" onsubmit="return confirm(this.dataset.tanya)">@csrf <button>Reset password</button></form>
                    <form method="post" action="{{ route('akun.status', $u) }}" data-tanya="{{ $u->aktif ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ $u->username }}?" onsubmit="return confirm(this.dataset.tanya)">@csrf <button>{{ $u->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
                @endunless
            </td></tr>
    @endforeach
</table>
</div>
@if ($data->previousPageUrl()) <a href="{{ $data->previousPageUrl() }}">Sebelumnya</a> @endif
@if ($data->nextPageUrl()) <a href="{{ $data->nextPageUrl() }}">Berikutnya</a> @endif
<script>
(() => {
    document.getElementById('salin')?.addEventListener('click', (e) => {
        document.getElementById('sandi-baru').select();
        e.target.textContent = document.execCommand('copy') ? 'Tersalin ✓' : 'Tekan Ctrl+C';
    });
})();
</script>
@endsection
