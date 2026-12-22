<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PendudukController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->query('cari');
        $data = Penduduk::when($cari, fn ($q) => $q->where(fn ($w) => $w->where('nama', 'like', "%$cari%")->orWhere('nik', 'like', "%$cari%")))
            ->orderBy('nama')->simplePaginate(15)->withQueryString();

        return view('admin.penduduk', compact('data', 'cari'));
    }

    public function create()
    {
        return view('admin.penduduk-form', ['p' => new Penduduk]);
    }

    public function edit(Penduduk $penduduk)
    {
        return view('admin.penduduk-form', ['p' => $penduduk]);
    }

    public function store(Request $request)
    {
        return $this->simpan($request, new Penduduk);
    }

    public function update(Request $request, Penduduk $penduduk)
    {
        return $this->simpan($request, $penduduk);
    }

    private function simpan(Request $request, Penduduk $p)
    {
        $data = $request->validate([
            'nik' => ['required', 'digits:16', Rule::unique('penduduk')->ignore($p->id)],
            'no_kk' => 'required|digits:16',
            'nama' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before_or_equal:today',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string|max:255',
            'rt' => 'required|digits_between:1,3',
            'rw' => 'required|digits_between:1,3',
            'agama' => 'nullable|string|max:50',
            'pekerjaan' => 'nullable|string|max:100',
            'status_perkawinan' => 'nullable|string|max:50',
        ]);
        $p->fill($data)->save();

        // Username warga mengikuti NIK
        \App\Models\User::where('penduduk_id', $p->id)->where('role', 'warga')
            ->update(['username' => $p->nik, 'name' => $p->nama]);

        $this->catat("Menyimpan data penduduk #{$p->id}");

        return redirect()->route('penduduk.index')->with('pesan', 'Data penduduk disimpan.');
    }
}
