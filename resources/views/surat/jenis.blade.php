@extends('layout')
@section('lebar', '64rem')
@section('polos')
<div class="alat" style="justify-content:flex-end">
    <a class="tombol" href="{{ route('jenis.create') }}">+ Tambah Jenis Surat</a>
</div>
<div class="panel tabel">
    <table>
        <thead><tr><th>Kode</th><th>Nama surat</th><th>Syarat</th><th>Status</th><th>Aksi</th></tr></thead>
        @foreach ($data as $j)
            <tr>
                <td><strong>{{ $j->kode }}</strong></td>
                <td>{{ $j->nama }}</td>
                <td>{{ implode(', ', $j->syarat ?? []) ?: '-' }}</td>
                <td><span @class(['badge', 'ok' => $j->aktif, 'no' => ! $j->aktif])>{{ $j->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td><a class="tombol kecil" href="{{ route('jenis.edit', $j) }}">Edit</a></td>
            </tr>
        @endforeach
    </table>
</div>
@endsection
