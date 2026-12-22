@extends('layout')
@section('lebar', '48rem')
@section('isi')
<h2>Ajukan surat</h2>
<ul>
    @foreach ($jenis as $j)
        <li><a href="{{ route('surat.create', $j) }}">{{ $j->nama }}</a></li>
    @endforeach
</ul>
<h2>Pengajuan saya</h2>
@forelse ($data as $p)
    <p><strong>{{ $p->jenis->nama }}</strong>, {{ $p->created_at->format('d-m-Y') }}: {{ str_replace('_', ' ', $p->status) }}
        @if ($p->nomor_surat) <a href="{{ route('surat.pdf', $p) }}" target="_blank">Buka PDF</a> @endif
        @if ($p->status === 'ditolak') <br><span class="error">Alasan: {{ $p->riwayat->last()?->catatan }}</span> @endif
    </p>
@empty
    <p>Belum ada pengajuan.</p>
@endforelse
@endsection
