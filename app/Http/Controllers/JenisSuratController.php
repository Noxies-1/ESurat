<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use Illuminate\Http\Request;

class JenisSuratController extends Controller
{
    // kode => [nama, kalimat isi]
    private const PILIHAN = [
        'SKBM' => ['Surat Keterangan Belum Menikah', 'Sepanjang catatan administrasi desa, yang bersangkutan belum pernah menikah.'],
        'SKP' => ['Surat Keterangan Penghasilan', 'Yang bersangkutan mempunyai penghasilan sebagaimana pengakuannya.'],
        'SKK' => ['Surat Keterangan Kehilangan', 'Yang bersangkutan melaporkan kehilangan barang atau dokumen.'],
        'SKKB' => ['Surat Keterangan Kelakuan Baik', 'Sepanjang pengetahuan kami, yang bersangkutan berkelakuan baik.'],
        'SKJD' => ['Surat Keterangan Janda/Duda', 'Yang bersangkutan berstatus janda/duda.'],
        'SKBI' => ['Surat Keterangan Beda Identitas', 'Perbedaan data pada dokumen yang dilampirkan merujuk pada orang yang sama.'],
    ];

    public function index()
    {
        return view('surat.jenis', ['data' => JenisSurat::where('kode', '!=', 'SP')->get()]);
    }

    public function create()
    {
        return view('surat.jenis-tambah', ['pilihan' => self::PILIHAN, 'ada' => JenisSurat::pluck('kode')]);
    }

    public function edit(JenisSurat $jenis)
    {
        return view('surat.jenis-edit', ['j' => $jenis]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'pilihan' => 'required|in:lain,'.implode(',', array_keys(self::PILIHAN)),
            'kode' => 'nullable|required_if:pilihan,lain|alpha_num|max:10',
            'nama' => 'nullable|required_if:pilihan,lain|string|max:100',
        ]);
        [$kode, $nama, $isi] = $request->pilihan === 'lain'
            ? [strtoupper($request->kode), $request->nama, '']
            : [$request->pilihan, ...self::PILIHAN[$request->pilihan]];

        if (JenisSurat::where('kode', $kode)->exists()) {
            return back()->withErrors(['pilihan' => "Jenis surat {$kode} sudah ada."]);
        }
        $jenis = new JenisSurat;
        $jenis->forceFill(['kode' => $kode, 'nama' => $nama, 'isi' => $isi, 'syarat' => ['KTP', 'Kartu Keluarga'], 'aktif' => false])->save();
        $this->catat("Menambah jenis surat {$kode}");

        return redirect()->route('jenis.edit', $jenis)->with('pesan', "{$nama} ditambahkan. Lengkapi lalu aktifkan.");
    }

    public function update(Request $request, JenisSurat $jenis)
    {
        $data = $request->validate([
            'syarat' => 'required|string|max:1000',
            'isi' => 'nullable|string|max:1000',
            'klasifikasi' => 'nullable|string|max:20',
            'bidang' => 'nullable|string|max:10',
        ]);
        $data['syarat'] = array_values(array_filter(array_map('trim', explode(',', $data['syarat']))));
        $data['aktif'] = $request->boolean('aktif');
        $jenis->forceFill($data)->save();
        $this->catat("Mengubah jenis surat {$jenis->kode}");

        return redirect()->route('jenis.index')->with('pesan', "{$jenis->nama} disimpan.");
    }
}
