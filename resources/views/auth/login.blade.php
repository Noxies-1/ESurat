@extends('layout')
@section('isi')
<form method="post" action="{{ route('login') }}">
    @csrf
    <label>Username atau NIK <input name="username" value="{{ old('username') }}" required autofocus></label>
    <label>Password <input type="password" name="password" required></label>
    <button>Masuk</button>
</form>
@endsection
