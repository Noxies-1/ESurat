<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use Illuminate\Http\Request;

class JenisSuratController extends Controller
{
    public function index()
    {
        return view('surat.jenis', ['data' => JenisSurat::all()]);
    }

    public function update(Request $request, JenisSurat $jenis)
    {
        $request->validate(['syarat' => 'required|string|max:1000']);
        $jenis->update([
            'syarat' => array_values(array_filter(array_map('trim', explode(',', $request->syarat)))),
            'butuh_rt_rw' => $request->boolean('butuh_rt_rw'),
        ]);
        $this->catat("Mengubah jenis surat {$jenis->kode}");

        return back()->with('pesan', "{$jenis->nama} disimpan.");
    }
}
