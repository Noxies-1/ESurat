@extends('layout')
@section('isi')
<p>Halo, {{ auth()->user()->name }}. Anda masuk sebagai <strong>{{ auth()->user()->role }}</strong>.</p>
<form method="post" action="{{ route('logout') }}">
    @csrf
    <button>Keluar</button>
</form>
@endsection
