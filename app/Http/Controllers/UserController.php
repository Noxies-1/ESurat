<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.akun', [
            'data' => User::orderBy('name')->simplePaginate(15),
            'warga' => Penduduk::whereNotIn('id', User::whereNotNull('penduduk_id')->pluck('penduduk_id'))->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'role' => 'required|in:warga,rt_rw',
            'nik' => 'required|exists:penduduk,nik',
            'username' => 'nullable|required_unless:role,warga|string|max:50|unique:users',
        ]);

        $p = Penduduk::where('nik', $data['nik'])->first();

        if ($data['role'] === 'warga') {
            $data['username'] = $p->nik;
        }

        validator(
            ['username' => $data['username'], 'penduduk_id' => $p->id],
            ['username' => Rule::unique('users'), 'penduduk_id' => ['nullable', Rule::unique('users')]],
            ['username.unique' => 'Username sudah dipakai.', 'penduduk_id.unique' => 'Penduduk ini sudah punya akun.']
        )->validate();

        $password = Str::password(10, symbols: false);
        $user = User::create([
            'penduduk_id' => $p->id,
            'name' => $p->nama,
            'username' => $data['username'],
            'role' => $data['role'],
            'password' => $password,
        ]);
        $this->catat("Membuat akun #{$user->id}");

        return back()->with('pesan', "Akun {$user->username} dibuat.")->with('sandi', $password);
    }

    public function reset(User $user)
    {
        abort_if($user->is(auth()->user()), 403);
        $password = Str::password(10, symbols: false);
        $user->update(['password' => $password, 'wajib_ganti_password' => true]);
        $this->catat("Reset password akun #{$user->id}");

        return back()->with('pesan', "Password {$user->username} sudah direset.")->with('sandi', $password);
    }

    public function status(User $user)
    {
        abort_if($user->is(auth()->user()), 403);
        $user->update(['aktif' => ! $user->aktif]);
        $this->catat("Mengubah status akun #{$user->id}");

        return back()->with('pesan', 'Status akun diubah.');
    }
}
